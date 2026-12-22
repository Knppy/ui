import { nextId } from './lib/id.js';

const parse = (value) => JSON.parse(value || '{}');

// Get the config of a tooltip or legend item. The key can name a config entry
// directly, or a field of the item or its row that holds the name of one.
const getItemConfigKey = (config, item, key) => {
    const name = [item[key], item.payload?.[key]].find((value) => typeof value === 'string') ?? key;

    return name in config ? name : key;
};

const chart = (Alpine) => () => {
    // Kept out of the Alpine state: these must not become reactive proxies.
    const id = `chart-${nextId()}`;
    // `$root` is another element when a method is called from a nested x-data.
    let root = null;
    let renderer = null;
    let observer = null;
    let destroyed = false;
    let drawing = 0;

    return {
        config: {},
        data: [],
        layout: 'horizontal',
        margin: {},
        parts: [],
        active: null,
        tooltip: null,
        async init() {
            root = this.$root;
            this.read();
            this.$watch('data', () => this.draw());

            // Livewire morphs the attributes in place, or adds and removes parts.
            const isPart = (node) => node.nodeType === Node.ELEMENT_NODE && node.matches('[data-chart-part]');
            observer = new MutationObserver((mutations) => {
                const changed = mutations.some((mutation) => mutation.type === 'attributes' ||
                    [...mutation.addedNodes, ...mutation.removedNodes].some(isPart));

                if (changed) {
                    this.read(mutations.some((mutation) => mutation.target === root && mutation.type === 'attributes'));
                    this.draw(true);
                }
            });
            observer.observe(root, {
                attributeFilter: ['data-options', 'data-bindings'],
                childList: true,
                subtree: true,
            });

            await this.draw(true);

            const { defaultIndex } = this.part('tooltip') ?? {};

            if (Number.isInteger(defaultIndex) && ! destroyed) {
                this.activate(defaultIndex);
            }
        },
        destroy() {
            destroyed = true;
            observer?.disconnect();
            renderer?.destroy();
            renderer = null;
        },
        read(withData = true) {
            const { data, ...options } = parse(root.dataset.options);
            Object.assign(this, options);

            if (withData) {
                this.data = data;
            }

            this.parts = [...root.querySelectorAll('[data-chart-part]')].map((element) => ({
                part: element.dataset.chartPart,
                ...parse(element.dataset.options),
                // In an array, because Alpine calls an expression that is a function.
                ...Object.fromEntries(Object.entries(parse(element.dataset.bindings))
                    .map(([name, expression]) => [name, Alpine.evaluate(element, `[${expression}]`)[0]])),
            }));
        },
        part(name) {
            return this.parts.find((part) => part.part === name);
        },
        get radial() {
            return this.part('pie') ?? this.part('radial');
        },
        get series() {
            return this.parts
                .filter((part) => ['bar', 'line', 'area'].includes(part.part))
                .flatMap((part) => [part.dataKey].flat().map((dataKey) => ({
                    ...part,
                    dataKey,
                    color: part.stroke ?? part.fill ?? `var(--color-${dataKey})`,
                })));
        },
        async draw(rebuild = false) {
            // Only the library is loaded on demand, so pages without a chart do not download it.
            const drawingId = ++drawing;
            const { createChart } = await import('./lib/unovis.js');

            if (destroyed || (drawingId !== drawing && ! rebuild)) {
                return;
            }

            this.deactivate();
            this.placeCenter();

            const spec = Alpine.raw({
                id,
                layout: this.layout,
                margin: Alpine.raw(this.margin),
                data: Alpine.raw(this.data).map((row) => Alpine.raw(row)),
                parts: Alpine.raw(this.parts),
                series: this.series.map((series) => Alpine.raw(series)),
                radial: Alpine.raw(this.radial),
            });

            if (rebuild || ! renderer) {
                renderer?.destroy();
                renderer = createChart(this.$refs.mount, spec, {
                    onResize: () => {
                        this.deactivate();
                        this.placeCenter();
                    },
                    onHover: (index, event) => index === null ? this.deactivate() : this.activate(index, this.pointer(event)),
                });
            } else {
                renderer.update(spec);
            }

            await renderer.ready();
        },
        pointer(event) {
            const bounds = this.$refs.canvas.getBoundingClientRect();

            return { x: event.clientX - bounds.left, y: event.clientY - bounds.top };
        },
        handlePointer(event) {
            // Slices report their own hover, see onHover.
            if (this.radial || ! renderer) {
                return;
            }

            const pointer = this.pointer(event);
            const index = renderer.indexAt(pointer);

            index === null ? this.deactivate() : this.activate(index, pointer);
        },
        handleFocus() {
            if (! this.active && this.$refs.canvas.matches(':focus-visible')) {
                this.activate(0);
            }
        },
        handleKeydown(event) {
            const last = this.data.length - 1;
            const current = this.active?.index;
            const targets = {
                ArrowLeft: Math.max((current ?? 1) - 1, 0),
                ArrowRight: Math.min((current ?? -1) + 1, last),
                Home: 0,
                End: last,
            };

            if (event.key === 'Escape' && this.active) {
                event.stopPropagation();
                this.deactivate();
            } else if (event.key in targets) {
                event.preventDefault();
                this.activate(targets[event.key]);
            }
        },
        activate(index, pointer = null) {
            const options = this.part('tooltip');
            const row = this.data[index];
            const position = options && row && renderer?.locate(index);

            if (! position) {
                return this.deactivate();
            }

            this.active = {
                index,
                dots: position.dots,
                cursor: options.cursor ? position.cursor : null,
            };
            this.tooltip = this.tooltipContent(options, row);
            this.$nextTick(() => this.place({
                x: this.layout === 'vertical' || this.radial ? pointer?.x ?? position.x : position.x,
                y: pointer?.y ?? position.y,
            }));
        },
        deactivate() {
            this.active = null;
            this.tooltip = null;
        },
        // Put the tooltip next to the point, on the side where it fits.
        place({ x, y }) {
            const element = root.querySelector('[data-slot="chart-tooltip"]');

            if (! element || ! this.tooltip) {
                return;
            }

            const { canvas } = this.$refs;
            const offset = 10;
            const fit = (position, size, available) => Math.max(
                position + offset + size > available ? position - offset - size : position + offset,
                0,
            );

            const left = canvas.offsetLeft + fit(x, element.offsetWidth, canvas.offsetWidth);
            const top = canvas.offsetTop + fit(y, element.offsetHeight, canvas.offsetHeight);
            element.style.transform = `translate(${left}px, ${top}px)`;
        },
        // A legend takes up space next to the canvas, so center on the canvas itself.
        placeCenter() {
            const element = root.querySelector('[data-slot="chart-center"]');

            if (element) {
                const { offsetTop, offsetHeight } = this.$refs.canvas;
                Object.assign(element.style, { top: `${offsetTop}px`, bottom: 'auto', height: `${offsetHeight}px` });
            }
        },
        // The items at a row, in the shape Recharts passes to a tooltip.
        payload(row) {
            const { radial } = this;

            if (radial) {
                const name = row[radial.nameKey] ?? radial.dataKey;

                return [{ dataKey: radial.dataKey, name, value: row[radial.dataKey], payload: row, color: row.fill ?? `var(--color-${name})` }];
            }

            return this.series.map(({ dataKey, color }) => ({
                dataKey,
                name: dataKey,
                value: row[dataKey],
                payload: row,
                color: row.fill ?? color,
            }));
        },
        tooltipContent(options, row) {
            const payload = this.payload(row);
            const [first] = payload;
            const category = this.radial ? undefined : row[this.categoryKey];
            let label = null;

            if (first && ! options.hideLabel) {
                const key = options.labelKey ?? first.dataKey ?? first.name;
                label = ! options.labelKey && typeof category === 'string'
                    ? this.config[category]?.label ?? category
                    : this.config[getItemConfigKey(this.config, first, key)]?.label;
                label = options.labelFormatter ? options.labelFormatter(label, payload) : label;
            }

            return {
                label,
                nestLabel: payload.length === 1 && options.indicator !== 'dot',
                items: payload.map((item, index) => {
                    const key = getItemConfigKey(this.config, item, options.nameKey ?? item.name);

                    return {
                        label: this.config[key]?.label ?? item.name,
                        value: item.value == null ? null : item.value.toLocaleString(),
                        color: item.color,
                        icon: this.hasIcon(key) ? key : null,
                        formatted: options.formatter && item.value !== undefined
                            ? options.formatter(item.value, item.name, item, index, item.payload)
                            : null,
                    };
                }),
            };
        },
        get categoryKey() {
            const type = this.layout === 'vertical' ? 'y' : 'x';

            return this.parts.find((part) => part.part === 'axis' && part.type === type)?.dataKey;
        },
        legendItems(nameKey = null) {
            const payload = this.radial
                ? this.data.flatMap((row) => this.payload(row))
                : this.series.map(({ dataKey, color }) => ({ dataKey, name: dataKey, color }));

            return payload.map((item) => {
                const key = getItemConfigKey(this.config, item, nameKey ?? item.name);

                return { label: this.config[key]?.label, color: item.color, icon: this.hasIcon(key) ? key : null };
            });
        },
        iconTemplate(key) {
            return [...root.querySelectorAll('template[data-chart-icon]')].find((template) => template.dataset.chartIcon === key);
        },
        hasIcon(key) {
            return Boolean(this.iconTemplate(key));
        },
        icon(key) {
            return this.iconTemplate(key).content.cloneNode(true);
        },
    };
};

export default function (Alpine) {
    Alpine.data('uiChart', chart(Alpine));
}
