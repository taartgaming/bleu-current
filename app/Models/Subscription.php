<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\SubscriptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    /** @use HasFactory<SubscriptionFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'business_id', 'amount', 'billing_cycle', 'status', 'started_at'];


    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'started_at' => 'datetime',
        ];
    }

    // The user who pays this subscription.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // The business this subscription counts for.
    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function isActive(): bool
    {
        return $this->status == 'active';
    }

    public function isPaused(): bool
    {
        return $this->status == 'paused';
    }

    public function isCancelled(): bool
    {
        return $this->status == 'cancelled';
    }

    // "monthly", "weekly", ... for the view.
    public function cycleLabel(): string
    {
        return $this->billing_cycle == 'day' ? 'daily' : $this->billing_cycle . 'ly';
    }

    // The next payment date, counted from the start date. Only active subscriptions get paid.
    public function nextPaymentDate(): ?CarbonInterface
    {
        if (!$this->isActive()) {
            return null;
        }

        $date = $this->started_at->copy();

        while ($date->lte(now())) {
            $date = match ($this->billing_cycle) {
                'day' => $date->addDay(),
                'week' => $date->addWeek(),
                'month' => $date->addMonthNoOverflow(),
                'year' => $date->addYearNoOverflow(),
            };
        }

        return $date;
    }
}
