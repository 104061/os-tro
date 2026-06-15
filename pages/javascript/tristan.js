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
        nextOS: 'windowsxp'  // ← placeholder — Windows XP will be added later
    }
};

let currentOS = 'macos';
let _zIdx = 20;
function nextZ() { return ++_zIdx; }

// ─── Initialisation ───────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const tristanSection = document.getElementById('tristan-section');
    if (tristanSection) {
        tristanSection.style.display = 'none';
        document.querySelectorAll('.os-fullscreen-view').forEach(v => v.classList.remove('active'));
        const mintView = document.getElementById('view-mint');
        if (mintView) mintView.classList.add('active');
    }

    document.addEventListener('click', handleDocumentClick);
    initDraggableWindows();
    updateClocks();
    setInterval(updateClocks, 1000);

    setTimeout(() => {
        const macView = document.getElementById('view-macosx') || document.getElementById('macOs-latest');
        if (macView) {
            const isVisible = window.getComputedStyle(macView).display !== 'none';
            if (isVisible) {
                showMacV1Dialog(osInfo.macos);
            }
        }
    }, 1200);

});

// ─── Draggable Windows ────────────────────────────────────────────────────────
function initDraggableWindows() {
    document.querySelectorAll('[data-drag-handle]').forEach(handle => {
        if (handle.dataset.dragInit) return;    // don't double-attach
        handle.dataset.dragInit = '1';
        const winId = handle.getAttribute('data-drag-handle');
        const win   = document.getElementById(winId);
        if (!win) return;
        makeDraggable(win, handle);
    });
}

function makeDraggable(element, handle) {
    let ox = 0, oy = 0, sx = 0, sy = 0;
    handle.addEventListener('mousedown', function (e) {
        if (e.target.tagName === 'BUTTON' || e.target.closest('button')) return;
        e.preventDefault();
        sx = e.clientX; sy = e.clientY;
        element.style.zIndex = nextZ();
        document.addEventListener('mousemove', onMove);
        document.addEventListener('mouseup',   onUp);
    });
    function onMove(e) {
        ox = sx - e.clientX; oy = sy - e.clientY;
        sx = e.clientX;      sy = e.clientY;
        const parent = element.offsetParent || document.body;
        const ph = parent.clientHeight || window.innerHeight;
        const pw = parent.clientWidth  || window.innerWidth;
        element.style.top  = Math.max(0, Math.min(element.offsetTop  - oy, ph - 40)) + 'px';
        element.style.left = Math.max(-(element.offsetWidth - 60), Math.min(element.offsetLeft - ox, pw - 60)) + 'px';
    }
    function onUp() {
        document.removeEventListener('mousemove', onMove);
        document.removeEventListener('mouseup',   onUp);
    }
}

function closeWin(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.transition = 'transform 0.15s ease, opacity 0.15s ease';
    el.style.transform  = 'scale(0.88)';
    el.style.opacity    = '0';
    setTimeout(() => { el.style.display = 'none'; }, 160);
}

