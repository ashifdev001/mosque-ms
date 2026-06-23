<?php

namespace App\Models\Concerns;

use App\Models\Mosque;
use App\Models\Scopes\TenantScope;
use App\Support\Tenancy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Applied to every tenant-owned model. Adds the global TenantScope, force-pins
 * the mosque_id to the active tenant on create, and blocks any attempt to move
 * a record to a different mosque on update.
 *
 * Security: mosque_id is in $guarded (alongside id) so it can never be set via
 * mass assignment; the booted hooks below are the *only* writers of it.
 */
trait BelongsToTenant
{
    /**
     * Never mass-assignable: the primary key and the tenant key are owned by
     * the framework / tenancy layer, not by user input.
     */
    protected $guarded = ['id', 'mosque_id'];

    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            $tenancy = app(Tenancy::class);

            // Force the tenant key to the active mosque. forceFill bypasses
            // $guarded — this hook is the single trusted writer of mosque_id.
            if ($tenancy->check()) {
                $model->forceFill(['mosque_id' => $tenancy->id()]);
            }
        });

        static::updating(function ($model) {
            // Reject any change to mosque_id (cross-tenant move) regardless of
            // how it was attempted — revert to the original value.
            if ($model->isDirty('mosque_id')) {
                $model->forceFill(['mosque_id' => $model->getOriginal('mosque_id')]);
            }
        });
    }

    public function mosque(): BelongsTo
    {
        return $this->belongsTo(Mosque::class);
    }
}
