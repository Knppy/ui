<span
    x-init="registerTrigger($el.firstElementChild)"
    x-effect="trigger?.setAttribute('aria-expanded', open)"
    x-on:click="toggle()"
    x-on:keydown.tab="handleTab($event)"
    data-slot="popover-trigger"
    {{ $attributes->twMerge(['class' => 'contents']) }}
>
    {{ $slot }}
</span>
