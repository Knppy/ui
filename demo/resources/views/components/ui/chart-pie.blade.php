@props([
    'dataKey',
    'nameKey' => null,
    'innerRadius' => 0,
    'outerRadius' => null,
    'startAngle' => 0,
    'endAngle' => 360,
    'paddingAngle' => 0,
    'cornerRadius' => 0,
    'strokeWidth' => 1,
    'options' => [],
])

<x-ui.chart-part
    part="pie"
    :options="compact('dataKey', 'nameKey', 'innerRadius', 'outerRadius', 'startAngle', 'endAngle', 'paddingAngle', 'cornerRadius', 'strokeWidth', 'options')"
    :bindings="$attributes"
/>

@if ($slot->isNotEmpty())
    <x-ui.chart-center>{{ $slot }}</x-ui.chart-center>
@endif
