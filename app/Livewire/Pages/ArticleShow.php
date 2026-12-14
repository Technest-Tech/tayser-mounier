<?php

namespace App\Livewire\Pages;

use App\Models\Article;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.storefront')]
class ArticleShow extends Component
{
    public Article $article;

    public function mount(Article $article): void
    {
        // Drafts and scheduled articles stay private; admins may preview them.
        abort_unless($article->isLive() || auth()->user()?->isAdmin(), 404);

        $this->article = $article;
    }

    public function render(): View
    {
        $more = Article::query()
            ->published()
            ->whereKeyNot($this->article->id)
            ->latestFirst()
            ->take(3)
            ->get();

        return view('livewire.pages.article-show', [
            'more' => $more,
        ])->title($this->article->title);
    }
}
