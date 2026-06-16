// ===== Tristan OS Upgrade System =====

const osInfo = {
    macos: {
        name: 'macOS',
        upgradeTitle: 'System Upgrade',
        message: 'System upgrade detected! Ready to step into the Linux world?',
        nextOS: 'mint'
    },
    mint: {
        name: 'Linux Mint',
        upgradeTitle: 'Software Update Available',
        message: 'Linux Mint is running smoothly. An upgrade to <strong>Debian Linux</strong> (KDE Plasma 5) is available. Would you like to install it now?',
        nextOS: 'debian'
    },
    debian: {
        name: 'Debian Linux',
        upgradeTitle: 'System Update',
        message: 'Debian is running. An upgrade to <strong>Legacy Linux (XFCE 4)</strong> is available. Upgrade now?',
        nextOS: 'andere'
    },
    andere: {
        name: 'Legacy Linux',
        upgradeTitle: 'Update Manager',
        message: "You've reached the Legacy system. <strong>Windows 95</strong> is ready for installation. Want to travel back to 1995?",
        nextOS: 'windows95'
    },
    windows95: {
        name: 'Windows 95',
        upgradeTitle: 'Windows Update',
        message: 'An upgrade to <strong>Windows XP</strong> is available from Microsoft Windows Update! Would you like to upgrade now?',
        nextOS: 'windowsxp'
    }
};

let currentOS = 'macos';
let _zIdx = 20;

function nextZ() {
    _zIdx += 1;
    return _zIdx;
}

// -----------------------------------------------------------------------------
// Initialisation
// -----------------------------------------------------------------------------
document.addEventListener('DOMContentLoaded', () => {
    try {
        initApp();
    } catch (err) {
        console.error('Tristan OS init error:', err);
    }
});

function initApp() {
    const tristanSection = document.getElementById('tristan-section');

    if (tristanSection) {
        tristanSection.style.display = 'none';
    }

    document.querySelectorAll('.os-fullscreen-view.active').forEach(view => {
        view.classList.remove('active');
    });

    const mintView = document.getElementById('view-mint');
    if (mintView) {
        mintView.classList.add('active');
    }

    document.removeEventListener('click', handleDocumentClick);
    document.addEventListener('click', handleDocumentClick);

    initDraggableWindows();
    updateClocks();

    if (window.__tristanClockInterval) {
        clearInterval(window.__tristanClockInterval);
    }
    window.__tristanClockInterval = setInterval(updateClocks, 1000);

    setTimeout(() => {
        const macView =
            document.getElementById('view-macosx') ||
            document.getElementById('macOs-latest');

        if (!macView) return;

        const styles = window.getComputedStyle(macView);
        const isVisible =
            styles.display !== 'none' &&
            styles.visibility !== 'hidden';

        if (isVisible) {
            showMacV1Dialog(osInfo.macos);
        }
    }, 1200);
}

// -----------------------------------------------------------------------------
// Draggable Windows
// -----------------------------------------------------------------------------
function initDraggableWindows() {
    const handles = document.querySelectorAll('[data-drag-handle]');

    handles.forEach(handle => {
        if (handle.dataset.dragInit === '1') return;

        const winId = handle.getAttribute('data-drag-handle');
        if (!winId) return;

        const win = document.getElementById(winId);
        if (!win) return;

        handle.dataset.dragInit = '1';
        makeDraggable(win, handle);
    });
}

