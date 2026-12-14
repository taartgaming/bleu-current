<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // admin who wrote it
            $table->string('title');
            $table->string('slug')->unique(); // used in the URL: /blog/{slug}
            $table->string('excerpt', 160)->nullable(); // shown on the blog overview
            $table->longText('body'); // sanitized HTML from the editor
            $table->string('hero_image')->nullable(); // uploaded picture path (public disk)
            $table->string('illustration')->default('beach'); // used when there is no hero_image
            $table->string('author_name')->default('Blue Current team');
            $table->string('status')->default('draft'); // draft, published
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
