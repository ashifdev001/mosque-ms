<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Janazah extends Model
{
    use BelongsToTenant;

    protected $casts = [
        'date_of_death' => 'date',
        'date_of_burial' => 'date',
    ];
}
