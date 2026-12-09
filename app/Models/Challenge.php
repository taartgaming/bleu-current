<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Challenge extends Model
{
    protected $fillable = ['title', 'description', 'target'];

    // Users who joined this challenge (pivot table: challenge_user).
    public function users() {
        return $this->belongsToMany(User::class)->withPivot('progress', 'completed_at', 'donation_id');
    }

    // Businesses who joined this challenge (pivot table: business_challenge).
    public function businesses() {
        return $this->belongsToMany(Business::class)->withPivot('progress', 'completed_at');
    }
}
