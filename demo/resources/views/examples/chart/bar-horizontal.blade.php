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

<x-ui.chart :config="$config" :data="$data" layout="vertical" aria-label="Desktop visitors per month" class="min-h-[200px] w-full">
    <x-ui.chart-axis type="y" dataKey="month" x-bind:tickFormat="(value) => value.slice(0, 3)" />
    <x-ui.chart-bar dataKey="desktop" :radius="5" />
    <x-ui.chart-tooltip hideLabel :cursor="false" />
</x-ui.chart>
