<?php

namespace App\Support;

use App\Models\Mosque;
use Illuminate\Support\Facades\App;
use Spatie\Permission\PermissionRegistrar;

/**
 * Holds the currently-resolved tenant (Mosque) for the request lifecycle and
 * keeps the spatie/laravel-permission team context in sync with it.
 *
 * Registered as a singleton in the container (see AppServiceProvider). Resolve
 * via app(Tenancy::class) or the Tenancy facade-style helpers below.
 */
class Tenancy
{
    protected ?Mosque $mosque = null;

    /**
     * Set the active tenant and sync the spatie permissions team id so that
     * role/permission lookups resolve within this mosque's team scope.
     */
    public function set(?Mosque $mosque): void
    {
        $this->mosque = $mosque;

        app(PermissionRegistrar::class)->setPermissionsTeamId($mosque?->getKey());
    }

    public function current(): ?Mosque
    {
        return $this->mosque;
    }

    public function id(): ?int
    {
        return $this->mosque?->getKey();
    }

    public function check(): bool
    {
        return $this->mosque !== null;
    }

    public function forget(): void
    {
        $this->set(null);
    }
}
