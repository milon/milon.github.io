@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._article_meta', ['image' => 'talks'])
@endsection

@section('body')
    <div class="shell-narrow">
        <div class="page-head">
            <p class="eyebrow">Talk</p>
            <h1 style="view-transition-name: talk-{{ $page->getFilename() }}">{{ $page->title }}</h1>
            <p class="article-meta">
                <span>{{ $page->formattedDate($page->date) }}</span>
                @php
                    $talkPlace = trim(implode(' · ', array_filter([(string) $page->event, (string) $page->venue])));
                @endphp
                @if ($talkPlace !== '')
                    <span>{{ $talkPlace }}</span>
                @endif
            </p>
        </div>

        <article class="prose">
            @yield('content')
        </article>

        @include('_layouts._partials._back_to_home_link', [
            'href' => '/talks',
            'label' => 'Back to Talks',
        ])
    </div>

    <script>
        document.querySelectorAll('.slides-embed').forEach(function(link) {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                var frame = document.createElement('iframe');
                frame.src = link.href;
                frame.title = 'Slides: ' + document.querySelector('h1').textContent;
                frame.allowFullscreen = true;
                link.replaceWith(frame);
                frame.focus();
            });
        });
    </script>

    @if($page->mermaid)
        @include('_layouts._partials._mermaid')
    @endif
@endsection
