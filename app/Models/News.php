<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'slug_en',
        'excerpt',
        'excerpt_en',
        'content',
        'content_en',
        'image',
        'is_published',
        'published_at',
        'author',
        'views',
        'position',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }

            if (empty($news->slug_en) && !empty($news->title_en)) {
                $news->slug_en = Str::slug($news->title_en);
            }
        });

        static::updating(function ($news) {
            if ($news->isDirty('title') && empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }

            if ($news->isDirty('title_en') && empty($news->slug_en) && !empty($news->title_en)) {
                $news->slug_en = Str::slug($news->title_en);
            }
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        // Use localized slug matching handled in controller; default binding remains slug
        return 'slug';
    }

    /**
     * Get localized field with fallback.
     */
    protected function getLocalizedValue(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        $localizedField = $field . '_' . $locale;

        if (isset($this->{$localizedField}) && $this->{$localizedField}) {
            return $this->{$localizedField};
        }

        return $this->{$field} ?? null;
    }

    public function getTitleByLocale(?string $locale = null): ?string
    {
        return $this->getLocalizedValue('title', $locale);
    }

    public function getContentByLocale(?string $locale = null): ?string
    {
        return $this->getLocalizedValue('content', $locale);
    }

    public function getExcerptByLocale(?string $locale = null): ?string
    {
        return $this->getLocalizedValue('excerpt', $locale);
    }

    public function getSlugByLocale(?string $locale = null): ?string
    {
        return $this->getLocalizedValue('slug', $locale);
    }

    /**
     * Scope a query to only include published news.
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->where('published_at', '<=', now());
    }

    /**
     * Scope a query to order by published date.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    /**
     * Get the excerpt attribute.
     */
    public function getExcerptAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return Str::limit(strip_tags($this->content), 150);
    }

    /**
     * Increment views count.
     */
    public function incrementViews()
    {
        $this->increment('views');
    }
}
