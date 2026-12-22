@props(['id', 'config' => []])

@php
    // Format: theme name => CSS selector
    $themes = ['light' => '', 'dark' => '.dark '];
    $colorConfig = collect($config)->filter(fn (array $item): bool => isset($item['theme']) || isset($item['color']));
    // Values end up in a <style> element, where HTML escaping does not apply.
    $clean = fn (string $value): string => str_replace([';', '{', '}', '<', '>'], '', $value);
@endphp

@if ($colorConfig->isNotEmpty())
    <style>
        @foreach ($themes as $theme => $prefix)
            {!! $prefix !!}[data-chart="{!! preg_replace('/[^\w-]/', '', $id) !!}"] {
                @foreach ($colorConfig as $key => $item)
                    @if ($color = $item['theme'][$theme] ?? $item['color'] ?? null)
                        --color-{!! $clean($key) !!}: {!! $clean($color) !!};
                    @endif
                @endforeach
            }
        @endforeach
    </style>
@endif
