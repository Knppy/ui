import { anchor } from '@alpinejs/anchor';
import { use } from './lib/plugins.js';
import { insideModal, trackLayer } from './lib/layers.js';

const tabbable = (content) => [...content.querySelectorAll('a[href], button, input, select, textarea, [contenteditable], [tabindex]')]
    .filter((element) => element.tabIndex >= 0 && !element.matches(':disabled') && element.checkVisibility());

const popover = (open = false) => ({
    open,
    trigger: null,
    content: null,
    releaseLayer: null,
    init() {
        this.releaseLayer = trackLayer(this, 'open', () => this.close());
    },
    destroy() {
        this.releaseLayer();
    },
    close(restoreFocus = true) {
        if (!this.open) {
            return;
        }

        this.open = false;

        if (restoreFocus) {
            this.$nextTick(() => this.trigger?.focus());
        }
    },
    registerTrigger(trigger) {
        this.trigger = trigger;
        trigger?.setAttribute('aria-haspopup', 'dialog');

        if (trigger instanceof HTMLButtonElement && !trigger.hasAttribute('type')) {
            trigger.type = 'button';
        }
    },
    registerContent(content) {
        this.content = content;
    },
    toggle() {
        this.open = !this.open;
    },
    // A modal keeps Tab inside itself, so move into the popover and loop there.
    handleTab(event) {
        if (!this.open || !this.content || !insideModal(this.content)) {
            return;
        }

        const controls = tabbable(this.content);
        const inContent = this.content.contains(event.target);
        const edge = event.shiftKey ? controls[0] : controls.at(-1);

        if (!controls.length || (inContent ? event.target !== edge : event.shiftKey)) {
            return;
        }

        event.preventDefault();
        (event.shiftKey ? controls.at(-1) : controls[0]).focus();
    },
});

export default function (Alpine) {
    use(Alpine, anchor);
    Alpine.data('uiPopover', popover);
}
