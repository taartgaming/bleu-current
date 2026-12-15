<?php

namespace App\Models;

use Database\Factories\BlogCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BlogCategory extends Model
{
    /** @use HasFactory<BlogCategoryFactory> */
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'illustration'];

    // Use the slug in the URL: /blog/category/impact-report
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return HasMany<BlogPost, $this>
     */
    public function posts(): HasMany
    {
        return $this->hasMany(BlogPost::class);
    }

    // Small picture in the category header (176 × 116 in the design): the upload, or else the illustration.
    public function thumbnailUrl(): string
    {
        if ($this->thumbnail) {
            return asset('storage/'.$this->thumbnail);
        }

        return BlogPost::illustrationUrl($this->illustration, 'thumb');
    }
}
