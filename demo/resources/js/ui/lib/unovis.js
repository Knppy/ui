// The parts are imported one by one, because the package's main entry also
// bundles its map components.
import { XYContainer } from '@unovis/ts/containers/xy-container/index';
import { SingleContainer } from '@unovis/ts/containers/single-container/index';
import { Area } from '@unovis/ts/components/area/index';
import { Axis } from '@unovis/ts/components/axis/index';
import { Donut } from '@unovis/ts/components/donut/index';
import { GroupedBar } from '@unovis/ts/components/grouped-bar/index';
import { Line } from '@unovis/ts/components/line/index';
import { RadialBar } from '@unovis/ts/components/radial-bar/index';
import { StackedBar } from '@unovis/ts/components/stacked-bar/index';

const curves = { monotone: 'monotoneX' };

const getDuration = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 600;

// Every option Unovis has can be set, with `:options` from PHP or `x-bind:` from JavaScript.
const known = new Set([
    'part', 'options', 'dataKey', 'nameKey', 'fill', 'stroke', 'strokeWidth', 'fillOpacity', 'gradient', 'radius',
    'stackId', 'type', 'tickLine', 'axisLine', 'tickMargin', 'tickCount', 'tickFormat', 'color', 'innerRadius',
    'outerRadius', 'startAngle', 'endAngle', 'paddingAngle', 'cornerRadius', 'background', 'max',
]);
const extra = (part) => ({
    ...part.options,
    ...Object.fromEntries(Object.entries(part).filter(([name]) => ! known.has(name))),
});

// Get round tick values that cover the data, always starting from zero.
const getTicks = (min, max, count) => {
    const raw = ((max - min) || 1) / Math.max(count - 1, 1);
    const magnitude = 10 ** Math.floor(Math.log10(raw));
    const step = [1, 1.5, 2, 2.5, 3, 4, 5, 6, 8, 10].find((factor) => factor * magnitude >= raw * 0.9999) * magnitude;
    const first = Math.floor(min / step);
    const last = Math.ceil(max / step - 0.0001);

    return Array.from({ length: Math.max(last - first, 1) + 1 }, (_, index) => Number(((first + index) * step).toPrecision(12)));
};

