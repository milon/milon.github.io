---
title: Books
---

@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._index_meta', [
        'image' => 'books',
        'description' => "Laravel After Deploy and Laravel PHP Web Framework, two books on Laravel by Nuruzzaman Milon.",
    ])
@endsection

@section('body')
    <div class="shell">
        <div class="page-head">
            <p class="eyebrow">Published</p>
            <h1>Books</h1>
            <p class="sub">Two books on Laravel, written a decade apart, for two very different readers.</p>
        </div>

        <section class="section">
            <h2 class="section-label">01 — English</h2>
            <div class="section-body is-wide">
                <div class="book-row">
                    <img class="book-cover" src="/assets/images/book/laravel-after-deploy/cover-400.webp" width="400" height="518" loading="lazy" decoding="async" alt="Laravel After Deploy Cover">
                    <div>
                        <h2 class="book-title"><a href="https://laravel-after-deploy.milon.im/">Laravel After Deploy</a></h2>
                        <p class="book-sub">
                            <span>Architecture, Performance &amp; Operations at Scale</span>
                            <span class="sep">/</span>
                            <span>2026 · August</span>
                        </p>
                        <p class="book-desc">For mid-to-senior Laravel engineers, and for backend engineers who can read PHP and want a production playbook shown in one concrete stack — not a polyglot cookbook. The examples are Laravel; the problems are not.</p>
                        <p class="book-sub">ISBN 979-8193747345</p>
                        <a class="link-arrow" href="https://laravel-after-deploy.milon.im/">Learn more &amp; get your copy →</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">02 — Bengali</h2>
            <div class="section-body is-wide">
                <div class="book-row">
                    <img class="book-cover" src="/assets/images/book/laravel-php-web-framework/cover_2nd_edition-400.webp" width="400" height="522" loading="lazy" decoding="async" alt="Laravel PHP Web Framework Cover">
                    <div>
                        <h2 class="book-title"><a href="/book/laravel">Laravel PHP Web Framework</a></h2>
                        <p class="book-sub">
                            <span>Dimik Prokashoni · Two editions</span>
                            <span class="sep">/</span>
                            <span>2015 · May</span>
                        </p>
                        <p class="book-desc"><span lang="bn">লারাভেল পিএইচপি ওয়েব ফ্রেমওয়ার্ক</span> — a Bengali language book on the Laravel PHP framework, covering the fundamentals for PHP developers looking to adopt modern framework practices.</p>
                        <p class="book-sub">ISBN 978-9843391902</p>
                        <a class="link-arrow" href="/book/laravel">More details →</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
