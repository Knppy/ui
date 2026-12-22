<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Cache Store
    |--------------------------------------------------------------------------
    |
    | Merged classes are kept in memory, which is faster than most cache
    | stores. Set a store here to also share them between requests.
    |
    */
    'cache_store' => env('UI_CACHE_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Registries
    |--------------------------------------------------------------------------
    |
    | Registries that ui:add can pull components from, keyed by namespace
    | (use them as @namespace/component). A value is either a URL template
    | containing {name}, or a path to a local directory of {name}.json files.
    | A "registries" key in components.json is merged over these.
    |
    | Without a value, @knppy is the registry bundled with this package, so
    | components always match the installed version and work offline.
    |
    */
    'registries' => [
        '@knppy' => env('UI_REGISTRY_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Registry
    |--------------------------------------------------------------------------
    |
    | The registry used when a component is referenced without a namespace.
    |
    */
    'default_registry' => '@knppy',

    /*
    |--------------------------------------------------------------------------
    | Bundled Registry Fallback
    |--------------------------------------------------------------------------
    |
    | When @knppy points to a remote registry that is unavailable, fall back
    | to the one bundled with this package. Other registries never fall back.
    |
    */
    'fallback' => env('UI_REGISTRY_FALLBACK', true),

    /*
    |--------------------------------------------------------------------------
    | twMerge
    |--------------------------------------------------------------------------
    |
    | Options passed to tailwind-merge-php: extra class groups, a Tailwind
    | prefix (UI_MERGE_PREFIX, e.g. tw) and theme values, used when merging the
    | classes of components through Ui::classes() and twMerge().
    |
    */
    'twMerge' => [
        'classGroups' => [],
        'prefix' => env('UI_MERGE_PREFIX'),
        'theme' => [],
    ],
];
