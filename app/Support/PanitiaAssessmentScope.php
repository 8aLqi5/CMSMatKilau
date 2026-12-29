<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class PanitiaAssessmentScope
{
    public static function apply(Builder $query, string $subject): Builder
    {
        $normalizedSubject = strtolower(trim($subject));

        if ($normalizedSubject === '') {
            return $query->whereRaw('1 = 0');
        }

        $assignedTeacherIds = User::query()
            ->whereHas('assignments', fn ($assignments) => $assignments
                ->whereRaw('LOWER(TRIM(subjek)) = ?', [$normalizedSubject]))
            ->get(['id', 'role'])
            ->filter(fn (User $user) => RoleContext::hasRole($user, 'guru'))
            ->modelKeys();

        return $query
            ->whereRaw('LOWER(TRIM(subjek)) = ?', [$normalizedSubject])
            ->whereIn('user_id', $assignedTeacherIds);
    }
}
