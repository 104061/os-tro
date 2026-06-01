// Windows 10 Functions (simple "experience")

let zIndexCounterWin10 = 10;
const windows10State = {
    notepadOpen: false,
    z: 10
};

function updateWin10Clock() {
    const now = new Date();

    const timeStr =
        now.getHours().toString().padStart(2, '0') + ':' +
        now.getMinutes().toString().padStart(2, '0');

    const dateStr =
        now.getDate().toString().padStart(2, '0') + '/' +
        (now.getMonth() + 1).toString().padStart(2, '0') + '/' +
        now.getFullYear();

    const timeEl = document.getElementById('win10-sys-time');
    const dateEl = document.getElementById('win10-sys-date');

    if (timeEl) timeEl.innerText = timeStr;
    if (dateEl) dateEl.innerText = dateStr;
}

function win10MakeDraggable(element, handle) {
    if (!element || !handle) return;

    let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;

    handle.onmousedown = dragMouseDown;

    function dragMouseDown(e) {
        e = e || window.event;
        // do not drag when clicking window control buttons
        const isControl = e.target && e.target.classList && e.target.classList.contains('win10-btn');
        if (isControl) return;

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

        element.style.top = (element.offsetTop - pos2) + 'px';
        element.style.left = (element.offsetLeft - pos1) + 'px';
    }

    function closeDragElement() {
        document.onmouseup = null;
        document.onmousemove = null;
    }
}

function win10BringToFront(winId) {
    const win = document.getElementById(winId);
    if (!win) return;

    windows10State.z += 1;

    // Remove "active" from other win10 windows
    document.querySelectorAll('.win10-window').forEach(w => w.classList.remove('active-window'));
    win.classList.add('active-window');

    win.style.zIndex = windows10State.z;
    win.style.display = 'flex';
}

function openWin10Notepad() {
    const win = document.getElementById('win10-notepad-window');
    if (!win) return;

    win.style.display = 'flex';
    win10BringToFront('win10-notepad-window');

    windows10State.notepadOpen = true;

    // optional: ensure it looks "focused"
    const peek = document.getElementById('win10-notepad-peek');
    if (peek) peek.style.display = 'none';
}

function closeWin10Notepad() {
    const win = document.getElementById('win10-notepad-window');
    if (!win) return;

    win.style.display = 'none';
    windows10State.notepadOpen = false;
}

function initWin10() {
    // clock
    updateWin10Clock();
    setInterval(updateWin10Clock, 1000);

    // taskbar start notepad
    window.openWin10Notepad = openWin10Notepad;

    // notepad window logic
    window.closeWin10Notepad = closeWin10Notepad;

    const win = document.getElementById('win10-notepad-window');
    if (win) {
        const handle = win.querySelector('.win10-titlebar');
        win10MakeDraggable(win, handle);
    }

    // start menu (very simple)
    const startBtn = document.getElementById('win10-start-btn');
    const startMenu = document.getElementById('win10-start-menu');

    if (startBtn && startMenu) {
        startBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            startMenu.classList.toggle('open');
        });

        document.addEventListener('click', () => {
            startMenu.classList.remove('open');
        });
    }

    // start menu click items
    const notepadItem = document.getElementById('win10-start-notepad');
    if (notepadItem) {
        notepadItem.addEventListener('click', (e) => {
            e.stopPropagation();
            startMenu && startMenu.classList.remove('open');
            openWin10Notepad();
        });
    }

    // Desktop icons
    const desktopNotepad = document.getElementById('win10-desktop-notepad');
    if (desktopNotepad) {
        desktopNotepad.addEventListener('dblclick', () => openWin10Notepad());
    }
}

window.addEventListener('load', () => {
    // only initialize when windows10 section exists
    const win10Section = document.getElementById('windows10');
    if (!win10Section) return;

    initWin10();
});
