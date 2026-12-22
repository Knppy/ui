@props([
    'id' => null,
    'config' => [],
    'data' => [],
    'layout' => 'horizontal',
    'margin' => [],
    'accessibilityLayer' => true,
])

@php
    $chartId = 'chart-'.($id ?? \Illuminate\Support\Str::random(8));
    $icons = collect($config)->map(fn (array $item): ?string => $item['icon'] ?? null)->filter();
    $options = [
        'config' => (object) collect($config)->map(fn (array $item): array => \Illuminate\Support\Arr::only($item, ['label']))->all(),
        'data' => collect($data)->values()->all(),
        'layout' => $layout,
        'margin' => (object) $margin,
    ];
@endphp

<div
    x-data="uiChart"
    x-modelable="data"
    data-slot="chart"
    data-chart="{{ $chartId }}"
    data-options="{{ json_encode($options, JSON_THROW_ON_ERROR) }}"
    @if ($id) id="{{ $id }}" @endif
    {{ $attributes->except('aria-label')->twMerge(['class' => 'relative flex aspect-video flex-col justify-center text-xs [--vis-axis-domain-color:var(--border)] [--vis-axis-grid-color:color-mix(in_oklab,var(--border)_50%,transparent)] [--vis-axis-tick-color:var(--border)] [--vis-axis-tick-label-color:var(--muted-foreground)] [--vis-axis-tick-label-font-size:12px] [--vis-donut-background-color:var(--muted)] [--vis-font-family:inherit] [--vis-radial-bar-background-color:var(--muted)]']) }}
>
    <x-ui.chart-style :id="$chartId" :config="$config" />

    <div
        x-ref="canvas"
        data-slot="chart-canvas"
        aria-label="{{ $attributes->get('aria-label', 'Chart') }}"
        @if ($accessibilityLayer)
            role="application"
            tabindex="0"
            x-on:keydown="handleKeydown($event)"
            x-on:focus="handleFocus()"
        @else
            role="img"
        @endif
        x-on:pointermove="handlePointer($event)"
        x-on:pointerdown="handlePointer($event)"
        x-on:pointerleave="deactivate()"
        x-on:blur="deactivate()"
        class="relative min-h-0 w-full flex-1 outline-hidden"
    >
        <div
            x-cloak
            x-show="active?.cursor"
            x-bind:style="active?.cursor?.style"
            x-bind:class="active?.cursor?.type === 'band' ? 'bg-muted' : 'bg-border'"
            data-slot="chart-cursor"
            class="pointer-events-none absolute"
        ></div>
        <div x-ref="mount" wire:ignore data-slot="chart-surface" class="absolute inset-0 [&>svg]:overflow-visible"></div>
        <template x-for="(dot, index) in active?.dots ?? []" x-bind:key="index">
            <span
                x-bind:style="{ left: `${dot.x}px`, top: `${dot.y}px`, backgroundColor: dot.color }"
                data-slot="chart-active-dot"
                class="pointer-events-none absolute size-2 -translate-x-1/2 -translate-y-1/2 rounded-full"
            ></span>
        </template>
    </div>

    @foreach ($icons as $key => $icon)
        <template data-chart-icon="{{ $key }}"><x-dynamic-component :component="$icon" /></template>
    @endforeach

    {{ $slot }}
</div>
