<?php

namespace Tests\Feature;

use App\Filament\Resources\ArticleResource\Pages\CreateArticle;
use App\Models\Article;
use App\Models\Setting;
use App\Models\User;
use App\Support\SiteSections;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ArticlesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::set(SiteSections::settingKey('articles'), '1');
    }

    public function test_published_articles_are_listed_and_readable(): void
    {
        $article = Article::create([
            'title' => 'كيف نربي أبناءنا',
            'body' => '<p>محتوى المقال</p><script>alert(1)</script>',
            'is_published' => true,
        ]);

        $this->assertSame('كيف-نربي-أبناءنا', $article->slug);
        $this->assertNotNull($article->published_at);

        $this->get('/articles')->assertSuccessful()->assertSee('كيف نربي أبناءنا');

        $this->get(route('articles.show', $article))
            ->assertSuccessful()
            ->assertSee('محتوى المقال')
            ->assertDontSee('alert(1)', false);
    }

    public function test_slugs_stay_unique(): void
    {
        $a = Article::create(['title' => 'مقال', 'body' => 'x']);
        $b = Article::create(['title' => 'مقال', 'body' => 'y']);

        $this->assertNotSame($a->slug, $b->slug);

        $b->update(['slug' => 'رابط جديد/تجربة']);
        $this->assertSame('رابط-جديد-تجربة', $b->slug);
        $b->update(['title' => 'عنوان مختلف']);
        $this->assertSame('رابط-جديد-تجربة', $b->slug);
    }

    public function test_drafts_and_scheduled_articles_are_hidden_from_visitors(): void
    {
        $draft = Article::create(['title' => 'Draft piece', 'body' => 'x', 'is_published' => false]);
        $scheduled = Article::create([
            'title' => 'Future piece',
            'body' => 'x',
            'is_published' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->get('/articles')->assertDontSee('Draft piece')->assertDontSee('Future piece');
        $this->get(route('articles.show', $draft))->assertNotFound();
        $this->get(route('articles.show', $scheduled))->assertNotFound();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('articles.show', $draft))
            ->assertSuccessful()
            ->assertSee(__('pages.articles.draft_notice'));
    }

    public function test_publish_time_is_entered_in_cairo_time(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(CreateArticle::class)
            ->fillForm([
                'title' => 'Scheduled',
                'body' => '<p>x</p>',
                'is_published' => true,
                'published_at' => '2027-01-10 20:00:00',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        // 8 PM in Cairo (UTC+2 in winter) is 6 PM UTC.
        $this->assertSame('2027-01-10 18:00:00', Article::sole()->published_at->format('Y-m-d H:i:s'));
    }
}
