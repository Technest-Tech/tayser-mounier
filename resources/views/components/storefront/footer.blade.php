@php
    $siteLogo  = \App\Models\Setting::get('site_logo');
    $siteTitle = \App\Models\Setting::getLocalized('site_title', __('messages.app_name'));
@endphp
<footer class="mt-16 border-t border-slate-200 bg-white">
    <div class="container-app flex flex-col items-center gap-5 py-8 text-center sm:flex-row sm:justify-between sm:text-start">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            @if ($siteLogo)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteLogo) }}" alt="{{ $siteTitle }}" class="h-10 w-10 rounded-lg object-contain">
            @else
                <span class="brand-mark h-10 w-10 text-lg">ت</span>
            @endif
            <span class="font-extrabold text-slate-900">{{ $siteTitle }}</span>
        </a>
        <p class="text-sm text-slate-500">
            &copy; {{ date('Y') }} {{ $siteTitle }}. {{ __('messages.tagline') }}.
        </p>
        <div class="flex items-center gap-4 text-sm text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-brand-700">{{ __('messages.nav.home') }}</a>
            <a href="{{ route('courses.index') }}" class="hover:text-brand-700">{{ __('messages.nav.courses') }}</a>
        </div>
    </div>
</footer>
