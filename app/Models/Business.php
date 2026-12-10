<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = ['name', 'avatar', 'sector', 'city', 'is_verified', 'yearly_goal'];

    public function subscriptions() {
        return $this->hasMany(Subscription::class);
    }
}