const createCartesianChart = (mount, initialSpec, { onResize }) => {
    const horizontal = initialSpec.layout === 'vertical';
    // Only the data changes in an update, other changes create a new chart.
    const { id, margin: chartMargin, parts, series: allSeries } = initialSpec;
    let { data } = initialSpec;
    let layout = null;

    // Group the series into the components Unovis draws them with.
    const bars = allSeries.filter((series) => series.part === 'bar');
    const areas = allSeries.filter((series) => series.part === 'area');
    const lines = allSeries.filter((series) => series.part === 'line');
    const stacks = Map.groupBy
        ? Map.groupBy(areas, (series, index) => series.stackId ?? index)
        : areas.reduce((groups, series, index) => {
            const key = series.stackId ?? index;

            return groups.set(key, [...(groups.get(key) ?? []), series]);
        }, new Map());
    const barsStacked = bars.some((series) => series.stackId);

    const base = (group) => ({
        duration: getDuration(),
        x: (row, index) => index,
        y: group.map((series) => (row) => row[series.dataKey]),
    });
    const gradientId = (series) => `${id}-fill-${allSeries.indexOf(series)}`;
    const areaFill = (series) => series.fill ?? `var(--color-${series.dataKey})`;

    const layers = [
        ...[...stacks.values()].map((group) => ({
            component: Area,
            config: {
                ...base(group),
                color: (_, index) => group[index].gradient ? `url(#${gradientId(group[index])})` : areaFill(group[index]),
                opacity: (_, index) => group[index].gradient ? 1 : group[index].fillOpacity,
                curveType: curves[group[0].type] ?? group[0].type,
                line: true,
                lineColor: (_, index) => group[index].color,
                lineWidth: group[0].strokeWidth,
                ...extra(group[0]),
            },
        })),
        ...(bars.length ? [{
            component: barsStacked ? StackedBar : GroupedBar,
            config: {
                ...base(bars),
                color: (row, index) => row.fill ?? bars[index].color,
                orientation: horizontal ? 'horizontal' : 'vertical',
                roundedCorners: bars[0].radius,
                ...(barsStacked ? { barPadding: 0.2 } : { groupPadding: 0.2, barPadding: 0.05 }),
                ...extra(bars[0]),
            },
        }] : []),
        ...lines.map((series) => ({
            component: Line,
            config: {
                ...base([series]),
                color: series.color,
                curveType: curves[series.type] ?? series.type,
                lineWidth: series.strokeWidth,
                ...extra(series),
            },
        })),
    ];

    const svgDefs = areas.filter((series) => series.gradient).map((series) => {
        const element = document.createElement('div');
        element.innerHTML = '<svg><linearGradient x1="0" y1="0" x2="0" y2="1"><stop offset="5%" stop-opacity="0.8"/><stop offset="95%" stop-opacity="0.1"/></linearGradient></svg>';
        const gradient = element.querySelector('linearGradient');
        gradient.id = gradientId(series);
        gradient.querySelectorAll('stop').forEach((stop) => stop.style.setProperty('stop-color', areaFill(series)));

        return gradient.outerHTML;
    }).join('');

    const getValues = () => {
        const stackedGroups = [...stacks.values(), ...(barsStacked ? [bars] : bars.map((series) => [series])), ...lines.map((series) => [series])];

        return data.flatMap((row) => stackedGroups.flatMap((group) => {
            const values = group.map((series) => Number(row[series.dataKey]) || 0);

            return [
                values.filter((value) => value > 0).reduce((sum, value) => sum + value, 0),
                values.filter((value) => value < 0).reduce((sum, value) => sum + value, 0),
            ];
        }));
    };

    const grid = parts.find((part) => part.part === 'grid');
    const getAxis = (type) => parts.find((part) => part.part === 'axis' && part.type === type);
    const categoryType = horizontal ? 'y' : 'x';

    const getAxisConfig = (type, ticks) => {
        const axis = getAxis(type);
        const isCategory = type === categoryType;
        const format = (value, index) => {
            const content = isCategory ? data[value]?.[axis.dataKey] : value;

            return String((axis.tickFormat ? axis.tickFormat(content, index) : isCategory ? content : content.toLocaleString()) ?? '');
        };

        return {
            duration: getDuration(),
            type,
            gridLine: Boolean(type === 'x' ? grid?.vertical : grid?.horizontal),
            tickLine: Boolean(axis?.tickLine),
            domainLine: Boolean(axis?.axisLine),
            tickPadding: axis ? axis.tickMargin : 0,
            tickSize: axis?.tickLine ? 6 : 0,
            tickValues: isCategory ? data.map((_, index) => index) : ticks,
            tickTextHideOverlapping: true,
            tickFormat: axis ? format : () => '',
            ...(axis ? extra(axis) : {}),
        };
    };

    const getConfigs = () => {
        const values = getValues();
        const count = getAxis(horizontal ? 'x' : 'y')?.tickCount ?? 5;
        const ticks = getTicks(Math.min(0, ...values), Math.max(0, ...values), count);

        return {
            x: getAxisConfig('x', ticks),
            y: getAxisConfig('y', ticks),
            container: {
                margin: { top: 5, right: 5, bottom: 5, left: 5, ...chartMargin },
                duration: getDuration(),
                svgDefs,
                [horizontal ? 'xDomain' : 'yDomain']: [ticks[0], ticks.at(-1)],
                // Give bars a full band each, so the outer ones keep their distance from the edge.
                ...(bars.length && data.length ? { [horizontal ? 'yDomain' : 'xDomain']: [-0.5, data.length - 0.5] } : {}),
                yDirection: horizontal ? 'south' : 'north',
                onRenderComplete: (svg, margin) => {
                    layout = { margin };
                },
            },
        };
    };

    const configs = getConfigs();
    const components = layers.map(({ component: Component, config }) => new Component(config));
    const xAxis = new Axis(configs.x);
    const yAxis = new Axis(configs.y);
    const container = new XYContainer(mount, { ...configs.container, components, xAxis, yAxis }, data);

    const categoryScale = () => horizontal ? components[0].yScale : components[0].xScale;
    const valueScale = () => horizontal ? components[0].xScale : components[0].yScale;
    const isReady = () => layout && components.length > 0 && data.length > 0;

    const resizeObserver = new ResizeObserver(onResize);
    resizeObserver.observe(mount);

    return {
        ready: () => new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve))),
        update(newSpec) {
            data = newSpec.data;
            const updated = getConfigs();
            xAxis.setConfig(updated.x);
            yAxis.setConfig(updated.y);
            container.update({ ...updated.container, components, xAxis, yAxis }, undefined, data);
        },
        indexAt({ x, y }) {
            if (! isReady()) {
                return null;
            }

            const { margin } = layout;

            if (x < margin.left || x > mount.clientWidth - margin.right || y < margin.top || y > mount.clientHeight - margin.bottom) {
                return null;
            }

            const position = horizontal ? y - margin.top : x - margin.left;

            return Math.min(Math.max(Math.round(categoryScale().invert(position)), 0), data.length - 1);
        },
        locate(index) {
            if (! isReady()) {
                return null;
            }

            const { margin } = layout;
            const width = mount.clientWidth - margin.left - margin.right;
            const height = mount.clientHeight - margin.top - margin.bottom;
            const size = horizontal ? height : width;
            const center = categoryScale()(index);
            const row = data[index];
            const dot = (value, color) => ({
                x: margin.left + center,
                y: margin.top + valueScale()(value),
                color,
            });

            const dots = [
                ...[...stacks.values()].flatMap((group) => {
                    let total = 0;

                    return group.map((series) => dot(total += Number(row[series.dataKey]) || 0, series.color));
                }),
                ...lines.filter((series) => row[series.dataKey] != null).map((series) => dot(row[series.dataKey], series.color)),
            ];

            let start = Math.round(center);
            let extent = 1;

            if (bars.length) {
                const step = data.length > 1 ? Math.abs(categoryScale()(1) - categoryScale()(0)) : size;
                start = Math.max(center - step / 2, 0);
                extent = Math.min(center + step / 2, size) - start;
            }

            const px = (value) => `${value}px`;

            return {
                x: margin.left + (horizontal ? width / 2 : center),
                y: margin.top + (horizontal ? center : height / 2),
                dots,
                cursor: {
                    type: bars.length ? 'band' : 'line',
                    style: horizontal
                        ? { left: px(margin.left), top: px(margin.top + start), width: px(width), height: px(extent) }
                        : { left: px(margin.left + start), top: px(margin.top), width: px(extent), height: px(height) },
                },
            };
        },
        destroy() {
            resizeObserver.disconnect();
            container.destroy();
            mount.replaceChildren();
        },
    };
};

