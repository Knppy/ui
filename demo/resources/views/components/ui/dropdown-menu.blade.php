@props(['open' => false])

<span
    x-data="uiDropdownMenu(@js($open))"
    x-modelable="open"
    data-slot="dropdown-menu"
    {{ $attributes->twMerge(['class' => 'contents']) }}
>
    {{ $slot }}
</span>
