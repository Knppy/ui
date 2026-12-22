@props([
    'hideIcon' => false,
    'nameKey' => null,
    'verticalAlign' => 'bottom',
])

<div
    data-slot="chart-legend"
    {{ $attributes->twMerge(['class' => 'flex shrink-0 items-center justify-center gap-4 '.($verticalAlign === 'top' ? 'order-first pb-3' : 'pt-3')]) }}
>
    <template x-for="(item, index) in legendItems(@js($nameKey))" x-bind:key="index">
        <div data-slot="chart-legend-item" class="flex items-center gap-1.5 [&>svg]:h-3 [&>svg]:w-3 [&>svg]:text-muted-foreground">
            @unless ($hideIcon)
                <template x-if="item.icon">
                    <span class="[&>svg]:h-3 [&>svg]:w-3 [&>svg]:text-muted-foreground" x-init="$el.replaceChildren(icon(item.icon))"></span>
                </template>
            @endunless
            <template x-if="{{ $hideIcon ? 'true' : '! item.icon' }}">
                <div class="h-2 w-2 shrink-0 rounded-[2px]" x-bind:style="{ backgroundColor: item.color }"></div>
            </template>
            <span x-text="item.label"></span>
        </div>
    </template>
</div>
