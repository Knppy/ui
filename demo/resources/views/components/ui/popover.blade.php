@props(['open' => false])

<span
    x-data="uiPopover(@js($open))"
    x-modelable="open"
    data-slot="popover"
    {{ $attributes }}
>
    {{ $slot }}
</span>
