<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dskp extends Model
{
    use HasFactory;

    protected $table = 'dskp';

    protected $fillable = [
        'user_id',
        'tajuk',
        'subjek',
        'tahun_tingkatan',
        'kod_subjek',
        'versi',
        'fail_path',
        'keterangan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
