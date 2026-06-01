// ===== Tristan OS Upgrade System =====

const osInfo = {
    macos: {
        name: 'macOS',
        message: 'System upgrade detected! Ready to step into the Linux world?',
        nextOS: 'mint'
    },
    mint: {
        name: 'Linux Mint',
        message: 'Linux Mint is running great. Ready to upgrade to Debian?',
        nextOS: 'debian'
    },
    debian: {
        name: 'Debian Linux',
        message: 'Debian is running. Would you like to upgrade to the Legacy system?',
        nextOS: 'andere'
    },
    andere: {
        name: 'Legacy Linux',
        message: "You've reached the Legacy system. Time to step back even further — Windows 95?",
        nextOS: 'windows95'
    },
    windows95: {
        name: 'Windows 95',
        message: 'Windows 95 installed! You have reached the final destination.',
        nextOS: null
    }
};

let currentOS = 'macos';

// ─── Initialisation ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    // Hide tristan section initially; macOS section drives entry
    const tristanSection = document.getElementById('tristan-section');
    if (tristanSection) {
        tristanSection.style.display = 'none';
        // Ensure only mint view is active by default
        document.querySelectorAll('.os-fullscreen-view').forEach(v => v.classList.remove('active'));
        const mintView = document.getElementById('view-mint');
        if (mintView) mintView.classList.add('active');
    }

    // Upgrade buttons — use event delegation on document
    document.addEventListener('click', handleDocumentClick);

    // Start live clocks
    updateClocks();
    setInterval(updateClocks, 1000);
});

// ─── Event Delegation ─────────────────────────────────────────────────────────
function handleDocumentClick(event) {
    // Menu toggle buttons (data-menu attribute)
    const menuTrigger = event.target.closest('[data-menu]');
    if (menuTrigger) {
        event.stopPropagation();
        const menuId = menuTrigger.getAttribute('data-menu');
        toggleMenu(menuId);
        return;
    }

    // Upgrade buttons
    const upgradeBtn = event.target.closest('.upgrade-btn');
    if (upgradeBtn) {
        const os = upgradeBtn.getAttribute('data-os');
        if (os) {
            currentOS = os;
            showNotification(os);
        }
        return;
    }

    // Close all menus when clicking outside a taskbar
    if (!event.target.closest('.mint-taskbar, .debian-taskbar, .legacy-taskbar, .win95-taskbar')) {
        closeAllMenus();
    }
}

// ─── Menu ─────────────────────────────────────────────────────────────────────
function toggleMenu(menuId) {
    const target = document.getElementById(menuId);
    if (!target) return;
    const isOpen = target.classList.contains('active');
    closeAllMenus();
    if (!isOpen) target.classList.add('active');
}

function closeAllMenus() {
    document.querySelectorAll(
        '.mint-start-menu, .kde-start-menu, .xfce-start-menu, .win95-start-menu'
    ).forEach(m => m.classList.remove('active'));
}

// ─── Live Clock ───────────────────────────────────────────────────────────────
function updateClocks() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    const dateStr = now.toLocaleDateString([], { day: '2-digit', month: '2-digit', year: 'numeric' });

    // Mint & Debian & XFCE clocks show "HH:MM\nDD/MM/YYYY"
    document.querySelectorAll('.live-clock').forEach(el => {
        el.innerHTML = timeStr + '<br>' + dateStr;
    });

    // Windows 95 clock: just time in short format
    document.querySelectorAll('.live-clock-w95').forEach(el => {
        el.textContent = timeStr;
    });
}

// ─── Section Transition ───────────────────────────────────────────────────────
function showTristanSectionAndScrollToTop() {
    const adamSection = document.querySelector('.adam');
    const tristanSection = document.getElementById('tristan-section');
    if (adamSection) adamSection.style.display = 'none';
    if (tristanSection) {
        tristanSection.style.display = 'block';
        tristanSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// ─── Notification System ──────────────────────────────────────────────────────
function showNotification(osName) {
    if (!osInfo[osName]) return;

    const container = document.getElementById('notification-container');
    const info = osInfo[osName];

    const notification = document.createElement('div');
    notification.className = 'notification ' + osName;

    const upgradeHtml = info.nextOS
        ? '<button class="notification-btn notification-btn-upgrade">Upgrade</button>'
        : '<button class="notification-btn notification-btn-upgrade" disabled>Final Version</button>';

    notification.innerHTML =
        '<div class="notification-header">' +
            '<span>' + info.name + '</span>' +
            '<button class="notification-close" aria-label="Close">&times;</button>' +
        '</div>' +
        '<div class="notification-body">' + info.message + '</div>' +
        '<div class="notification-footer">' +
            '<button class="notification-btn notification-btn-cancel">Cancel</button>' +
            upgradeHtml +
        '</div>';

    container.appendChild(notification);

    // Close button
    notification.querySelector('.notification-close').addEventListener('click', () => {
        closeNotification(notification);
    });

    // Cancel button
    notification.querySelector('.notification-btn-cancel').addEventListener('click', () => {
        closeNotification(notification);
    });

    // Upgrade button
    const upgradeBtn = notification.querySelector('.notification-btn-upgrade');
    if (upgradeBtn && info.nextOS) {
        upgradeBtn.addEventListener('click', () => {
            closeNotification(notification);
            if (osName === 'macos') {
                showTristanSectionAndScrollToTop();
            } else {
                document.querySelectorAll('.os-fullscreen-view.active').forEach(v => v.classList.remove('active'));
                const next = document.getElementById('view-' + info.nextOS);
                if (next) {
                    next.classList.add('active');
                    next.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });
    }

    // Auto-close after 10 s
    const timer = setTimeout(() => closeNotification(notification), 10000);
    notification.addEventListener('click', () => clearTimeout(timer));
}

function closeNotification(notification) {
    if (!notification || !notification.parentNode) return;
    notification.classList.add('closing');
    setTimeout(() => {
        if (notification.parentNode) notification.parentNode.removeChild(notification);
    }, 400);
}
