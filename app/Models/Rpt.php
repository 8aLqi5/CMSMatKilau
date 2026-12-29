<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rpt extends Model
{
    use HasFactory;

    protected $table = 'rpt';

    protected $fillable = [
        'user_id',
        'tajuk',
        'subjek',
        'tahun_tingkatan',
        'tahun_akademik',
        'versi',
        'fail_path',
        'status',
        'komen',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
