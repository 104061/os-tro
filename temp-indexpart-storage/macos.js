// macOS Functions

function updateMacClock() {
    const el = document.getElementById('mac-clock');
    if (!el) return;

    const now = new Date();
    const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    const day = days[now.getDay()];

    let hours = now.getHours();
    const minutes = now.getMinutes().toString().padStart(2, '0');
    const ampm = hours >= 12 ? 'PM' : 'AM';

    hours = hours % 12;
    hours = hours ? hours : 12;

    el.innerText = `${day} ${now.getDate()} ${now.toLocaleString('en-US', { month: 'short' })} ${hours}:${minutes} ${ampm}`;
}

setInterval(updateMacClock, 1000);
window.addEventListener('load', updateMacClock);

function openMacNotes() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        win.classList.add('active');
        const dot = document.getElementById('dock-dot-notes');
        if (dot) dot.classList.add('active');

        if (window.jessleyCacheState) {
            window.jessleyCacheState.setSection('macOs-latest');

            const activeTab = document.querySelector('.mac-list-item.active');
            if (activeTab && activeTab.getAttribute('onclick')) {
                const m = activeTab.getAttribute('onclick').match(/switchMacNote\('([^']+)'/);
                if (m && m[1]) window.jessleyCacheState.setMacNote(m[1]);
            }
        }
    }
}

function closeMacNotes() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        win.classList.remove('active');
        const dot = document.getElementById('dock-dot-notes');
        if (dot) dot.classList.remove('active');
    }
}

function minMacNotes() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        win.classList.remove('active');
    }
}

function makeMacDraggable(element, handle) {
    let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
    handle.onmousedown = dragMouseDown;

    function dragMouseDown(e) {
        e = e || window.event;
        if (e.target.classList.contains('mac-dot') || e.target.closest('.mac-traffic-lights')) return;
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

function initMacWindow() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        const handle = win.querySelector('.mac-titlebar');
        if (handle) makeMacDraggable(win, handle);
    }
}

// macOS Notes Logic for Tabs
const macNotesData = {
    'sequoia': {
        title: 'macOS 15 Sequoia',
        date: 'May 27, 2026 at 10:41 PM',
        content: `<h1>macOS 15 Sequoia</h1>
                  <p>macOS 15 Sequoia was announced on June 10, 2024, at WWDC24, and released later that year. It serves as the successor to macOS Sonoma and represents a major milestone in Apple's integration of artificial intelligence into its desktop operating system. Rather than completely overhauling the visual design, Sequoia focused on creating a tighter ecosystem with iOS and introducing system-wide AI capabilities.</p>
                  <p><strong>Key Historical Features & Changes:</strong></p>
                  <ul>
                      <li><strong>Apple Intelligence:</strong> Marked Apple's official transition into generative AI, deeply integrating writing tools and context-aware actions directly into the OS.</li>
                      <li><strong>iPhone Mirroring:</strong> Allowed users to view and control their iPhone directly from their Mac, continuing Apple's long-term trend of bridging the gap between desktop and mobile platforms.</li>
                      <li><strong>Window Tiling:</strong> Introduced native window snapping similar to Windows' Aero Snap (which released 15 years prior in Windows 7), a feature highly requested by Mac users for years.</li>
                      <li><strong>Dedicated Passwords App:</strong> Replaced the previously hidden Keychain settings utility with a standalone, dedicated application, standardizing credential management across all Apple devices.</li>
                  </ul>`
    },
    'intelligence': {
        title: 'Apple Intelligence',
        date: 'Yesterday at 3:15 PM',
        content: `<h1>Apple Intelligence</h1>
                  <p>Introduced alongside macOS Sequoia and iOS 18, Apple Intelligence was Apple's late but highly integrated response to the generative AI boom of the early 2020s.</p>
                  <p>Unlike competing web-based chatbots at the time, Apple focused heavily on on-device processing and privacy. It utilized local small language models (SLMs) running directly on Apple Silicon, with complex requests offloaded to "Private Cloud Compute" servers designed not to retain user data.</p>
                  <p><strong>Notable Implementations:</strong></p>
                  <ul>
                    <li><strong>Writing Tools:</strong> Provided system-wide proofreading, rewriting (matching different tones), and summarization across native and third-party apps.</li>
                    <li><strong>Siri Overhaul:</strong> Gave the historically criticized Siri voice assistant context-awareness, screen-awareness, and a new glowing border animation.</li>
                    <li><strong>Image Playground:</strong> Allowed users to generate stylized images (animation, illustration, sketch) locally without internet dependencies.</li>
                  </ul>`
    }
};

function switchMacNote(noteKey, element) {
    // Highlight the active tab
    const listItems = document.querySelectorAll('.mac-list-item');
    listItems.forEach(item => item.classList.remove('active'));
    if (element) {
        element.classList.add('active');
    }

    // Persist selected note tab
    if (window.jessleyCacheState) {
        window.jessleyCacheState.setSection('macOs-latest');
        window.jessleyCacheState.setMacNote(noteKey);
    }

    // Replace actual content in the view
    const note = macNotesData[noteKey];
    const textArea = document.querySelector('.mac-text-area');
    const toolbarDate = document.getElementById('mac-note-date');
    
    if(textArea && note) {
        textArea.innerHTML = note.content;
    }
    if (toolbarDate && note) {
        toolbarDate.innerText = note.date;
    }
}

