{{-- Placed over the canvas by the Alpine module, so it stays centered when a legend takes up space. --}}
<div
    data-slot="chart-center"
    {{ $attributes->twMerge(['class' => 'pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center']) }}
>
    {{ $slot }}
</div>