function makeDraggable(element, handle) {
    if (!element || !handle) return;
    if (element.dataset.draggableInit === '1' && handle.dataset.dragBound === '1') return;

    handle.dataset.dragBound = '1';
    element.dataset.draggableInit = '1';

    let startX = 0;
    let startY = 0;
    let startLeft = 0;
    let startTop = 0;
    let dragging = false;

    const onMouseMove = e => {
        if (!dragging) return;

        const dx = e.clientX - startX;
        const dy = e.clientY - startY;

        const parent = element.offsetParent || document.body;
        const parentWidth = parent.clientWidth || window.innerWidth;
        const parentHeight = parent.clientHeight || window.innerHeight;

        const elementWidth = element.offsetWidth || 0;
        const elementHeight = element.offsetHeight || 0;

        let newLeft = startLeft + dx;
        let newTop = startTop + dy;

        newTop = Math.max(0, Math.min(newTop, parentHeight - 40));
        newLeft = Math.max(-(elementWidth - 60), Math.min(newLeft, parentWidth - 60));

        element.style.left = `${newLeft}px`;
        element.style.top = `${newTop}px`;
    };

    const onMouseUp = () => {
        dragging = false;
        document.removeEventListener('mousemove', onMouseMove);
        document.removeEventListener('mouseup', onMouseUp);
    };

    handle.addEventListener('mousedown', e => {
        if (e.button !== 0) return;
        if (e.target.closest('button')) return;

        e.preventDefault();

        const rect = element.getBoundingClientRect();
        const parent = element.offsetParent || document.body;
        const parentRect = parent.getBoundingClientRect
            ? parent.getBoundingClientRect()
            : { left: 0, top: 0 };

        dragging = true;
        startX = e.clientX;
        startY = e.clientY;
        startLeft = rect.left - parentRect.left + parent.scrollLeft;
        startTop = rect.top - parentRect.top + parent.scrollTop;

        if (!element.style.position || element.style.position === 'static') {
            element.style.position = 'absolute';
        }

        element.style.zIndex = String(nextZ());

        document.addEventListener('mousemove', onMouseMove);
        document.addEventListener('mouseup', onMouseUp);
    });
}

function closeWin(id) {
    const el = document.getElementById(id);
    if (!el) return;

    el.style.transition = 'transform 0.15s ease, opacity 0.15s ease';
    el.style.transform = 'scale(0.88)';
    el.style.opacity = '0';

    setTimeout(() => {
        if (el) {
            el.style.display = 'none';
        }
    }, 160);
}

function minimizeWin(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = 'none';
}

// -----------------------------------------------------------------------------
// Event Delegation
// -----------------------------------------------------------------------------
function handleDocumentClick(event) {
    const target = event.target;

    const menuTrigger = target.closest('[data-menu]');
    if (menuTrigger) {
        event.stopPropagation();
        const menuId = menuTrigger.getAttribute('data-menu');
        if (menuId) {
            toggleMenu(menuId);
        }
        return;
    }

    const upgradeBtn = target.closest('.upgrade-btn');
    if (upgradeBtn) {
        const os = upgradeBtn.getAttribute('data-os');
        if (os && osInfo[os]) {
            currentOS = os;
            showNotification(os);
        }
        return;
    }
    if (
        !target.closest('.mint-taskbar, .debian-taskbar, .legacy-taskbar, .win95-taskbar') &&
        !target.closest('.os-notification') &&
        !target.closest('.win95-dialog')
    ) {
        closeAllMenus();
    }
}

// -----------------------------------------------------------------------------
// Menu
// -----------------------------------------------------------------------------
function toggleMenu(menuId) {
    if (!menuId) return;

    const target = document.getElementById(menuId);
    if (!target) return;

    const isOpen = target.classList.contains('active');
    closeAllMenus();

    if (!isOpen) {
        target.classList.add('active');
    }
}

function closeAllMenus() {
    document
        .querySelectorAll('.mint-start-menu, .kde-start-menu, .xfce-start-menu, .win95-start-menu')
        .forEach(menu => {
            menu.classList.remove('active');
        });
}

// -----------------------------------------------------------------------------
// Live Clock
// -----------------------------------------------------------------------------
function updateClocks() {
    const now = new Date();

    const timeStr = now.toLocaleTimeString([], {
        hour: '2-digit',
        minute: '2-digit'
    });

    const dateStr = now.toLocaleDateString([], {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });

    document.querySelectorAll('.live-clock').forEach(el => {
        el.innerHTML = `${timeStr}<br>${dateStr}`;
    });

    document.querySelectorAll('.live-clock-w95').forEach(el => {
        el.textContent = timeStr;
    });
}

