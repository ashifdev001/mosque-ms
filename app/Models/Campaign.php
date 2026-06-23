<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use BelongsToTenant;

    protected $casts = [
        'goal_amount' => 'decimal:2',
        'raised_amount' => 'decimal:2',
        'starts_on' => 'date',
        'ends_on' => 'date',
    ];

    public function pledges(): HasMany
    {
        return $this->hasMany(Pledge::class);
    }
}
