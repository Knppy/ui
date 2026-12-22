<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

/**
 * Decode a JSON attribute of the first element that matches the given marker.
 *
 * @return array<string, mixed>
 */
function chartAttribute(string $html, string $marker, string $attribute): array
{
    preg_match('/'.preg_quote($marker, '/').'[^>]*?'.$attribute.'="([^"]*)"/s', $html, $matches);

    return json_decode(html_entity_decode($matches[1], ENT_QUOTES), true, flags: JSON_THROW_ON_ERROR);
}

test('chart passes its config and data to the Alpine module', function (): void {
    $html = Blade::render('<x-ui.chart id="visits" :config="$config" :data="$data" aria-label="Visits" class="aspect-square" />', [
        'config' => ['desktop' => ['label' => 'Desktop "<b>"', 'color' => 'red']],
        'data' => collect([3 => ['month' => 'January', 'desktop' => 186]]),
    ]);

    expect(chartAttribute($html, 'data-slot="chart"', 'data-options'))->toMatchArray([
        'config' => ['desktop' => ['label' => 'Desktop "<b>"']],
        'data' => [['month' => 'January', 'desktop' => 186]],
        'layout' => 'horizontal',
    ])->and($html)
        ->toContain('x-data="uiChart"')
        ->toContain('data-chart="chart-visits"')
        ->toContain('aria-label="Visits"')
        ->toContain('aspect-square')
        ->not->toContain('aspect-video');
});

test('chart writes the colors for the light and dark theme', function (): void {
    $html = Blade::render('<x-ui.chart-style id="chart-a" :config="$config" />', ['config' => [
        'desktop' => ['color' => 'var(--chart-1)'],
        'mobile' => ['theme' => ['light' => 'red', 'dark' => 'blue']],
        'visitors' => ['label' => 'Visitors'],
    ]]);

    expect(preg_replace('/\s+/', ' ', $html))
        ->toContain('<style> [data-chart="chart-a"] { --color-desktop: var(--chart-1); --color-mobile: red; }')
        ->toContain('.dark [data-chart="chart-a"] { --color-desktop: var(--chart-1); --color-mobile: blue; }')
        ->not->toContain('visitors');
});

test('chart colors cannot break out of the style element', function (): void {
    $html = Blade::render('<x-ui.chart-style id="a" :config="$config" />', ['config' => [
        'desktop' => ['color' => 'red;}</style><script>alert(1)</script>'],
    ]]);

    expect($html)->not->toContain('<script>')
        ->and(substr_count($html, '</style>'))->toBe(1);
});

test('chart without colors renders no style element', function (): void {
    expect(Blade::render('<x-ui.chart-style id="a" :config="[\'a\' => [\'label\' => \'A\']]" />'))->not->toContain('<style');
});

test('chart parts describe their options and callbacks', function (): void {
    $html = Blade::render('<x-ui.chart-axis dataKey="month" :tickLine="true" x-bind:tickFormat="(value) => value.slice(0, 3)" />');

    expect(chartAttribute($html, 'data-chart-part="axis"', 'data-options'))
        ->toMatchArray(['type' => 'x', 'dataKey' => 'month', 'tickLine' => true, 'axisLine' => false])
        ->and(chartAttribute($html, 'data-chart-part="axis"', 'data-bindings'))
        ->toBe(['tickFormat' => '(value) => value.slice(0, 3)']);
});

test('chart tooltip renders the chosen indicator', function (string $indicator, string $class): void {
    $html = Blade::render('<x-ui.chart-tooltip :indicator="$indicator" />', ['indicator' => $indicator]);

    expect($html)->toContain('data-slot="chart-tooltip-indicator"')->toContain($class);
})->with([['dot', 'h-2.5 w-2.5'], ['line', 'w-1'], ['dashed', 'border-dashed']]);

test('chart tooltip can hide the indicator', function (): void {
    expect(Blade::render('<x-ui.chart-tooltip hideIndicator />'))->not->toContain('data-slot="chart-tooltip-indicator"');
});

test('chart renders config icons and centered content', function (): void {
    $html = Blade::render(<<<'BLADE'
        <x-ui.chart :config="['desktop' => ['label' => 'Desktop', 'icon' => 'ui.kbd']]">
            <x-ui.chart-pie dataKey="visitors">Total</x-ui.chart-pie>
        </x-ui.chart>
    BLADE);

    expect($html)->toMatch('/<template data-chart-icon="desktop">\s*<kbd/')
        ->toMatch('/data-slot="chart-center"[^>]*>\s*Total/');
});
