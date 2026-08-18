<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'title',
    'author',
    'slug',
    'excerpt',
    'content',
    'cover_image',
    'video_type',
    'video_url',
    'video_path',
    'is_active',
    'is_featured',
    'published_at',
])]
class Post extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Scope a query to only include active posts.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to include posts for the public blog.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->active()
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Get the category that owns the post.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the images for the post.
     *
     * @return HasMany<PostImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class)->orderBy('position');
    }

    /**
     * Get the related posts from the same category.
     *
     * @return Collection<int, static>
     */
    public function related(int $limit = 3)
    {
        return static::published()
            ->where('id', '!=', $this->id)
            ->where('category_id', $this->category_id)
            ->with('category')
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get the public URL for the cover image.
     */
    public function coverImageUrl(): string
    {
        if (filter_var($this->cover_image, FILTER_VALIDATE_URL)) {
            return $this->cover_image;
        }

        return asset($this->cover_image);
    }

    /**
     * Get the public URL for a gallery image.
     */
    public function imageUrl(string $image): string
    {
        if (filter_var($image, FILTER_VALIDATE_URL)) {
            return $image;
        }

        return asset($image);
    }

    /**
     * Get the public URL for the uploaded video file.
     */
    public function videoUrl(): ?string
    {
        if ($this->video_type !== 'file' || ! $this->video_path) {
            return null;
        }

        return asset($this->video_path);
    }

    /**
     * Get the embed URL for a YouTube video.
     */
    public function videoEmbedUrl(): ?string
    {
        if ($this->video_type !== 'youtube' || ! $this->video_url) {
            return null;
        }

        return $this->youtubeEmbedUrl($this->video_url);
    }

    /**
     * Generate a unique slug from a title.
     */
    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.($i++);
        }

        return $slug;
    }

    /**
     * Convert a YouTube URL into an embeddable URL.
     */
    public static function youtubeEmbedUrl(string $url): ?string
    {
        $patterns = [
            '/youtube\.com\/watch\?v=([A-Za-z0-9_-]{6,})/',
            '/youtu\.be\/([A-Za-z0-9_-]{6,})/',
            '/youtube\.com\/embed\/([A-Za-z0-9_-]{6,})/',
            '/youtube\.com\/shorts\/([A-Za-z0-9_-]{6,})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return 'https://www.youtube.com/embed/'.$matches[1];
            }
        }

        return null;
    }

    /**
     * Accessor for the formatted publication date.
     */
    protected function publishedDate(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->published_at?->translatedFormat('j M Y'),
        );
    }
}
