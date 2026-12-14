<?php

namespace App\Livewire\Pages;

use App\Models\Article;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.storefront')]
class ArticleIndex extends Component
{
    use WithPagination;

    public function render(): View
    {
        return view('livewire.pages.article-index', [
            'articles' => Article::query()->published()->latestFirst()->paginate(9),
        ])->title(__('pages.articles.title').' | '.Setting::getLocalized('site_title', __('messages.app_name')));
    }
}
