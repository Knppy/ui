@php
    $data = [
        ['month' => 'January', 'desktop' => 186, 'mobile' => 80],
        ['month' => 'February', 'desktop' => 305, 'mobile' => 200],
        ['month' => 'March', 'desktop' => 237, 'mobile' => 120],
        ['month' => 'April', 'desktop' => 73, 'mobile' => 190],
        ['month' => 'May', 'desktop' => 209, 'mobile' => 130],
        ['month' => 'June', 'desktop' => 214, 'mobile' => 140],
    ];
    $config = [
        'desktop' => ['label' => 'Desktop', 'color' => 'var(--chart-1)'],
        'mobile' => ['label' => 'Mobile', 'color' => 'var(--chart-2)'],
    ];
@endphp

<x-ui.chart :config="$config" :data="$data" aria-label="Visitors per month" class="min-h-[200px] w-full">
    <x-ui.chart-grid />
    <x-ui.chart-axis dataKey="month" x-bind:tickFormat="(value) => value.slice(0, 3)" />
    <x-ui.chart-bar dataKey="desktop" stackId="a" />
    <x-ui.chart-bar dataKey="mobile" stackId="a" />
    <x-ui.chart-tooltip hideLabel />
    <x-ui.chart-legend />
</x-ui.chart>
