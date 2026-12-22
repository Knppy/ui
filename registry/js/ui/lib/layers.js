// Open overlays, in the order they were opened.
const layers = [];

const handleEscape = (event) => {
    // A control inside the layer (a select, menu, ...) already handled the key.
    if (event.key !== 'Escape' || event.defaultPrevented || !layers.length) {
        return;
    }

    event.preventDefault();
    layers.at(-1).close();
};

/**
 * Close a component with Escape while it is the topmost open layer.
 *
 * Call it from `init()` and call the returned function from `destroy()`.
 */
export function trackLayer(component, property, close) {
    const layer = { close };

    const remove = () => {
        const index = layers.indexOf(layer);

        if (index >= 0) {
            layers.splice(index, 1);
        }

        if (!layers.length) {
            window.removeEventListener('keydown', handleEscape);
        }
    };

    const update = (open) => {
        if (!open) {
            remove();
        } else if (!layers.includes(layer)) {
            layers.push(layer);
            window.addEventListener('keydown', handleEscape);
        }
    };

    component.$watch(property, update);
    update(component[property]);

    return remove;
}

// Content of the open modals.
const modals = new Set();

/**
 * Whether an element is inside a root, following teleported content back to its template.
 */
const belongsTo = (root, element) => {
    for (let node = element; node; node = node._x_teleportBack ?? node.parentElement) {
        if (node === root) {
            return true;
        }
    }

    return false;
};

/**
 * Whether an element is inside an open modal, or in an overlay teleported out of it.
 */
export const insideModal = (element) => [...modals].some((modal) => belongsTo(modal, element));

/**
 * Hide everything outside a modal from assistive technology, except overlays
 * that were teleported out of it (a nested dialog, select, menu, ...).
 *
 * Returns a function that makes the hidden elements available again.
 */
export function hideOutside(modal) {
    const hidden = [];

    for (let node = modal; node?.parentElement && node !== document.body; node = node.parentElement) {
        [...node.parentElement.children].forEach((sibling) => {
            if (sibling !== node && !sibling.hasAttribute('aria-hidden') && !belongsTo(modal, sibling)) {
                sibling.setAttribute('aria-hidden', 'true');
                hidden.push(sibling);
            }
        });
    }

    return () => hidden.splice(0).forEach((element) => element.removeAttribute('aria-hidden'));
}

/**
 * Hide everything outside a modal for as long as a property is true, and let
 * focus move to the overlays that were teleported out of it.
 *
 * Call it from `init()` and call the returned function from `destroy()`.
 */
export function trackModal(component, property, modal) {
    let restore = null;
    let content = null;

    const update = (open) => {
        restore?.();
        modals.delete(content);

        content = open ? modal() : null;
        restore = content ? hideOutside(content) : null;

        if (content) {
            modals.add(content);
            // `x-trap` asks this whether an element may have focus.
            content.contains = (element) => belongsTo(content, element);
        }
    };

    // The content is teleported after `init()`, so wait for it when initially open.
    component.$watch(property, update);
    component.$nextTick(() => update(component[property]));

    return () => update(false);
}
