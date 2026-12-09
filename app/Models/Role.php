<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Role ids (see RoleSeeder): 1 = admin, 2 = business, 3 = particulier.

    // The roles table has no created_at / updated_at columns.
    public $timestamps = false;

    protected $fillable = ['name'];

    // A role has many users.
    public function users() {
        return $this->hasMany(User::class);
    }
}
