<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'mykid',
        'darjah_tingkatan',
        'jantina',
    ];

    public function pbds(): HasMany
    {
        return $this->hasMany(Pbd::class);
    }

    public function uasas(): HasMany
    {
        return $this->hasMany(Uasa::class);
    }
}
