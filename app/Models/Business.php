<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = ['name', 'avatar', 'sector', 'city', 'is_verified', 'yearly_goal'];

    // A business has many users (employees).
    public function users() {
        return $this->hasMany(User::class);
    }

    public function donations() {
        return $this->hasMany(Donation::class);
    }

    public function subscriptions() {
        return $this->hasMany(Subscription::class);
    }

    // A business can join many challenges (pivot table: business_challenge).
    public function challenges() {
        return $this->belongsToMany(Challenge::class)->withPivot('progress', 'completed_at');
    }
}
