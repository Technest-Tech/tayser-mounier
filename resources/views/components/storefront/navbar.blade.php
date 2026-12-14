<header
    x-data="{ open: false }"
    class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur"
>
    <nav class="container-app flex h-20 items-center justify-between gap-3 sm:h-24 sm:gap-4">
        {{-- Brand --}}
        @php
            $siteLogo  = \App\Models\Setting::get('site_logo');
            $siteTitle = \App\Models\Setting::getLocalized('site_title', __('messages.app_name'));
        @endphp
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5">
            @if ($siteLogo)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteLogo) }}" alt="{{ $siteTitle }}" class="h-12 w-12 shrink-0 rounded-lg object-contain sm:h-16 sm:w-16">
            @else
                <span class="brand-mark h-12 w-12 shrink-0 text-xl sm:h-16 sm:w-16 sm:text-2xl">ت</span>
            @endif
            <span class="truncate text-base font-extrabold tracking-tight text-slate-900 sm:text-xl">{{ $siteTitle }}</span>
        </a>

        {{-- Desktop links --}}
        <div class="hidden items-center gap-1 md:flex">
            <a href="{{ route('home') }}" class="btn-ghost">{{ __('messages.nav.home') }}</a>
            <a href="{{ route('courses.index') }}" class="btn-ghost">{{ __('messages.nav.courses') }}</a>
            <a href="{{ route('books.index') }}" class="btn-ghost">{{ __('messages.nav.books') }}</a>
            @auth
                <a href="{{ route('my-courses') }}" class="btn-ghost">{{ __('messages.nav.my_courses') }}</a>
            @endauth
        </div>

        {{-- Right side --}}
        <div class="flex shrink-0 items-center gap-1 sm:gap-2">
            <x-locale-switcher />

            @auth
                <div x-data="{ menu: false }" class="relative hidden md:block">
                    <button @click="menu = !menu" class="btn-outline">
                        {{ Str::limit(auth()->user()->name, 14) }}
                    </button>
                    <div
                        x-show="menu" x-cloak @click.outside="menu = false"
                        class="absolute end-0 mt-2 w-48 overflow-hidden rounded-xl bg-white py-1 shadow-card ring-1 ring-slate-900/5"
                    >
                        @if (auth()->user()->isAdmin())
                            <a href="/admin" class="block px-4 py-2 text-sm hover:bg-slate-50">{{ __('messages.nav.admin') }}</a>
                        @endif
                        <a href="{{ route('my-courses') }}" class="block px-4 py-2 text-sm hover:bg-slate-50">{{ __('messages.nav.my_courses') }}</a>
                        <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm hover:bg-slate-50">{{ __('messages.nav.profile') }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-start text-sm text-rose-600 hover:bg-slate-50">
                                {{ __('messages.nav.logout') }}
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn-ghost hidden md:inline-flex">{{ __('messages.nav.login') }}</a>
                <a href="{{ route('register') }}" class="btn-primary hidden md:inline-flex">{{ __('messages.nav.register') }}</a>
            @endauth

            {{-- Mobile toggle --}}
            <button @click="open = !open" class="btn-ghost md:hidden" aria-label="Menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile menu --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="-translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="-translate-y-2 opacity-0"
        class="border-t border-slate-200 bg-white shadow-lg md:hidden"
        @click.outside="open = false"
    >
        <div class="container-app flex flex-col gap-1 py-3">
            <a href="{{ route('home') }}" @click="open = false" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('messages.nav.home') }}</a>
            <a href="{{ route('courses.index') }}" @click="open = false" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('messages.nav.courses') }}</a>
            <a href="{{ route('books.index') }}" @click="open = false" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('messages.nav.books') }}</a>
            @auth
                <a href="{{ route('my-courses') }}" @click="open = false" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('messages.nav.my_courses') }}</a>
                @if (auth()->user()->isAdmin())
                    <a href="/admin" @click="open = false" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('messages.nav.admin') }}</a>
                @endif
                <a href="{{ route('profile') }}" @click="open = false" class="rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">{{ __('messages.nav.profile') }}</a>
                <div class="my-1 border-t border-slate-100"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-3 py-2.5 text-start text-sm font-semibold text-rose-600 transition hover:bg-rose-50">{{ __('messages.nav.logout') }}</button>
                </form>
            @else
                <div class="my-1 border-t border-slate-100"></div>
                <a href="{{ route('login') }}" @click="open = false" class="btn-outline w-full">{{ __('messages.nav.login') }}</a>
                <a href="{{ route('register') }}" @click="open = false" class="btn-primary w-full">{{ __('messages.nav.register') }}</a>
            @endauth
        </div>
    </div>
</header>
