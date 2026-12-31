import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

// Validated categorical palette (dataviz skill, light surface).
export const CHART_COLORS = [
    '#257de0',
    '#f47230',
    '#00b894',
    '#f2a600',
    '#ee7fac',
    '#008a17',
    '#6a4ce2',
    '#ec4647',
];

const TEXT_SECONDARY = '#666666';
const GRIDLINE = '#e7e7e7';

const numberFormatter = new Intl.NumberFormat('id-ID');

const toNumber = (value) => {
    const number = Number(value);

    return Number.isFinite(number) ? number : 0;
};

const buildConfig = (config) => {
    const columns = Array.isArray(config.columns) ? config.columns : [];
    const rows = Array.isArray(config.rows) ? config.rows : [];
    const labels = rows.map((row) => String(row[0] ?? ''));
    const seriesNames = columns.slice(1);
    const type = config.type ?? 'bar';

    if (type === 'pie') {
        return {
            type: 'pie',
            data: {
                labels,
                datasets: [{
                    label: seriesNames[0] ?? '',
                    data: rows.map((row) => toNumber(row[1])),
                    backgroundColor: labels.map((_, index) => CHART_COLORS[index % CHART_COLORS.length]),
                    borderColor: '#ffffff',
                    borderWidth: 2,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { color: TEXT_SECONDARY } },
                    tooltip: { callbacks: { label: (item) => `${item.label}: ${numberFormatter.format(item.parsed)}` } },
                },
            },
        };
    }

    const isHorizontal = type === 'bar-horizontal';
    const chartType = type === 'line' ? 'line' : 'bar';

    const datasets = seriesNames.map((name, index) => {
        const color = CHART_COLORS[index % CHART_COLORS.length];

        return {
            label: String(name),
            data: rows.map((row) => toNumber(row[index + 1])),
            backgroundColor: chartType === 'line' ? 'transparent' : color,
            borderColor: color,
            borderWidth: 2,
            borderRadius: chartType === 'bar' ? 4 : 0,
            tension: 0.3,
            pointRadius: chartType === 'line' ? 3 : 0,
            fill: false,
        };
    });

    return {
        type: chartType,
        data: { labels, datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: isHorizontal ? 'y' : 'x',
            plugins: {
                legend: { display: datasets.length > 1, position: 'bottom', labels: { color: TEXT_SECONDARY } },
                tooltip: { callbacks: { label: (item) => `${item.dataset.label}: ${numberFormatter.format(item.parsed[isHorizontal ? 'x' : 'y'])}` } },
            },
            scales: {
                x: { ticks: { color: TEXT_SECONDARY }, grid: { color: GRIDLINE } },
                y: { ticks: { color: TEXT_SECONDARY }, grid: { color: GRIDLINE }, beginAtZero: true },
            },
        },
    };
};

/**
 * Render every `<canvas data-chart>` found under `root` with Chart.js.
 */
export function renderCharts(root = document) {
    root.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        if (canvas.chartInstance) {
            canvas.chartInstance.destroy();
            canvas.chartInstance = null;
        }

        let config;

        try {
            config = JSON.parse(canvas.dataset.chart);
        } catch {
            return;
        }

        canvas.chartInstance = new Chart(canvas, buildConfig(config));
    });
}
