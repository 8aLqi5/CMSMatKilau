<?php

namespace App\Support;

use DOMDocument;
use DOMXPath;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use ZipArchive;

class AssessmentSpreadsheet
{
    private const HEADERS = [
        'nama',
        'mykid',
        'kelas',
        'jantina',
        'subjek',
        'sesi_pbd',
        'tahap_penguasaan',
        'ulasan',
        'sesi_uasa',
        'markah_uasa',
        'gred_uasa',
    ];

    public static function headers(): array
    {
        return self::HEADERS;
    }

    public static function read(UploadedFile $file, ?array $requiredHeaders = null): array
    {
        $requiredHeaders ??= self::HEADERS;
        $matrix = match (strtolower($file->getClientOriginalExtension())) {
            'csv' => self::readCsv($file->getRealPath()),
            'xlsx' => self::readXlsx($file->getRealPath()),
            default => throw new RuntimeException('Format fail tidak disokong. Gunakan CSV atau Excel .xlsx.'),
        };

        if ($matrix === []) {
            throw new RuntimeException('Fail tidak mengandungi baris tajuk atau data.');
        }

        $headers = array_map(self::normalizeHeader(...), array_shift($matrix));
        $missingHeaders = array_diff($requiredHeaders, $headers);

        if ($missingHeaders !== []) {
            throw new RuntimeException('Lajur wajib tiada: '.implode(', ', $missingHeaders).'. Muat turun templat dan ikut tajuk lajur yang disediakan.');
        }

        if (count($headers) !== count(array_unique($headers))) {
            throw new RuntimeException('Fail mengandungi tajuk lajur berulang.');
        }

        $rows = [];
        foreach ($matrix as $index => $values) {
            $values = array_pad($values, count($headers), null);
            $row = [];

            foreach ($headers as $column => $header) {
                $row[$header] = isset($values[$column]) ? trim((string) $values[$column]) : null;
                if ($row[$header] === '') {
                    $row[$header] = null;
                }
            }

            if (count(array_filter($row, fn ($value) => $value !== null)) > 0) {
                $row['_row_number'] = $index + 2;
                $rows[] = $row;
            }
        }

        return $rows;
    }

