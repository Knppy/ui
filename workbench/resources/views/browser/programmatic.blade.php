@php($modal = request()->query('modal', 'dialog'))

{{-- A modal opened and closed through its state, like with wire:model. --}}
<x-browser-page>
    <div x-data="{ show: false }">
        <x-ui.button x-on:click="show = true">Open from outside</x-ui.button>

        <x-dynamic-component :component="'ui.'.$modal" x-model="show">
            @if (request()->boolean('trigger'))
                <x-dynamic-component :component="'ui.'.$modal.'-trigger'">
                    <x-ui.button>Open modal</x-ui.button>
                </x-dynamic-component>
            @endif

            <x-dynamic-component :component="'ui.'.$modal.'-content'">
                <x-dynamic-component :component="'ui.'.$modal.'-title'">Modal</x-dynamic-component>
                <x-ui.button x-on:click="show = false">Save</x-ui.button>
            </x-dynamic-component>
        </x-dynamic-component>
    </div>
</x-browser-page>
