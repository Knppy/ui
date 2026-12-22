<?php

declare(strict_types=1);

namespace Workbench\App;

use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Facades\File;

class RegistryComponents
{
    /**
     * Make the registry's Blade sources renderable as <x-ui.*> components.
     *
     * Mirrors what `ui:add` does: every source file is copied flat into a
     * `components/ui` directory that is added as a view location.
     */
    public static function register(Factory $view): void
    {
        $sources = File::allFiles(dirname(__DIR__, 2).'/registry/ui');
        $fingerprint = hash('xxh128', collect($sources)->map(fn ($file) => $file->getPathname().$file->getMTime())->implode(''));
        $root = sys_get_temp_dir().'/knppy-components-'.$fingerprint;

        if (! File::isDirectory($root)) {
            // Parallel workers can get the same uniqid(), so use a random name.
            $staging = $root.'-'.bin2hex(random_bytes(8));
            File::ensureDirectoryExists("{$staging}/components/ui");

            foreach ($sources as $file) {
                File::copy($file->getPathname(), "{$staging}/components/ui/{$file->getFilename()}");
            }

            if (! @rename($staging, $root)) {
                File::deleteDirectory($staging);
            }
        }

        $view->getFinder()->addLocation($root);
    }
}
