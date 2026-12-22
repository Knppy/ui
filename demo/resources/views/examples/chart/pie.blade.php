@php
    $data = [
        ['browser' => 'chrome', 'visitors' => 275],
        ['browser' => 'safari', 'visitors' => 200],
        ['browser' => 'firefox', 'visitors' => 287],
        ['browser' => 'edge', 'visitors' => 173],
        ['browser' => 'other', 'visitors' => 190],
    ];
    $config = [
        'visitors' => ['label' => 'Visitors'],
        'chrome' => ['label' => 'Chrome', 'color' => 'var(--chart-1)'],
        'safari' => ['label' => 'Safari', 'color' => 'var(--chart-2)'],
        'firefox' => ['label' => 'Firefox', 'color' => 'var(--chart-3)'],
        'edge' => ['label' => 'Edge', 'color' => 'var(--chart-4)'],
        'other' => ['label' => 'Other', 'color' => 'var(--chart-5)'],
    ];
@endphp

<x-ui.chart :config="$config" :data="$data" aria-label="Visitors per browser" class="mx-auto aspect-square w-full max-w-[250px]">
    <x-ui.chart-pie dataKey="visitors" nameKey="browser" :innerRadius="60" :strokeWidth="5">
        <span class="text-3xl font-bold text-foreground">{{ number_format(collect($data)->sum('visitors')) }}</span>
        <span class="text-muted-foreground">Visitors</span>
    </x-ui.chart-pie>
    <x-ui.chart-tooltip hideLabel />
</x-ui.chart>