function minimizeWin(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

// ─── Event Delegation ─────────────────────────────────────────────────────────
function handleDocumentClick(event) {
    const menuTrigger = event.target.closest('[data-menu]');
    if (menuTrigger) {
        event.stopPropagation();
        toggleMenu(menuTrigger.getAttribute('data-menu'));
        return;
    }
    const upgradeBtn = event.target.closest('.upgrade-btn');
    if (upgradeBtn) {
        const os = upgradeBtn.getAttribute('data-os');
        if (os) { currentOS = os; showNotification(os); }
        return;
    }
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
    document.querySelectorAll('.mint-start-menu, .kde-start-menu, .xfce-start-menu, .win95-start-menu')
        .forEach(m => m.classList.remove('active'));
}

// ─── Live Clock ───────────────────────────────────────────────────────────────
function updateClocks() {
    const now     = new Date();
    const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    const dateStr = now.toLocaleDateString([],  { day: '2-digit', month: '2-digit', year: 'numeric' });
    document.querySelectorAll('.live-clock').forEach(el => { el.innerHTML = timeStr + '<br>' + dateStr; });
    document.querySelectorAll('.live-clock-w95').forEach(el => { el.textContent = timeStr; });
}

// ─── Section Transition ───────────────────────────────────────────────────────
function showTristanSectionAndScrollToTop() {
    const adamSection    = document.querySelector('.adam');
    const tristanSection = document.getElementById('tristan-section');
    if (adamSection)    adamSection.style.display    = 'none';
    if (tristanSection) {
        tristanSection.style.display = 'block';
        tristanSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(initDraggableWindows, 100);
    }
}

// ─── Notification System ──────────────────────────────────────────────────────
function showNotification(osName) {
    if (!osInfo[osName]) return;
    const info = osInfo[osName];

    if (osName === 'windows95') { showWin95Dialog(info); return; }

    const container = document.getElementById('notification-container');
    const notif = document.createElement('div');

    if (osName === 'mint') {
        notif.className = 'os-notification cinnamon-notif';
        notif.innerHTML = buildCinnamonNotif(info);
        container.appendChild(notif);
    } else if (osName === 'debian') {
        notif.className = 'os-notification kde-notif';
        notif.innerHTML = buildKdeNotif(info);
        document.body.appendChild(notif);       // fixed-position, goes on body
    } else if (osName === 'andere') {
        notif.className = 'os-notification xfce-notif';
        notif.innerHTML = buildXfceNotif(info);
        container.appendChild(notif);
    } else {
        // macOS V1 (Adam → Tristan) — Classic Mac OS System 1 style dialog
        showMacV1Dialog(info);
        return;
    }

    wireNotifButtons(notif, info, osName);
    const timer = setTimeout(() => closeNotification(notif), 10000);
    notif.addEventListener('click', () => clearTimeout(timer));
}

// ─── Classic Mac OS V1 Dialog (Adam → Tristan) ────────────────────────────────
function showMacV1Dialog(info) {
    const existing = document.getElementById('mac-mint-update-popup');
    if (existing) existing.remove();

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
    if (handle) makeDraggable(popup, handle);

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
    if (popup) popup.remove();
}


// Expose so Ms-DosMenu.js can trigger the dialog on a timer
window.showMacV1UpgradeDialog = function() {
    showMacV1Dialog(osInfo.macos);
};


// ── HTML builders ─────────────────────────────────────────────────────────────
function buildCinnamonNotif(info) {
    return `<div class="cin-notif-header">
                <span class="cin-notif-app">🍃 ${info.name}</span>
                <button class="cin-notif-close">✕</button>
            </div>
            <div class="cin-notif-body">
                <div class="cin-notif-icon">🔄</div>
                <div class="cin-notif-text">
                    <div class="cin-notif-title">${info.upgradeTitle}</div>
                    <div class="cin-notif-msg">${info.message}</div>
                </div>
            </div>
            <div class="cin-notif-actions">
                <button class="cin-notif-btn cin-btn-cancel">Later</button>
                <button class="cin-notif-btn cin-btn-upgrade">Upgrade to Debian</button>
            </div>`;
}

function buildKdeNotif(info) {
    return `<div class="kde-notif-header">
                <span class="kde-notif-icon">🔧</span>
                <div class="kde-notif-header-text">
                    <div class="kde-notif-title">${info.upgradeTitle}</div>
                    <div class="kde-notif-app">${info.name}</div>
                </div>
                <button class="kde-notif-close">✕</button>
            </div>
            <div class="kde-notif-body">${info.message}</div>
            <div class="kde-notif-actions">
                <button class="kde-notif-btn kde-btn-cancel">Later</button>
                <button class="kde-notif-btn kde-btn-upgrade">Upgrade to Legacy ▶</button>
            </div>`;
}

function buildXfceNotif(info) {
    return `<div class="xfce-notif-header">
                <span class="xfce-notif-icon">ℹ</span>
                <span class="xfce-notif-title">${info.upgradeTitle}</span>
                <button class="xfce-notif-close">✕</button>
            </div>
            <div class="xfce-notif-body">${info.message}</div>
            <div class="xfce-notif-actions">
                <button class="xfce-notif-btn xfce-btn-cancel">Later</button>
                <button class="xfce-notif-btn xfce-btn-upgrade">Install Windows 95</button>
            </div>`;
}

// ── Wire buttons ──────────────────────────────────────────────────────────────
function wireNotifButtons(notif, info, osName) {
    const closeBtn   = notif.querySelector('.cin-notif-close, .kde-notif-close, .xfce-notif-close, .notification-close');
    const cancelBtn  = notif.querySelector('.cin-btn-cancel,  .kde-btn-cancel,  .xfce-btn-cancel,  .notification-btn-cancel');
    const upgradeBtn = notif.querySelector('.cin-btn-upgrade, .kde-btn-upgrade, .xfce-btn-upgrade, .notification-btn-upgrade');

    if (closeBtn)  closeBtn.addEventListener('click',  () => closeNotification(notif));
    if (cancelBtn) cancelBtn.addEventListener('click', () => closeNotification(notif));

    if (upgradeBtn && info.nextOS) {
        upgradeBtn.addEventListener('click', () => {
            closeNotification(notif);
            if (osName === 'macos') {
                showTristanSectionAndScrollToTop();
            } else {
                document.querySelectorAll('.os-fullscreen-view.active')
                    .forEach(v => v.classList.remove('active'));
                const next = document.getElementById('view-' + info.nextOS);
                if (next) {
                    next.classList.add('active');
                    next.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    setTimeout(initDraggableWindows, 100);
                }
            }
        });
    }
}

function closeNotification(notification) {
    if (!notification || !notification.parentNode) return;
    notification.classList.add('notif-closing');
    setTimeout(() => {
        if (notification.parentNode) notification.parentNode.removeChild(notification);
    }, 320);
}

// ─── Win95 Modal Dialog (Windows XP upgrade) ──────────────────────────────────
function showWin95Dialog(info) {
    const existing    = document.getElementById('win95-update-dialog');
    const existingOvl = document.getElementById('win95-dlg-overlay');
    if (existing)    existing.remove();
    if (existingOvl) existingOvl.remove();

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
                <button class="win95-win-btn win95-dialog-xbtn" onclick="closeWin95Dialog()">✕</button>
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
            <button class="win95-dialog-btn" id="win95-upgrade-ok-btn">OK</button>
            <button class="win95-dialog-btn" onclick="closeWin95Dialog()">Cancel</button>
        </div>`;

    document.body.appendChild(overlay);
    document.body.appendChild(dialog);

    // OK button transitions to Windows XP (natan-section)
    document.getElementById('win95-upgrade-ok-btn').addEventListener('click', () => {
        closeWin95Dialog();
        const tristanSection = document.getElementById('tristan-section');
        const natanSection   = document.getElementById('natan-section');
        const xpView         = document.getElementById('view-windowsxp');

        if (tristanSection) tristanSection.style.display = 'none';
        if (natanSection)   natanSection.classList.add('active');
        if (xpView) {
            document.querySelectorAll('#natan-section .os-fullscreen-view.active')
                .forEach(v => v.classList.remove('active'));
            xpView.classList.add('active');
        }
    });

    // The dialog is also draggable
    const handle = document.getElementById('win95-dlg-handle');
    if (handle) makeDraggable(dialog, handle);

    overlay.addEventListener('click', closeWin95Dialog);
}

function closeWin95Dialog() {
    const d = document.getElementById('win95-update-dialog');
    const o = document.getElementById('win95-dlg-overlay');
    if (d) d.remove();
    if (o) o.remove();
}
