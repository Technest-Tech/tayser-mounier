<?php

namespace Tests\Feature;

use App\Filament\Pages\Settings;
use App\Models\Course;
use App\Models\Setting;
use App\Models\User;
use App\Support\SiteSections;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteSectionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_tabs_start_hidden_and_existing_ones_visible(): void
    {
        $this->get('/articles')->assertNotFound();
        $this->get('/about')->assertNotFound();
        $this->get('/book-a-course')->assertNotFound();

        $this->get('/courses')->assertSuccessful();
        $this->get('/books')->assertSuccessful();
    }

    public function test_admin_can_preview_a_hidden_tab_with_a_notice(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/articles')
            ->assertSuccessful()
            ->assertSee(__('pages.hidden_notice'));
    }

    public function test_enabled_tab_is_public_and_listed_in_the_navbar(): void
    {
        Setting::set(SiteSections::settingKey('articles'), '1');

        $this->get('/articles')
            ->assertSuccessful()
            ->assertDontSee(__('pages.hidden_notice'));

        $this->get('/')->assertSee(route('articles.index'));
    }

    public function test_hiding_courses_removes_the_page_and_homepage_section(): void
    {
        Course::factory()->create(['title' => 'Visible Course Title']);
        Setting::set(SiteSections::settingKey('courses'), '0');

        $this->get('/courses')->assertNotFound();
        $this->get('/')
            ->assertSuccessful()
            ->assertDontSee('Visible Course Title')
            ->assertDontSee(route('courses.index'));
    }

    public function test_settings_page_saves_tab_visibility(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(Settings::class)
            ->set('data.'.SiteSections::settingKey('about'), true)
            ->set('data.'.SiteSections::settingKey('books'), false)
            ->set('data.social_youtube', 'https://youtube.com/@channel')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue(SiteSections::visible('about'));
        $this->assertFalse(SiteSections::visible('books'));
        $this->assertSame('https://youtube.com/@channel', Setting::get('social_youtube'));
    }

    public function test_footer_shows_only_filled_social_links(): void
    {
        Setting::set('social_facebook', 'https://facebook.com/mounier-page');

        $this->get('/')
            ->assertSee('https://facebook.com/mounier-page')
            ->assertDontSee(__('pages.social.tiktok'));
    }
}