// -----------------------------------------------------------------------------
// Section Transition
// -----------------------------------------------------------------------------
function showTristanSectionAndScrollToTop() {
    const adamSection = document.querySelector('.adam');
    const tristanSection = document.getElementById('tristan-section');

    if (adamSection) {
        adamSection.style.display = 'none';
    }

    if (tristanSection) {
        tristanSection.style.display = 'block';
        tristanSection.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    setTimeout(initDraggableWindows, 100);
}

function activateView(viewId, scopeSelector) {
    const nextView = document.getElementById(viewId);
    if (!nextView) return false;

    let activeViews;

    if (scopeSelector) {
        const scope = document.querySelector(scopeSelector);
        activeViews = scope
            ? scope.querySelectorAll('.os-fullscreen-view.active')
            : document.querySelectorAll('.os-fullscreen-view.active');
    } else {
        activeViews = document.querySelectorAll('.os-fullscreen-view.active');
    }

    activeViews.forEach(view => {
        view.classList.remove('active');
    });

    nextView.classList.add('active');
    nextView.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });

    setTimeout(initDraggableWindows, 100);
    return true;
}

// -----------------------------------------------------------------------------
// Notification System
// -----------------------------------------------------------------------------
function showNotification(osName) {
    const info = osInfo[osName];
    if (!info) return;

    if (osName === 'windows95') {
        showWin95Dialog(info);
        return;
    }

    if (osName === 'macos') {
        showMacV1Dialog(info);
        return;
    }

    const container = document.getElementById('notification-container');
    if (!container && osName !== 'debian') {
        console.warn('Notification container not found.');
        return;
    }


    const notif = document.createElement('div');

    if (osName === 'mint') {
        notif.className = 'os-notification cinnamon-notif';
        notif.innerHTML = buildCinnamonNotif(info);
        container.appendChild(notif);
    } else if (osName === 'debian') {
        notif.className = 'os-notification kde-notif';
        notif.innerHTML = buildKdeNotif(info);
        container.appendChild(notif);
    } else if (osName === 'andere') {
        notif.className = 'os-notification xfce-notif';
        notif.innerHTML = buildXfceNotif(info);
        container.appendChild(notif);
    } else {
        return;
    }

    wireNotifButtons(notif, info, osName);

    const timer = setTimeout(() => {
        closeNotification(notif);
    }, 10000);

    notif.addEventListener('click', () => {
        clearTimeout(timer);
    });
}

// -----------------------------------------------------------------------------
// Classic Mac OS V1 Dialog
// -----------------------------------------------------------------------------
function showMacV1Dialog(info) {
    const existing = document.getElementById('mac-mint-update-popup');
    if (existing) {
        existing.remove();
    }

    const popup = document.createElement('div');
    popup.id = 'mac-mint-update-popup';
    popup.className = 'macosx-update-dialog visible';

    popup.innerHTML = `
        <div class="macosx-dialog-titlebar" id="mac-mint-popup-handle">
            <div class="macosx-dialog-lights">
                <div class="macosx-dialog-light red"></div>
                <div class="macosx-dialog-light yellow"></div>
                <div class="macosx-dialog-light green"></div>
            </div>
            <div class="macosx-dialog-title">Software Update</div>
        </div>

        <div class="macosx-dialog-body">
            <div class="macosx-dialog-icon">🍃</div>
            <div class="macosx-dialog-text">
                <strong>Upgrade to Linux Mint</strong>
                A new operating system upgrade is available.<br><br>
                Your current Mac system can now be upgraded to <strong>Linux Mint</strong>.<br>
                This will take you to the next OS in the timeline.
            </div>
        </div>

        <div class="macosx-dialog-footer">
            <button class="macosx-dialog-btn macosx-dialog-btn-later" id="mac-mint-later-btn">Later</button>
            <button class="macosx-dialog-btn macosx-dialog-btn-install" id="mac-mint-upgrade-btn">Upgrade to Mint</button>
        </div>
    `;

    document.body.appendChild(popup);

    const handle = popup.querySelector('#mac-mint-popup-handle');
    if (handle) {
        makeDraggable(popup, handle);
    }

    const laterBtn = popup.querySelector('#mac-mint-later-btn');
    const upgradeBtn = popup.querySelector('#mac-mint-upgrade-btn');

    if (laterBtn) {
        laterBtn.addEventListener('click', () => {
            popup.remove();
        });
    }

    if (upgradeBtn) {
        upgradeBtn.addEventListener('click', () => {
            popup.remove();
            showTristanSectionAndScrollToTop();
        });
    }
}

