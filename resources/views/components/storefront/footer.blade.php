@php
    $siteLogo  = \App\Models\Setting::get('site_logo');
    $siteTitle = \App\Models\Setting::getLocalized('site_title', __('messages.app_name'));
    $about     = \App\Models\Setting::get('footer_about') ?: __('messages.tagline');

    // Social pages and contact details from Settings → الفوتر والتواصل.
    $socials = collect(['facebook', 'youtube', 'instagram', 'tiktok', 'x', 'telegram'])
        ->mapWithKeys(fn ($key) => [$key => \App\Models\Setting::get("social_{$key}")])
        ->filter();

    $whatsapp = \App\Support\Phone::whatsapp(\App\Models\Setting::get('contact_whatsapp'));
    $phone    = \App\Models\Setting::get('contact_phone');
    $email    = \App\Models\Setting::get('contact_email');
    $hasContact = $whatsapp || $phone || $email;

    $links = ['home' => ['route' => 'home', 'label' => __('messages.nav.home')]]
        + \App\Support\SiteSections::navItems();
@endphp

<footer class="mt-16 bg-slate-950 text-slate-400">
    <div @class(['container-app grid gap-10 py-12 sm:grid-cols-2', 'lg:grid-cols-4' => $hasContact, 'lg:grid-cols-3' => ! $hasContact])>
        {{-- Brand, about, social --}}
        <div class="lg:col-span-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                @if ($siteLogo)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteLogo) }}" alt="{{ $siteTitle }}" class="h-12 w-12 rounded-lg bg-white object-contain p-1">
                @else
                    <span class="brand-mark h-12 w-12 text-xl">ت</span>
                @endif
                <span class="text-lg font-extrabold text-white">{{ $siteTitle }}</span>
            </a>
            <p class="mt-4 max-w-md whitespace-pre-line text-sm leading-relaxed">{{ $about }}</p>

            @if ($socials->isNotEmpty())
                <div class="mt-6">
                    <h3 class="text-sm font-extrabold text-white">{{ __('pages.footer.follow') }}</h3>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($socials as $network => $url)
                            <a
                                href="{{ $url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="grid h-10 w-10 place-items-center rounded-xl bg-white/5 text-slate-300 ring-1 ring-white/10 transition hover:bg-brand-600 hover:text-white hover:ring-brand-500"
                                aria-label="{{ __('pages.social.'.$network) }}"
                                title="{{ __('pages.social.'.$network) }}"
                            >
                                <x-social-icon :name="$network" />
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Quick links: home + the tabs that are switched on --}}
        <div>
            <h3 class="text-sm font-extrabold text-white">{{ __('pages.footer.quick_links') }}</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach ($links as $link)
                    <li><a href="{{ route($link['route']) }}" class="transition hover:text-white">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        </div>

        @if ($hasContact)
            <div>
                <h3 class="text-sm font-extrabold text-white">{{ __('pages.footer.contact') }}</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    @if ($whatsapp)
                        <li>
                            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 transition hover:text-white">
                                <x-social-icon name="whatsapp" class="h-5 w-5 text-emerald-400" />
                                <span>{{ __('pages.footer.whatsapp') }}</span>
                            </a>
                        </li>
                    @endif
                    @if ($phone)
                        <li>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="inline-flex items-center gap-2.5 transition hover:text-white">
                                <x-social-icon name="phone" class="h-5 w-5 text-slate-500" />
                                <span dir="ltr">{{ $phone }}</span>
                            </a>
                        </li>
                    @endif
                    @if ($email)
                        <li>
                            <a href="mailto:{{ $email }}" class="inline-flex items-center gap-2.5 transition hover:text-white">
                                <x-social-icon name="email" class="h-5 w-5 text-slate-500" />
                                <span dir="ltr" class="break-all">{{ $email }}</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        @endif
    </div>

    <div class="border-t border-white/10">
        <div class="container-app flex flex-col items-center justify-between gap-2 py-5 text-center text-xs sm:flex-row sm:text-start">
            <p>&copy; {{ date('Y') }} {{ $siteTitle }}. {{ __('pages.footer.rights') }}</p>
            <p class="text-slate-500">{{ __('messages.tagline') }}</p>
        </div>
    </div>
</footer>
