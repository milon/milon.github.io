<?php

return [
    'baseUrl' => '/',   // make sure to add a trailing `/` here
    'siteTitle' => 'milon.im',
    'siteAuthor' => 'Nuruzzaman Milon',
    'siteDescription' => 'Programmer, author, and speaker. I lead the engineering behind production systems that serve millions.',
    'production' => false,
    'documentTitle' => function ($page, $title = null) {
        $site = (string) $page->siteTitle;
        $topic = trim((string) ($title ?? $page->title ?? ''));

        if ($topic === '' || strcasecmp($topic, $site) === 0) {
            return $site;
        }

        if (preg_match('#^/(posts|talks)/(\d+)/?$#', (string) $page->getPath(), $match)) {
            $topic .= ' — Page ' . $match[2];
        }

        return $topic . ' | ' . $site;
    },
    'metaDescription' => function ($page, $fallback = null) {
        $gist = $page->gist ?? null;

        if (is_string($gist) && trim($gist) !== '') {
            return trim($gist);
        }

        if (is_string($fallback) && trim($fallback) !== '') {
            return trim($fallback);
        }

        $title = trim((string) ($page->title ?? ''));

        if ($title !== '') {
            return $title;
        }

        return (string) ($page->siteDescription ?? '');
    },
    'isIndexable' => function ($page) {
        $path = '/' . ltrim((string) $page->getPath(), '/');

        return ! in_array($path, ['/404', '/404.html', '/laravel'], true)
            && $page->getFilename() !== '404';
    },
    'pageLanguage' => function ($page) {
        return App\Listeners\JsonLd::language($page);
    },
    'textLanguage' => function ($page, $text) {
        return preg_match('/\p{Bengali}/u', (string) $text) ? 'bn' : 'en';
    },
    'jsonLd' => function ($page) {
        return App\Listeners\JsonLd::encode($page);
    },
    'paginationLinkNumber' => 5,
    'urlRedirects' => require_once(__DIR__ . '/redirects.php'),
    'openSource' => require __DIR__ . '/data/open-source.php',
    'contact' => require __DIR__ . '/data/contact.php',
    'cv' => require __DIR__ . '/data/cv.php',
    'formattedDate' => function ($page, $date, $withDay = true) {
        if ($date instanceof DateTimeInterface) {
            $timestamp = $date->getTimestamp();
        } elseif (is_numeric($date)) {
            $timestamp = (int) $date;
        } else {
            $timestamp = strtotime((string) $date);
        }

        $formatted = date('Y', $timestamp) . ' · ' . date('F', $timestamp);

        if ($withDay) {
            $formatted .= ' · ' . date('d', $timestamp);
        }

        return $formatted;
    },
    'getCategories' => function ($page) {
        $categories = $page->categories ?? [];

        if ($categories instanceof \Illuminate\Support\Collection) {
            return $categories->values()->all();
        }

        return is_array($categories) ? array_values($categories) : [];
    },
    'categoryPath' => function ($page, $category) {
        return '/posts/category/' . $category;
    },
    'series' => [
        'Learn Python easily' => array_map(fn ($n) => "learn-python-easily-0{$n}", range(1, 7)),
        'Setting up Atom Editor' => array_map(fn ($n) => "atom-editor-for-software-development-0{$n}", range(1, 4)),
        'Software engineering: practical aspects' => array_map(fn ($n) => "software-engineering-practical-aspects-0{$n}", range(1, 7)),
        'Data structures' => array_map(fn ($s) => "data-structure-{$s}", [
            'linked-list', 'two-way-linked-list', 'stack', 'queue',
            'undirected-graph', 'directed-graph', 'weighted-graph', 'adjacency-list',
        ]),
    ],
    'collections' => [
        'posts' => [
            'path' => 'post/{filename}',
            'sort' => '-date',
        ],
        'talks' => [
            'path' => 'talk/{filename}',
            'sort' => '-date',
        ],
        'categories' => [
            'path' => 'posts/category/{filename}',
        ],
    ],
];
