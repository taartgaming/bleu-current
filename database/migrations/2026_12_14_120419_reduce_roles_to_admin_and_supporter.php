<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The app only needs two roles: admin (1) and supporter (2).
 * The old "business" (2) and "particulier" (3) roles are merged into supporter.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->whereIn('role_id', [2, 3])->update(['role_id' => 2]);

        DB::table('roles')->where('id', 2)->update(['name' => 'supporter']);
        DB::table('roles')->where('id', 3)->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('role_id')->default(2)->change();
        });
    }

    public function down(): void
    {
        if (DB::table('roles')->where('id', 2)->exists()) {
            DB::table('roles')->where('id', 2)->update(['name' => 'business']);
            DB::table('roles')->insertOrIgnore(['id' => 3, 'name' => 'particulier']);
            DB::table('users')->where('role_id', 2)->update(['role_id' => 3]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('role_id')->default(3)->change();
        });
    }
};
