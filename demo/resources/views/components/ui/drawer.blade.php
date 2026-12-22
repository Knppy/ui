@props([
    'open' => false,
    'direction' => 'bottom',
    'dismissible' => true,
])

<div
    x-data="uiDrawer(@js($open), @js($direction), @js($dismissible))"
    x-modelable="open"
    data-slot="drawer"
    {{ $attributes }}
>
    {{ $slot }}
</div>
