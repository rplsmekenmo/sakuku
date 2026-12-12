import Chart from 'chart.js/auto';
import '../css/aurora-dashboard.css';
import './bootstrap';
import { createIcons, icons } from 'lucide';

window.Chart = Chart;

// ========================================
// CHART THEME SYSTEM (AURORA LIGHT & DARK)
// ========================================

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

function updateChartTheme(theme) {
    const colors = getChartPalette(theme);

    Chart.defaults.color = colors.text;
    Chart.defaults.borderColor = colors.grid;
    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

    Chart.defaults.scale.grid.color = colors.grid;
    Chart.defaults.scale.ticks.color = colors.text;

    Chart.defaults.plugins.tooltip.backgroundColor = colors.tooltipBackground;
    Chart.defaults.plugins.tooltip.titleColor = colors.tooltipText;
    Chart.defaults.plugins.tooltip.bodyColor = colors.tooltipText;
    Chart.defaults.plugins.tooltip.borderColor = colors.grid;
    Chart.defaults.plugins.tooltip.borderWidth = 1;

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

        chart.update();
    });
}

// ========================================
// THEME TOGGLE SYSTEM
// ========================================

const themeToggle = document.getElementById('themeToggle');
const rootElement = document.documentElement;

function applyTheme(theme) {
    rootElement.setAttribute('data-theme', theme);
    localStorage.setItem('sakuku-theme', theme);

    if (themeToggle) {
        const icon = theme === 'dark' ? 'sun' : 'moon';
        themeToggle.innerHTML = `<i data-lucide="${icon}"></i>`;
        themeToggle.setAttribute(
            'aria-label',
            theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'
        );
        themeToggle.setAttribute(
            'title',
            theme === 'dark' ? 'Light Mode' : 'Dark Mode'
        );
        createIcons({ icons });
    }

    document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
        btn.classList.toggle('active', btn.dataset.themeChoice === theme);
    });

    updateChartTheme(theme);
}

const savedTheme = localStorage.getItem('sakuku-theme');
const initialTheme = savedTheme === 'dark' ? 'dark' : 'light';
applyTheme(initialTheme);

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const currentTheme = rootElement.getAttribute('data-theme');
        applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });
}

document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
    btn.addEventListener('click', () => {
        applyTheme(btn.dataset.themeChoice === 'dark' ? 'dark' : 'light');
    });
});

// ========================================
// LUCIDE ICONS
// ========================================

createIcons({ icons });

// ========================================
// MOBILE SLIDE-OVER DRAWER SIDEBAR
// ========================================

const sidebarEl = document.getElementById('appSidebar');
const sidebarBackdrop = document.getElementById('sidebarBackdrop');

function openSidebarDrawer() {
    if (!sidebarEl || !sidebarBackdrop) return;
    sidebarEl.classList.add('drawer-open');
    sidebarBackdrop.classList.add('active');
    document.body.classList.add('drawer-lock');
}

function closeSidebarDrawer() {
    if (!sidebarEl || !sidebarBackdrop) return;
    sidebarEl.classList.remove('drawer-open');
    sidebarBackdrop.classList.remove('active');
    document.body.classList.remove('drawer-lock');
}

document.querySelectorAll('[data-drawer-open]').forEach((btn) => {
    btn.addEventListener('click', openSidebarDrawer);
});

document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
    btn.addEventListener('click', closeSidebarDrawer);
});

if (sidebarBackdrop) {
    sidebarBackdrop.addEventListener('click', closeSidebarDrawer);
}

// ========================================
// MOBILE QUICK ADD POPUP
// ========================================

const quickAddBtn = document.getElementById('mobileQuickAddBtn');
const quickAddMenu = document.getElementById('mobileQuickAddMenu');

if (quickAddBtn && quickAddMenu) {
    quickAddBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = quickAddMenu.hasAttribute('hidden');
        if (isHidden) {
            quickAddMenu.removeAttribute('hidden');
            quickAddBtn.setAttribute('aria-expanded', 'true');
            quickAddBtn.classList.add('open');
        } else {
            quickAddMenu.setAttribute('hidden', '');
            quickAddBtn.setAttribute('aria-expanded', 'false');
            quickAddBtn.classList.remove('open');
        }
    });

    document.addEventListener('click', (e) => {
        if (!quickAddMenu.contains(e.target) && !quickAddBtn.contains(e.target)) {
            quickAddMenu.setAttribute('hidden', '');
            quickAddBtn.setAttribute('aria-expanded', 'false');
            quickAddBtn.classList.remove('open');
        }
    });
}