function closeMacV1Dialog() {
    const popup = document.getElementById('mac-mint-update-popup');
    if (popup) {
        popup.remove();
    }
}

// Expose so external JS can trigger it
window.showMacV1UpgradeDialog = function () {
    showMacV1Dialog(osInfo.macos);
};

// -----------------------------------------------------------------------------
// HTML Builders
// -----------------------------------------------------------------------------
function buildCinnamonNotif(info) {
    return `
        <div class="cin-notif-header">
            <span class="cin-notif-app">🍃 ${info.name}</span>
            <button class="cin-notif-close" type="button">✕</button>
        </div>
        <div class="cin-notif-body">
            <div class="cin-notif-icon">🔄</div>
            <div class="cin-notif-text">
                <div class="cin-notif-title">${info.upgradeTitle}</div>
                <div class="cin-notif-msg">${info.message}</div>
            </div>
        </div>
        <div class="cin-notif-actions">
            <button class="cin-notif-btn cin-btn-cancel" type="button">Later</button>
            <button class="cin-notif-btn cin-btn-upgrade" type="button">Upgrade to Debian</button>
        </div>
    `;
}

function buildKdeNotif(info) {
    return `
        <div class="kde-notif-header">
            <span class="kde-notif-icon">🔧</span>
            <div class="kde-notif-header-text">
                <div class="kde-notif-title">${info.upgradeTitle}</div>
                <div class="kde-notif-app">${info.name}</div>
            </div>
            <button class="kde-notif-close" type="button">✕</button>
        </div>
        <div class="kde-notif-body">${info.message}</div>
        <div class="kde-notif-actions">
            <button class="kde-notif-btn kde-btn-cancel" type="button">Later</button>
            <button class="kde-notif-btn kde-btn-upgrade" type="button">Upgrade to Legacy ▶</button>
        </div>
    `;
}

function buildXfceNotif(info) {
    return `
        <div class="xfce-notif-header">
            <span class="xfce-notif-icon">ℹ</span>
            <span class="xfce-notif-title">${info.upgradeTitle}</span>
            <button class="xfce-notif-close" type="button">✕</button>
        </div>
        <div class="xfce-notif-body">${info.message}</div>
        <div class="xfce-notif-actions">
            <button class="xfce-notif-btn xfce-btn-cancel" type="button">Later</button>
            <button class="xfce-notif-btn xfce-btn-upgrade" type="button">Install Windows 95</button>
        </div>
    `;
}

// -----------------------------------------------------------------------------
// Notification Buttons
// -----------------------------------------------------------------------------
function wireNotifButtons(notif, info, osName) {
    if (!notif || !info) return;

    const closeBtn = notif.querySelector(
        '.cin-notif-close, .kde-notif-close, .xfce-notif-close, .notification-close'
    );
    const cancelBtn = notif.querySelector(
        '.cin-btn-cancel, .kde-btn-cancel, .xfce-btn-cancel, .notification-btn-cancel'
    );
    const upgradeBtn = notif.querySelector(
        '.cin-btn-upgrade, .kde-btn-upgrade, .xfce-btn-upgrade, .notification-btn-upgrade'
    );

    if (closeBtn) {
        closeBtn.addEventListener('click', e => {
            e.stopPropagation();
            closeNotification(notif);
        });
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', e => {
            e.stopPropagation();
            closeNotification(notif);
        });
    }

    if (upgradeBtn && info.nextOS) {
        upgradeBtn.addEventListener('click', e => {
            e.stopPropagation();
            closeNotification(notif);

            if (osName === 'macos') {
                showTristanSectionAndScrollToTop();
                return;
            }

            const nextId = `view-${info.nextOS}`;
            activateView(nextId);
        });
    }
}

