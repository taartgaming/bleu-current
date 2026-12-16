<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('avatar')->nullable();
            $table->string('sector')->nullable();
            $table->string('city')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->decimal('yearly_goal', 10, 2)->nullable();
            $table->timestamps(); // created_at = partners since section example: partners since month year.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('businesses');
    }
};
