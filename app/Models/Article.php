<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'cover',
        'body',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            // Hand-typed slugs get the same clean-up, so a space or "/" can't
            // produce a link that doesn't open.
            if (blank($article->slug) || $article->isDirty('slug')) {
                $article->slug = static::uniqueSlug($article->slug ?: $article->title, $article->id);
            }

            // Stamp the publish date the first time an article goes live.
            if ($article->is_published && blank($article->published_at)) {
                $article->published_at = now();
            }
        });
    }

    /**
     * Arabic-friendly slug ("كيف-نربي-أبناءنا"), made unique with -2, -3, …
     * Str::slug() would transliterate Arabic to Latin gibberish by default.
     */
    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug(str_replace(['/', '\\'], ' ', $title), '-', null) ?: 'article';
        $slug = $base;
        $n = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$n}";
            $n++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Live articles: published, and not scheduled for a later date.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function isLive(): bool
    {
        return $this->is_published && ($this->published_at === null || $this->published_at->lte(now()));
    }

    public function coverUrl(): ?string
    {
        return $this->cover ? Storage::disk('public')->url($this->cover) : null;
    }

    /**
     * Rough reading time at ~200 words a minute (whitespace split works for
     * Arabic, unlike str_word_count).
     */
    public function readingMinutes(): int
    {
        $words = preg_split('/\s+/u', trim(strip_tags((string) $this->body)), -1, PREG_SPLIT_NO_EMPTY);

        return max(1, (int) ceil(count($words) / 200));
    }

    public function displayDate(): Carbon
    {
        return ($this->published_at ?? $this->created_at)->timezone(config('localization.display_timezone'));
    }

    /**
     * Excerpt for cards: the admin's own summary, else the start of the body.
     */
    public function summary(int $limit = 160): string
    {
        $text = filled($this->excerpt) ? $this->excerpt : strip_tags((string) $this->body);

        return Str::limit(trim(preg_replace('/\s+/u', ' ', $text)), $limit);
    }
}
