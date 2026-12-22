@props([
    'indicator' => 'dot',
    'hideLabel' => false,
    'hideIndicator' => false,
    'labelKey' => null,
    'nameKey' => null,
    'labelClass' => '',
    'cursor' => true,
    'defaultIndex' => null,
])

@php
    $bindings = collect($attributes->whereStartsWith('x-bind:')->getAttributes())->mapWithKeys(fn ($value, $key) => [substr($key, 7) => $value]);
@endphp

<div
    x-cloak
    x-show="tooltip"
    role="status"
    aria-live="polite"
    data-slot="chart-tooltip"
    data-chart-part="tooltip"
    data-options="{{ json_encode(compact('indicator', 'hideLabel', 'labelKey', 'nameKey', 'cursor', 'defaultIndex'), JSON_THROW_ON_ERROR) }}"
    data-bindings="{{ json_encode((object) $bindings->all(), JSON_THROW_ON_ERROR) }}"
    {{ $attributes->whereDoesntStartWith('x-bind:')->twMerge(['class' => 'pointer-events-none absolute top-0 left-0 z-10 grid min-w-[8rem] items-start gap-1.5 rounded-lg border border-border/50 bg-background px-2.5 py-1.5 text-xs shadow-xl']) }}
>
    <template x-if="tooltip?.label && ! tooltip.nestLabel">
        <div data-slot="chart-tooltip-label" class="{{ \Illuminate\Support\Arr::toCssClasses(['font-medium', $labelClass]) }}" x-effect="$el.replaceChildren(...[tooltip?.label ?? ''].flat())"></div>
    </template>
    <div class="grid gap-1.5">
        <template x-for="(item, index) in tooltip?.items ?? []" x-bind:key="index">
            <div
                data-slot="chart-tooltip-item"
                @class([
                    'flex w-full flex-wrap items-stretch gap-2 [&>svg]:h-2.5 [&>svg]:w-2.5 [&>svg]:text-muted-foreground',
                    'items-center' => $indicator === 'dot',
                ])
            >
                <template x-if="item.formatted !== null">
                    <div class="contents" x-effect="$el.replaceChildren(...[item.formatted].flat())"></div>
                </template>
                <template x-if="item.formatted === null && item.icon">
                    <span class="[&>svg]:h-2.5 [&>svg]:w-2.5 [&>svg]:text-muted-foreground" x-init="$el.replaceChildren(icon(item.icon))"></span>
                </template>
                @unless ($hideIndicator)
                    <template x-if="item.formatted === null && ! item.icon">
                        <div
                            data-slot="chart-tooltip-indicator"
                            @class([
                                'shrink-0 rounded-[2px] border-(--color-border) bg-(--color-bg)',
                                'h-2.5 w-2.5' => $indicator === 'dot',
                                'w-1' => $indicator === 'line',
                                'w-0 border-[1.5px] border-dashed bg-transparent' => $indicator === 'dashed',
                            ])
                            @if ($indicator === 'dashed') x-bind:class="{ 'my-0.5': tooltip?.nestLabel }" @endif
                            x-bind:style="{ '--color-bg': item.color, '--color-border': item.color }"
                        ></div>
                    </template>
                @endunless
                <template x-if="item.formatted === null">
                    <div class="flex flex-1 justify-between leading-none" x-bind:class="tooltip?.nestLabel ? 'items-end' : 'items-center'">
                        <div class="grid gap-1.5">
                            <template x-if="tooltip?.label && tooltip.nestLabel">
                                <div data-slot="chart-tooltip-label" class="{{ \Illuminate\Support\Arr::toCssClasses(['font-medium', $labelClass]) }}" x-effect="$el.replaceChildren(...[tooltip?.label ?? ''].flat())"></div>
                            </template>
                            <span class="text-muted-foreground" x-text="item.label"></span>
                        </div>
                        <template x-if="item.value !== null">
                            <span class="font-mono font-medium text-foreground tabular-nums" x-text="item.value"></span>
                        </template>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>
