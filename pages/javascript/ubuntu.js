// Ubuntu OS Logic

let _ubuntuInitialized = false;
let _ubuntuClockInterval = null;

function initUbuntu() {
    if (_ubuntuInitialized) return;
    _ubuntuInitialized = true;

    // Schedule the updater prompt
    scheduleUbuntuPrompt(5000);

    // Make the LibreOffice window draggable
    if (window.makeDraggable) {
        window.makeDraggable(document.getElementById('ubuntu-libreoffice'), '.ubuntu-titlebar', '.ubuntu-window-controls');
        window.makeDraggable(document.getElementById('ubuntu-updater-dialog'), '.ubuntu-updater-header', '.ubuntu-updater-close');
    }

    // Set up click handlers for Ubuntu elements
    document.addEventListener('click', handleUbuntuClick);

    // Set up clock (guard against duplicate intervals)
    if (_ubuntuClockInterval) clearInterval(_ubuntuClockInterval);
    updateUbuntuClock();
    _ubuntuClockInterval = setInterval(updateUbuntuClock, 1000);
}

let _ubuntuPromptTimer = null;

function scheduleUbuntuPrompt(delay) {
    clearTimeout(_ubuntuPromptTimer);
    _ubuntuPromptTimer = setTimeout(showUbuntuPrompt, delay);
}

function showUbuntuPrompt() {
    const dialog = document.getElementById('ubuntu-updater-dialog');
    if (dialog) {
        // Ensure parent view is active
        const view = dialog.closest('.os-fullscreen-view');
        if (view && !view.classList.contains('active')) {
            scheduleUbuntuPrompt(3000);
            return;
        }
        dialog.classList.add('visible');
    }
}

function dismissUbuntuPrompt() {
    const dialog = document.getElementById('ubuntu-updater-dialog');
    if (dialog) {
        dialog.classList.remove('visible');
    }
}

function handleUbuntuClick(e) {
    if (e.target.closest('#ubuntu-updater-close') || e.target.closest('#ubuntu-updater-later')) {
        dismissUbuntuPrompt();
        scheduleUbuntuPrompt(20000);
        return;
    }

    if (e.target.closest('#ubuntu-updater-install')) {
        dismissUbuntuPrompt();

        const natanSection = document.getElementById('natan-section');
        if (natanSection) {
            natanSection.classList.remove('active');
            natanSection.style.display = 'none';
        }

        const jessleySection = document.getElementById('jessley-section');
        if (jessleySection) {
            jessleySection.style.display = 'block';
        }

        const windows7 = document.getElementById('windows-7');
        if (windows7) {
            windows7.style.display = 'block';
        }

        return;
    }

    const ubuntuWin = e.target.closest('.ubuntu-window, .ubuntu-updater-dialog');
    if (ubuntuWin) {
        document.querySelectorAll('.ubuntu-window, .ubuntu-updater-dialog').forEach(w => {
            if (w.classList.contains('ubuntu-updater-dialog')) {
                w.style.zIndex = 1000;
            } else {
                w.style.zIndex = 10;
            }
        });

        if (!ubuntuWin.classList.contains('ubuntu-updater-dialog')) {
            ubuntuWin.style.zIndex = 20;
        }
    }
}


function updateUbuntuClock() {
    const now = new Date();
    const timeString = now.toLocaleDateString([], { weekday: 'short' }) + ' ' + 
                       now.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12: true });
    
    const clockEl = document.querySelector('.ubuntu-topbar-center');
    if (clockEl) {
        clockEl.textContent = timeString;
    }
}

window.initUbuntu = initUbuntu;
