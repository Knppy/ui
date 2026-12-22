@props([
    'dataKey',
    'nameKey' => null,
    'innerRadius' => 30,
    'outerRadius' => null,
    'startAngle' => 0,
    'endAngle' => 360,
    'cornerRadius' => 0,
    'background' => true,
    'max' => null,
    'options' => [],
])

<x-ui.chart-part
    part="radial"
    :options="compact('dataKey', 'nameKey', 'innerRadius', 'outerRadius', 'startAngle', 'endAngle', 'cornerRadius', 'background', 'max', 'options')"
    :bindings="$attributes"
/>

@if ($slot->isNotEmpty())
    <x-ui.chart-center>{{ $slot }}</x-ui.chart-center>
@endif
