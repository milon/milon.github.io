@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._article_meta', ['image' => 'writing'])
@endsection

@section('body')
    <div class="shell-narrow">
        <div class="page-head">
            <p class="eyebrow" lang="en">Writing</p>
            <h1 style="view-transition-name: post-{{ $page->getFilename() }}">{{ $page->title }}</h1>
            <p class="article-meta" lang="en">
                <span>{{ $page->formattedDate($page->date) }}</span>
            </p>
        </div>

        <article class="prose">
            @yield('content')

            @foreach ($page->series as $seriesName => $seriesParts)
                @php $seriesIndex = array_search($page->getFilename(), $seriesParts = iterator_to_array($seriesParts), true); @endphp
                @if ($seriesIndex !== false)
                    @php $byName = $posts->keyBy(fn ($post) => $post->getFilename()); @endphp
                    <nav class="series" aria-label="{{ $seriesName }} series">
                        <p class="series-head" lang="en">{{ $seriesName }} · Part {{ $seriesIndex + 1 }} of {{ count($seriesParts) }}</p>
                        <ol>
                            @foreach ($seriesParts as $part)
                                <li lang="{{ $page->textLanguage($byName[$part]->title) }}">
                                    @if ($part === $page->getFilename())
                                        <strong aria-current="page">{{ $byName[$part]->title }}</strong>
                                    @else
                                        <a href="{{ $byName[$part]->getUrl() }}">{{ $byName[$part]->title }}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    </nav>
                @endif
            @endforeach

            @include('_layouts._partials._category_tags')
        </article>

        <nav class="post-nav index-list" aria-label="More writing" lang="en">
            @foreach (['Newer' => $page->getPrevious(), 'Older' => $page->getNext()] as $direction => $adjacent)
                @if ($adjacent)
                    <a class="index-item is-compact" href="{{ $adjacent->getUrl() }}">
                        <span>
                            <span class="index-meta">{{ $direction }}</span>
                            <span class="index-title" lang="{{ $page->textLanguage($adjacent->title) }}">{{ $adjacent->title }}</span>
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

    <script>
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.querySelectorAll('.prose video[autoplay]').forEach(function(video) {
                video.autoplay = false;
                video.pause();
            });
        }

        if (navigator.clipboard) {
            document.querySelectorAll('.prose pre:not(.mermaid-fallback) > code:not(.language-mermaid)').forEach(function(code) {
                var pre = code.parentNode;
                var wrap = document.createElement('div');
                var button = document.createElement('button');
                wrap.className = 'code-block';
                button.type = 'button';
                button.className = 'code-copy';
                button.lang = 'en';
                button.textContent = 'Copy';
                button.setAttribute('aria-live', 'polite');
                pre.replaceWith(wrap);
                wrap.append(pre, button);

                button.addEventListener('click', function() {
                    navigator.clipboard.writeText(code.textContent).then(function() {
                        button.textContent = 'Copied';
                    }, function() {
                        button.textContent = 'Failed';
                    }).then(function() {
                        setTimeout(function() { button.textContent = 'Copy'; }, 1500);
                    });
                });
            });
        }
    </script>
@endsection
