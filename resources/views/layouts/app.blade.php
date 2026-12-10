<!DOCTYPE html>
<html lang="en" data-theme="dark">
@php
    $user = $user ?? App\Models\Setting::first();
    $siteName = $user?->name ?? 'Abdulaziz Shewabu Redi';
    $siteTitle = $user?->title ?? 'Full-Stack Software Engineer';
    $siteHandle = $user?->username ?? 'abshwabu';
    $siteEmail = $user?->email ?? '';
    $telegramUrl = $user?->instagram_url ?: ($user?->insta_url ?? '');
@endphp

<head>
    <title>@yield('title') — {{ $siteName }}</title>

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        (function () {
            var stored = localStorage.getItem('theme');
            var theme = stored || 'dark';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>

    <meta property="og:title" content="{{ $siteName }} — {{ $siteTitle }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://abshewabu.dev" />
    <meta property="og:description" content="{{ $user?->bio ?: ($siteName . ' — ' . $siteTitle) }}" />
    <meta property="og:locale" content="en_US" />
    @if ($user?->hero_gif)
        <meta property="og:image" content="https://abshewabu.dev/storage/{{ $user->hero_gif }}" />
    @endif

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $siteName }} — {{ $siteTitle }}">
    <meta name="twitter:description" content="{{ $user?->bio ?: ($siteName . ' — ' . $siteTitle) }}">
    <meta name="twitter:site" content="{{ '@' . $siteHandle }}">

    <meta name="description" content="{{ $user?->bio ?: ($siteName . ' — ' . $siteTitle) }}">
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="https://abshewabu.dev" />

    <link rel="preload" href="{{ asset('fonts/space-grotesk-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/inter-latin.woff2') }}" as="font" type="font/woff2" crossorigin>

    <style>
        @include('partials.critical-css')
    </style>

    <link rel="stylesheet" href="{{ hashed_asset('css/portfolio.css') }}">
</head>

