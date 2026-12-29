<?php

namespace App\Listeners;

use TightenCo\Jigsaw\Jigsaw;
use TightenCo\Jigsaw\PageVariable;

class GenerateIndex
{
    public function handle(Jigsaw $jigsaw)
    {
        $posts = collect($jigsaw->getCollection('posts')->map(
            fn ($page) => $this->recordFromPage($page, 'post')
        ));

        $talks = collect($jigsaw->getCollection('talks')->map(
            fn ($page) => $this->recordFromPage($page, 'talk')
        ));

        $categories = collect($jigsaw->getCollection('categories')->map(
            fn ($page) => $this->recordFromCategory($page)
        ));

        $projects = collect($jigsaw->getConfig('openSource')['projects'])->map(
            fn ($project) => $this->record(
                title: $project['name'],
                gist: $project['description'],
                categories: array_filter(['open-source', $project['meta'], $project['language'] ?? null]),
                link: $project['url'],
                type: 'project',
                dateLabel: '',
                isbn: '',
            )
        );

        $data = $posts
            ->merge($talks)
            ->merge($categories)
            ->merge($this->staticRecords($jigsaw))
            ->merge($projects)
            ->values();

        file_put_contents(
            $jigsaw->getDestinationPath() . '/index.json',
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }

    private function recordFromPage(PageVariable $page, string $type): array
    {
        $gist = trim((string) ($page->gist ?? ''));
        $place = trim(implode(' · ', array_filter([
            trim((string) ($page->event ?? '')),
            trim((string) ($page->venue ?? '')),
        ])));

        if ($place !== '' && ! str_contains($gist, $place)) {
            $gist = trim($gist . ' ' . $place);
        }

        return $this->record(
            title: (string) $page->title,
            gist: $gist,
            categories: $page->getCategories(),
            link: $this->pathFromPage($page),
            type: $type,
            dateLabel: $page->formattedDate($page->date),
            isbn: '',
        ) + [
            // Slugs are English, so Bengali posts can be found with English queries.
            'keywords' => str_replace('-', ' ', (string) $page->getFilename()),
        ];
    }

    private function recordFromCategory(PageVariable $page): array
    {
        $slug = (string) $page->getFilename();

        return $this->record(
            title: '#' . $slug,
            gist: 'Posts tagged ' . $slug . '.',
            categories: [$slug],
            link: $this->pathFromPage($page),
            type: 'category',
            dateLabel: '',
            isbn: '',
        );
    }

    private function staticRecords(Jigsaw $jigsaw): array
    {
        $stats = $jigsaw->getConfig('barcodeStats') ?? [];
        $downloads = $stats['downloadsTotalLabel'] ?? '18M+';

        return [
            $this->record(
                title: 'Nuruzzaman Milon',
                gist: 'Programmer, author, and speaker. Engineering Tech Lead building production systems that serve millions.',
                categories: [],
                link: '/',
                type: 'page',
                dateLabel: '',
                isbn: '',
            ),
            $this->record(
                title: 'CV',
                gist: 'Curriculum vitae — Engineering Tech Lead in Vancouver, BC. Experience at Punt, Amazon, and Flix.',
                categories: [],
                link: '/cv',
                type: 'page',
                dateLabel: '',
                isbn: '',
            ),
            $this->record(
                title: 'Contact',
                gist: 'Email, social links, and newsletter signup for Nuruzzaman Milon.',
                categories: ['newsletter'],
                link: '/contact',
                type: 'page',
                dateLabel: '',
                isbn: '',
            ),
            $this->record(
                title: 'Talks',
                gist: 'Slides and notes from sessions on Laravel, PHP, and building for production.',
                categories: [],
                link: '/talks',
                type: 'talk',
                dateLabel: '',
                isbn: '',
            ),
            $this->record(
                title: 'Books',
                gist: 'Two books on Laravel, written a decade apart, for two very different readers.',
                categories: [],
                link: '/books',
                type: 'book',
                dateLabel: '',
                isbn: '',
            ),
            $this->record(
                title: 'Open Source',
                gist: 'PHP packages on Packagist, led by milon/barcode with ' . $downloads . ' downloads.',
                categories: [],
                link: '/open-source',
                type: 'page',
                dateLabel: '',
                isbn: '',
            ),
            $this->record(
                title: 'milon/barcode',
                gist: 'Barcode generation for Laravel and plain PHP — SVG, HTML, PNG, and JPEG from TCPDF engines. ' . $downloads . ' Packagist downloads.',
                categories: ['open-source', 'php', 'laravel'],
                link: 'https://github.com/milon/barcode',
                type: 'package',
                dateLabel: '',
                isbn: '',
            ),
            $this->record(
                title: 'Laravel After Deploy',
                gist: 'For mid-to-senior Laravel engineers, and for backend engineers who can read PHP and want a production playbook shown in one concrete stack — not a polyglot cookbook. The examples are Laravel; the problems are not framework-specific.',
                categories: ['book'],
                link: 'https://laravel-after-deploy.milon.im/',
                type: 'book',
                dateLabel: '2026 · August',
                isbn: '979-8193747345 9798193747345',
            ),
            $this->record(
                title: 'Laravel PHP Web Framework',
                gist: 'লারাভেল পিএইচপি ওয়েব ফ্রেমওয়ার্ক — a Bengali language book on the Laravel PHP framework, published by Dimik Prokashoni, covering the fundamentals for PHP developers looking to adopt modern framework practices.',
                categories: ['book'],
                link: '/book/laravel',
                type: 'book',
                dateLabel: '2015 · May',
                isbn: '978-9843391902 978-984-33-9190-2 9789843391902',
            ),
        ];
    }

    private function record(
        string $title,
        string $gist,
        array $categories,
        string $link,
        string $type,
        string $dateLabel,
        string $isbn,
    ): array {
        return [
            'title' => $title,
            'gist' => $gist,
            'categories' => array_values($categories),
            'link' => str_starts_with($link, '/') ? rtrim($link, '/') . '/' : $link,
            'type' => $type,
            'dateLabel' => $dateLabel,
            'isbn' => $isbn,
        ];
    }

    private function pathFromPage(PageVariable $page): string
    {
        return '/' . ltrim((string) $page->getPath(), '/');
    }
}
