/* Clock update */
function updateClock10() {
    const now = new Date();
    const timeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
    const dateStr = now.getDate().toString().padStart(2, '0') + '/' + (now.getMonth() + 1).toString().padStart(2, '0') + '/' + now.getFullYear();
    document.getElementById('sys-time10').innerText = timeStr;
    document.getElementById('sys-date10').innerText = dateStr;
}
setInterval(updateClock10, 1000);
updateClock10();

// Notepad texts about Windows 10
const w10Articles = [
    "<h3>Windows 10 Release</h3> <p>Windows 10 was introduced as a unified operating system across devices, combining a familiar desktop experience with a more modern user interface. It was designed to improve performance, security, and app compatibility while enabling updates over time.</p>",
    "<h3>Performance & Design</h3><p>Windows 10 focused on performance improvements and a redesigned taskbar experience. Features such as virtual desktops, improved window management, and refined system settings helped users customize their workflow while maintaining consistency across hardware.</p>",
    "<h3>New Features</h3><p>Windows 10 introduced or popularized several user-facing enhancements, including the Start menu improvements, new notification controls, and support for modern security features. It also improved multitasking with tools that make organizing windows easier.</p>"
];

let zIndexCounter10 = 10;

// We will initialize 3 fixed Notepad windows
const windowsData10 = [];

function initWindows10() {
    const container = document.getElementById('windows-container10');
    const peekContainer = document.getElementById('notepad-peek10');
    const group = document.getElementById('notepad-group10');
    if (!container || !peekContainer || !group) return;

    group.style.display = 'flex';

    for (let i = 0; i < w10Articles.length; i++) {
        const id = 'window10-' + i;
        const text = w10Articles[i];

        // 1) Create Window
        const win = document.createElement('div');
        win.className = 'window10';
        win.id = id;
        win.style.left = (150 + i * 40) + 'px';
        win.style.top  = (100 + i * 40) + 'px';
        win.style.display = 'flex';
        if (i === 2) win.classList.add('active-window10');

        win.innerHTML = `
            <div class="title-bar10" onmousedown="bringToFront10('${id}')">
                <div class="title-info10">
                    <img src="temp-indexpart-storage/media/windows10/notepad.png" alt="Notepad Icon">
                    Untitled - Notepad
                </div>
                <div class="window-controls10">
                    <div class="win-btn10 btn-min10" onclick="minimizeWindow10('${id}')">
                        <svg width="10" height="2" viewBox="0 0 10 2" xmlns="http://www.w3.org/2000/svg">
                            <rect width="10" height="1.5" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="win-btn10 btn-max10">
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.75" y="0.75" width="8.5" height="8.5" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </div>
                    <div class="win-btn10 btn-close10" onclick="closeWindow10('${id}')">
                        <svg width="10" height="10" viewBox="0 0 10 10" xmlns="http://www.w3.org/2000/svg">
                            <line x1="0.5" y1="0.5" x2="9.5" y2="9.5" stroke="currentColor" stroke-width="1.5"/>
                            <line x1="9.5" y1="0.5" x2="0.5" y2="9.5" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="window-content10" onmousedown="bringToFront10('${id}')">
                <div class="menu-bar10">
                    <div class="menu-item10">File</div>
                    <div class="menu-item10">Edit</div>
                    <div class="menu-item10">Format</div>
                    <div class="menu-item10">View</div>
                    <div class="menu-item10">Help</div>
                </div>
                <div class="textarea10" contenteditable="true">
                    ${text}
                </div>
            </div>
        `;

        container.appendChild(win);
        makeDraggable10(win, win.querySelector('.title-bar10'));
        windowsData10.push(id);

        // 2) Create Peek Thumbnail
        const thumb = document.createElement('div');
        thumb.className = 'peek-thumb10';
        thumb.id = 'thumb10-' + id;
        thumb.onclick = () => focusWindow10(id);
        thumb.innerHTML = `
            <img src="temp-indexpart-storage/media/windows10/notepad.png" alt="Preview">
            <span>Untitled - Notepad</span>
        `;
        peekContainer.appendChild(thumb);
    }

    bringToFront10('window10-2');

    // Auto-show Win11 upgrade notification after 8 seconds on Win10
    setTimeout(() => {
        const w10 = document.getElementById('windows10');
        if (w10 && w10.style.display !== 'none' && w10.style.visibility !== 'hidden') {
            showUpgradePopup10();
        }
    }, 8000);
}

