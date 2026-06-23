<?php

namespace App\Models\Scopes;

use App\Support\Tenancy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Global scope that constrains every query on a tenant model to the currently
 * resolved mosque. When no tenant is set (e.g. console, platform admin acting
 * cross-tenant) the scope is a no-op so super-admin tooling still works.
 */
class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $tenancy = app(Tenancy::class);

        if ($tenancy->check()) {
            $builder->where(
                $model->getTable() . '.mosque_id',
                $tenancy->id()
            );
        }
    }
}
