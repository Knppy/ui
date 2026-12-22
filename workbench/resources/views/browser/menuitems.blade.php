@php($menu = request()->query('menu', 'dropdown-menu'))

<x-browser-page>
    <style>
        /* The context menu relies on this Tailwind class for its position. */
        .fixed {
            position: fixed;
        }
    </style>

    <x-dynamic-component :component="'ui.'.$menu">
        <x-dynamic-component :component="$menu === 'menubar' ? 'ui.menubar-menu' : 'ui.'.$menu.'-portal'">
            <x-dynamic-component :component="'ui.'.$menu.'-trigger'" data-testid="trigger">
                @if ($menu === 'dropdown-menu')
                    <x-ui.button>Open</x-ui.button>
                @else
                    Open
                @endif
            </x-dynamic-component>
            <x-dynamic-component :component="'ui.'.$menu.'-content'">
                <x-dynamic-component :component="'ui.'.$menu.'-item'" onclick="log('Copy')">Copy</x-dynamic-component>
                <x-dynamic-component :component="'ui.'.$menu.'-item'" disabled onclick="log('Locked')">Locked</x-dynamic-component>
                <x-dynamic-component :component="'ui.'.$menu.'-checkbox-item'">Bold</x-dynamic-component>
                <x-dynamic-component :component="'ui.'.$menu.'-sub'">
                    <x-dynamic-component :component="'ui.'.$menu.'-sub-trigger'">Share</x-dynamic-component>
                    <x-dynamic-component :component="'ui.'.$menu.'-sub-content'">
                        <x-dynamic-component :component="'ui.'.$menu.'-item'" onclick="log('Email')">Email</x-dynamic-component>
                        <x-dynamic-component :component="'ui.'.$menu.'-radio-group'">
                            <x-dynamic-component :component="'ui.'.$menu.'-radio-item'" value="large">Large</x-dynamic-component>
                        </x-dynamic-component>
                        <x-dynamic-component :component="'ui.'.$menu.'-sub'">
                            <x-dynamic-component :component="'ui.'.$menu.'-sub-trigger'">More</x-dynamic-component>
                            <x-dynamic-component :component="'ui.'.$menu.'-sub-content'">
                                <x-dynamic-component :component="'ui.'.$menu.'-item'" onclick="log('Print')">Print</x-dynamic-component>
                            </x-dynamic-component>
                        </x-dynamic-component>
                    </x-dynamic-component>
                </x-dynamic-component>
            </x-dynamic-component>
        </x-dynamic-component>
    </x-dynamic-component>

    <script>
        window.clicks = [];
        window.log = (name) => window.clicks.push(name);
    </script>
</x-browser-page>
