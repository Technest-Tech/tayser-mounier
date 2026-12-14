<?php

namespace App\Models;

use App\Enums\AnnouncementMedia;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * A card in the homepage hero ("الواجهة الرئيسية"): something new the admin
 * wants every visitor to see first — a new book, a new course, a video…
 */
class Announcement extends Model
{
    protected $fillable = [
        'badge',
        'title',
        'body',
        'media_type',
        'image',
        'video',
        'youtube_id',
        'button_text',
        'button_url',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'media_type' => AnnouncementMedia::class,
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Announcement $announcement) {
            // Admins paste full YouTube links; store just the id.
            $announcement->youtube_id = YouTube::id($announcement->youtube_id);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    public function imageUrl(): ?string
    {
        return $this->image ? Storage::disk('public')->url($this->image) : null;
    }

    public function videoUrl(): ?string
    {
        return $this->video ? Storage::disk('public')->url($this->video) : null;
    }

    public function youtubeEmbedUrl(): ?string
    {
        return $this->youtube_id ? YouTube::embedUrl($this->youtube_id) : null;
    }

    /**
     * The media actually rendered: falls back to "none" when the chosen kind
     * has no file/link, so a half-filled card never shows an empty frame.
     */
    public function effectiveMedia(): AnnouncementMedia
    {
        return match ($this->media_type) {
            AnnouncementMedia::Image => $this->image ? AnnouncementMedia::Image : AnnouncementMedia::None,
            AnnouncementMedia::Video => $this->video ? AnnouncementMedia::Video : AnnouncementMedia::None,
            AnnouncementMedia::Youtube => $this->youtube_id ? AnnouncementMedia::Youtube : AnnouncementMedia::None,
            default => AnnouncementMedia::None,
        };
    }
}
