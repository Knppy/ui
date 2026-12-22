<?php

declare(strict_types=1);

use Illuminate\Cache\Events\KeyWritten;
use Illuminate\Support\Facades\Event;
use Illuminate\View\ComponentAttributeBag;
use Knppy\Ui\ClassBuilder;
use TalesFromADev\TailwindMerge\TailwindMerge;

it('binds the class builder and tailwind merge as singletons', function () {
    expect(app(ClassBuilder::class))->toBe(app(ClassBuilder::class))
        ->and(app(TailwindMerge::class))->toBe(app(TailwindMerge::class));
});

it('merges conflicting classes through the twMerge attribute bag macro', function () {
    $bag = (new ComponentAttributeBag(['class' => 'p-8']))->twMerge('p-4', 'text-sm');

    expect($bag->get('class'))->toContain('p-8')
        ->and($bag->get('class'))->not->toContain('p-4');
});

it('lets later Tailwind v4 classes win', function (string $defaults, string $class, string $expected) {
    $bag = (new ComponentAttributeBag(['class' => $class]))->twMerge($defaults);

    expect($bag->get('class'))->toBe($expected);
})->with([
    'variable shorthand' => ['w-(--sidebar-width)', 'w-64', 'w-64'],
    'important suffix' => ['p-8!', 'p-4!', 'p-4!'],
    'outline' => ['outline-none', 'outline-hidden', 'outline-hidden'],
    'container size' => ['w-full', 'w-3xs', 'w-3xs'],
    'unrelated classes' => ['text-sm', 'text-muted-foreground', 'text-sm text-muted-foreground'],
]);

it('supports the Tailwind v4 prefix', function () {
    config(['ui.twMerge.prefix' => 'tw']);

    expect((new ComponentAttributeBag(['class' => 'tw:p-8']))->twMerge('tw:p-4')->get('class'))->toBe('tw:p-8');
});

it('only uses a cache store for merged classes when one is configured', function (?string $store, bool $cached) {
    config(['cache.default' => 'array', 'cache.stores.classes' => ['driver' => 'array'], 'ui.cache_store' => $store]);
    $writes = [];
    Event::listen(KeyWritten::class, function (KeyWritten $event) use (&$writes) {
        $writes[] = $event->storeName;
    });

    app(TailwindMerge::class)->merge('p-4 p-8');

    expect($writes)->toBe($cached ? ['classes'] : []);
})->with([[null, false], ['classes', true]]);
