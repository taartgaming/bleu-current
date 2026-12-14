<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['user_id', 'business_id', 'amount'];

    // The user who made this donation.
    public function user() {
        return $this->belongsTo(User::class);
    }

    // The business this donation counts for.
    public function business() {
        return $this->belongsTo(Business::class);
    }
}
