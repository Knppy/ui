@props(['delayDuration' => null])

<span
    x-data="uiTooltip(@js($delayDuration) ?? $data.uiTooltipDelay ?? 0)"
    data-slot="tooltip"
    {{ $attributes }}
>
    {{ $slot }}
</span>