// ========================================
// NOTIFICATION DROPDOWN & READ STATE
// ========================================

const notificationToggle = document.getElementById('notificationToggle');
const notificationDropdown = document.getElementById('notificationDropdown');
const notificationBadge = document.getElementById('notificationBadge');
const notificationReadAll = document.getElementById('notificationReadAll');

if (notificationToggle && notificationDropdown) {
    const STORAGE_KEY = 'sakuku-read-notifications';
    let currentIds = [];

    try {
        currentIds = JSON.parse(notificationToggle.dataset.notificationIds || '[]');
    } catch {
        currentIds = [];
    }

    const getReadIds = () => {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        } catch {
            return [];
        }
    };

    const refreshBadge = () => {
        if (!notificationBadge) return;
        const readIds = getReadIds();
        const unreadCount = currentIds.filter((id) => !readIds.includes(id)).length;
        if (unreadCount <= 0) {
            notificationBadge.setAttribute('hidden', '');
        } else {
            notificationBadge.textContent = String(unreadCount);
            notificationBadge.removeAttribute('hidden');
        }
    };

    refreshBadge();

    notificationToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = notificationDropdown.hasAttribute('hidden');
        if (isHidden) {
            notificationDropdown.removeAttribute('hidden');
            notificationToggle.setAttribute('aria-expanded', 'true');
        } else {
            notificationDropdown.setAttribute('hidden', '');
            notificationToggle.setAttribute('aria-expanded', 'false');
        }
    });

    if (notificationReadAll) {
        notificationReadAll.addEventListener('click', () => {
            const merged = Array.from(new Set([...getReadIds(), ...currentIds]));
            localStorage.setItem(STORAGE_KEY, JSON.stringify(merged));
            refreshBadge();
            notificationDropdown.setAttribute('hidden', '');
            notificationToggle.setAttribute('aria-expanded', 'false');
        });
    }

    document.addEventListener('click', (e) => {
        if (
            !notificationDropdown.contains(e.target) &&
            !notificationToggle.contains(e.target)
        ) {
            notificationDropdown.setAttribute('hidden', '');
            notificationToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

// ========================================
// REUSABLE CONFIRMATION MODAL
// ========================================

const confirmModal = document.getElementById('sakukuConfirmModal');
const confirmMessageEl = document.getElementById('sakukuConfirmMessage');
const confirmCancelBtn = document.getElementById('sakukuConfirmCancel');
const confirmSubmitBtn = document.getElementById('sakukuConfirmSubmit');
let pendingConfirmForm = null;

function openConfirmModal(form, message) {
    if (!confirmModal) return;
    pendingConfirmForm = form;
    if (confirmMessageEl) {
        confirmMessageEl.textContent = message || 'Apakah kamu yakin ingin melanjutkan tindakan ini?';
    }
    confirmModal.removeAttribute('hidden');
    if (confirmCancelBtn) confirmCancelBtn.focus();
}

function closeConfirmModal() {
    if (!confirmModal) return;
    confirmModal.setAttribute('hidden', '');
    pendingConfirmForm = null;
}

if (confirmModal) {
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        const message = form.dataset.confirm;
        if (!message) return;

        e.preventDefault();
        openConfirmModal(form, message);
    });

    if (confirmCancelBtn) {
        confirmCancelBtn.addEventListener('click', closeConfirmModal);
    }

    if (confirmSubmitBtn) {
        confirmSubmitBtn.addEventListener('click', () => {
            if (!pendingConfirmForm) return;
            const formToSubmit = pendingConfirmForm;
            delete formToSubmit.dataset.confirm;
            closeConfirmModal();
            formToSubmit.submit();
        });
    }

    confirmModal.addEventListener('click', (e) => {
        if (e.target === confirmModal) {
            closeConfirmModal();
        }
    });
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeSidebarDrawer();
        closeConfirmModal();
        if (quickAddMenu) {
            quickAddMenu.setAttribute('hidden', '');
        }
        if (notificationDropdown) {
            notificationDropdown.setAttribute('hidden', '');
        }
        if (pwaGuideModal) {
            pwaGuideModal.setAttribute('hidden', '');
        }
    }
});

