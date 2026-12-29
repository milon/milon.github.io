@php
    $headline = $page->documentTitle();
    $description = $page->metaDescription();

    // A post can point at its own card with `ogImage:` in front matter, or use the
    // card named after its slug; otherwise it falls back to the card for its section.
    if ($ownImage = App\Listeners\JsonLd::ogImage($page)) {
        $shareImage = str_starts_with($ownImage, 'http')
            ? $ownImage
            : $page->baseUrl . ltrim($ownImage, '/');
    } else {
        $shareImage = $page->baseUrl . 'assets/images/og/' . ($image ?? 'writing') . '.png';
    }
@endphp
@if ($page->production)
    {{-- open graph for facebook, google+, pinterest etc. --}}
    <meta property="og:url" content="{{ $page->getUrl() }}" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{ $headline }}" />
    <meta property="og:description" content="{{ $description }}" />
    <meta property="og:image" content="{{ $shareImage }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="{{ $page->title }}" />
    <meta property="og:site_name" content="{{ $page->siteTitle }}" />
    <meta property="article:published_time" content="{{ date(DATE_ATOM, strtotime($page->date)) }}" />
    <meta property="article:author" content="{{ $page->siteAuthor }}" />
    <meta property="fb:app_id" content="264496574269710" />

    {{-- twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@to_milon" />
    <meta name="twitter:creator" content="@to_milon" />
    <meta name="twitter:title" content="{{ $headline }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $shareImage }}" />
    <meta name="twitter:image:alt" content="{{ $page->title }}" />

    {{-- search engine --}}
    <meta name="description" content="{{ $description }}">

    {{-- google --}}
    <meta itemprop="name" content="{{ $headline }}">
    <meta itemprop="description" content="{{ $description }}">
    <meta itemprop="image" content="{{ $shareImage }}" />
@endif
