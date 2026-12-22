@props([
    'dataKey',
    'type' => 'natural',
    'fill' => null,
    'fillOpacity' => 0.4,
    'gradient' => false,
    'stroke' => null,
    'strokeWidth' => 1,
    'stackId' => null,
    'options' => [],
])

<x-ui.chart-part
    part="area"
    :options="compact('dataKey', 'type', 'fill', 'fillOpacity', 'gradient', 'stroke', 'strokeWidth', 'stackId', 'options')"
    :bindings="$attributes"
/>
