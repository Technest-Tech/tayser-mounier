<?php

namespace App\Enums;

enum AnnouncementMedia: string
{
    case None = 'none';
    case Image = 'image';
    case Video = 'video';
    case Youtube = 'youtube';

    public function label(): string
    {
        return match ($this) {
            self::None => __('enums.announcement_media.none'),
            self::Image => __('enums.announcement_media.image'),
            self::Video => __('enums.announcement_media.video'),
            self::Youtube => __('enums.announcement_media.youtube'),
        };
    }

    /**
     * Video-like media that keep playing while hidden, so a slider holding any
     * of them must not auto-advance.
     */
    public function isPlayable(): bool
    {
        return in_array($this, [self::Video, self::Youtube], true);
    }
}
