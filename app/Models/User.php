<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'gred_dg',
        'role',
        'panitia_subjek',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function getRoleList(): array
    {
        return collect(explode(',', (string) $this->role))
            ->map(fn ($r) => strtolower(trim($r)))
            ->filter()
            ->values()
            ->all();
    }

    public function hasRole(string $role): bool
    {
        return in_array(strtolower(trim($role)), $this->getRoleList(), true);
    }

    public function erphs(): HasMany
    {
        return $this->hasMany(Erph::class);
    }

    public function rpts(): HasMany
    {
        return $this->hasMany(Rpt::class);
    }

    public function dskps(): HasMany
    {
        return $this->hasMany(Dskp::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    public function taughtSubjects()
    {
        return $this->assignments()->pluck('subjek')->unique()->values();
    }

    public function taughtClasses()
    {
        return $this->assignments()->pluck('kelas')->unique()->values();
    }
}