// ========================================
// PWA SERVICE WORKER & INSTALL TRIGGER
// ========================================

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}

let deferredPwaPrompt = null;
const pwaInstallBtn = document.getElementById('pwaInstallBtn');
const pwaGuideModal = document.getElementById('pwaInstallGuideModal');
const pwaGuideClose = document.getElementById('pwaGuideClose');

const isStandaloneApp = () =>
    window.matchMedia('(display-mode: standalone)').matches ||
    window.navigator.standalone === true;

if (pwaInstallBtn && isStandaloneApp()) {
    pwaInstallBtn.setAttribute('hidden', '');
}

window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPwaPrompt = e;
    if (pwaInstallBtn && !isStandaloneApp()) {
        pwaInstallBtn.removeAttribute('hidden');
    }
});

window.addEventListener('appinstalled', () => {
    deferredPwaPrompt = null;
    if (pwaInstallBtn) {
        pwaInstallBtn.setAttribute('hidden', '');
    }
});

if (pwaInstallBtn) {
    pwaInstallBtn.addEventListener('click', async () => {
        if (deferredPwaPrompt) {
            deferredPwaPrompt.prompt();
            const choice = await deferredPwaPrompt.userChoice;
            deferredPwaPrompt = null;
            if (choice?.outcome === 'accepted') {
                pwaInstallBtn.setAttribute('hidden', '');
            }
            return;
        }

        if (pwaGuideModal) {
            pwaGuideModal.removeAttribute('hidden');
            if (pwaGuideClose) pwaGuideClose.focus();
        }
    });
}

if (pwaGuideClose && pwaGuideModal) {
    pwaGuideClose.addEventListener('click', () => {
        pwaGuideModal.setAttribute('hidden', '');
    });

    pwaGuideModal.addEventListener('click', (e) => {
        if (e.target === pwaGuideModal) {
            pwaGuideModal.setAttribute('hidden', '');
        }
    });
}

// ========================================
// ICON & COLOR PICKER
// ========================================

document.querySelectorAll('[data-picker-group]').forEach((group) => {
    const iconInput = group.querySelector('[data-icon-input]');
    const colorInput = group.querySelector('[data-color-input]');
    const colorHexLabel = group.querySelector('[data-color-hex]');

    group.querySelectorAll('[data-icon-choice]').forEach((btn) => {
        btn.addEventListener('click', () => {
            group.querySelectorAll('[data-icon-choice]').forEach((item) => item.classList.remove('selected'));
            btn.classList.add('selected');
            if (iconInput) {
                iconInput.value = btn.dataset.iconChoice || '';
            }
        });
    });

    const syncColorSelection = (hexValue) => {
        const normalized = (hexValue || '').toUpperCase();
        if (colorHexLabel) {
            colorHexLabel.textContent = normalized;
        }
        group.querySelectorAll('[data-color-choice]').forEach((swatch) => {
            swatch.classList.toggle(
                'selected',
                (swatch.dataset.colorChoice || '').toUpperCase() === normalized
            );
        });
    };

    group.querySelectorAll('[data-color-choice]').forEach((swatch) => {
        swatch.addEventListener('click', () => {
            const color = swatch.dataset.colorChoice || '#7C4DFF';
            if (colorInput) {
                colorInput.value = color;
            }
            syncColorSelection(color);
        });
    });

    if (colorInput) {
        colorInput.addEventListener('input', () => {
            syncColorSelection(colorInput.value);
        });
    }
});

// ========================================
// PUBLIC ID COPY BUTTON (SETTINGS)
// ========================================

