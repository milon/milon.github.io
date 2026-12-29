---
title: Talks
pagination:
  collection: talks
  perPage: 7
---

@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._index_meta', [
        'image' => 'talks',
        'description' => "Slides and notes from Nuruzzaman Milon's talks on Laravel, PHP, and building for production.",
    ])
@endsection

@section('body')
    <div class="shell">
        <div class="page-head">
            <p class="eyebrow">Speaking</p>
            <h1>Talks given at conferences and meetups</h1>
            <p class="sub">Slides and notes from sessions on Laravel, PHP, and building for production.</p>
        </div>

        <section class="section">
            <h2 class="section-label">Index</h2>
            <div class="section-body is-wide">
                <div class="index-list">
                    @foreach ($pagination->items as $talk)
                        <a class="index-item" href="{{ $talk->getUrl() }}">
                            <span class="index-num">{{ str_pad(((int) $pagination->currentPage - 1) * 7 + $loop->iteration, 3, '0', STR_PAD_LEFT) }}</span>
                            <span>
                                <span class="index-title" lang="{{ $page->textLanguage($talk->title) }}" style="view-transition-name: talk-{{ $talk->getFilename() }}">{{ $talk->title }}</span>
                                <span class="index-gist" lang="{{ $page->textLanguage($talk->gist) }}">{{ $talk->gist }}</span>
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

                @include('_layouts._partials._pagination')
            </div>
        </section>
    </div>
@endsection
