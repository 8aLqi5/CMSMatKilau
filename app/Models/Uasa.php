<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Uasa extends Model
{
    use HasFactory;

    protected $table = 'uasa';

    protected $fillable = [
        'student_id',
        'user_id',
        'subjek',
        'sesi',
        'markah',
        'gred',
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
