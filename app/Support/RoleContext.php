<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;

final class RoleContext
{
    private const ROLE_ALIASES = [
        'pk' => ['pk', 'pk1', 'pk_1', 'pk_pentadbiran', 'penolong kanan', 'penolong_kanan', 'pentadbir_pk', 'admin'],
        'panitia' => ['panitia', 'ketua panitia', 'ketua_panitia'],
        'guru' => ['guru', 'guru biasa', 'guru_biasa', 'guru_subjek', 'guru_ict'],
    ];

    public static function activeRole(Request $request, User $user): string
    {
        $routeRole = match ($request->segment(1)) {
            'pk' => 'pk',
            'panitia' => 'panitia',
            'guru' => 'guru',
            default => null,
        };

        if ($routeRole && self::hasRole($user, $routeRole)) {
            return $routeRole;
        }

        $primaryRole = $user->getRoleList()[0] ?? strtolower(trim((string) $user->role));

        foreach (self::ROLE_ALIASES as $role => $aliases) {
            if (in_array($primaryRole, $aliases, true)) {
                return $role;
            }
        }

        return $primaryRole;
    }

    public static function hasRole(User $user, string $role): bool
    {
        $aliases = self::ROLE_ALIASES[$role] ?? [$role];

        foreach ($aliases as $alias) {
            if ($user->hasRole($alias)) {
                return true;
            }
        }

        return false;
    }
}
