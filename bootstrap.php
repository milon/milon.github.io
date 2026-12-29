<?php

/** @var $container \Illuminate\Container\Container */
/** @var $jigsaw \TightenCo\Jigsaw\Jigsaw */

$events->beforeBuild(App\Listeners\GenerateCategoryCollection::class);
$events->beforeBuild(App\Listeners\FetchOpenSourceStats::class);
$events->afterBuild(App\Listeners\OptimizeImages::class);
$events->afterBuild(App\Listeners\GenerateSitemap::class);
$events->afterBuild(App\Listeners\GenerateIndex::class);
$events->afterBuild(App\Listeners\GenerateAgentFiles::class);
$events->afterBuild(Milon\JigsawUrlShortener\GenerateUrlRedirect::class);
$events->afterBuild(App\Listeners\AddTrailingSlashes::class);

$container->bind(
    TightenCo\Jigsaw\Parsers\MarkdownParserContract::class,
    fn () => new App\Parsers\LazyImageMarkdownParser($container->path('source')),
);
