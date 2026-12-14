import '../css/aurora-dashboard.css';
import { createIcons } from 'lucide';
import { appIcons } from './icons';

// ========================================
// THEME TOGGLE SYSTEM
// ========================================

const themeToggle = document.getElementById('themeToggle');
const rootElement = document.documentElement;
let chartThemeUpdater = null;

function renderIcons(root = document) {
    createIcons({ icons: appIcons, root });
}

function applyTheme(theme, { updateIcons = true } = {}) {
    rootElement.setAttribute('data-theme', theme);
    try {
        localStorage.setItem('sakuku-theme', theme);
    } catch {
        // Ignore storage errors in restricted WebViews
    }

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
        if (updateIcons) {
            renderIcons(themeToggle);
        }
    }

    document.querySelectorAll('[data-theme-choice]').forEach((btn) => {
        btn.classList.toggle('active', btn.dataset.themeChoice === theme);
    });

    if (chartThemeUpdater) {
        chartThemeUpdater(theme);
    }
}

let savedTheme = null;
try {
    savedTheme = localStorage.getItem('sakuku-theme');
} catch {
    savedTheme = null;
}
const initialTheme = savedTheme === 'dark' ? 'dark' : 'light';
applyTheme(initialTheme, { updateIcons: false });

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
// LUCIDE ICONS (SINGLE PASS)
// ========================================

renderIcons(document);

// ========================================
// PASSWORD VISIBILITY TOGGLE
// ========================================

document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const wrapper = btn.closest('.password-input-wrapper');
        const input = wrapper?.querySelector('input');
        if (!input) return;

        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Lihat password');
        btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        btn.innerHTML = `<i data-lucide="${isHidden ? 'eye-off' : 'eye'}"></i>`;
        renderIcons(btn);
    });
});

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
        if (!quickAddMenu.hasAttribute('hidden') && !quickAddMenu.contains(e.target) && !quickAddBtn.contains(e.target)) {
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
        const readIds = new Set(getReadIds());
        const unreadCount = currentIds.filter((id) => !readIds.has(id)).length;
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
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(merged));
            } catch {
                // Ignore storage errors
            }
            refreshBadge();
            notificationDropdown.setAttribute('hidden', '');
            notificationToggle.setAttribute('aria-expanded', 'false');
        });
    }

    document.addEventListener('click', (e) => {
        if (
            !notificationDropdown.hasAttribute('hidden') &&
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
// ICON & COLOR PICKER
// ========================================

document.querySelectorAll('[data-picker-group]').forEach((group) => {
    const iconInput = group.querySelector('[data-icon-input]');
    const colorInput = group.querySelector('[data-color-input]');
    const colorHexLabel = group.querySelector('[data-color-hex]');
    const iconButtons = group.querySelectorAll('[data-icon-choice]');
    const colorSwatches = group.querySelectorAll('[data-color-choice]');

    iconButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            iconButtons.forEach((item) => item.classList.remove('selected'));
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
        colorSwatches.forEach((swatch) => {
            swatch.classList.toggle(
                'selected',
                (swatch.dataset.colorChoice || '').toUpperCase() === normalized
            );
        });
    };

    colorSwatches.forEach((swatch) => {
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
            renderIcons(btn);
            setTimeout(() => {
                btn.innerHTML = original;
                renderIcons(btn);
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
    const rupiahFormatter = new Intl.NumberFormat('id-ID');

    const formatRp = (num) => 'Rp ' + rupiahFormatter.format(Number(num || 0));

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

document.querySelectorAll('.budget-progress-bar[data-progress], .progress-bar[data-progress]').forEach((bar) => {
    const progress = Number(bar.dataset.progress);
    bar.style.width = `${Math.min(100, Math.max(0, progress))}%`;
});

// ========================================
// CHARTS (LAZY-LOADED ONLY ON CHART PAGES)
// ========================================

const hasChartsOnPage = Boolean(
    document.getElementById('incomeExpenseChart') ||
    document.getElementById('expenseCategoryChart') ||
    document.getElementById('adminTransactionChart') ||
    document.getElementById('dashboardOverviewChart')
);

if (hasChartsOnPage) {
    import('./charts').then(({ initCharts, updateChartTheme }) => {
        chartThemeUpdater = updateChartTheme;
        initCharts(rootElement.getAttribute('data-theme') || initialTheme);
    });
}