    private static function readCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Fail CSV tidak dapat dibaca.');
        }

        try {
            $firstLine = fgets($handle);
            if ($firstLine === false) {
                return [];
            }

            $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $firstLine);
            $delimiter = ',';
            $maximumColumns = 0;
            foreach ([',', ';', "\t"] as $candidate) {
                $columnCount = count(str_getcsv($firstLine, $candidate, '"', ''));
                if ($columnCount > $maximumColumns) {
                    $maximumColumns = $columnCount;
                    $delimiter = $candidate;
                }
            }

            rewind($handle);
            $matrix = [];
            while (($row = fgetcsv($handle, null, $delimiter, '"', '')) !== false) {
                $matrix[] = $row;
                if (count($matrix) > 5001) {
                    throw new RuntimeException('Fail melebihi had 5,000 baris data.');
                }
            }

            return $matrix;
        } finally {
            fclose($handle);
        }
    }

    private static function readXlsx(string $path): array
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('Sambungan PHP ZIP diperlukan untuk membaca fail .xlsx.');
        }

        $archive = new ZipArchive();
        if ($archive->open($path) !== true) {
            throw new RuntimeException('Fail Excel tidak sah atau tidak dapat dibuka.');
        }

        try {
            $workbookXml = self::readArchiveXml($archive, 'xl/workbook.xml');
            $relationshipsXml = self::readArchiveXml($archive, 'xl/_rels/workbook.xml.rels');
            $workbook = self::loadXml($workbookXml);
            $relationships = self::loadXml($relationshipsXml);

            $workbookXPath = new DOMXPath($workbook);
            $workbookXPath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $workbookXPath->registerNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
            $sheet = $workbookXPath->query('/x:workbook/x:sheets/x:sheet')->item(0);
            if (!$sheet) {
                throw new RuntimeException('Fail Excel tiada helaian kerja.');
            }

            $relationshipId = $sheet->getAttributeNS(
                'http://schemas.openxmlformats.org/officeDocument/2006/relationships',
                'id'
            );
            $relationshipXPath = new DOMXPath($relationships);
            $relationshipXPath->registerNamespace('r', 'http://schemas.openxmlformats.org/package/2006/relationships');
            $sheetPath = null;
            foreach ($relationshipXPath->query('/r:Relationships/r:Relationship') as $relationship) {
                if ($relationship->getAttribute('Id') === $relationshipId) {
                    $target = ltrim($relationship->getAttribute('Target'), '/');
                    $sheetPath = str_starts_with($target, 'xl/') ? $target : 'xl/'.$target;
                    break;
                }
            }

            if (!$sheetPath || str_contains($sheetPath, '..')) {
                throw new RuntimeException('Lokasi helaian Excel tidak sah.');
            }

            $worksheet = self::loadXml(self::readArchiveXml($archive, $sheetPath));
            $sharedStrings = [];
            if ($archive->locateName('xl/sharedStrings.xml') !== false) {
                $stringsDocument = self::loadXml(self::readArchiveXml($archive, 'xl/sharedStrings.xml'));
                $stringsXPath = new DOMXPath($stringsDocument);
                $stringsXPath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($stringsXPath->query('/x:sst/x:si') as $stringItem) {
                    $parts = [];
                    foreach ($stringsXPath->query('.//x:t', $stringItem) as $textNode) {
                        $parts[] = $textNode->textContent;
                    }
                    $sharedStrings[] = implode('', $parts);
                }
            }

            $worksheetXPath = new DOMXPath($worksheet);
            $worksheetXPath->registerNamespace('x', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $matrix = [];
            foreach ($worksheetXPath->query('/x:worksheet/x:sheetData/x:row') as $rowNode) {
                $row = [];
                foreach ($worksheetXPath->query('x:c', $rowNode) as $cell) {
                    if (!preg_match('/^([A-Z]+)/', $cell->getAttribute('r'), $matches)) {
                        continue;
                    }

                    $column = self::columnIndex($matches[1]);
                    $valueNode = $worksheetXPath->query('x:v', $cell)->item(0);
                    $value = $valueNode?->textContent;
                    if ($cell->getAttribute('t') === 's' && $value !== null) {
                        $value = $sharedStrings[(int) $value] ?? '';
                    } elseif ($cell->getAttribute('t') === 'inlineStr') {
                        $textParts = [];
                        foreach ($worksheetXPath->query('x:is//x:t', $cell) as $textNode) {
                            $textParts[] = $textNode->textContent;
                        }
                        $value = implode('', $textParts);
                    }

                    $row[$column] = $value;
                }

                if ($row !== []) {
                    ksort($row);
                    $lastColumn = max(array_keys($row));
                    $matrix[] = array_replace(array_fill(0, $lastColumn + 1, null), $row);
                } else {
                    $matrix[] = [];
                }

                if (count($matrix) > 5001) {
                    throw new RuntimeException('Fail melebihi had 5,000 baris data.');
                }
            }

            return $matrix;
        } finally {
            $archive->close();
        }
    }

    private static function readArchiveXml(ZipArchive $archive, string $path): string
    {
        $stat = $archive->statName($path);
        if ($stat === false || $stat['size'] > 20 * 1024 * 1024) {
            throw new RuntimeException('Struktur fail Excel tidak sah atau terlalu besar.');
        }

        $contents = $archive->getFromName($path);
        if ($contents === false) {
            throw new RuntimeException('Komponen fail Excel tidak dapat dibaca.');
        }

        return $contents;
    }

    private static function loadXml(string $contents): DOMDocument
    {
        $document = new DOMDocument();
        if (!$document->loadXML($contents, LIBXML_NONET | LIBXML_NOBLANKS)) {
            throw new RuntimeException('Struktur XML dalam fail Excel tidak sah.');
        }

        return $document;
    }

    private static function normalizeHeader(?string $header): string
    {
        $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);
        $header = strtolower(trim($header));

        return trim(preg_replace('/[^a-z0-9]+/', '_', $header), '_');
    }

    private static function columnIndex(string $letters): int
    {
        $index = 0;
        foreach (str_split($letters) as $letter) {
            $index = $index * 26 + ord($letter) - 64;
        }

        return $index - 1;
    }
}