// Start macOS scripts independently
window.addEventListener('load', function() {
    initMacWindow();

    // macOS -> Windows 10 upgrade popup (reappears every ~10s until user upgrades)
    let mac10PopupOpen = false;
    let hasUpgradedToWin10 = false;

    window.showMac10UpgradePopup = function () {
        if (hasUpgradedToWin10) return;
        const popup = document.getElementById('mac10-update-popup');
        if (!popup) return;

        // slide-in from side
        popup.style.display = 'block';
        popup.classList.remove('mac10-popup-slide-out');
        popup.classList.add('mac10-popup-slide-in');
        mac10PopupOpen = true;
    };

    window.closeMac10UpgradePopup = function () {
        const popup = document.getElementById('mac10-update-popup');
        if (!popup) return;

        popup.classList.remove('mac10-popup-slide-in');
        popup.classList.add('mac10-popup-slide-out');

        // after animation, hide
        setTimeout(() => {
            popup.style.display = 'none';
            mac10PopupOpen = false;
            popup.classList.remove('mac10-popup-slide-out');
        }, 220);
    };

    window.commitMacUpgradeToWin10 = function () {
        const macSection = document.getElementById('macOs-latest');
        const win10Section = document.getElementById('windows10');

        if (macSection) {
            macSection.style.display = 'none';
            macSection.style.visibility = 'hidden';
            macSection.style.opacity = '0';
        }

        if (win10Section) {
            win10Section.style.display = 'block';
            win10Section.style.visibility = 'visible';
            win10Section.style.opacity = '1';
        }

        hasUpgradedToWin10 = true;
        closeMac10UpgradePopup();
    };

    function isMacOsCurrentlyVisible() {
        const macSection = document.getElementById('macOs-latest');
        if (!macSection) return false;

        const macStyle = window.getComputedStyle(macSection);
        if (!macStyle) return false;

        // Must not be hidden by CSS
        if (macStyle.display === 'none' || macStyle.visibility === 'hidden' || macStyle.opacity === '0') return false;

        // Must actually take up space in the layout
        const macRect = macSection.getBoundingClientRect();
        if (!(macRect.width > 0 && macRect.height > 0)) return false;

        // Hard gate: never show if Windows 7 section is visible
        const w7Section = document.getElementById('windows-7');
        if (w7Section) {
            const w7Style = window.getComputedStyle(w7Section);
            if (w7Style && w7Style.display !== 'none' && w7Style.visibility !== 'hidden' && w7Style.opacity !== '0') {
                const w7Rect = w7Section.getBoundingClientRect();
                if (w7Rect.width > 0 && w7Rect.height > 0) return false;
            }
        }

        return true;
    }

    // Interval/timer handles so we can stop when not on macOS
    let reappearIntervalId = null;
    let firstTimeoutId = null;

    // We only start the popup timer AFTER macOS becomes visible.
    // - first show: 7 seconds after macOS opens
    // - subsequent re-appears: every 10 seconds after closing (while macOS stays visible)
    let wasMacOsVisibleLastTick = false;

    function startTimersIfNeeded() {
        if (hasUpgradedToWin10) return;
        if (!isMacOsCurrentlyVisible()) return;

        // Start reappear interval once macOS is visible
        if (!reappearIntervalId) {
            reappearIntervalId = setInterval(() => {
                if (hasUpgradedToWin10) return;

                if (!isMacOsCurrentlyVisible()) {
                    if (mac10PopupOpen) window.closeMac10UpgradePopup();
                    return;
                }

                if (!mac10PopupOpen) {
                    window.showMac10UpgradePopup();
                }
            }, 10000);
        }

        // First popup show: 7 seconds after macOS becomes visible
        if (!mac10PopupOpen && !firstTimeoutId) {
            firstTimeoutId = setTimeout(() => {
                firstTimeoutId = null;
                if (hasUpgradedToWin10) return;
                if (isMacOsCurrentlyVisible() && !mac10PopupOpen) {
                    window.showMac10UpgradePopup();
                }
            }, 7000);
        }
    }

    function stopTimersWhenNotOnMac() {
        // If macOS is not visible, close popup and clear one-shot timer.
        if (!isMacOsCurrentlyVisible()) {
            if (mac10PopupOpen) window.closeMac10UpgradePopup();
            if (firstTimeoutId) {
                clearTimeout(firstTimeoutId);
                firstTimeoutId = null;
            }
            // Keep reappearIntervalId running; it self-gates via isMacOsCurrentlyVisible().
        }
    }

    // Poll for macOS becoming visible and start timers exactly then.
    const startPollId = setInterval(() => {
        if (hasUpgradedToWin10) {
            clearInterval(startPollId);
            return;
        }

        const macVisibleNow = isMacOsCurrentlyVisible();

        if (macVisibleNow && !wasMacOsVisibleLastTick) {
            // macOS just opened -> start 7s timer
            startTimersIfNeeded();
        } else if (macVisibleNow) {
            // still visible -> ensure timers exist
            startTimersIfNeeded();
        } else {
            // not visible
            stopTimersWhenNotOnMac();
        }

        wasMacOsVisibleLastTick = macVisibleNow;
    }, 250);

    // Also gate immediately on visibility changes (resize, scroll, switching sections)
    window.addEventListener('resize', () => {
        if (hasUpgradedToWin10) return;
        stopTimersWhenNotOnMac();
    });

    window.addEventListener('scroll', () => {
        if (hasUpgradedToWin10) return;
        stopTimersWhenNotOnMac();
    });
});
