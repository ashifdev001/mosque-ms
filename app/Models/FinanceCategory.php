<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinanceCategory extends Model
{
    use BelongsToTenant;

    public function transactions(): HasMany
    {
        return $this->hasMany(FinanceTransaction::class);
    }
}
