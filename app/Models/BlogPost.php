<?php

namespace App\Models;

use Database\Factories\BlogPostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BlogPost extends Model
{
    /** @use HasFactory<BlogPostFactory> */
    use HasFactory;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [self::STATUS_DRAFT, self::STATUS_PUBLISHED];

    // Built-in pictures (public/images/blog) for posts without an uploaded hero image.
    public const ILLUSTRATIONS = ['beach', 'boat', 'underwater', 'sunset'];

    public const WORDS_PER_MINUTE = 200;

    protected $fillable = [
        'blog_category_id', 'user_id', 'title', 'slug', 'excerpt', 'body', 'hero_image',
        'illustration', 'author_name', 'status', 'published_at', 'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    // Use the slug in the URL: /blog/how-25-removed-10-kg-of-plastic
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // Makes a unique slug from a title. $ignoreId is the post we are updating.
    public static function makeSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $number = 2;

        while (self::where('slug', $slug)->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$number;
            $number++;
        }

        return $slug;
    }

    /**
     * @return BelongsTo<BlogCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Only posts that are published and whose publish date has passed.
    public function scopePublished(Builder $query): void
    {
        $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && $this->published_at !== null
            && $this->published_at->isPast();
    }

    public function wordCount(): int
    {
        return str_word_count(strip_tags(str_replace('<', ' <', $this->body ?? '')));
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil($this->wordCount() / self::WORDS_PER_MINUTE));
    }

    // Picture for this post. $variant is where it is shown: hero, preview (admin editor), card or thumb.
    public function coverUrl(string $variant = 'card'): string
    {
        if ($this->hero_image) {
            return asset('storage/'.$this->hero_image);
        }

        return self::illustrationUrl($this->illustration, $variant);
    }

    // The design has wider versions of the beach picture for the hero and the category header.
    public static function illustrationUrl(?string $illustration, string $variant = 'card'): string
    {
        $illustration = in_array($illustration, self::ILLUSTRATIONS, true) ? $illustration : 'beach';

        $file = match (true) {
            $variant === 'hero' && $illustration === 'beach' => 'hero-beach.svg',
            $variant === 'thumb' && $illustration === 'beach' => 'thumb-beach.svg',
            $variant === 'preview' && $illustration === 'beach' => 'preview-beach.svg',
            default => 'card-'.$illustration.'.svg',
        };

        return asset('images/blog/'.$file);
    }
}
