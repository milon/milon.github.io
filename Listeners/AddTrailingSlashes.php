<?php

namespace App\Listeners;

use TightenCo\Jigsaw\Jigsaw;

class AddTrailingSlashes
{
    public function handle(Jigsaw $jigsaw): void
    {
        $root = $jigsaw->getDestinationPath();
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if ($file->getExtension() !== 'html') {
                continue;
            }

            $html = file_get_contents($file->getPathname());
            // GitHub Pages redirects slashless page URLs, so link straight to the final form.
            $updated = preg_replace_callback(
                '#(href="|url=|location\.replace\("|property="og:url" content=")((?:https://milon\.im)?)(/(?:[^/"\#?][^"\#?]*)?[^/"\#?])(?=["\#?])#',
                fn (array $m) => is_file($root . $m[3] . '/index.html') ? $m[0] . '/' : $m[0],
                $html,
            );

            if ($updated !== null && $updated !== $html) {
                file_put_contents($file->getPathname(), $updated);
            }
        }
    }
}
