<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_challenge', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->decimal('progress', 10, 2)->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->unique(['business_id', 'challenge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_challenge');
    }
};
