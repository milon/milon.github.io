<?php

namespace App\Listeners;

use TightenCo\Jigsaw\Jigsaw;
use TightenCo\Jigsaw\PageVariable;

class GenerateAgentFiles
{
    public function handle(Jigsaw $jigsaw): void
    {
        $baseUrl = rtrim((string) $jigsaw->getConfig('baseUrl'), '/');

        if ($baseUrl === '' || ! str_starts_with($baseUrl, 'http')) {
            $baseUrl = 'https://milon.im';
        }

        $posts = collect($jigsaw->getCollection('posts'));
        $talks = collect($jigsaw->getCollection('talks'));

        $categories = collect($jigsaw->getCollection('categories'));

        $this->writeHomepageMarkdown($jigsaw, $posts, $talks);
        $this->writePostsIndex($jigsaw, $posts);
        $this->writeTalksIndex($jigsaw, $talks);
        $this->writeCollectionMarkdown($jigsaw, $posts);
        $this->writeCollectionMarkdown($jigsaw, $talks);
        $this->writeCategoryMarkdown($jigsaw, $categories, $posts);
        $this->writeLogoMarkdown($jigsaw);
        $this->writeLlmsTxt($jigsaw, $baseUrl, $posts, $talks);
        $this->writeLlmsFull($jigsaw, $baseUrl, $posts, $talks);
        $this->writeAtomFeed($jigsaw, $baseUrl, $posts);
        $this->writeApiCatalog($jigsaw, $baseUrl);

        // Disable Jekyll on GitHub Pages so published .md files are served as static assets.
        $jigsaw->writeOutputFile('.nojekyll', '');
    }

