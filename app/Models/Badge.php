<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Badge extends Model
{
    // The badges table has no created_at / updated_at columns.
    public $timestamps = false;

    protected $fillable = ['name', 'badge_picture'];

    // A badge can be earned by many users (pivot table: badge_user).
    public function users() {
        return $this->belongsToMany(User::class)->withPivot('earned_at');
    }
}
