---
title: Writing
pagination:
  collection: posts
  perPage: 10
---

@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._index_meta', [
        'image' => 'writing',
        'description' => "Notes on code, systems, and everything around them by Nuruzzaman Milon.",
    ])
@endsection

@section('body')
    <div class="shell">
        <div class="page-head">
            <p class="eyebrow">Writing</p>
            <h1>Notes on code, systems, and everything around them</h1>
            <p class="sub">{{ $pagination->totalItems ?? count($posts) }} posts, oldest at the bottom. Also available as an <a href="/feed.xml">RSS feed</a>.</p>
        </div>

        <section class="section">
            <h2 class="section-label">Index</h2>
            <div class="section-body is-wide">
                @php
                    $categoryCounts = $posts->flatMap(fn ($post) => $post->getCategories())->countBy()->sortDesc();
                @endphp
                <nav class="category-tags category-index" aria-label="Categories">
                    @foreach ($categoryCounts as $category => $count)
                        <a href="{{ $page->categoryPath($category) }}">#{{ $category }} <span>{{ $count }}</span></a>
                    @endforeach
                </nav>

                <div class="index-list">
                    @foreach ($pagination->items as $post)
                        <a class="index-item" href="{{ $post->getUrl() }}">
                            <span class="index-num">{{ str_pad(((int) $pagination->currentPage - 1) * 10 + $loop->iteration, 3, '0', STR_PAD_LEFT) }}</span>
                            <span>
                                <span class="index-title" lang="{{ $page->textLanguage($post->title) }}" style="view-transition-name: post-{{ $post->getFilename() }}">{{ $post->title }}</span>
                                <span class="index-gist" lang="{{ $page->textLanguage($post->gist) }}">{{ $post->gist }}</span>
                            </span>
                            <span class="index-date">{{ $post->formattedDate($post->date) }}</span>
                        </a>
                    @endforeach
                </div>

                @include('_layouts._partials._pagination')
            </div>
        </section>
    </div>
@endsection
