// Clock update
function updateClock() {
    const now = new Date();
    const timeStr = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
    const dateStr = now.getDate().toString().padStart(2, '0') + '/' + (now.getMonth() + 1).toString().padStart(2, '0') + '/' + now.getFullYear();
    document.getElementById('sys-time').innerText = timeStr;
    document.getElementById('sys-date').innerText = dateStr;
}
setInterval(updateClock, 1000);
updateClock();

// Notepad texts about Windows 7
const w7Articles = [
    "<h3>Windows 7 Release</h3><img src='https://pngimg.com/uploads/windows_logos/windows_logos_PNG37.png' style='float:right; margin:10px; width:150px;'> <p>Windows 7 was released to manufacturing on July 22, 2009, and became generally available on October 22, 2009. It is the successor to Windows Vista, released nearly three years earlier. Windows 7 was intended to be a more focused, incremental upgrade to the Windows line, with the goal of being compatible with applications and hardware with which Windows Vista was already compatible.</p>",
    "<h3>Performance & Design</h3><p>A key design goal for Windows 7 was improved performance. Boot times were significantly improved over Vista, and the operating system was optimized to run well on less powerful hardware, such as netbooks. The taskbar saw major changes, now completely revamped with a new 'Superbar' design, allowing applications to be pinned to it, replacing the Quick Launch toolbar.</p>",
    "<h3>New Features</h3><p>Windows 7 introduced the Aero Snap feature, which allows users to easily snap windows to the edges of the screen. Aero Peek allows users to view the desktop by hovering over a button on the right side of the taskbar. Windows 7 received critical acclaim across the board for its improvements over its predecessor, solidifying its place as one of the most beloved operating systems in Microsoft's history.</p>"
];

let zIndexCounter = 10;

// We will initialize 3 fixed Notepad windows
const windowsData = [];

function initWindows() {
    const container = document.getElementById('windows-container');
    const peekContainer = document.getElementById('notepad-peek');

    const notepadGroup = document.getElementById('notepad-group');
    if (notepadGroup) notepadGroup.style.display = 'flex';

    for (let i = 0; i < w7Articles.length; i++) {
        const id = 'window-' + i;
        const text = w7Articles[i];

        // 1) Create Window
        const win = document.createElement('div');
        win.className = 'window';
        win.id = id;
        win.style.left = (150 + i * 40) + 'px';
        win.style.top = (100 + i * 40) + 'px';
        // Show all windows by default
        win.style.display = 'flex';
        if (i === 2) win.classList.add('active-window');

        win.innerHTML = `
                <div class="title-bar" onmousedown="bringToFront('${id}')">
                    <div class="title-info">
                        <img src="temp-indexpart-storage/media/windows7/notepad-icon.png" alt="Notepad Icon">
                        windows 7 - Notepad
                    </div>
                    <div class="window-controls">
                        <div class="win-btn btn-min" onclick="minimizeWindow('${id}')"></div>
                        <div class="win-btn btn-max"></div>
                        <div class="win-btn btn-close" onclick="closeWindow('${id}')"></div>
                    </div>
                </div>
                <div class="window-content" onmousedown="bringToFront('${id}')">
                    <div class="menu-bar">
                        <div class="menu-item">File</div>
                        <div class="menu-item">Edit</div>
                        <div class="menu-item">Format</div>
                        <div class="menu-item">View</div>
                        <div class="menu-item">Help</div>
                    </div>
                    <div class="textarea" contenteditable="true">
                        ${text}
                    </div>
                </div>
            `;

        container.appendChild(win);
        makeDraggable(win, win.querySelector('.title-bar'));
        windowsData.push(id);

        // 2) Create Peek Thumbnail
        const thumb = document.createElement('div');
        thumb.className = 'peek-thumb';
        thumb.id = 'thumb-' + id;
        thumb.onclick = () => focusWindow(id);
        thumb.innerHTML = `
                <img src="temp-indexpart-storage/media/windows7/notepad-icon.png" alt="Preview">
                <span>Untitled - No...</span>
            `;
        peekContainer.appendChild(thumb);
    }

    bringToFront('window-2');
}

function openNotepad() {
    // Desktop icon just brings the first closed or minimized one to front
    const firstHidden = windowsData.find(id => document.getElementById(id) && document.getElementById(id).style.display === 'none');
    if (firstHidden) {
        focusWindow(firstHidden);
    } else if (windowsData.length > 0) {
        focusWindow(windowsData[0]);
    }
}

function closeWindow(id) {
    document.getElementById(id).style.display = 'none';
}

function minimizeWindow(id) {
    document.getElementById(id).style.display = 'none';
}

function minimizeAllWindows() {
    windowsData.forEach(id => {
        const win = document.getElementById(id);
        if (win) win.style.display = 'none';
    });
}

function showUpgradePopup() {
    document.getElementById('w7-update-popup').style.display = 'flex';
}

function closeUpgradePopup() {
    document.getElementById('w7-update-popup').style.display = 'none';
}

function commitUpgrade() {
    closeUpgradePopup();

    // Hide Windows 7 altogether so it doesn't reappear on resize
    document.getElementById('windows-7').style.display = 'none';

    // Show macOS latest section
    const macOs = document.getElementById('macOs-latest');
    if (macOs) macOs.style.display = 'block';
    
    // Ensure we are at the top of the page for the macOS view
    window.scrollTo(0, 0);
}

function focusWindow(id) {
    const win = document.getElementById(id);
    if (win) {
        win.style.display = 'flex';
        bringToFront(id);

        if (window.jessleyCacheState) {
            window.jessleyCacheState.setW7ActiveWindow(id);
        }
    }
}

function bringToFront(id) {
    const windows = document.querySelectorAll('.window');
    windows.forEach(w => w.classList.remove('active-window'));

    const win = document.getElementById(id);
    if (win) {
        win.style.zIndex = ++zIndexCounter;
        win.classList.add('active-window');
        win.style.display = 'flex';
    }
}

function makeDraggable(element, handle) {
    let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
    handle.onmousedown = dragMouseDown;

    function dragMouseDown(e) {
        e = e || window.event;
        if (e.target.classList.contains('win-btn')) return;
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

window.addEventListener('DOMContentLoaded', initWindows);
window.onload = function() {
    initWindows();
};
