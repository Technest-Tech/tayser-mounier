<?php

namespace Tests\Feature;

use App\Enums\AnnouncementMedia;
use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeAnnouncementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_announcements_show_on_the_homepage(): void
    {
        Announcement::create([
            'badge' => 'نزل حديثاً',
            'title' => 'كتاب جديد',
            'media_type' => AnnouncementMedia::None,
            'button_text' => 'اعرف أكتر',
            'button_url' => '/books',
        ]);
        Announcement::create([
            'title' => 'Inactive announcement',
            'media_type' => AnnouncementMedia::None,
            'is_active' => false,
        ]);

        $this->get('/')
            ->assertSuccessful()
            ->assertSee('نزل حديثاً')
            ->assertSee('كتاب جديد')
            ->assertSee('اعرف أكتر')
            ->assertDontSee('Inactive announcement');
    }

    public function test_youtube_links_are_stored_as_ids_and_embedded(): void
    {
        $announcement = Announcement::create([
            'title' => 'Video',
            'media_type' => AnnouncementMedia::Youtube,
            'youtube_id' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10s',
        ]);

        $this->assertSame('dQw4w9WgXcQ', $announcement->youtube_id);

        $this->get('/')->assertSee('youtube-nocookie.com/embed/dQw4w9WgXcQ', false);
    }

    public function test_media_without_a_file_falls_back_to_text(): void
    {
        $announcement = new Announcement(['media_type' => AnnouncementMedia::Image]);

        $this->assertSame(AnnouncementMedia::None, $announcement->effectiveMedia());
    }
}