document.querySelectorAll('[data-copy-text]').forEach((btn) => {
    btn.addEventListener('click', async () => {
        const text = btn.dataset.copyText || '';
        try {
            await navigator.clipboard.writeText(text);
            const original = btn.innerHTML;
            btn.innerHTML = '<i data-lucide="check"></i> Tersalin';
            createIcons({ icons });
            setTimeout(() => {
                btn.innerHTML = original;
                createIcons({ icons });
            }, 1800);
        } catch {
            // Fallback silent
        }
    });
});

// ========================================
// FINANCIAL CALENDAR DAY SELECTION
// ========================================

const calendarDataEl = document.getElementById('calendarTransactionsData');
const calendarDetailPanel = document.getElementById('calendarDayDetail');

if (calendarDataEl && calendarDetailPanel) {
    let calendarMap = {};
    try {
        calendarMap = JSON.parse(calendarDataEl.textContent || '{}');
    } catch {
        calendarMap = {};
    }

    const detailTitle = document.getElementById('calendarDetailDate');
    const detailSummary = document.getElementById('calendarDetailSummary');
    const detailList = document.getElementById('calendarDetailList');

    const formatRp = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(num || 0));

    const renderCalendarDay = (dayKey, displayLabel) => {
        const items = calendarMap[dayKey] || [];
        if (detailTitle) detailTitle.textContent = displayLabel;

        let inc = 0;
        let exp = 0;
        items.forEach((item) => {
            if (item.type === 'income') inc += Number(item.amount || 0);
            if (item.type === 'expense') exp += Number(item.amount || 0);
        });

        if (detailSummary) {
            detailSummary.innerHTML = `
                <span class="badge-chip income">+ ${formatRp(inc)}</span>
                <span class="badge-chip expense">- ${formatRp(exp)}</span>
            `;
        }

        if (detailList) {
            if (items.length === 0) {
                detailList.innerHTML = '<p class="calendar-detail-empty">Tidak ada transaksi pada tanggal ini.</p>';
            } else {
                detailList.innerHTML = items
                    .map(
                        (item) => `
                    <a href="${item.url}" class="calendar-detail-item">
                        <div class="calendar-detail-left">
                            <span class="calendar-dot ${item.type}"></span>
                            <div>
                                <strong>${item.title}</strong>
                                <small>${item.category || item.typeLabel} · ${item.wallet || '-'}</small>
                            </div>
                        </div>
                        <strong class="calendar-detail-amount ${item.type}">
                            ${item.type === 'income' ? '+' : item.type === 'expense' ? '-' : ''}${formatRp(item.amount)}
                        </strong>
                    </a>
                `
                    )
                    .join('');
            }
        }
    };

    const dayCells = document.querySelectorAll('[data-calendar-day]');
    dayCells.forEach((cell) => {
        cell.addEventListener('click', () => {
            dayCells.forEach((c) => c.classList.remove('selected-day'));
            cell.classList.add('selected-day');
            renderCalendarDay(cell.dataset.calendarDay, cell.dataset.calendarLabel);
        });
    });

    // Auto-select first day with transactions or today
    const firstActiveCell =
        document.querySelector('[data-calendar-day].has-transactions') ||
        document.querySelector('[data-calendar-day].current-month-day');
    if (firstActiveCell) {
        firstActiveCell.classList.add('selected-day');
        renderCalendarDay(firstActiveCell.dataset.calendarDay, firstActiveCell.dataset.calendarLabel);
    }
}

// ========================================
// PROGRESS BARS
// ========================================

document.querySelectorAll('.budget-progress-bar[data-progress]').forEach((bar) => {
    const progress = Number(bar.dataset.progress);
    bar.style.width = `${Math.min(100, Math.max(0, progress))}%`;
});

document.querySelectorAll('.progress-bar[data-progress]').forEach((bar) => {
    const progress = Number(bar.dataset.progress);
    bar.style.width = `${Math.min(Math.max(progress, 0), 100)}%`;
});

// ========================================
// CHARTS
// ========================================

const palette = getChartPalette(initialTheme);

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
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: (context) =>
                            `${context.label}: Rp ${new Intl.NumberFormat('id-ID').format(context.parsed)}`,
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

// 4. User Dashboard: Financial Overview Chart (Line / Smooth Aurora matching Insights)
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
            interaction: { intersect: false, mode: 'index' },
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } },
        },
    });
}
