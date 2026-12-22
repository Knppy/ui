@props([
    'type' => 'x',
    'dataKey' => null,
    'tickLine' => false,
    'axisLine' => false,
    'tickMargin' => 10,
    'tickCount' => 5,
    'options' => [],
])

<x-ui.chart-part
    part="axis"
    :options="compact('type', 'dataKey', 'tickLine', 'axisLine', 'tickMargin', 'tickCount', 'options')"
    :bindings="$attributes"
/>
