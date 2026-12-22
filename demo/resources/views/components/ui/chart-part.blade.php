@props(['part', 'options' => [], 'bindings' => null])

{{-- Describes a part of the chart to the Alpine module. It renders nothing itself. --}}
<template
    data-chart-part="{{ $part }}"
    data-options="{{ json_encode((object) $options, JSON_THROW_ON_ERROR) }}"
    data-bindings="{{ json_encode((object) collect($bindings?->whereStartsWith('x-bind:')->getAttributes())->mapWithKeys(fn ($value, $key) => [substr($key, 7) => $value])->all(), JSON_THROW_ON_ERROR) }}"
></template>
