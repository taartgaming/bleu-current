<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    // Role ids (see RoleSeeder). New users get the supporter role by default.
    public const ADMIN = 1;

    public const SUPPORTER = 2;

    // The roles table has no created_at / updated_at columns.
    public $timestamps = false;

    protected $fillable = ['name'];

    // A role has many users.
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
