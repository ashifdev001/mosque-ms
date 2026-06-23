<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Nikah extends Model
{
    use BelongsToTenant;

    protected $casts = [
        'nikah_date' => 'date',
        'mahr_amount' => 'decimal:2',
    ];
}
