@php($modal = request()->query('modal', 'dialog'))

<x-browser-page>
    <x-dynamic-component :component="'ui.'.$modal">
        <x-dynamic-component :component="'ui.'.$modal.'-trigger'">
            <x-ui.button>Open modal</x-ui.button>
        </x-dynamic-component>
        <x-dynamic-component :component="'ui.'.$modal.'-content'">
            <x-dynamic-component :component="'ui.'.$modal.'-title'">Modal</x-dynamic-component>

            <x-ui.dropdown-menu>
                <x-ui.dropdown-menu-trigger><x-ui.button>Actions</x-ui.button></x-ui.dropdown-menu-trigger>
                <x-ui.dropdown-menu-content aria-label="Actions menu">
                    <x-ui.dropdown-menu-item>Copy</x-ui.dropdown-menu-item>
                    <x-ui.dropdown-menu-sub>
                        <x-ui.dropdown-menu-sub-trigger>Share</x-ui.dropdown-menu-sub-trigger>
                        <x-ui.dropdown-menu-sub-content aria-label="Share menu">
                            <x-ui.dropdown-menu-item>Email</x-ui.dropdown-menu-item>
                            <x-ui.dropdown-menu-item>Message</x-ui.dropdown-menu-item>
                        </x-ui.dropdown-menu-sub-content>
                    </x-ui.dropdown-menu-sub>
                    <x-ui.dropdown-menu-item>Paste</x-ui.dropdown-menu-item>
                </x-ui.dropdown-menu-content>
            </x-ui.dropdown-menu>

            <x-ui.context-menu>
                <x-ui.context-menu-trigger>Context area</x-ui.context-menu-trigger>
                <x-ui.context-menu-content>
                    <x-ui.context-menu-item>Rename</x-ui.context-menu-item>
                    <x-ui.context-menu-item>Delete</x-ui.context-menu-item>
                </x-ui.context-menu-content>
            </x-ui.context-menu>

            <x-ui.menubar>
                <x-ui.menubar-menu value="file">
                    <x-ui.menubar-trigger>File</x-ui.menubar-trigger>
                    <x-ui.menubar-content>
                        <x-ui.menubar-item>New</x-ui.menubar-item>
                        <x-ui.menubar-item>Save</x-ui.menubar-item>
                    </x-ui.menubar-content>
                </x-ui.menubar-menu>
                <x-ui.menubar-menu value="edit">
                    <x-ui.menubar-trigger>Edit</x-ui.menubar-trigger>
                    <x-ui.menubar-content>
                        <x-ui.menubar-item>Undo</x-ui.menubar-item>
                        <x-ui.menubar-item>Redo</x-ui.menubar-item>
                    </x-ui.menubar-content>
                </x-ui.menubar-menu>
            </x-ui.menubar>

            <x-ui.popover>
                <x-ui.popover-trigger><x-ui.button>Filter</x-ui.button></x-ui.popover-trigger>
                <x-ui.popover-content>
                    <x-ui.input aria-label="Name" />
                    <x-ui.input aria-label="City" />
                </x-ui.popover-content>
            </x-ui.popover>

            <x-ui.button>Last</x-ui.button>
        </x-dynamic-component>
    </x-dynamic-component>
</x-browser-page>
