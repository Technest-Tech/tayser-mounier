<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Public site sections (navbar tabs) the admin can show or hide from Settings.
 *
 * A hidden section disappears from the navbar, the footer and the homepage, and
 * its pages answer 404 to visitors. Admins can still open them, so content can
 * be prepared and previewed before the tab goes live.
 */
class SiteSections
{
    /**
     * In navbar order. `default` is the visibility before the admin first saves
     * Settings: existing tabs stay on, new ones start hidden until filled in.
     *
     * @var array<string, array{route: string, label: string, default: bool}>
     */
    public const SECTIONS = [
        'courses' => ['route' => 'courses.index', 'label' => 'messages.nav.courses', 'default' => true],
        'books' => ['route' => 'books.index', 'label' => 'messages.nav.books', 'default' => true],
        'book_course' => ['route' => 'book-course', 'label' => 'messages.nav.book_course', 'default' => false],
        'articles' => ['route' => 'articles.index', 'label' => 'messages.nav.articles', 'default' => false],
        'about' => ['route' => 'about', 'label' => 'messages.nav.about', 'default' => false],
    ];

    public static function settingKey(string $section): string
    {
        return "nav_show_{$section}";
    }

    public static function visible(string $section): bool
    {
        $default = self::SECTIONS[$section]['default'] ?? false;

        return (bool) (int) Setting::get(self::settingKey($section), $default ? '1' : '0');
    }

    /**
     * Visible tabs, in order, for the navbar and footer.
     *
     * @return array<string, array{route: string, label: string}>
     */
    public static function navItems(): array
    {
        return collect(self::SECTIONS)
            ->filter(fn ($meta, $key) => self::visible($key))
            ->map(fn ($meta) => ['route' => $meta['route'], 'label' => __($meta['label'])])
            ->all();
    }
}
