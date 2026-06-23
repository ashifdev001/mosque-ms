<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MadrasaFee extends Model
{
    use BelongsToTenant;

    protected $casts = [
        'amount' => 'decimal:2',
        'due_on' => 'date',
        'paid_on' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
