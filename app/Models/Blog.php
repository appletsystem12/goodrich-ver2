<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $table = 'blog';

    const CREATED_AT = null;
    const UPDATED_AT = 'modified';

    protected $casts = [
        'publication_date' => 'date',
        'live_date' => 'date',
    ];

    public function descriptions(): HasMany
    {
        return $this->hasMany(BlogDescription::class);
    }

    public function description(): HasOne
    {
        return $this->hasOne(BlogDescription::class)->where('language_code', config('blog.language', 'en'));
    }

    public function seo(): HasOne
    {
        return $this->hasOne(BlogSeoTag::class);
    }

    public function schemas(): HasMany
    {
        return $this->hasMany(BlogSchema::class);
    }

    /** Blogs whose live date has been reached, newest first. */
    public function scopeLive(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('live_date')->orWhereDate('live_date', '<=', now()))
            ->orderByDesc('publication_date')
            ->orderByDesc('order_sequence');
    }

    public function isExternal(): bool
    {
        return $this->blog_type === 'external';
    }

    public function getDisplayTitleAttribute(): string
    {
        return $this->description?->title ?: (string) $this->title;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? 'https://www.goodrichcereals.com/public/assets/uploads/blog/' . rawurlencode($this->image)
            : asset('images/blog-a.png');
    }

    public function getUrlAttribute(): string
    {
        return $this->isExternal() ? $this->page_url : route('blog.show', $this->page_url);
    }

    public function getExcerptAttribute(): string
    {
        $text = html_entity_decode(strip_tags((string) $this->description?->description), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::limit(trim(preg_replace('/\s+/u', ' ', $text)), 180);
    }

    public function getDateLabelAttribute(): string
    {
        return $this->publication_date ? strtoupper($this->publication_date->format('F Y')) : '';
    }
}
