<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use BelongsToTenant;

    protected $casts = [
        'published_at' => 'datetime',
        'is_pinned' => 'boolean',
    ];
}