function closeNotification(notification) {
    if (!notification || !notification.parentNode) return;

    notification.classList.add('notif-closing');

    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 320);
}

// -----------------------------------------------------------------------------
// Win95 Modal Dialog
// -----------------------------------------------------------------------------
function showWin95Dialog(info) {
    const existingDialog = document.getElementById('win95-update-dialog');
    const existingOverlay = document.getElementById('win95-dlg-overlay');

    if (existingDialog) {
        existingDialog.remove();
    }
    if (existingOverlay) {
        existingOverlay.remove();
    }

    const overlay = document.createElement('div');
    overlay.id = 'win95-dlg-overlay';
    overlay.className = 'win95-dialog-overlay';

    const dialog = document.createElement('div');
    dialog.id = 'win95-update-dialog';
    dialog.className = 'win95-dialog';

    dialog.innerHTML = `
        <div class="win95-dialog-titlebar" id="win95-dlg-handle">
            <span class="win95-dialog-titletext">Windows Update</span>
            <div class="win95-dialog-title-btns">
                <button class="win95-win-btn win95-dialog-xbtn" type="button" onclick="closeWin95Dialog()">✕</button>
            </div>
        </div>
        <div class="win95-dialog-body">
            <div class="win95-dialog-qicon">?</div>
            <div class="win95-dialog-content">
                <strong>Windows XP is available!</strong><br><br>
                ${info.message}
                <br><br>
                <small style="color:#555">This upgrade requires restarting your computer.<br>
                Save all open work before continuing.</small>
            </div>
        </div>
        <div class="win95-dialog-footer">
            <button class="win95-dialog-btn" id="win95-upgrade-ok-btn" type="button">OK</button>
            <button class="win95-dialog-btn" type="button" onclick="closeWin95Dialog()">Cancel</button>
        </div>
    `;

    document.body.appendChild(overlay);
    document.body.appendChild(dialog);

    const okBtn = document.getElementById('win95-upgrade-ok-btn');
    if (okBtn) {
        okBtn.addEventListener('click', () => {
            closeWin95Dialog();

            const tristanSection = document.getElementById('tristan-section');
            const natanSection = document.getElementById('natan-section');
            const xpView = document.getElementById('view-windowsxp');

            if (tristanSection) {
                tristanSection.style.display = 'none';
            }

            if (natanSection) {
                natanSection.classList.add('active');
                natanSection.style.display = 'block';
            }

            if (xpView) {
                document
                    .querySelectorAll('#natan-section .os-fullscreen-view.active')
                    .forEach(view => {
                        view.classList.remove('active');
                    });

                xpView.classList.add('active');
                xpView.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    }

    const handle = document.getElementById('win95-dlg-handle');
    if (handle) {
        makeDraggable(dialog, handle);
    }

    overlay.addEventListener('click', closeWin95Dialog);
}

function closeWin95Dialog() {
    const dialog = document.getElementById('win95-update-dialog');
    const overlay = document.getElementById('win95-dlg-overlay');

    if (dialog) {
        dialog.remove();
    }
    if (overlay) {
        overlay.remove();
    }
}

// -----------------------------------------------------------------------------
// Expose globals for inline HTML / external scripts
// -----------------------------------------------------------------------------
window.closeWin = closeWin;
window.minimizeWin = minimizeWin;
window.closeMacV1Dialog = closeMacV1Dialog;
window.closeWin95Dialog = closeWin95Dialog;
window.showNotification = showNotification;
window.toggleMenu = toggleMenu;
window.closeAllMenus = closeAllMenus;
window.showTristanSectionAndScrollToTop = showTristanSectionAndScrollToTop;
