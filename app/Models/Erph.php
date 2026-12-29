<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Erph extends Model
{
    use HasFactory;

    protected $table = 'erph';

    protected $fillable = [
        'user_id',
        'tajuk',
        'tarikh',
        'hari',
        'masa',
        'mata_pelajaran',
        'kelas',
        'standard_kandungan',
        'standard_pembelajaran',
        'objektif',
        'aktiviti',
        'refleksi',
        'catatan',
        'fail_path',
        'status',
        'komen',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
