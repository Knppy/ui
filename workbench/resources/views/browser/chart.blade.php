@php
    $rows = [
        ['month' => 'January', 'desktop' => 186, 'mobile' => 80],
        ['month' => 'February', 'desktop' => 1305, 'mobile' => 200],
        ['month' => 'March', 'desktop' => 237, 'mobile' => 120],
    ];
    $config = [
        'desktop' => ['label' => 'Desktop', 'color' => 'rgb(255, 0, 0)'],
        'mobile' => ['label' => 'Mobile', 'theme' => ['light' => 'rgb(0, 0, 255)', 'dark' => 'rgb(0, 255, 0)']],
        'chrome' => ['label' => 'Chrome', 'color' => 'rgb(255, 0, 0)'],
        'safari' => ['label' => 'Safari', 'icon' => 'ui.kbd', 'color' => 'rgb(0, 0, 255)'],
    ];
@endphp

<x-browser-page>
    <style>
        [data-slot='chart'] { position: relative; width: 400px; }
        [data-slot='chart-canvas'] { position: relative; height: 200px; }
        [data-slot='chart-surface'] { position: absolute; inset: 0; }
        [data-slot='chart-tooltip'] { position: absolute; top: 0; left: 0; pointer-events: none; }
    </style>

    <div x-data="{ rows: @js($rows), shown: true }">
        <button type="button" x-on:click="rows = rows.slice(0, 2)">Filter</button>
        <button type="button" x-on:click="shown = false">Remove</button>
        <template x-if="shown">
            <x-ui.chart :config="$config" x-model="rows" aria-label="Bars">
                <x-ui.chart-grid />
                <x-ui.chart-axis dataKey="month" x-bind:tickFormat="(value) => value.slice(0, 3)" />
                <x-ui.chart-bar :dataKey="['desktop', 'mobile']" />
                <x-ui.chart-tooltip />
                <x-ui.chart-legend />
            </x-ui.chart>
        </template>
    </div>

    <x-ui.chart :config="$config" :data="$rows" aria-label="Areas">
        <x-ui.chart-axis dataKey="month" />
        <x-ui.chart-area dataKey="desktop" stackId="a" gradient />
        <x-ui.chart-area dataKey="mobile" stackId="a" gradient />
        <x-ui.chart-tooltip
            :defaultIndex="1"
            x-bind:labelFormatter="(label) => `Month: ${label}`"
            x-bind:formatter="(value, name) => `<b>${name}</b> ${value}`"
        />
    </x-ui.chart>

    <x-ui.chart
        :config="$config"
        :data="[['browser' => 'chrome', 'visitors' => 30], ['browser' => 'safari', 'visitors' => 10]]"
        aria-label="Pie"
    >
        <x-ui.chart-pie dataKey="visitors" nameKey="browser" />
        <x-ui.chart-tooltip hideLabel />
        <x-ui.chart-legend />
    </x-ui.chart>
</x-browser-page>
