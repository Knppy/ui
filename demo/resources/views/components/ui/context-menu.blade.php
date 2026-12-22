@props(['open' => false])

<span
    x-data="uiContextMenu(@js($open))"
    x-modelable="open"
    x-on:resize.window="if (open) positionContent();"
    data-slot="context-menu"
    {{ $attributes->twMerge(['class' => 'contents']) }}
>
    {{ $slot }}
</span>
