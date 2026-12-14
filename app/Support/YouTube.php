<?php

namespace App\Support;

class YouTube
{
    /**
     * Extract the 11-character video id from anything an admin might paste:
     * youtu.be/ID, watch?v=ID, /embed/ID, /shorts/ID, /live/ID or a bare id.
     */
    public static function id(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if (preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/|/live/)([A-Za-z0-9_-]{11})~', $value, $m)) {
            return $m[1];
        }

        return preg_match('~^[A-Za-z0-9_-]{11}$~', $value) ? $value : null;
    }

    public static function embedUrl(string $id): string
    {
        return "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1";
    }
}
