<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'company',
        'industry',
        'tagline',
        'contact_name',
        'email',
        'amount',
        'consented_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'consented_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    // Only donations the team has confirmed count toward the goal.
    public function scopeConfirmed(Builder $query): void
    {
        $query->whereNotNull('confirmed_at');
    }

    // Requests the team hasn't accepted yet.
    public function scopePending(Builder $query): void
    {
        $query->whereNull('confirmed_at');
    }
}
