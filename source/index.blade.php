---
title: Nuruzzaman Milon
---

@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._index_meta', [
        'description' => $page->siteDescription,
    ])
@endsection

@section('body')
    <div class="shell">
        <section class="hero">
            <h1>Building software that scales <em>to millions of users.</em></h1>
            <p class="lede">Programmer, author, and speaker. I lead the engineering behind production systems that serve millions, and I write about what it actually takes to keep them running.</p>
            <p class="hero-meta">
                <span><b>Now</b> — Engineering Tech Lead</span>
                <span><b>Author</b> — Laravel After Deploy</span>
                <span><b>Speaker</b> — Laravel, architecture, scale</span>
            </p>
            <p class="hero-actions">
                <a href="/assets/pdf/Nuruzzaman_Milon_cv.pdf" download>Download CV</a>
                <a href="mailto:contact@milon.im">Email</a>
            </p>
        </section>

        <section class="section">
            <h2 class="section-label">01 — Recently</h2>
            <div class="section-body">
                <p>In December I gave the <a href="/talk/the-second-half-of-software-engineering-surviving-production-at-scale">ICEFronT 2026 keynote</a> at MBSTU: shipping is the easy part; surviving production at scale is the work after deploy. At Punt I took the backend API suite to 16k concurrent users and cut redemption fraud by 38%. I also wrote <a href="https://laravel-after-deploy.milon.im/">Laravel After Deploy</a>, a production playbook for Laravel at scale.</p>
                <p class="list-utility"><a href="/cv">Full CV →</a></p>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">02 — About</h2>
            <div class="section-body">
                <p>I grew up in Dhaka, Bangladesh, and now live in a suburb of Vancouver, British Columbia, where I work as an Engineering Tech Lead. Most of my days are spent on systems that have to stay up for millions of people: architecture, performance, and the unglamorous work that happens after deploy.</p>
                <p>I write and speak about that work: what it actually takes to keep Laravel systems running once they leave a laptop.</p>
                <p class="section-note">Outside of work I cook and publish the recipes <a href="https://recipes.milon.im">here</a>, and I have developed a late interest in cars. I am the parent of a son and two daughters. I wear my Bangladeshi identity with pride.</p>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">03 — Writing</h2>
            <div class="section-body is-wide">
                <div class="index-list">
                    @foreach ($posts->take(5) as $post)
                        <a class="index-item is-compact" href="{{ $post->getUrl() }}">
                            <span class="index-title" lang="{{ $page->textLanguage($post->title) }}">{{ $post->title }}</span>
                            <span class="index-date">{{ $post->formattedDate($post->date) }}</span>
                        </a>
                    @endforeach
                </div>
                <p class="list-utility"><a href="/posts">All writing →</a></p>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">04 — Books</h2>
            <div class="section-body is-wide">
                <p class="shelf-intro">Two books on Laravel, written a decade apart, for two very different readers.</p>
                <div class="shelf">
                    <a class="shelf-item" href="https://laravel-after-deploy.milon.im/">
                        <img class="shelf-cover" src="/assets/images/book/laravel-after-deploy/cover-400.webp" width="400" height="518" loading="lazy" decoding="async" alt="Laravel After Deploy cover">
                        <span class="shelf-text">
                            <h3 class="shelf-title">Laravel After Deploy</h3>
                            <span class="shelf-meta">2026 · English</span>
                            <span class="shelf-desc">A production playbook for mid-to-senior engineers: architecture, performance, and operations at scale.</span>
                        </span>
                    </a>
                    <a class="shelf-item" href="/book/laravel">
                        <img class="shelf-cover" src="/assets/images/book/laravel-php-web-framework/cover_2nd_edition-400.webp" width="400" height="522" loading="lazy" decoding="async" alt="Laravel PHP Web Framework cover">
                        <span class="shelf-text">
                            <h3 class="shelf-title">Laravel PHP Web Framework</h3>
                            <span class="shelf-meta">2015 · Bengali</span>
                            <span class="shelf-desc">A Bengali-language introduction to Laravel for PHP developers, published by Dimik Prokashoni in two editions.</span>
                        </span>
                    </a>
                </div>
                <p class="list-utility"><a href="/books">All books →</a></p>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">05 — Talks</h2>
            <div class="section-body is-wide">
                <div class="index-list">
                    @foreach ($talks->take(3) as $talk)
                        <a class="index-item is-compact" href="{{ $talk->getUrl() }}">
                            <span>
                                <span class="index-title" lang="{{ $page->textLanguage($talk->title) }}">{{ $talk->title }}</span>
                                @php
                                    $talkPlace = trim(implode(' · ', array_filter([(string) $talk->event, (string) $talk->venue])));
                                @endphp
                                @if ($talkPlace !== '')
                                    <span class="index-meta">{{ $talkPlace }}</span>
                                @endif
                            </span>
                            <span class="index-date">{{ $talk->formattedDate($talk->date) }}</span>
                        </a>
                    @endforeach
                </div>
                <p class="list-utility"><a href="/talks">All talks →</a></p>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">06 — Open source</h2>
            <div class="section-body">
                <p><a href="https://github.com/milon/barcode">milon/barcode</a> — barcode generation for Laravel and plain PHP, with {{ $page->barcodeStats['downloadsTotalLabel'] ?? '18M+' }} Packagist downloads. Plus circuit breakers, static URL shorteners, and other tools on <a href="/open-source">the open-source page</a>.</p>
                <p class="list-utility"><a href="/open-source">Open source →</a></p>
            </div>
        </section>
    </div>
@endsection
