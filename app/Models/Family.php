<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    use BelongsToTenant;

    protected $table = 'families';

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}
