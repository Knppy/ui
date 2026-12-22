<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;
use Knppy\Ui\Registry\Builder;

it('builds items with the source file content inlined', function () {
    $output = temporaryPath('build');

    (new Builder)->build(__DIR__.'/../..', $output);

    $item = json_decode(File::get($output.'/button.json'), true);
    File::deleteDirectory($output);

    expect($item['name'])->toBe('button')
        ->and($item['files'][0]['path'])->toBe('button.blade.php')
        ->and($item['files'][0]['content'])->toBe(File::get(__DIR__.'/../../registry/ui/button/button.blade.php'));
});

it('writes a registry.json listing without file contents', function () {
    $output = temporaryPath('build');

    (new Builder)->build(__DIR__.'/../..', $output);

    $index = json_decode(File::get($output.'/registry.json'), true);
    File::deleteDirectory($output);

    expect($index['name'])->toBe('knppy')
        ->and(collect($index['items'])->firstWhere('name', 'button'))->toHaveKey('description')->not->toHaveKey('files');
});

it('keeps the committed registry/r in sync with the sources', function () {
    $output = temporaryPath('build');

    $written = (new Builder)->build(__DIR__.'/../..', $output);

    foreach ($written as $path) {
        expect(File::get(__DIR__.'/../../registry/r/'.basename($path)))
            ->toBe(File::get($path), 'Run composer registry:build.');
    }

    File::deleteDirectory($output);
});

it('fails when a listed source file is missing', function () {
    $root = temporaryPath('root');
    File::ensureDirectoryExists($root.'/registry');
    File::put($root.'/registry/registry.json', json_encode(['items' => [['name' => 'x', 'files' => ['registry/ui/x/x.blade.php']]]]));

    try {
        (new Builder)->build($root, $root.'/out');
    } finally {
        File::deleteDirectory($root);
    }
})->throws(RuntimeException::class, 'could not be read');

it('installs javascript files into the js alias keeping their subdirectories', function () {
    $root = temporaryPath('root');
    File::ensureDirectoryExists($root.'/registry/js/ui');
    File::ensureDirectoryExists($root.'/registry/ui/x');
    File::put($root.'/registry/js/ui/x.js', 'js');
    File::put($root.'/registry/ui/x/x.blade.php', 'blade');
    File::put($root.'/registry/registry.json', json_encode(['items' => [[
        'name' => 'x',
        'files' => ['registry/ui/x/x.blade.php', 'registry/js/ui/x.js'],
    ]]]));

    try {
        (new Builder)->build($root, $root.'/out');
        $files = json_decode(File::get($root.'/out/x.json'), true)['files'];
    } finally {
        File::deleteDirectory($root);
    }

    expect($files[0])->toMatchArray(['path' => 'x.blade.php', 'type' => 'registry:ui'])
        ->and($files[1])->toMatchArray(['path' => 'ui/x.js', 'type' => 'registry:js']);
});

it('ships the Alpine module and base item for every component that uses Alpine data', function () {
    $root = __DIR__.'/../../registry';
    $modules = [];

    foreach (File::glob($root.'/js/ui/*.js') as $module) {
        preg_match_all("/Alpine\.(?:data|store|magic)\('(\w+)'/", File::get($module), $names);

        foreach ($names[1] as $name) {
            $modules[$name] = 'registry/js/ui/'.basename($module);
        }
    }

    foreach (json_decode(File::get($root.'/registry.json'), true)['items'] as $item) {
        $blade = collect($item['files'])->filter(fn (string $file): bool => str_ends_with($file, '.blade.php'))
            ->map(fn (string $file): string => File::get(__DIR__.'/../../'.$file))->implode("\n");

        preg_match_all('/x-data="(ui\w+)/', $blade, $used);

        foreach (array_unique($used[1]) as $name) {
            expect($modules)->toHaveKey($name)
                ->and($item['files'])->toContain($modules[$name])
                ->and($item['registryDependencies'])->toContain('alpine');
        }
    }
});

it('declares every component and module an item uses', function () {
    $root = __DIR__.'/../../';
    $items = collect(json_decode(File::get($root.'registry/registry.json'), true)['items'])->keyBy('name');
    $owners = $items->flatMap(fn (array $item): array => collect($item['files'])
        ->mapWithKeys(fn (string $file): array => [basename($file, '.blade.php') => $item['name']])->all());

    $closure = function (string $name, array $seen = []) use (&$closure, $items): array {
        foreach ($items[$name]['registryDependencies'] as $dependency) {
            if (! in_array($dependency, [...$seen, $name], true)) {
                $seen = $closure($dependency, [...$seen, $name]);
            }
        }

        return array_values(array_unique([...$seen, $name]));
    };

    $missing = [];

    foreach ($items as $name => $item) {
        $installed = $items->only($closure($name));
        $files = $installed->flatMap(fn (array $item): array => $item['files']);

        foreach ($item['files'] as $file) {
            $content = File::get($root.$file);
            preg_match_all('/<x-ui\.([\w-]+)/', $content, $components);
            preg_match_all("/from '\.\/([^']+)'/", $content, $modules);

            foreach (array_unique($components[1]) as $component) {
                if (! $installed->has($owners[$component] ?? '')) {
                    $missing[] = "{$name}: <x-ui.{$component}>";
                }
            }

            foreach ($modules[1] as $module) {
                if (! $files->contains(dirname($file).'/'.$module)) {
                    $missing[] = "{$name}: {$module}";
                }
            }
        }
    }

    expect($missing)->toBe([]);
});

it('lists every source file in the registry', function () {
    $root = realpath(__DIR__.'/../..').'/';
    $listed = collect(json_decode(File::get($root.'registry/registry.json'), true)['items'])->flatMap(fn (array $item): array => $item['files']);

    $sources = collect([...File::allFiles($root.'registry/ui'), ...File::allFiles($root.'registry/js')])
        ->map(fn ($file): string => str_replace([$root, '\\'], ['', '/'], $file->getPathname()));

    expect($sources->diff($listed)->values()->all())->toBe([]);
});
