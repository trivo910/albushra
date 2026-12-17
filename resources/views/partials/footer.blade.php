@php
    $__settings = \App\Models\Setting::current();
    $__trending = \App\Models\Package::where('status', 'published')->where('is_trending', true)->latest()->limit(6)->get();
    $__logoUrl = $__settings->site_logo
        ? \Illuminate\Support\Facades\Storage::url($__settings->site_logo)
        : (file_exists(public_path('images/al-bushra-logo.png')) ? asset('images/al-bushra-logo.png') : null);
    $__hasLogo = !empty($__logoUrl);
@endphp

@once
    {{-- Fonts: Cormorant Garamond for headings, Manrope for body.
         If you already load these in your layout <head>, delete this block. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        .ab-footer{
            --ab-navy:#051139;
            --ab-navy-soft:#0D225E;
            --ab-ink:#E0E8F6;
            --ab-gold:#E0AE57;
            position:relative;
            overflow:hidden;
            background: #0a276a;
            color:var(--ab-ink);
            font-family:'Manrope',ui-sans-serif,system-ui,sans-serif;
        }
        .ab-footer__rule{
            height:4px;
            background:linear-gradient(90deg,transparent,var(--ab-gold),transparent);
        }
        .ab-footer__inner{
            max-width:1280px;
            margin:0 auto;
            padding:64px 24px;
            display:grid;
            grid-template-columns:1fr;
            gap:48px;
        }
        .ab-footer a{color:inherit;text-decoration:none}

        /* brand column */
        .ab-footer__logo{display:inline-flex;align-items:center;margin-bottom:12px}
        .ab-footer__logo img{height:90px;width:auto;filter:brightness(0) invert(1)}
        .ab-footer__wordmark{
            font-family:'Cormorant Garamond',Georgia,serif;
            font-size:30px;
            font-weight:600;
            letter-spacing:.025em;
            line-height:1.1;
            color:#fff;
        }
        .ab-footer__wordmark span{color:var(--ab-gold)}
        .ab-footer__kicker{
            margin-top:2px;
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:.35em;
            color:rgba(224,232,246,.6);
        }
        .ab-footer__blurb{
            margin-top:24px;
            max-width:384px;
            font-size:15px;
            line-height:1.7;
            color: rgba(224,232,246,.75);
        }

        /* socials */
        .ab-footer__socials{display:flex;gap:12px;margin-top:32px}
        .ab-footer__social{
            width:40px;height:40px;
            display:grid;place-items:center;
            border-radius:9999px;
            border:1px solid rgba(224,232,246,.2);
            color:var(--ab-ink);
            transition:background-color .2s ease,border-color .2s ease,color .2s ease;
        }
        .ab-footer__social svg{width:16px;height:16px}
        .ab-footer__social:hover{
            border-color:var(--ab-gold);
            background:var(--ab-gold);
            color:var(--ab-navy);
        }

        /* columns */
        .ab-footer__title{
            font-family:'Cormorant Garamond',Georgia,serif;
            font-size:20px;
            font-weight:600;
            color:#fff;
        }
        .ab-footer__underline{
            margin-top:12px;
            height:1px;width:40px;
            background:var(--ab-gold);
        }
        .ab-footer__list{
            margin-top:24px;
            padding:0;
            list-style:none;
            display:flex;
            flex-direction:column;
            gap:12px;
            font-size:14px;
        }
        .ab-footer__link{
            display:inline-flex;
            align-items:flex-start;
            gap:8px;
            color:rgba(224,232,246,.75);
            transition:color .2s ease;
        }
        .ab-footer__link::before{
            content:"";
            margin-top:8px;
            height:4px;width:4px;
            flex:0 0 auto;
            border-radius:9999px;
            background:rgba(224,232,246,.75);
            background:color-mix(in srgb,var(--ab-gold) 60%,transparent);
            transition:width .25s ease,background-color .2s ease;
        }
        .ab-footer__link:hover{color:var(--ab-gold)}
        .ab-footer__link:hover::before{width:12px;background:var(--ab-gold)}

        /* contact */
        .ab-footer__contact{gap:12px}
        .ab-footer__contact li{display:flex;gap:12px;color:rgba(224,232,246,.75)}
        .ab-footer__contact svg{
            margin-top:2px;
            width:16px;height:16px;
            flex:0 0 auto;
            color:var(--ab-gold);
        }
        .ab-footer__contact a{color: rgba(224,232,246,.75);transition:color .2s ease}
        .ab-footer__contact a:hover{color:var(--ab-gold)}
        .ab-footer__contact span{white-space:pre-line;overflow-wrap:anywhere}
        .ab-footer__phone{display:flex;flex-direction:column}

        /* bottom bar */
        .ab-footer__base{border-top:1px solid rgba(224,232,246,.1)}
        .ab-footer__base-inner{
            max-width:1280px;
            margin:0 auto;
            padding:24px;
            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:space-between;
            gap:8px;
            font-size:15px;
            color:rgba(224,232,246,.6);
            text-align:center;
        }
        .ab-footer__base-inner a{color:var(--ab-gold);transition:opacity .2s ease}
        .ab-footer__base-inner a:hover{opacity:.8}

        @media (min-width:768px){
            .ab-footer__inner{grid-template-columns:repeat(2,minmax(0,1fr))}
            .ab-footer__base-inner{flex-direction:row;text-align:left}
        }
        @media (min-width:1024px){
            .ab-footer__inner{grid-template-columns:repeat(12,minmax(0,1fr))}
            .ab-footer__brand{grid-column:span 3}
            .ab-footer__col--links{grid-column:span 2; color: rgba(224, 232, 246, .75);}
            .ab-footer__col--packages{grid-column:span 4; color: rgba(224, 232, 246, .75);}
            .ab-footer__col--contact{grid-column:span 3}
        }
    </style>
@endonce

<footer class="ab-footer">
    <div class="ab-footer__rule"></div>

    <div class="ab-footer__inner">
        <div class="ab-footer__brand">
            <a href="{{ route('home') }}" class="ab-footer__logo" aria-label="{{ $__settings->site_name ?? config('app.name') }}">
                @if ($__hasLogo)
                    <img src="{{ $__logoUrl }}" alt="{{ $__settings->site_name ?? config('app.name') }}">
                @else
                    <span class="ab-footer__wordmark"><span>Al</span> Bushra</span>
                @endif
            </a>
            @if (! $__hasLogo)
                <p class="ab-footer__kicker">Tours &amp; Travels</p>
            @endif

            <p class="ab-footer__blurb">
                Your trusted companion on the most sacred journeys of your life — Hajj and Umrah,
                handled with sincerity and care.
            </p>

            <div class="ab-footer__socials">
                @if ($__settings->facebook_url)
                    <a class="ab-footer__social" href="{{ $__settings->facebook_url }}" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                @endif
                @if ($__settings->instagram_url)
                    <a class="ab-footer__social" href="{{ $__settings->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                    </a>
                @endif
                @if ($__settings->twitter_url)
                    <a class="ab-footer__social" href="{{ $__settings->twitter_url }}" target="_blank" rel="noopener" aria-label="X">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
                    </a>
                @endif
                @if ($__settings->youtube_url)
                    <a class="ab-footer__social" href="{{ $__settings->youtube_url }}" target="_blank" rel="noopener" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/></svg>
                    </a>
                @endif
            </div>
        </div>

        <div class="ab-footer__col ab-footer__col--links">
            <h4 class="ab-footer__title">Quick Links</h4>
            <div class="ab-footer__underline"></div>
            <ul class="ab-footer__list">
                <li><a class="ab-footer__link" href="{{ route('content.show', 'about-us') }}">About Us</a></li>
                <li><a class="ab-footer__link" href="{{ route('blog.index') }}">Blog</a></li>
                <li><a class="ab-footer__link" href="{{ route('contact.index') }}">Contact Us</a></li>
                <li><a class="ab-footer__link" href="{{ route('gallery.index') }}">Gallery</a></li>
                <li><a class="ab-footer__link" href="{{ route('content.show', 'privacy-policy') }}">Privacy Policy</a></li>
            </ul>
        </div>

        <div class="ab-footer__col ab-footer__col--packages">
            <h4 class="ab-footer__title">Trending Packages</h4>
            <div class="ab-footer__underline"></div>
            <ul class="ab-footer__list">
                @forelse ($__trending as $trend)
                    <li><a class="ab-footer__link" href="{{ route('packages.show', $trend) }}">{{ $trend->title }}</a></li>
                @empty
                    <li><span class="ab-footer__link">No packages yet</span></li>
                @endforelse
                <li><a class="ab-footer__link" href="{{ route('hajj-packages.bangalore-2027') }}">Hajj packages from Bangalore 2027</a></li>
            </ul>
        </div>

        <div class="ab-footer__col ab-footer__col--contact">
            <h4 class="ab-footer__title">Contact</h4>
            <div class="ab-footer__underline"></div>
            <ul class="ab-footer__list ab-footer__contact">
                @if ($__settings->address)
                    @php
                        $__addressText = trim(preg_replace('/\s+/', ' ', $__settings->address));
                        $__mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($__addressText);
                    @endphp
                    <li>
                        <a href="{{ $__mapsUrl }}" target="_blank" rel="noopener" aria-label="Open address in Google Maps">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $__settings->address }}</span>
                        </a>
                    </li>
                @endif
                @if ($__settings->phone || $__settings->phone_secondary)
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span class="ab-footer__phone">
                            @if ($__settings->phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $__settings->phone) }}">{{ $__settings->phone }}</a>
                            @endif
                            @if ($__settings->phone_secondary)
                                <a href="tel:{{ preg_replace('/\s+/', '', $__settings->phone_secondary) }}">{{ $__settings->phone_secondary }}</a>
                            @endif
                        </span>
                    </li>
                @endif
                @if ($__settings->email)
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <a href="mailto:{{ $__settings->email }}">{{ $__settings->email }}</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="ab-footer__base">
        <div class="ab-footer__base-inner">
            <p>© 2026 Design By <a href="https://www.trivo.in/" target="_blank" rel="noopener">Trivo</a>. All rights reserved.</p>
            <p>Design by <a href="https://www.trivo.in/" target="_blank" rel="noopener">Trivo</a></p>
        </div>
    </div>
