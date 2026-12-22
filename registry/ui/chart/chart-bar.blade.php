@props([
    'dataKey',
    'fill' => null,
    'radius' => 4,
    'stackId' => null,
    'options' => [],
])

<x-ui.chart-part part="bar" :options="compact('dataKey', 'fill', 'radius', 'stackId', 'options')" :bindings="$attributes" />