const createRadialChart = (mount, initialSpec, { onResize, onHover }) => {
    let spec = initialSpec;
    const { radial } = initialSpec;
    const isPie = radial.part === 'pie';
    const Component = isPie ? Donut : RadialBar;
    const segment = Component.selectors[isPie ? 'segment' : 'bar'];

    // Recharts measures degrees counterclockwise from three o'clock, Unovis radians clockwise from twelve.
    const toRadians = (angle) => (90 - angle) * Math.PI / 180;

    const getConfig = () => {
        const available = Math.min(mount.clientWidth, mount.clientHeight) / 2;
        const outerRadius = Math.max(Math.min(radial.outerRadius ?? available * 0.8, available), 1);
        const innerRadius = Math.min(radial.innerRadius, outerRadius - 1);
        const band = (outerRadius - innerRadius) / Math.max(spec.data.length, 1);

        return {
            duration: getDuration(),
            value: (row) => Number(row[radial.dataKey]) || 0,
            color: (row) => row.fill ?? `var(--color-${row[radial.nameKey] ?? radial.dataKey})`,
            angleRange: [toRadians(radial.startAngle), toRadians(radial.endAngle)],
            cornerRadius: radial.cornerRadius,
            radius: outerRadius,
            events: {
                [segment]: {
                    pointermove: (arc, event) => onHover(arc.index, event),
                    pointerdown: (arc, event) => onHover(arc.index, event),
                    pointerleave: (arc, event) => onHover(null, event),
                },
            },
            ...(isPie ? {
                arcWidth: innerRadius > 0 ? outerRadius - innerRadius : 0,
                padAngle: radial.paddingAngle * Math.PI / 180,
                showBackground: false,
            } : {
                trackWidth: band * 0.8,
                trackPadding: band * 0.2,
                reverseOrder: true,
                showBackground: radial.background,
                ...(radial.max ? { maxValue: () => radial.max } : {}),
            }),
            ...extra(radial),
        };
    };

    if (isPie) {
        mount.style.setProperty('--vis-donut-segment-stroke-width', `${radial.strokeWidth}px`);
        mount.style.setProperty('--vis-donut-segment-stroke-color', 'var(--background)');
    }

    const component = new Component(getConfig());
    const container = new SingleContainer(mount, { component, duration: getDuration() }, spec.data);

    // The radii depend on the size of the chart.
    let size = `${mount.clientWidth}x${mount.clientHeight}`;
    const resizeObserver = new ResizeObserver(() => {
        const newSize = `${mount.clientWidth}x${mount.clientHeight}`;

        if (newSize !== size) {
            size = newSize;
            component.setConfig(getConfig());
            container.render(0);
            onResize();
        }
    });
    resizeObserver.observe(mount);

    return {
        ready: () => new Promise((resolve) => requestAnimationFrame(() => requestAnimationFrame(resolve))),
        update(newSpec) {
            spec = newSpec;
            component.setConfig(getConfig());
            container.setData(spec.data);
        },
        indexAt: () => null,
        locate(index) {
            const values = spec.data.map((row) => Number(row[radial.dataKey]) || 0);
            const { radius, trackWidth, trackPadding, arcWidth, angleRange: [start, end] } = getConfig();
            const total = values.reduce((sum, value) => sum + value, 0) || 1;
            const before = values.slice(0, index).reduce((sum, value) => sum + value, 0);
            const fraction = isPie
                ? (before + values[index] / 2) / total
                : values[index] / (radial.max ?? (Math.max(...values) || 1)) / 2;
            const distance = isPie
                ? radius - (arcWidth || radius) / 2
                : radius - (values.length - 1 - index) * (trackWidth + trackPadding) - trackWidth / 2;
            const angle = start + (end - start) * fraction;

            return {
                x: mount.clientWidth / 2 + Math.sin(angle) * distance,
                y: mount.clientHeight / 2 - Math.cos(angle) * distance,
                dots: [],
                cursor: null,
            };
        },
        destroy() {
            resizeObserver.disconnect();
            container.destroy();
            mount.replaceChildren();
        },
    };
};

/**
 * Draw a chart with Unovis. Everything around it (tooltip, cursor, legend) is Blade and Alpine.
 */
export const createChart = (mount, spec, callbacks) => spec.radial
    ? createRadialChart(mount, spec, callbacks)
    : createCartesianChart(mount, spec, callbacks);
