<?php

namespace Tests\Unit;

use App\Support\AssessmentSpreadsheet;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\TestCase;
use ZipArchive;

class AssessmentSpreadsheetTest extends TestCase
{
    private array $temporaryFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->temporaryFiles as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_it_reads_assessment_rows_from_csv(): void
    {
        $path = $this->temporaryFile();
        $headers = AssessmentSpreadsheet::headers();
        $values = ['Murid Contoh', '001234567890', '5 Kilau', 'Perempuan', 'Bahasa Melayu', 'PBD 1', '4', 'Ulasan', 'UASA 2026', '85', 'A'];
        file_put_contents($path, "\xEF\xBB\xBF".implode(',', $headers)."\r\n".implode(',', $values)."\r\n");

        $rows = AssessmentSpreadsheet::read(new UploadedFile($path, 'murid.csv', 'text/csv', null, true));

        $this->assertCount(1, $rows);
        $this->assertSame('Murid Contoh', $rows[0]['nama']);
        $this->assertSame('001234567890', $rows[0]['mykid']);
        $this->assertSame('85', $rows[0]['markah_uasa']);
    }

    public function test_it_reads_inline_string_cells_from_xlsx(): void
    {
        if (!class_exists(ZipArchive::class)) {
            $this->markTestSkipped('PHP ZIP extension is required.');
        }

        $path = $this->temporaryFile();
        $archive = new ZipArchive();
        $this->assertTrue($archive->open($path, ZipArchive::OVERWRITE));
        $archive->addFromString(
            'xl/workbook.xml',
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Data" sheetId="1" r:id="rId1"/></sheets></workbook>'
        );
        $archive->addFromString(
            'xl/_rels/workbook.xml.rels',
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Target="worksheets/sheet1.xml" Type="worksheet"/></Relationships>'
        );

        $makeRow = function (int $rowNumber, array $values): string {
            $cells = '';
            foreach ($values as $index => $value) {
                $number = $index + 1;
                $column = '';
                while ($number > 0) {
                    $remainder = ($number - 1) % 26;
                    $column = chr(65 + $remainder).$column;
                    $number = intdiv($number - 1, 26);
                }

                $escapedValue = htmlspecialchars((string) $value, ENT_XML1);
                $cells .= '<c r="'.$column.$rowNumber.'" t="inlineStr"><is><t>'.$escapedValue.'</t></is></c>';
            }

            return '<row r="'.$rowNumber.'">'.$cells.'</row>';
        };

        $headers = AssessmentSpreadsheet::headers();
        $values = ['Murid Contoh', '001234567890', '5 Kilau', 'Perempuan', 'Bahasa Melayu', 'PBD 1', '4', 'Ulasan', 'UASA 2026', '85', 'A'];
        $archive->addFromString(
            'xl/worksheets/sheet1.xml',
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'.$makeRow(1, $headers).$makeRow(2, $values).'</sheetData></worksheet>'
        );
        $archive->close();

        $rows = AssessmentSpreadsheet::read(new UploadedFile(
            $path,
            'murid.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        ));

        $this->assertCount(1, $rows);
        $this->assertSame('Murid Contoh', $rows[0]['nama']);
        $this->assertSame('001234567890', $rows[0]['mykid']);
        $this->assertSame('85', $rows[0]['markah_uasa']);
    }

    private function temporaryFile(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'pbd_import_test_');
        $this->assertNotFalse($path);
        $this->temporaryFiles[] = $path;

        return $path;
    }
}
