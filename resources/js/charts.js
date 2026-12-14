import {
    ArcElement,
    CategoryScale,
    Chart,
    DoughnutController,
    Filler,
    Legend,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
} from 'chart.js';

Chart.register(
    LineController,
    LineElement,
    PointElement,
    DoughnutController,
    ArcElement,
    CategoryScale,
    LinearScale,
    Filler,
    Tooltip,
    Legend
);

window.Chart = Chart;

function getChartPalette(theme) {
    const isDark = theme === 'dark';

    return {
        text: isDark ? '#B8AED6' : '#6B608E',
        grid: isDark ? '#2D2452' : '#ECE6FA',
        tooltipBackground: isDark ? '#1E183C' : '#FFFFFF',
        tooltipText: isDark ? '#F6F3FF' : '#231942',
        doughnutBorder: isDark ? '#181331' : '#FFFFFF',
        primaryLine: isDark ? '#A78BFA' : '#7C4DFF',
        primaryArea: isDark ? 'rgba(167, 139, 250, 0.16)' : 'rgba(124, 77, 255, 0.14)',
    };
}

export function updateChartTheme(theme) {
    const colors = getChartPalette(theme);

    Chart.defaults.color = colors.text;
    Chart.defaults.borderColor = colors.grid;
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    if (Chart.defaults.scale?.grid) {
        Chart.defaults.scale.grid.color = colors.grid;
    }
    if (Chart.defaults.scale?.ticks) {
        Chart.defaults.scale.ticks.color = colors.text;
    }

    if (Chart.defaults.plugins?.tooltip) {
        Chart.defaults.plugins.tooltip.backgroundColor = colors.tooltipBackground;
        Chart.defaults.plugins.tooltip.titleColor = colors.tooltipText;
        Chart.defaults.plugins.tooltip.bodyColor = colors.tooltipText;
        Chart.defaults.plugins.tooltip.borderColor = colors.grid;
        Chart.defaults.plugins.tooltip.borderWidth = 1;
    }

    Object.values(Chart.instances).forEach((chart) => {
        chart.options.color = colors.text;

        if (chart.options.plugins?.legend) {
            chart.options.plugins.legend.labels = {
                ...chart.options.plugins.legend.labels,
                color: colors.text,
            };
        }

        if (chart.options.scales) {
            Object.values(chart.options.scales).forEach((scale) => {
                scale.ticks = { ...scale.ticks, color: colors.text };
                scale.grid = { ...scale.grid, color: colors.grid };
                if (scale.title) {
                    scale.title.color = colors.text;
                }
            });
        }

        if (chart.config.type === 'doughnut') {
            chart.data.datasets.forEach((dataset) => {
                dataset.borderColor = colors.doughnutBorder;
            });
        }

        chart.update('none');
    });
}

export function initCharts(initialTheme) {
    updateChartTheme(initialTheme);
    const palette = getChartPalette(initialTheme);
    const fastAnimation = { duration: 320 };

    // 1. Reports: Income vs Expense Trend Chart
    const chartCanvas = document.getElementById('incomeExpenseChart');

    if (chartCanvas) {
        const incomeData = JSON.parse(chartCanvas.dataset.income || '[]');
        const expenseData = JSON.parse(chartCanvas.dataset.expense || '[]');
        const customLabels = chartCanvas.dataset.labels ? JSON.parse(chartCanvas.dataset.labels) : null;
        const labels = customLabels || incomeData.map((_, index) => `Tgl ${index + 1}`);

        new Chart(chartCanvas, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.12)',
                        fill: true,
                        tension: 0.4,
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        borderColor: '#F43F5E',
                        backgroundColor: 'rgba(244, 63, 94, 0.12)',
                        fill: true,
                        tension: 0.4,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: fastAnimation,
                interaction: { intersect: false, mode: 'index' },
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true } },
            },
        });
    }

    // 2. Reports: Expense Category Doughnut Chart
    const categoryCanvas = document.getElementById('expenseCategoryChart');

    if (categoryCanvas) {
        const categoryLabels = JSON.parse(categoryCanvas.dataset.labels || '[]');
        const categoryValues = JSON.parse(categoryCanvas.dataset.values || '[]');
        const categoryColors = [
            '#7C4DFF', '#65D5F2', '#10B981', '#F59E0B', '#F43F5E',
            '#A879ED', '#3B82F6', '#EC4899', '#14B8A6', '#F97316',
        ];
        const rupiahFormatter = new Intl.NumberFormat('id-ID');

        new Chart(categoryCanvas, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [
                    {
                        data: categoryValues,
                        backgroundColor: categoryLabels.map(
                            (_, index) => categoryColors[index % categoryColors.length]
                        ),
                        borderWidth: 2,
                        borderColor: palette.doughnutBorder,
                        hoverOffset: 8,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: fastAnimation,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: (context) =>
                                `${context.label}: Rp ${rupiahFormatter.format(context.parsed)}`,
                        },
                    },
                },
                cutout: '65%',
            },
        });
    }

    // 3. Admin: Transaction Activity Chart
    const adminTransactionCanvas = document.getElementById('adminTransactionChart');

    if (adminTransactionCanvas) {
        const labels = JSON.parse(adminTransactionCanvas.dataset.labels || '[]');
        const values = JSON.parse(adminTransactionCanvas.dataset.values || '[]');

        new Chart(adminTransactionCanvas, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Transactions',
                        data: values,
                        borderColor: palette.primaryLine,
                        backgroundColor: palette.primaryArea,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: fastAnimation,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                    },
                },
            },
        });
    }

    // 4. User Dashboard: Financial Overview Chart
    const dashboardOverviewCanvas = document.getElementById('dashboardOverviewChart');

    if (dashboardOverviewCanvas) {
        const labels = JSON.parse(dashboardOverviewCanvas.dataset.labels || '[]');
        const incomeData = JSON.parse(dashboardOverviewCanvas.dataset.income || '[]');
        const expenseData = JSON.parse(dashboardOverviewCanvas.dataset.expense || '[]');

        new Chart(dashboardOverviewCanvas, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: incomeData,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.14)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                    },
                    {
                        label: 'Pengeluaran',
                        data: expenseData,
                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, 0.14)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: fastAnimation,
                interaction: { intersect: false, mode: 'index' },
                plugins: { legend: { position: 'top' } },
                scales: { y: { beginAtZero: true } },
            },
        });
    }
}
