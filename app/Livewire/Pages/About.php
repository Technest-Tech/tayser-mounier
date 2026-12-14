<?php

namespace App\Livewire\Pages;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * "السيرة الذاتية": who the teacher is. Content is managed from
 * Settings → السيرة الذاتية.
 */
#[Layout('components.layouts.storefront')]
class About extends Component
{
    public function render(): View
    {
        $siteTitle = Setting::getLocalized('site_title', __('messages.app_name'));
        $photo = Setting::get('about_photo');

        return view('livewire.pages.about', [
            'name' => Setting::get('about_name') ?: $siteTitle,
            'headline' => Setting::get('about_headline'),
            'body' => Setting::get('about_body'),
            'photoUrl' => $photo ? Storage::disk('public')->url($photo) : null,
        ])->title(__('pages.about.title').' | '.$siteTitle);
    }
}
