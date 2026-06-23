<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class PrayerTime extends Model
{
    use BelongsToTenant;

    protected $casts = [
        'date' => 'date',
    ];
}
