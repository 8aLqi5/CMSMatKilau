<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PbdStandard extends Model
{
    use HasFactory;

    protected $fillable = [
        'subjek',
        'tahun_tingkatan',
        'standard_pembelajaran',
    ];

    public function scores(): HasMany
    {
        return $this->hasMany(PbdStandardScore::class);
    }
}
