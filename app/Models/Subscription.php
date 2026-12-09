<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = ['user_id', 'business_id', 'amount', 'billing_cycle', 'status', 'started_at'];

    // The user who pays this subscription.
    public function user() {
        return $this->belongsTo(User::class);
    }

    // The business this subscription counts for.
    public function business() {
        return $this->belongsTo(Business::class);
    }
}
