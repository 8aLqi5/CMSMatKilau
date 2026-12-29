<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pbd extends Model
{
    use HasFactory;

    protected $table = 'pbd';

    protected $fillable = [
        'student_id',
        'user_id',
        'subjek',
        'sesi',
        'tahap_penguasaan',
        'ulasan',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
