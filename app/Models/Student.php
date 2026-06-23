<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use BelongsToTenant;

    protected $casts = [
        'date_of_birth' => 'date',
        'enrolled_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function madrasaClass(): BelongsTo
    {
        return $this->belongsTo(MadrasaClass::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function hifzProgress(): HasMany
    {
        return $this->hasMany(HifzProgress::class);
    }

    public function fees(): HasMany
    {
        return $this->hasMany(MadrasaFee::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
