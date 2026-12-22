<x-browser-page>
    <x-ui.dialog>
        <x-ui.dialog-trigger><x-ui.button>Open outer</x-ui.button></x-ui.dialog-trigger>
        <x-ui.dialog-content :show-close-button="false">
            <x-ui.dialog-title>Outer</x-ui.dialog-title>
            <x-ui.dialog>
                <x-ui.dialog-trigger><x-ui.button>Open inner</x-ui.button></x-ui.dialog-trigger>
                <x-ui.dialog-content :show-close-button="false">
                    <x-ui.dialog-title>Inner</x-ui.dialog-title>
                    <x-ui.dialog-close><x-ui.button>Close inner</x-ui.button></x-ui.dialog-close>
                </x-ui.dialog-content>
            </x-ui.dialog>
            <x-ui.select>
                <x-ui.select-trigger aria-label="Fruit"><x-ui.select-value placeholder="Pick" /></x-ui.select-trigger>
                <x-ui.select-content><x-ui.select-item value="apple">Apple</x-ui.select-item></x-ui.select-content>
            </x-ui.select>
        </x-ui.dialog-content>
    </x-ui.dialog>

    <x-ui.drawer :dismissible="false">
        <x-ui.drawer-trigger><x-ui.button>Open drawer</x-ui.button></x-ui.drawer-trigger>
        <x-ui.drawer-content><x-ui.drawer-title>Fixed drawer</x-ui.drawer-title></x-ui.drawer-content>
    </x-ui.drawer>
</x-browser-page>
