@props(['open' => false])

<div
    x-data="uiDialog(@js($open))"
    x-modelable="open"
    data-slot="sheet"
    {{ $attributes }}
>
    {{ $slot }}
</div>
