@props(['open' => false])

<div
    x-data="uiDialog(@js($open))"
    x-modelable="open"
    data-slot="alert-dialog"
    {{ $attributes }}
>
    {{ $slot }}
</div>