    private function writeHomepageMarkdown(Jigsaw $jigsaw, $posts, $talks): void
    {
        $recent = $posts->take(5)->map(function (PageVariable $post) {
            $path = $this->normalizePath($post->getPath());
            $gist = trim((string) ($post->gist ?? ''));
            $suffix = $gist !== '' ? ': ' . $gist : '';

            return '- [' . $post->title . '](' . $path . '.md)' . $suffix;
        })->implode("\n");

        $recentTalks = $talks->take(3)->map(function (PageVariable $talk) {
            $path = $this->normalizePath($talk->getPath());
            $gist = trim((string) ($talk->gist ?? ''));
            $place = $this->talkPlace($talk);
            $suffix = $gist !== '' ? ': ' . $gist : '';
            if ($place !== '') {
                $suffix = ($suffix !== '' ? $suffix . ' ' : ': ') . '(' . $place . ')';
            }

            return '- [' . $talk->title . '](' . $path . '.md)' . $suffix;
        })->implode("\n");

        $stats = $jigsaw->getConfig('barcodeStats') ?? [];
        $total = $stats['downloadsTotalLabel'] ?? '18M+';

        $markdown = <<<MD
# Nuruzzaman Milon

> Programmer, author, and speaker. Engineering Tech Lead building production systems that serve millions.

## Recently

In December I gave the [ICEFronT 2026 keynote](/talk/the-second-half-of-software-engineering-surviving-production-at-scale.md) at MBSTU: shipping is the easy part; surviving production at scale is the work after deploy. At Punt I took the backend API suite to 16k concurrent users and cut redemption fraud by 38%. I also wrote [Laravel After Deploy](https://laravel-after-deploy.milon.im/), a production playbook for Laravel at scale.

See the [full CV](/cv.md).

## About

I grew up in Dhaka, Bangladesh, and now live near Vancouver, British Columbia. Most of my days are spent on systems that have to stay up for millions of people: architecture, performance, and the unglamorous work that happens after deploy.

I write and speak about that work — what it actually takes to keep Laravel systems running once they leave a laptop.

Outside of work I cook and publish recipes, and I have developed a late interest in cars. I am the parent of a son and two daughters.

## Writing

{$recent}

- [All writing](/posts.md)

## Books

- [Laravel After Deploy](https://laravel-after-deploy.milon.im/): Production playbook for mid-to-senior engineers (2026, English)
- [Laravel PHP Web Framework](/book/laravel.md): Bengali-language introduction to Laravel (2015)

## Talks

{$recentTalks}

- [All talks](/talks.md)

## Open source

- [milon/barcode](https://github.com/milon/barcode): barcode generation for Laravel and plain PHP ({$total} Packagist downloads)
- [All open source](/open-source.md)

## More

- [CV](/cv.md)
- [Contact](/contact.md)
- [Logo](/logo.md)
- [Atom feed](/feed.xml)
- [Full site for LLMs](/llms-full.txt)
MD;

        $jigsaw->writeOutputFile('index.md', $markdown . "\n");
        $this->writeBooksMarkdown($jigsaw);
        $this->writeOpenSourceMarkdown($jigsaw);
        $this->writeCvMarkdown($jigsaw);
        $this->writeContactMarkdown($jigsaw);
        $this->writeLaravelBookMarkdown($jigsaw);
    }

    private function writeLogoMarkdown(Jigsaw $jigsaw): void
    {
        $src = $jigsaw->getSourcePath() . '/logo.md';

        if (! is_file($src)) {
            return;
        }

        $jigsaw->writeOutputFile('logo.md', file_get_contents($src));
    }

    private function writeBooksMarkdown(Jigsaw $jigsaw): void
    {
        $markdown = <<<'MD'
# Books

> Two books on Laravel, written a decade apart, for two very different readers.

HTML: [/books](/books).

## Laravel After Deploy

- **Subtitle:** Architecture, Performance & Operations at Scale
- **Language:** English
- **Published:** 2026 · August
- **ISBN:** 979-8193747345
- **Site:** [laravel-after-deploy.milon.im](https://laravel-after-deploy.milon.im/)

For mid-to-senior Laravel engineers, and for backend engineers who can read PHP and want a production playbook shown in one concrete stack — not a polyglot cookbook. The examples are Laravel; the problems are not.

## Laravel PHP Web Framework

- **Title (Bengali):** লারাভেল পিএইচপি ওয়েব ফ্রেমওয়ার্ক
- **Publisher:** Dimik Prokashoni · two editions
- **Language:** Bengali
- **First edition:** 2015 · May
- **ISBN:** 978-9843391902
- **Details:** [/book/laravel.md](/book/laravel.md)

A Bengali-language introduction to Laravel for PHP developers looking to adopt modern framework practices.
MD;

        $jigsaw->writeOutputFile('books.md', $markdown . "\n");
    }

    private function writeOpenSourceMarkdown(Jigsaw $jigsaw): void
    {
        $stats = $jigsaw->getConfig('barcodeStats') ?? [];
        $stars = $stats['starsLabel'] ?? '~1.5k';
        $forks = $stats['forksLabel'] ?? '300+';
        $total = $stats['downloadsTotalLabel'] ?? '18M+';
        $monthly = $stats['downloadsMonthlyLabel'] ?? '~500k';

        $openSource = require dirname(__DIR__) . '/data/open-source.php';
        $featured = $openSource['featured'];
        $projectLines = collect($openSource['projects'])->map(function (array $project) {
            return '- [' . $project['name'] . '](' . $project['url'] . ') — ' . $project['description'];
        })->implode("\n");

        $markdown = <<<MD
# Open Source

> PHP packages on Packagist, led by a barcode library with {$total} downloads.

HTML: [/open-source](/open-source).

## Featured

### {$featured['name']}

- **Downloads:** {$total}
- **Downloads / month:** {$monthly}
- **GitHub stars:** {$stars}
- **Forks:** {$forks}
- **Stack:** {$featured['stack']}
- **Packagist:** [{$featured['packagist']}]({$featured['packagist']})
- **GitHub:** [{$featured['url']}]({$featured['url']})

{$featured['description']}

## Projects

{$projectLines}

This is a selection. The full list of repositories and contributions is on [GitHub](/github).

## Elsewhere

- [GitHub profile](/github)
- [Packagist vendor](https://packagist.org/packages/milon/)
- [npm profile](https://www.npmjs.com/~to_milon)

Also helps run phpXperts and Talk.js, the largest PHP and JavaScript communities in Bangladesh.
MD;

        $jigsaw->writeOutputFile('open-source.md', $markdown . "\n");
    }

    private function writeCvMarkdown(Jigsaw $jigsaw): void
    {
        $contact = require dirname(__DIR__) . '/data/contact.php';
        $cv = require dirname(__DIR__) . '/data/cv.php';
        $stats = $jigsaw->getConfig('barcodeStats') ?? [];
        $downloads = $stats['downloadsTotalLabel'] ?? '18M+';

        $experience = '';
        foreach ($cv['experience'] as $org) {
            $place = $org['place'] ? ' — ' . $org['place'] : '';
            $experience .= '### ' . $org['org'] . $place . "\n\n";
            foreach ($org['roles'] as $role) {
                $experience .= '**' . $role['title'] . '** — ' . $role['dates'] . "\n\n";
                foreach ($role['bullets'] as $bullet) {
                    $experience .= '- ' . $bullet . "\n";
                }
                if (! empty($role['tech'])) {
                    $experience .= '- Technologies: ' . $role['tech'] . "\n";
                }
                $experience .= "\n";
            }
        }

        $educationBullets = collect($cv['education']['bullets'])->map(fn ($line) => '- ' . $line)->implode("\n");
        $books = collect($cv['books'])->map(function (array $book) {
            $summary = $book['bullets'][0] ?? '';

            return '- [' . $book['title'] . '](' . $book['hrefMd'] . ') (' . $book['dates'] . ', ' . $book['meta'] . ') — ' . $summary;
        })->implode("\n");
        $skills = collect($cv['skills'])->map(fn (array $skill) => '- ' . $skill['key'] . ': ' . $skill['value'])->implode("\n");
        $certs = collect($cv['certifications'])->map(fn ($line) => '- ' . $line)->implode("\n");
        $community = collect($cv['community'])->map(fn ($line) => '- ' . $line)->implode("\n");

        $markdown = <<<MD
# Curriculum Vitae

> {$cv['headline']}

HTML: [/cv](/cv). PDF: [/assets/pdf/Nuruzzaman_Milon_cv.pdf](/assets/pdf/Nuruzzaman_Milon_cv.pdf).

## Contact

- Email: [{$contact['email']}]({$contact['emailMailto']})
- Site: [{$contact['website']}]({$contact['websiteUrl']}/)
- LinkedIn: [{$contact['linkedinPath']}]({$contact['linkedinPath']})
- GitHub: [/github](/github)
- X: [{$contact['xPath']}]({$contact['xPath']})

## Summary

{$cv['summary']}

## Experience

{$experience}## Education

**{$cv['education']['school']}** — {$cv['education']['place']}

{$cv['education']['degree']}

{$educationBullets}

## Books

{$books}

## Skills

{$skills}

## Certifications

{$certs}

## More

- Languages spoken: {$cv['spokenLanguages']}
- [Open-source packages](/open-source.md) with {$downloads} downloads
{$community}
MD;

        $jigsaw->writeOutputFile('cv.md', $markdown . "\n");
    }

    private function writeContactMarkdown(Jigsaw $jigsaw): void
    {
        $contact = require dirname(__DIR__) . '/data/contact.php';
        $elsewhere = collect($contact['elsewhere'])->map(function (array $link) {
            return '- [' . $link['label'] . '](' . $link['href'] . ')';
        })->implode("\n");

        $markdown = <<<MD
# Contact

> The fastest way to reach me is email. I read everything, and I reply to most of it.

HTML: [/contact](/contact).

## Direct

- **Email:** [{$contact['email']}]({$contact['emailMailto']})
- **Website:** [{$contact['website']}]({$contact['websiteUrl']})
- **X:** [{$contact['xHandle']}]({$contact['xPath']}) — best for a quick response
- **LinkedIn:** [{$contact['linkedinHandle']}]({$contact['linkedinPath']})

## Elsewhere

{$elsewhere}

## Newsletter

Subscribe from the HTML contact page ([/contact](/contact)) — the form posts to Kit (ConvertKit).
MD;

        $jigsaw->writeOutputFile('contact.md', $markdown . "\n");
    }

    private function writeLaravelBookMarkdown(Jigsaw $jigsaw): void
    {
        $markdown = <<<'MD'
# Laravel PHP Web Framework

> লারাভেল পিএইচপি ওয়েব ফ্রেমওয়ার্ক · Dimik Prokashoni · Two editions

HTML: [/book/laravel](/book/laravel). Books index: [/books.md](/books.md).

- **ISBN:** 978-984-33-9190-2
- **Publisher:** দ্বিমিক প্রকাশনী (Dimik Prokashoni)
- **1st edition:** May 2015
- **2nd edition:** August 2016

## Why

I heard a question very often: "Brother, I have learned PHP, but writing PHP inside HTML is not pleasant." Or, "Which PHP framework should I learn?" In these scenarios my general answer is Laravel — it uses cutting-edge PHP techniques and best practices, with syntax I personally prefer.

I decided to write the book because Bengali learners kept saying there was no solid local Laravel resource; almost everything was English. The Bangladeshi community had helped me for years, and this was a way to give something back.

Related essay: [/post/why-you-should-consider-laravel-as-your-go-to-framework-of-choice.md](/post/why-you-should-consider-laravel-as-your-go-to-framework-of-choice.md).

## Second edition

The second edition fixed first-edition errors (including missing code), added a full explained project, and covered features compatible with Laravel 5.3 while using Laravel 5.1 LTS for the sample project.

## Order

- Online: [rokomari.com/book/100634](https://www.rokomari.com/book/100634)
- Stores (Dhaka): Haque Library and Manik Library, Nilkhet
MD;

        $jigsaw->writeOutputFile('book/laravel.md', $markdown . "\n");
    }

    private function writePostsIndex(Jigsaw $jigsaw, $posts): void
    {
        $items = $this->formatIndexItems($posts);
        $count = $posts->count();

        $markdown = <<<MD
# Writing

> Essays on Laravel, architecture, performance, and building software that has to stay up.

{$count} posts, newest first. Prefer the Markdown links. HTML: [/posts](/posts). Atom feed: [/feed.xml](/feed.xml).

{$items}
MD;

        $jigsaw->writeOutputFile('posts.md', $markdown . "\n");
    }

    private function writeTalksIndex(Jigsaw $jigsaw, $talks): void
    {
        $items = $this->formatIndexItems($talks);
        $count = $talks->count();

        $markdown = <<<MD
# Talks

> Slides and notes from sessions on Laravel, PHP, and building for production.

{$count} talks, newest first. Prefer the Markdown links. HTML: [/talks](/talks).

{$items}
MD;

        $jigsaw->writeOutputFile('talks.md', $markdown . "\n");
    }

    private function formatIndexItems($items): string
    {
        return $items->map(function (PageVariable $page) {
            $path = $this->normalizePath($page->getPath());
            $gist = trim((string) ($page->gist ?? ''));
            $date = $this->formatDate($page->date);
            $place = $this->talkPlace($page);
            $meta = array_filter([$date, $place !== '' ? $place : null, $gist !== '' ? $gist : null]);
            $suffix = $meta !== [] ? ' — ' . implode(' — ', $meta) : '';

            return '- [' . $page->title . '](' . $path . '.md)' . $suffix;
        })->implode("\n");
    }

    private function writeCollectionMarkdown(Jigsaw $jigsaw, $items): void
    {
        $sourceRoot = $jigsaw->getSourcePath();

        foreach ($items as $page) {
            $outputPath = trim($this->normalizePath($page->getPath()), '/') . '.md';
            $sourceFile = $this->findSourceFile($sourceRoot, (string) $page->getFilename());

            if ($sourceFile === null) {
                continue;
            }

            $raw = file_get_contents($sourceFile);
            $body = $this->stripFrontMatter($raw);
            $title = (string) $page->title;
            $gist = trim((string) ($page->gist ?? ''));
            $date = $this->formatDate($page->date);

            $header = "# {$title}\n\n";
            if ($gist !== '') {
                $header .= "> {$gist}\n\n";
            }
            if ($date !== '') {
                $header .= "Published: {$date}\n\n";
            }
            $place = $this->talkPlace($page);
            if ($place !== '') {
                $header .= "Event: {$place}\n\n";
            }

            $jigsaw->writeOutputFile($outputPath, $header . trim($body) . "\n");
        }
    }

    private function writeLlmsTxt(Jigsaw $jigsaw, string $baseUrl, $posts, $talks): void
    {
        $recentPosts = $posts->take(12)->map(function (PageVariable $post) use ($baseUrl) {
            $path = $this->normalizePath($post->getPath());
            $gist = trim((string) ($post->gist ?? ''));
            $suffix = $gist !== '' ? ': ' . $gist : '';

            return '- [' . $post->title . '](' . $baseUrl . $path . '.md)' . $suffix;
        })->implode("\n");

        $recentTalks = $talks->take(8)->map(function (PageVariable $talk) use ($baseUrl) {
            $path = $this->normalizePath($talk->getPath());
            $gist = trim((string) ($talk->gist ?? ''));
            $place = $this->talkPlace($talk);
            $suffix = $gist !== '' ? ': ' . $gist : '';
            if ($place !== '') {
                $suffix = ($suffix !== '' ? $suffix . ' ' : ': ') . '(' . $place . ')';
            }

            return '- [' . $talk->title . '](' . $baseUrl . $path . '.md)' . $suffix;
        })->implode("\n");

        $content = <<<TXT
# Nuruzzaman Milon

> Personal site of Nuruzzaman Milon — Engineering Tech Lead, author of Laravel After Deploy, and speaker on Laravel, architecture, and scale.

Prefer the Markdown versions linked below. HTML pages are for humans; Markdown is the clean representation for agents. The Atom feed at {$baseUrl}/feed.xml is the dated changelog of new writing.

## Start here

- [Home]({$baseUrl}/index.md): About, recent writing, and books
- [Writing index]({$baseUrl}/posts.md): All essays
- [Talks]({$baseUrl}/talks.md): Conference and meetup talks
- [Books]({$baseUrl}/books.md): Laravel After Deploy and the Bengali Laravel book
- [Open Source]({$baseUrl}/open-source.md): Packagist packages including milon/barcode
- [CV]({$baseUrl}/cv.md): Curriculum vitae
- [Contact]({$baseUrl}/contact.md): Email and newsletter
- [Logo]({$baseUrl}/logo.md): Wordmark and favicon specs
- [Atom feed]({$baseUrl}/feed.xml): Recent posts as Atom XML
- [Full site dump]({$baseUrl}/llms-full.txt): Concatenated Markdown of key pages, posts, and talks

## Recent writing

{$recentPosts}

## Recent talks

{$recentTalks}

## Optional

- [Sitemap]({$baseUrl}/sitemap.xml)
- [robots.txt]({$baseUrl}/robots.txt)
- [Laravel After Deploy (external)](https://laravel-after-deploy.milon.im/)
- [Recipes (external)](https://recipes.milon.im/)
TXT;

        $jigsaw->writeOutputFile('llms.txt', $content . "\n");
    }

    private function writeCategoryMarkdown(Jigsaw $jigsaw, $categories, $posts): void
    {
        foreach ($categories as $category) {
            $slug = (string) $category->getFilename();
            $path = 'posts/category/' . $slug . '.md';
            $matching = $posts->filter(function (PageVariable $post) use ($slug) {
                return in_array($slug, $post->getCategories(), true);
            })->map(function (PageVariable $post) {
                $postPath = $this->normalizePath($post->getPath());
                $gist = trim((string) ($post->gist ?? ''));
                $suffix = $gist !== '' ? ': ' . $gist : '';

                return '- [' . $post->title . '](' . $postPath . '.md)' . $suffix;
            })->implode("\n");

            if ($matching === '') {
                $matching = '_No posts in this category._';
            }

            $markdown = <<<MD
# #{$slug}

> Posts tagged `{$slug}`.

HTML: [/posts/category/{$slug}](/posts/category/{$slug}).

{$matching}
MD;

            $jigsaw->writeOutputFile($path, $markdown . "\n");
        }
    }

    private function writeLlmsFull(Jigsaw $jigsaw, string $baseUrl, $posts, $talks): void
    {
        $parts = [
            '# milon.im — full Markdown dump for agents',
            '',
            'Generated for LLM ingestion. Prefer individual `.md` URLs when possible; this file is the offline-friendly concatenation.',
            '',
            'Source: ' . $baseUrl . '/',
            '',
        ];

        $sourceRoot = $jigsaw->getSourcePath();
        $destination = $jigsaw->getDestinationPath();

        foreach (['index.md', 'cv.md', 'contact.md', 'open-source.md', 'books.md', 'posts.md', 'talks.md'] as $file) {
            $absolute = $destination . '/' . $file;
            if (is_file($absolute)) {
                $parts[] = "\n\n---\n\n";
                $parts[] = file_get_contents($absolute);
            }
        }

        foreach ($posts->merge($talks) as $page) {
            $sourceFile = $this->findSourceFile($sourceRoot, (string) $page->getFilename());
            if ($sourceFile === null) {
                continue;
            }

            $path = $this->normalizePath($page->getPath());
            $title = (string) $page->title;
            $gist = trim((string) ($page->gist ?? ''));
            $date = $this->formatDate($page->date);
            $body = trim($this->stripFrontMatter(file_get_contents($sourceFile)));

            $parts[] = "\n\n---\n\n";
            $parts[] = "# {$title}\n\n";
            if ($gist !== '') {
                $parts[] = "> {$gist}\n\n";
            }
            if ($date !== '') {
                $parts[] = "Published: {$date}\n\n";
            }
            $parts[] = "URL: {$baseUrl}{$path}.md\n\n";
            $parts[] = $body . "\n";
        }

        $jigsaw->writeOutputFile('llms-full.txt', implode('', $parts));
    }

    private function writeAtomFeed(Jigsaw $jigsaw, string $baseUrl, $posts): void
    {
        $entries = $posts->take(25)->map(function (PageVariable $entry) use ($baseUrl) {
            $url = rtrim($entry->getUrl(), '/');
            $title = htmlspecialchars((string) $entry->title, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $gist = htmlspecialchars((string) ($entry->gist ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $author = htmlspecialchars((string) ($entry->author ?? 'Nuruzzaman Milon'), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $atom = $this->formatAtomDate($entry->date);

            return <<<XML
    <entry>
        <id>{$url}</id>
        <link type="text/html" rel="alternate" href="{$url}/" />
        <link type="text/markdown" rel="alternate" href="{$url}.md" />
        <title>{$title}</title>
        <published>{$atom}</published>
        <updated>{$atom}</updated>
        <author>
            <name>{$author}</name>
        </author>
        <summary type="html">{$gist}</summary>
    </entry>
XML;
        })->implode("\n");

        $updated = $this->formatAtomDate($posts->first()?->date);
        $feed = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<feed xmlns="http://www.w3.org/2005/Atom">
    <title>milon.im</title>
    <link href="{$baseUrl}/" />
    <link type="application/atom+xml" rel="self" href="{$baseUrl}/feed.xml" />
    <updated>{$updated}</updated>
    <id>tag:milon.im,2026:feed</id>
    <author>
        <name>Nuruzzaman Milon</name>
    </author>
{$entries}
</feed>
XML;

        // Canonical feed is /feed.xml. Aliases keep old subscriber URLs working
        // without a second Blade-generated feed.
        $payload = $feed . "\n";
        $jigsaw->writeOutputFile('feed.xml', $payload);
        $jigsaw->writeOutputFile('atom.xml', $payload);
        $jigsaw->writeOutputFile('rss.xml', $payload);
        $jigsaw->writeOutputFile('rss/index.html', <<<'HTML'
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>milon.im feed</title>
        <meta name="robots" content="noindex">
        <meta http-equiv="Refresh" content="0; url=/feed.xml">
    </head>
    <body>
        <p><a href="/feed.xml">milon.im feed</a></p>
    </body>
</html>

HTML);
    }

    private function writeApiCatalog(Jigsaw $jigsaw, string $baseUrl): void
    {
        $catalog = [
            'linkset' => [
                [
                    'anchor' => $baseUrl . '/',
                    'describedby' => [
                        [
                            'href' => $baseUrl . '/llms.txt',
                            'type' => 'text/markdown',
                        ],
                        [
                            'href' => $baseUrl . '/llms-full.txt',
                            'type' => 'text/plain',
                        ],
                    ],
                    'alternate' => [
                        [
                            'href' => $baseUrl . '/index.md',
                            'type' => 'text/markdown',
                        ],
                        [
                            'href' => $baseUrl . '/feed.xml',
                            'type' => 'application/atom+xml',
                        ],
                    ],
                    'sitemap' => [
                        [
                            'href' => $baseUrl . '/sitemap.xml',
                            'type' => 'application/xml',
                        ],
                    ],
                ],
            ],
        ];

        $dir = $jigsaw->getDestinationPath() . '/.well-known';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $dir . '/api-catalog',
            json_encode($catalog, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n"
        );
    }

    private function findSourceFile(string $sourceRoot, string $filename): ?string
    {
        $matches = glob($sourceRoot . '/_{posts,talks}/**/' . $filename . '.md', GLOB_BRACE);

        if (! $matches) {
            $matches = array_merge(
                glob($sourceRoot . '/_posts/**/' . $filename . '.md') ?: [],
                glob($sourceRoot . '/_talks/**/' . $filename . '.md') ?: [],
            );
        }

        return $matches[0] ?? null;
    }

    private function stripFrontMatter(string $raw): string
    {
        if (preg_match('/\A---\s*\n.*?\n---\s*\n(.*)\z/s', $raw, $matches)) {
            return $matches[1];
        }

        return $raw;
    }

    private function normalizePath(string $path): string
    {
        $path = '/' . ltrim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }

    private function talkPlace(PageVariable $page): string
    {
        $parts = array_filter([
            trim((string) ($page->event ?? '')),
            trim((string) ($page->venue ?? '')),
        ]);

        return implode(' · ', $parts);
    }

    private function formatDate(mixed $date): string
    {
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y-m-d');
        }

        if (is_numeric($date)) {
            return date('Y-m-d', (int) $date);
        }

        if (is_string($date) && trim($date) !== '') {
            $timestamp = strtotime($date);

            return $timestamp ? date('Y-m-d', $timestamp) : '';
        }

        return '';
    }

    private function formatAtomDate(mixed $date): string
    {
        if ($date instanceof \DateTimeInterface) {
            return $date->format(DATE_ATOM);
        }

        if (is_numeric($date)) {
            return date(DATE_ATOM, (int) $date);
        }

        if (is_string($date) && trim($date) !== '') {
            $timestamp = strtotime($date);

            if ($timestamp) {
                return date(DATE_ATOM, $timestamp);
            }
        }

        return date(DATE_ATOM);
    }
}
