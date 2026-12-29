<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PbdStandardScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'user_id',
        'pbd_standard_id',
        'pentaksiran',
        'tahap_penguasaan',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function standard(): BelongsTo
    {
        return $this->belongsTo(PbdStandard::class, 'pbd_standard_id');
    }
}