function openNotepad10() {
    // Desktop icon just brings the first closed or minimized one to front
    const firstHidden = windowsData10.find(id => document.getElementById(id) && document.getElementById(id).style.display === 'none');
    if (firstHidden) {
        focusWindow10(firstHidden);
    } else if (windowsData10.length > 0) {
        focusWindow10(windowsData10[0]);
    }
}

function closeWindow10(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

function minimizeWindow10(id) {
    const el = document.getElementById(id);
    if (el) el.style.display = 'none';
}

function minimizeAllWindows10() {
    windowsData10.forEach(id => {
        const win = document.getElementById(id);
        if (win) win.style.display = 'none';
    });
}

function showUpgradePopup10() {
    const notif = document.getElementById('w10-win11-notification');
    if (notif) {
        notif.style.display = 'block';
        notif.classList.add('show');
    }
}

function closeW11Notification() {
    const notif = document.getElementById('w10-win11-notification');
    if (notif) {
        notif.style.display = 'none';
        notif.classList.remove('show');
    }
}

// Alias so any old references still work
function closeUpgradePopup10() { closeW11Notification(); }

function commitUpgrade10() {
    closeW11Notification();

    const w10 = document.getElementById('windows10');
    if (w10) w10.classList.add('screen-glitch');

    // After glitch animation ends, show BSOD
    setTimeout(() => {
        if (w10) {
            w10.classList.remove('screen-glitch');
            w10.style.display = 'none';
        }
        showBsod();
    }, 1450);
}

function showBsod() {
    const bsod = document.getElementById('w10-bsod');
    if (!bsod) return;
    bsod.style.display = 'flex';

    // Count up to 13 % then stall
    let pct = 0;
    const el = document.getElementById('bsod-percent');
    const timer = setInterval(() => {
        if (pct >= 13) {
            clearInterval(timer);
            // Show forum popup ~5 s after stalling
            setTimeout(showBsodForumPopup, 5000);
            return;
        }
        pct++;
        if (el) el.textContent = pct;
    }, 380);
}

function showBsodForumPopup() {
    const bsod = document.getElementById('w10-bsod');
    if (bsod) bsod.style.display = 'none';

    const popup = document.getElementById('bsod-forum-popup');
    if (popup) popup.style.display = 'flex';
}

function closeBsodForum() {
    const popup = document.getElementById('bsod-forum-popup');
    if (popup) popup.style.display = 'none';
}

function goToForum() {
    // Forum link will be added later
    // window.open('FORUM_LINK_HERE', '_blank');
    closeBsodForum();
}

function focusWindow10(id) {
    const win = document.getElementById(id);
    if (win) {
        win.style.display = 'flex';
        bringToFront10(id);
    }
}

function bringToFront10(id) {
    const windows = document.querySelectorAll('.window10');
    windows.forEach(w => w.classList.remove('active-window10'));

    const win = document.getElementById(id);
    if (win) {
        win.style.zIndex = ++zIndexCounter10;
        win.classList.add('active-window10');
        win.style.display = 'flex';
    }
}

function makeDraggable10(element, handle) {
    if (!handle) return;

    let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
    handle.onmousedown = dragMouseDown;

    function dragMouseDown(e) {
        e = e || window.event;
        if (e.target.classList && e.target.classList.contains('win-btn10')) return;
        e.preventDefault();
        pos3 = e.clientX;
        pos4 = e.clientY;
        document.onmouseup = closeDragElement;
        document.onmousemove = elementDrag;
    }

    function elementDrag(e) {
        e = e || window.event;
        e.preventDefault();
        pos1 = pos3 - e.clientX;
        pos2 = pos4 - e.clientY;
        pos3 = e.clientX;
        pos4 = e.clientY;
        element.style.top = (element.offsetTop - pos2) + "px";
        element.style.left = (element.offsetLeft - pos1) + "px";
    }

    function closeDragElement() {
        document.onmouseup = null;
        document.onmousemove = null;
    }
}

window.onload = function() {
    initWindows10();
}