</footer>

<!-- @php
    $__settings = \App\Models\Setting::current();
    $__trending = \App\Models\Package::where('status', 'published')->where('is_trending', true)->latest()->limit(6)->get();
    $__logoUrl = $__settings->site_logo
        ? \Illuminate\Support\Facades\Storage::url($__settings->site_logo)
        : (file_exists(public_path('images/al-bushra-logo.png')) ? asset('images/al-bushra-logo.png') : null);
    $__hasLogo = !empty($__logoUrl);
@endphp
<footer class="font-poppins" style="background: #002372; color: #c7d0dc;">
  <div class="container-p py-10 sm:py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center mb-3" aria-label="{{ $__settings->site_name ?? config('app.name') }}">
                @if ($__hasLogo)
                    <img src="{{ $__logoUrl }}" alt="{{ $__settings->site_name ?? config('app.name') }}" class="h-14 sm:h-20 w-auto" style="filter: brightness(0) invert(1);">
                @else
                    <div class="text-lg font-bold text-white">{{ $__settings->site_name ?? config('app.name') }}</div>
                @endif
            </a>
            <p class="text-sm leading-relaxed mb-5" style="color: #e4e5e7; font-size: 16px;">
                Your trusted companion on the most sacred journeys of your life — Hajj and Umrah, handled with sincerity and care.
            </p>
            <div class="flex items-center gap-3">
                @if ($__settings->facebook_url)
                    <a href="{{ $__settings->facebook_url }}" target="_blank" rel="noopener" aria-label="Facebook"
                       class="w-9 h-9 rounded-full flex items-center justify-center" style="background: rgba(255,255,255,0.08);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-8h2.7l.4-3.1h-3.1V8c0-.9.25-1.5 1.55-1.5H16.7V3.7C16.4 3.65 15.4 3.55 14.2 3.55c-2.4 0-4 1.45-4 4.15V10H7.5v3.1h2.7v8h3.3z"/></svg>
                    </a>
                @endif
                @if ($__settings->instagram_url)
                    <a href="{{ $__settings->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram"
                       class="w-9 h-9 rounded-full flex items-center justify-center" style="background: rgba(255,255,255,0.08);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17.2" cy="6.8" r="1"/></svg>
                    </a>
                @endif
                @if ($__settings->twitter_url)
                    <a href="{{ $__settings->twitter_url }}" target="_blank" rel="noopener" aria-label="Twitter"
                       class="w-9 h-9 rounded-full flex items-center justify-center" style="background: rgba(255,255,255,0.08);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M4 4l16 16M20 4L4 20" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </a>
                @endif
                @if ($__settings->youtube_url)
                    <a href="{{ $__settings->youtube_url }}" target="_blank" rel="noopener" aria-label="YouTube"
                       class="w-9 h-9 rounded-full flex items-center justify-center" style="background: rgba(255,255,255,0.08);">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M21.6 7.2s-.2-1.5-.8-2.1c-.8-.8-1.7-.8-2.1-.9C15.9 4 12 4 12 4s-3.9 0-6.7.2c-.4 0-1.3.1-2.1.9C2.6 5.7 2.4 7.2 2.4 7.2S2.2 9 2.2 10.7v1.6c0 1.7.2 3.5.2 3.5s.2 1.5.8 2.1c.8.8 1.9.8 2.4.9 1.7.2 7.4.2 7.4.2s3.9 0 6.7-.2c.4 0 1.3-.1 2.1-.9.6-.6.8-2.1.8-2.1s.2-1.7.2-3.5v-1.6c0-1.7-.2-3.5-.2-3.5zM10 14.6V8.9l5.2 2.9-5.2 2.8z"/></svg>
                    </a>
                @endif
            </div>
        </div>

        <div>
            <div class="text-white font-semibold mb-4">Quick Links</div>
            <ul class="space-y-2.5 text-sm" style="color: #93a0b3; font-size: 16px;">
                <li><a href="{{ route('content.show', 'about-us') }}" class="hover:text-white">About Us</a></li>
                <li><a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a></li>
                <li><a href="{{ route('contact.index') }}" class="hover:text-white">Contact Us</a></li>
                <li><a href="{{ route('gallery.index') }}" class="hover:text-white">Gallery</a></li>
                <li><a href="{{ route('content.show', 'privacy-policy') }}" class="hover:text-white">Privacy Policy</a></li>
            </ul>
        </div>

        <div>
            <div class="text-white font-semibold mb-4">Trending Packages</div>
            <ul class="space-y-2.5 text-sm" style="color: #93a0b3; font-size: 16px;">
                @forelse ($__trending as $trend)
                    <li><a href="{{ route('packages.show', $trend) }}" class="hover:text-white">{{ $trend->title }}</a></li>
                @empty
                    <li>No packages yet</li>
                @endforelse
            </ul>
            <a href="{{ route('hajj-packages.bangalore-2027') }}" class="inline-block mt-4 text-sm hover:text-white" style="color: #93a0b3; font-size: 16px;">
                Hajj packages from Bangalore 2027
            </a>
        </div>

        <div>
            <div class="text-white font-semibold mb-4">Contact Information</div>
            <ul class="space-y-3 text-sm" style="color: #93a0b3; font-size: 16px;">
                @if ($__settings->address)
                    @php
                        $__addressText = trim(preg_replace('/\s+/', ' ', $__settings->address));
                        $__mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($__addressText);
                    @endphp
                    <li>
                        <a href="{{ $__mapsUrl }}" target="_blank" rel="noopener"
                           aria-label="Open address in Google Maps"
                           class="inline-flex items-start gap-2 hover:text-white">
                            <svg class="shrink-0 mt-0.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 21s7-6.5 7-12a7 7 0 10-14 0c0 5.5 7 12 7 12z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </svg>
                            <span class="whitespace-pre-line break-words">{{ $__settings->address }}</span>
                        </a>
                    </li>
                @endif
                @if ($__settings->phone)
                    <li><a href="tel:{{ preg_replace('/\s+/', '', $__settings->phone) }}" class="hover:text-white">{{ $__settings->phone }}</a></li>
                @endif
                @if ($__settings->phone_secondary)
                    <li><a href="tel:{{ preg_replace('/\s+/', '', $__settings->phone_secondary) }}" class="hover:text-white">{{ $__settings->phone_secondary }}</a></li>
                @endif
                @if ($__settings->email)
                    <li><a href="mailto:{{ $__settings->email }}" class="hover:text-white break-all">{{ $__settings->email }}</a></li>
                @endif
            </ul>
        </div>
    </div>

    <div style="border-top: 1px solid rgba(255,255,255,0.1);">
        <div class="container-p py-5 text-xs text-center sm:text-left" style="color: #ffffff; font-size: 16px;">
            © 2026 · Design By <a href="https://www.trivo.in/" target="_blank" rel="noopener">Trivo</a> · All Right Reserved.
        </div>
    </div>
</footer> -->
