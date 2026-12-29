@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._article_meta', ['image' => 'writing'])
@endsection

@section('body')
    <div class="shell-narrow">
        <div class="page-head">
            <p class="eyebrow">Writing</p>
            <h1 style="view-transition-name: post-{{ $page->getFilename() }}">{{ $page->title }}</h1>
            <p class="article-meta">
                <span>{{ $page->formattedDate($page->date) }}</span>
            </p>
        </div>

        <article class="prose">
            @yield('content')

            @include('_layouts._partials._category_tags')
        </article>

        <nav class="post-nav index-list" aria-label="More writing">
            @foreach (['Newer' => $page->getPrevious(), 'Older' => $page->getNext()] as $direction => $adjacent)
                @if ($adjacent)
                    <a class="index-item is-compact" href="{{ $adjacent->getUrl() }}">
                        <span>
                            <span class="index-meta">{{ $direction }}</span>
                            <span class="index-title">{{ $adjacent->title }}</span>
                        </span>
                        <span class="index-date">{{ $adjacent->formattedDate($adjacent->date) }}</span>
                    </a>
                @endif
            @endforeach
        </nav>

        @include('_layouts._partials._newsletter')

        @include('_layouts._partials._back_to_home_link', [
            'href' => '/posts',
            'label' => 'Back to Writing',
        ])
    </div>

    @if($page->mermaid)
        @include('_layouts._partials._mermaid')
    @endif
@endsection