<body>
    <div class="ambient-bg" aria-hidden="true"></div>
    <div class="cursor-aura" id="cursor-aura" aria-hidden="true"></div>
    <div class="cursor-ring" id="cursor-ring" aria-hidden="true"></div>

    <header class="site-header">
        <div class="nav-shell">
            <a href="{{ route('index') }}" class="brand-mark">
                <span class="brand-dot" aria-hidden="true"></span>
                <span>{{ '@' . $siteHandle }}</span>
            </a>

            <nav class="nav-links" aria-label="Primary navigation">
                <a href="{{ route('index') }}" @class(['nav-link', 'is-current' => request()->routeIs('index')])>Home</a>
                <a href="{{ route('projects') }}" @class(['nav-link', 'is-current' => request()->routeIs('projects')])>Projects</a>
                <a href="{{ route('about') }}" @class(['nav-link', 'is-current' => request()->routeIs('about')])>About</a>
                <a href="{{ route('certificates') }}" @class(['nav-link', 'is-current' => request()->routeIs('certificates', 'photos')])>Certificates</a>
            </nav>

            <div class="nav-actions">
                <button type="button" class="cmd-trigger" id="cmd-open" aria-label="Open command palette">
                    <x-app-icon name="search" width="15px" height="15px" />
                    <span class="cmd-trigger-label">Search</span>
                    <kbd class="cmd-kbd">⌘K</kbd>
                </button>

                <button type="button" class="icon-btn" id="theme-toggle" aria-label="Toggle color theme" aria-pressed="true">
                    <svg class="theme-icon theme-icon-sun" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
                    </svg>
                    <svg class="theme-icon theme-icon-moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                    </svg>
                </button>

                <button type="button" class="icon-btn nav-mobile-toggle toggle" aria-label="Toggle navigation menu" aria-expanded="false">
                    <x-app-icon name="bars" width="18px" height="18px" />
                </button>
            </div>
        </div>

        <nav class="mobile-nav-drawer nav-menu" aria-label="Mobile navigation">
            <a href="{{ route('index') }}" @class(['nav-link', 'is-current' => request()->routeIs('index')])>Home</a>
            <a href="{{ route('projects') }}" @class(['nav-link', 'is-current' => request()->routeIs('projects')])>Projects</a>
            <a href="{{ route('about') }}" @class(['nav-link', 'is-current' => request()->routeIs('about')])>About</a>
            <a href="{{ route('certificates') }}" @class(['nav-link', 'is-current' => request()->routeIs('certificates', 'photos')])>Certificates</a>
        </nav>
    </header>

    @yield('content')

    <footer class="site-footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    <a href="{{ route('index') }}" class="brand-mark">
                        <span class="brand-dot" aria-hidden="true"></span>
                        <span>{{ $siteName }}</span>
                    </a>
                    <p class="footer-copy">
                        © {{ now()->format('Y') }} {{ $siteName }} · Engineered in {{ $user?->location ?? 'Addis Ababa' }}
                    </p>
                </div>

                <div class="footer-nav">
                    <a href="{{ route('index') }}">Home</a>
                    <a href="{{ route('projects') }}">Projects</a>
                    <a href="{{ route('about') }}">About</a>
                    <a href="{{ route('certificates') }}">Certificates</a>
                    @if ($user?->github_url)
                        <a href="{{ $user->github_url }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                    @endif
                    @if ($user?->linkedin_url)
                        <a href="{{ $user->linkedin_url }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                    @endif
                </div>
            </div>
        </div>
    </footer>

    {{-- Command Palette (Cmd+K / Ctrl+K) --}}
    <div class="cmd-overlay" id="cmd-palette" hidden>
        <div class="cmd-dialog" role="dialog" aria-modal="true" aria-label="Command palette">
            <div class="cmd-search-wrap">
                <x-app-icon name="search" width="18px" height="18px" />
                <input type="text" class="cmd-input" id="cmd-input" placeholder="Jump to page, copy email, or switch theme..." autocomplete="off">
                <kbd class="cmd-kbd">ESC</kbd>
            </div>
            <div class="cmd-list" id="cmd-list">
                <div class="cmd-group-label">Navigation</div>
                <button type="button" class="cmd-item" data-cmd-type="url" data-cmd-value="{{ route('index') }}" data-cmd-keywords="home start overview">
                    <span class="cmd-item-left">Home</span>
                    <span class="cmd-item-hint">/</span>
                </button>
                <button type="button" class="cmd-item" data-cmd-type="url" data-cmd-value="{{ route('projects') }}" data-cmd-keywords="projects work portfolio case studies">
                    <span class="cmd-item-left">Projects</span>
                    <span class="cmd-item-hint">/projects</span>
                </button>
                <button type="button" class="cmd-item" data-cmd-type="url" data-cmd-value="{{ route('about') }}" data-cmd-keywords="about bio experience education tech stack">
                    <span class="cmd-item-left">About &amp; Experience</span>
                    <span class="cmd-item-hint">/about</span>
                </button>
                <button type="button" class="cmd-item" data-cmd-type="url" data-cmd-value="{{ route('certificates') }}" data-cmd-keywords="certificates credentials udacity photos">
                    <span class="cmd-item-left">Certificates</span>
                    <span class="cmd-item-hint">/certificates</span>
                </button>

                <div class="cmd-group-label">Actions</div>
                <button type="button" class="cmd-item" data-cmd-type="url" data-cmd-value="{{ route('index') }}#contact" data-cmd-keywords="book call calendar consulting schedule meeting">
                    <span class="cmd-item-left">Book Free Consulting Call</span>
                    <span class="cmd-item-hint">Calendar</span>
                </button>
                @if ($siteEmail)
                    <button type="button" class="cmd-item" data-cmd-type="copy-email" data-cmd-value="{{ $siteEmail }}" data-cmd-keywords="email contact copy mail">
                        <span class="cmd-item-left">Copy Email ({{ $siteEmail }})</span>
                        <span class="cmd-item-hint">Copy</span>
                    </button>
                @endif
                <button type="button" class="cmd-item" data-cmd-type="toggle-theme" data-cmd-keywords="theme dark light mode appearance">
                    <span class="cmd-item-left">Toggle Dark / Light Theme</span>
                    <span class="cmd-item-hint">Theme</span>
                </button>
                @if ($user?->github_url)
                    <button type="button" class="cmd-item" data-cmd-type="external" data-cmd-value="{{ $user->github_url }}" data-cmd-keywords="github code repositories open source">
                        <span class="cmd-item-left">Open GitHub Profile</span>
                        <span class="cmd-item-hint">↗</span>
                    </button>
                @endif
                @if ($user?->linkedin_url)
                    <button type="button" class="cmd-item" data-cmd-type="external" data-cmd-value="{{ $user->linkedin_url }}" data-cmd-keywords="linkedin social network">
                        <span class="cmd-item-left">Open LinkedIn Profile</span>
                        <span class="cmd-item-hint">↗</span>
                    </button>
                @endif
                @if ($telegramUrl)
                    <button type="button" class="cmd-item" data-cmd-type="external" data-cmd-value="{{ $telegramUrl }}" data-cmd-keywords="telegram message chat">
                        <span class="cmd-item-left">Open Telegram</span>
                        <span class="cmd-item-hint">↗</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <script src="{{ hashed_asset('js/main.js') }}" defer></script>
</body>

</html>
