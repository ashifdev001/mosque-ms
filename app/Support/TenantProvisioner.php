<?php

namespace App\Support;

use App\Models\Mosque;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Provisions the per-mosque (spatie "team") roles and permissions.
 *
 * Permissions are global (one shared name set); roles and their assignments are
 * scoped to a mosque via the team_foreign_key = mosque_id. Every module exposes
 * a single "manage <module>" permission which Filament resources gate against.
 */
class TenantProvisioner
{
    /**
     * The canonical module permissions. Filament resources reference these via
     * the HasModulePermission trait's $modulePermission property.
     */
    public const PERMISSIONS = [
        'manage families',
        'manage members',
        'manage prayer-times',
        'manage events',
        'manage announcements',
        'manage donations',
        'manage finance',
        'manage zakat',
        'manage campaigns',
        'manage madrasa',
        'manage janazah',
        'manage nikah',
        'manage certificates',
    ];

    /**
     * The 7 tenant roles and the permissions each grants. "admin" gets the full
     * set; the others are scoped to their responsibilities.
     */
    public const ROLES = [
        'admin' => self::PERMISSIONS,
        'imam' => [
            'manage members', 'manage families', 'manage prayer-times',
            'manage events', 'manage announcements', 'manage janazah',
            'manage nikah', 'manage certificates',
        ],
        'treasurer' => [
            'manage donations', 'manage finance', 'manage zakat', 'manage campaigns',
        ],
        'secretary' => [
            'manage members', 'manage families', 'manage events',
            'manage announcements', 'manage certificates',
        ],
        'madrasa-teacher' => [
            'manage madrasa',
        ],
        'volunteer' => [
            'manage events', 'manage announcements',
        ],
        'member' => [],
    ];

    /**
     * Ensure the global permission name set exists. Safe to call repeatedly.
     */
    public function ensurePermissions(): void
    {
        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }
    }

    /**
     * Create (idempotently) all 7 roles for the given mosque with their
     * permissions, within that mosque's team scope.
     */
    public function provision(Mosque $mosque): void
    {
        $this->ensurePermissions();

        $registrar = app(PermissionRegistrar::class);
        $previousTeam = $registrar->getPermissionsTeamId();
        $registrar->setPermissionsTeamId($mosque->getKey());

        try {
            foreach (self::ROLES as $roleName => $permissions) {
                $role = Role::findOrCreate($roleName, 'web');
                $role->syncPermissions($permissions);
            }
        } finally {
            $registrar->setPermissionsTeamId($previousTeam);
        }
    }
}
