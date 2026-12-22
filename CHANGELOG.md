# Release Notes

## [Unreleased](https://github.com/knppy/ui/compare/0.7.1...HEAD)

- Use the bundled registry for `@knppy` by default. Set `UI_REGISTRY_URL` to use a remote registry, with the bundled one as fallback.
- Ask before `ui:install` overwrites an existing `app.css` (requires `--force` without interaction), and create `resources/css` when it is missing.
- Resolve every component before `ui:add` writes files, so a failure leaves the project untouched.
- Limit `ui:add --overwrite` to the named components; their dependencies are kept.
- Require Laravel 12.9 or newer and declare the Illuminate, Prompts and simple-cache packages that are used directly.
- Merge Tailwind v4 classes correctly by switching to `tales-from-a-dev/tailwind-merge-php`. Code that resolves `TailwindMerge\TailwindMerge` must use `TalesFromADev\TailwindMerge\TailwindMerge`, and a prefix is now written without separator (`tw`).
- Keep merged classes in memory instead of the default cache store; set `UI_CACHE_STORE` to use one.
- Close only the topmost overlay with Escape, and keep a dialog open when a control inside it handles the key.
- Keep overlays nested in a dialog available to screen readers, and return focus to the trigger when a dialog closes.
- Move focus to the first control (or `[autofocus]` element) when a dialog or drawer opens, instead of sometimes to the dialog itself.
- Make menus and popovers usable with the keyboard inside a dialog, alert dialog, sheet or drawer, and return focus to the trigger when a popover closes with Escape.
- Activate menu items with Enter and Space, and close the whole menu and return focus to its trigger when an item in a submenu is chosen.
- Fix `select` and `combobox` picking the wrong option, or none, when used right after opening.
- Add the `theme` item (`$store.theme`), and hide `x-cloak` elements in the generated `app.css`.
- Clean up listeners and observers when components are removed from the page.
- Add the missing `separator` dependency of `button-group`.
- Reject registry items whose Composer or npm dependencies are not plain package names.

## [0.7.1](https://github.com/knppy/ui/compare/0.7.0...0.7.1) - 2026-12-22

<!-- Release notes generated using configuration in .github/release.yml at master -->
### What's Changed

#### Dependencies

* Bump prettier from 3.10.1 to 3.10.3 by @dependabot[bot] in https://github.com/Knppy/ui/pull/15

#### Other Changes

* Activate menu items with Enter and Space by @michaelbeers in https://github.com/Knppy/ui/pull/23

**Full Changelog**: https://github.com/Knppy/ui/compare/0.7.0...0.7.1

## [0.7.0](https://github.com/knppy/ui/compare/0.6.1...0.7.0) - 2026-12-22

<!-- Release notes generated using configuration in .github/release.yml at master -->
### What's Changed

#### Dependencies

* Bump prettier from 3.9.10 to 3.10.1 by @dependabot[bot] in https://github.com/Knppy/ui/pull/13
* Bump stefanzweifel/changelog-updater-action from 1.12.0 to 1.13.3 by @dependabot[bot] in https://github.com/Knppy/ui/pull/14

#### Other Changes

* Make ui:install and ui:add safe for existing projects by @michaelbeers in https://github.com/Knppy/ui/pull/17
* Use the bundled registry by default and require Laravel 12.9 by @michaelbeers in https://github.com/Knppy/ui/pull/18
* Fix Tailwind v4 merging and overlay behavior, add browser tests by @michaelbeers in https://github.com/Knppy/ui/pull/19
* Make menus and popovers usable inside dialogs by @michaelbeers in https://github.com/Knppy/ui/pull/21
* Correct docs, remove skeleton leftovers and pin workflow actions by @michaelbeers in https://github.com/Knppy/ui/pull/20
* Add chart component built on Unovis by @michaelbeers in https://github.com/Knppy/ui/pull/22

**Full Changelog**: https://github.com/Knppy/ui/compare/0.6.1...0.7.0

## [0.6.1](https://github.com/knppy/ui/compare/0.6.0...0.6.1) - 2026-11-11

<!-- Release notes generated using configuration in .github/release.yml at master -->
### What's Changed

#### Dependencies

* Bump shivammathur/setup-php from 2.37.2 to 2.40.0 by @dependabot[bot] in https://github.com/Knppy/ui/pull/11
* Bump prettier from 3.9.9 to 3.9.10 by @dependabot[bot] in https://github.com/Knppy/ui/pull/12

**Full Changelog**: https://github.com/Knppy/ui/compare/0.6.0...0.6.1

## [0.6.0](https://github.com/knppy/ui/releases/tag/0.6.0) - 2026-10-10

- Add a component registry: components are copied into your project from `registry/` (shadcn style) instead of being served from the package.
- Add `ui:install` to create `components.json` and the Tailwind v4 `resources/css/app.css` theme.
- Add `ui:add` to install components (`@namespace/name`, `--overwrite`, `--skip-packages`) along with their registry, Composer and npm dependencies.
- Add `ui:add --all` and an interactive component search when no names are given.
- Add `ui:list` to list the items a registry offers (reads `registry.json`).
- Add `registry:js` files, the `js` alias and per-component Alpine modules that register themselves through the `alpine` loader.
- Bundle the registry (`registry/r`) as an offline fallback for `@knppy`; disable with `UI_REGISTRY_FALLBACK=false`.
- Add `composer registry:build` to regenerate `registry/r` from `registry/`.
- Remove the `@uiScripts` directive, the `/ui/ui.js` route and the bundled `dist/ui.js`; import the generated `resources/js/ui.js` loader instead.
- Remove the `ui-lang` publish tag.
- Only publish the config file: the `ui` and `ui-config` tags remain.

<!-- Release notes generated using configuration in .github/release.yml at master -->
**Full Changelog**: https://github.com/Knppy/ui/commits/0.6.0
