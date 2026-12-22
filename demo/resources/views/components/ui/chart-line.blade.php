@props([
    'dataKey',
    'type' => 'natural',
    'stroke' => null,
    'strokeWidth' => 2,
    'options' => [],
])

<x-ui.chart-part part="line" :options="compact('dataKey', 'type', 'stroke', 'strokeWidth', 'options')" :bindings="$attributes" />
