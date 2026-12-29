<!DOCTYPE html>
<html lang="{{ $page->pageLanguage() }}">
    <head>
        <meta charset="utf-8">
        <meta name="author" content="Nuruzzaman Milon">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="light dark">
        <title>@yield('title', $page->documentTitle())</title>
        @if ($page->production && $page->isIndexable())
            <link rel="canonical" href="{{ $page->getUrl() }}">
        @endif
        @if (! $page->isIndexable())
            <meta name="robots" content="noindex">
        @endif
        <link rel="icon" href="/assets/images/logo-mark.svg" type="image/svg+xml">
        <link rel="icon" href="/assets/images/favicon.png" sizes="32x32" type="image/png">
        <link rel="icon" href="/assets/images/favicon-dark.png" sizes="32x32" type="image/png" media="(prefers-color-scheme: dark)">
        <link rel="apple-touch-icon" href="/assets/images/apple-touch-icon.png">
        <link rel="shortcut icon" href="/assets/images/favicon.png">
        <link rel="describedby" href="/llms.txt" type="text/markdown" title="Site index for LLMs">
        <link rel="api-catalog" href="/.well-known/api-catalog" type="application/linkset+json">
        <link rel="alternate" type="application/atom+xml" title="milon.im Atom feed" href="/feed.xml">
        @php
            $path = rtrim((string) $page->getPath(), '/') ?: '/';
            $markdownAlternate = null;

            if ($path === '/') {
                $markdownAlternate = '/index.md';
            } elseif (
                preg_match('#^/(post|talk)/[^/]+$#', $path)
                || preg_match('#^/posts/category/[^/]+$#', $path)
                || in_array($path, ['/posts', '/talks', '/books', '/open-source', '/cv', '/contact', '/book/laravel'], true)
            ) {
                $markdownAlternate = $path . '.md';
            }
        @endphp
        @if ($markdownAlternate)
            <link rel="alternate" type="text/markdown" title="Markdown version" href="{{ $markdownAlternate }}">
        @endif
        <link rel="alternate" type="text/markdown" title="Full site dump for LLMs" href="/llms-full.txt">
        <link rel="preload" href="/assets/fonts/Unbounded-Latin.woff2" as="font" type="font/woff2" crossorigin>
        @if ($page->getPath() === '/')
            <link rel="preload" href="/assets/fonts/Syne-Latin.woff2" as="font" type="font/woff2" crossorigin>
            <link rel="preload" href="/assets/fonts/WorkSans-Latin.woff2" as="font" type="font/woff2" crossorigin>
        @endif
        <script>
            (function() {
                var STORAGE_KEY = 'milon.im-theme';
                var preference;
                try { preference = localStorage.getItem(STORAGE_KEY); } catch (e) {}
                if (preference !== 'dark' && preference !== 'light' && preference !== 'system') {
                    preference = 'system';
                }
                var resolved = preference === 'system'
                    ? (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                    : preference;
                document.documentElement.setAttribute('data-theme-preference', preference);
                document.documentElement.setAttribute('data-theme', resolved);
            })();
        </script>
        @viteRefresh()
        <link rel="stylesheet" href="{{ vite('source/_assets/sass/main.scss') }}">
        <link rel="stylesheet" href="{{ vite('source/_assets/css/site.css') }}">

        @yield('meta')
        @if ($page->isIndexable())
            <script type="application/ld+json">{!! $page->jsonLd() !!}</script>
        @endif
    </head>
    <body>
        <a class="skip-link" href="#body" lang="en">Skip to content</a>
        <header class="topbar" id="topbar" lang="en">
            <a class="wordmark" href="{{ $page->baseUrl }}" aria-label="Nuruzzaman Milon — home">
                <span class="wm-logo"><span class="wm-n">n</span><span class="wm-sep" aria-hidden="true"><span class="wm-colon">:</span><span class="wm-slashes">//</span></span><span class="wm-m">m</span></span>
                <span class="wm-title">Nuruzzaman Milon</span>
            </a>
            <nav class="topbar-nav" id="topbar-nav">
                <a data-num="01" @if ($page->getPath() === '/') class="selected" aria-current="page" @endif href="/">Root</a>
                <a data-num="02" @if (strpos($page->getPath(), '/posts') === 0 || strpos($page->getPath(), '/post/') === 0) class="selected" aria-current="page" @endif href="/posts">Writing</a>
                <a data-num="03" @if ($page->getPath() === '/books' || strpos($page->getPath(), '/book/') === 0) class="selected" aria-current="page" @endif href="/books">Books</a>
                <a data-num="04" @if ($page->getPath() === '/talks' || strpos($page->getPath(), '/talk/') === 0) class="selected" aria-current="page" @endif href="/talks">Talks</a>
                <a data-num="05" @if ($page->getPath() === '/open-source') class="selected" aria-current="page" @endif href="/open-source">Open Source</a>
                <a data-num="06" @if ($page->getPath() === '/cv') class="selected" aria-current="page" @endif href="/cv">CV</a>
                <a data-num="07" @if ($page->getPath() === '/contact') class="selected" aria-current="page" @endif href="/contact">Contact</a>
            </nav>
            <div class="topbar-tools">
                <button type="button" class="search-trigger" id="search-trigger" title="Search" aria-label="Search">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="M20 20l-3.6-3.6"/>
                    </svg>
                </button>
                <button type="button" class="theme-toggle" id="theme-toggle" title="Theme: system" aria-label="Theme: system. Click to change.">
                    <svg class="icon-sun" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M6.3 17.7l-1.4 1.4M19.1 4.9l-1.4 1.4"/>
                    </svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
                    </svg>
                    <svg class="icon-system" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25"/>
                    </svg>
                </button>
                <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="topbar-nav" title="Menu" aria-label="Open menu">
                    <svg class="icon-menu" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg class="icon-close" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
        </header>

        <main id="body">
            @yield('body')
        </main>

        <footer id="footer" lang="en">
            <div class="footer-inner">
                <span>© {{ date('Y') }} Nuruzzaman Milon · <a rel="license" href="https://creativecommons.org/licenses/by/2.0/">CC BY 2.0</a></span>
                <span class="footer-links">
                    <a href="/github">GitHub</a>
                    <a href="/linkedin">LinkedIn</a>
                    <a href="/feed.xml">RSS</a>
                    <a href="/contact#newsletter">Newsletter</a>
                </span>
            </div>
        </footer>

        @include('_layouts._partials._search')

        <script>
            (function() {
                var STORAGE_KEY = 'milon.im-theme';
                var ORDER = ['system', 'light', 'dark'];
                var LABELS = {
                    system: 'Theme: system',
                    light: 'Theme: light',
                    dark: 'Theme: dark'
                };
                var html = document.documentElement;
                var btn = document.getElementById('theme-toggle');
                var media = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;

                function resolve(preference) {
                    if (preference === 'system') {
                        return media && media.matches ? 'dark' : 'light';
                    }
                    return preference;
                }

                function apply(preference) {
                    html.setAttribute('data-theme-preference', preference);
                    html.setAttribute('data-theme', resolve(preference));
                    try { localStorage.setItem(STORAGE_KEY, preference); } catch (e) {}
                    if (btn) {
                        var label = LABELS[preference] || LABELS.system;
                        btn.title = label;
                        btn.setAttribute('aria-label', label + '. Click to change.');
                    }
                }

                function currentPreference() {
                    var preference = html.getAttribute('data-theme-preference');
                    return ORDER.indexOf(preference) >= 0 ? preference : 'system';
                }

                if (btn) {
                    apply(currentPreference());
                    btn.addEventListener('click', function() {
                        var next = ORDER[(ORDER.indexOf(currentPreference()) + 1) % ORDER.length];
                        apply(next);
                    });
                }

                if (media) {
                    var onChange = function() {
                        if (currentPreference() === 'system') apply('system');
                    };
                    if (media.addEventListener) media.addEventListener('change', onChange);
                    else if (media.addListener) media.addListener(onChange);
                }
            })();
        </script>
        <script>
            (function() {
                var topbar = document.getElementById('topbar');
                var toggle = document.getElementById('nav-toggle');
                var nav = document.getElementById('topbar-nav');
                if (!topbar || !toggle || !nav) return;

                function setOpen(open) {
                    topbar.classList.toggle('is-open', open);
                    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
                    toggle.title = open ? 'Close menu' : 'Menu';
                }

                toggle.addEventListener('click', function() {
                    setOpen(!topbar.classList.contains('is-open'));
                });

                nav.addEventListener('click', function(event) {
                    if (event.target.closest('a')) setOpen(false);
                });

                document.addEventListener('click', function(event) {
                    if (!topbar.classList.contains('is-open')) return;
                    if (!topbar.contains(event.target)) setOpen(false);
                });

                document.addEventListener('keydown', function(event) {
                    if (event.key === 'Escape') setOpen(false);
                });

                if (window.matchMedia) {
                    var desktop = window.matchMedia('(min-width: 768px)');
                    var onBreakpoint = function(event) {
                        if (event.matches) setOpen(false);
                    };
                    if (desktop.addEventListener) desktop.addEventListener('change', onBreakpoint);
                    else if (desktop.addListener) desktop.addListener(onBreakpoint);
                }
            })();
        </script>
        <script type="module">
            const src = "{{ vite('source/_assets/js/search.js') }}";
            let loading;

            function loadSearch() {
                if (!loading) loading = import(src);
                return loading;
            }

            const trigger = document.getElementById('search-trigger');

            if (trigger) {
                trigger.addEventListener('pointerenter', loadSearch, { once: true });
                trigger.addEventListener('pointerdown', loadSearch, { once: true });
                trigger.addEventListener('click', function (event) {
                    if (window.__searchReady) return;
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    window.__openSearch = true;
                    loadSearch();
                }, true);
            }

            document.addEventListener('keydown', function (event) {
                if (event.key !== '/' || event.metaKey || event.ctrlKey || event.altKey) return;
                const target = event.target;
                if (target instanceof Element && target.closest('input, textarea, select, [contenteditable]')) return;
                if (!window.__searchReady) {
                    event.preventDefault();
                    window.__openSearch = true;
                }
                loadSearch();
            });
        </script>
    </body>
</html>
