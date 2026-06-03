// ===== Natan OS Section — Windows XP & Mac OS X =====

// ─── Initialisation ──────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    updateNatanClocks();
    setInterval(updateNatanClocks, 1000);

    document.addEventListener('click', handleNatanClick);

    makeDraggable(document.getElementById('xp-notepad'),       '.xp-titlebar',      '.xp-btn');
    makeDraggable(document.getElementById('xp-word'),          '.xp-titlebar',      '.xp-btn');
    makeDraggable(document.getElementById('macosx-textedit'),  '.macosx-titlebar',  '.macosx-btn');
    makeDraggable(document.getElementById('macosx-update-dialog'), '.macosx-dialog-titlebar', '.macosx-dialog-light');

    setupWordToolbar();
    const wordArea = document.getElementById('xp-word-area');
    if (wordArea) wordArea.addEventListener('input', updateWordCount);

    // Show update prompts after 5 s
    schedulePrompt('xp-update-balloon',    5000);
    schedulePrompt('macosx-update-dialog', 5000);

    // When tristan.js navigates to a natan OS view, hide tristan and start XP typing
    const natanSection = document.getElementById('natan-section');
    const tristanSection = document.getElementById('tristan-section');
    if (natanSection && tristanSection) {
        const observer = new MutationObserver(mutations => {
            for (const m of mutations) {
                if (m.type === 'attributes' && m.attributeName === 'class' && m.target.classList.contains('active')) {
                    tristanSection.style.display = 'none';
                    natanSection.classList.add('active');
                    // Start typing for the newly-active OS view
                    const id = m.target.id;
                    if (id === 'view-windowsxp') startTypingAnimation('xp-notepad-area', osHistories.windowsxp);
                }
            }
        });
        natanSection.querySelectorAll('.os-fullscreen-view').forEach(v => {
            observer.observe(v, { attributes: true });
        });
    }
});

// ─── Click Handler ───────────────────────────────────────────────────────────
function handleNatanClick(e) {
    // XP start menu
    if (e.target.closest('.xp-start-btn')) {
        e.stopPropagation();
        document.getElementById('xp-start-menu')?.classList.toggle('active');
        return;
    }
    if (!e.target.closest('.xp-start-btn, .xp-start-menu')) {
        document.getElementById('xp-start-menu')?.classList.remove('active');
    }

    // Bring XP windows to front
    const xpWin = e.target.closest('.xp-window');
    if (xpWin) {
        document.querySelectorAll('.xp-window').forEach(w => { w.style.zIndex = 10; });
        xpWin.style.zIndex = 20;
    }

    // XP balloon — Upgrade Now
    if (e.target.closest('#xp-balloon-upgrade')) {
        navigateTo('macosx');
        return;
    }
    // XP balloon — Remind me later / close
    if (e.target.closest('#xp-balloon-later, #xp-balloon-close')) {
        dismissPrompt('xp-update-balloon', 20000);
        return;
    }

    // Mac dialog — Install
    if (e.target.closest('#macosx-dialog-install')) {
        navigateTo('archlinux');
        return;
    }
    // Mac dialog — Later
    if (e.target.closest('#macosx-dialog-later')) {
        dismissPrompt('macosx-update-dialog', 20000);
        return;
    }

    // Bring Mac windows to front
    const macWin = e.target.closest('.macosx-window');
    if (macWin) {
        document.querySelectorAll('.macosx-window').forEach(w => { w.style.zIndex = 10; });
        macWin.style.zIndex = 20;
    }
}

// ─── Update Prompt System ────────────────────────────────────────────────────
const _promptTimers = {};

function schedulePrompt(id, delay) {
    clearTimeout(_promptTimers[id]);
    _promptTimers[id] = setTimeout(() => showPrompt(id), delay);
}

function showPrompt(id) {
    const el = document.getElementById(id);
    if (!el) return;
    // Only show when parent OS view is active
    const view = el.closest('.os-fullscreen-view');
    if (view && !view.classList.contains('active')) {
        schedulePrompt(id, 3000); // retry later
        return;
    }
    el.classList.add('visible');
}

function dismissPrompt(id, reappearDelay) {
    document.getElementById(id)?.classList.remove('visible');
    schedulePrompt(id, reappearDelay);
}

// ─── Navigation ──────────────────────────────────────────────────────────────
function navigateTo(osId) {
    document.querySelectorAll('.os-fullscreen-view').forEach(v => v.classList.remove('active'));
    const next = document.getElementById('view-' + osId);
    if (next) {
        next.classList.add('active');
        next.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // Kick-start the new OS prompt
        const promptMap = { macosx: 'macosx-update-dialog' };
        if (promptMap[osId]) schedulePrompt(promptMap[osId], 5000);
        
        if (osId === 'windowsxp') startTypingAnimation('xp-notepad-area', osHistories.windowsxp);
        if (osId === 'macosx') startTypingAnimation('macosx-textedit-area', osHistories.macosx);
        if (osId === 'archlinux') window.initArch?.();
        if (osId === 'ubuntu') {
            window.initUbuntu?.();
            startTypingAnimation('ubuntu-writer-area', osHistories.ubuntu);
        }
    }
}
window.navigateTo = navigateTo;

// ─── Live Clocks ─────────────────────────────────────────────────────────────
function updateNatanClocks() {
    const now  = new Date();
    const time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    const date = now.toLocaleDateString([], { day: '2-digit', month: '2-digit', year: 'numeric' });
    const macTime = now.toLocaleDateString([], { weekday: 'short' }) + ' ' +
                    now.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12: true });

    document.querySelectorAll('.xp-clock').forEach(el => { el.innerHTML = time + '<br>' + date; });
    document.querySelectorAll('.macosx-clock').forEach(el => { el.textContent = macTime; });
    document.querySelectorAll('.live-clock-arch').forEach(el => { el.textContent = time; });
}

// ─── Word Count ──────────────────────────────────────────────────────────────
function updateWordCount() {
    const area = document.getElementById('xp-word-area');
    const bar  = document.getElementById('xp-word-count');
    if (!area || !bar) return;
    const words = area.value.trim() === '' ? 0 : area.value.trim().split(/\s+/).length;
    bar.textContent = words + ' word' + (words !== 1 ? 's' : '');
}

// ─── Word Toolbar ─────────────────────────────────────────────────────────────
function setupWordToolbar() {
    const fmt = { bold: ['**','**'], italic: ['_','_'], underline: ['__','__'], strike: ['~~','~~'] };
    document.querySelectorAll('.xp-tool-btn[data-cmd]').forEach(btn => {
        btn.addEventListener('click', function () {
            const area = document.getElementById('xp-word-area');
            if (!area) return;
            area.focus();
            const s = area.selectionStart, e = area.selectionEnd;
            const pair = fmt[this.getAttribute('data-cmd')];
            if (pair) {
                area.value = area.value.substring(0, s) + pair[0] +
                             area.value.substring(s, e) + pair[1] +
                             area.value.substring(e);
                area.selectionStart = s + pair[0].length;
                area.selectionEnd   = e + pair[0].length;
                updateWordCount();
            }
            this.classList.add('xp-tool-active');
            setTimeout(() => this.classList.remove('xp-tool-active'), 200);
        });
    });
}

// ─── Draggable ───────────────────────────────────────────────────────────────
function makeDraggable(win, titlebarSel, ignoreSel) {
    if (!win) return;
    const bar = win.querySelector(titlebarSel);
    if (!bar) return;
    let drag = false, sx = 0, sy = 0, ox = 0, oy = 0;
    bar.addEventListener('mousedown', function (e) {
        if (ignoreSel && e.target.closest(ignoreSel)) return;
        drag = true;
        sx = e.clientX; sy = e.clientY;
        const r = win.getBoundingClientRect();
        ox = r.left; oy = r.top;
        win.style.left = ox + 'px'; win.style.top = oy + 'px';
        win.style.right = win.style.bottom = 'auto';
        win.style.transform = 'none';
        e.preventDefault();
    });
    document.addEventListener('mousemove', e => {
        if (!drag) return;
        win.style.left = (ox + e.clientX - sx) + 'px';
        win.style.top  = (oy + e.clientY - sy) + 'px';
    });
    document.addEventListener('mouseup', () => { drag = false; });
}

window.makeDraggable = makeDraggable;

const osHistories = {
    'windowsxp': "Windows XP, released in October 2001, is one of the most popular and enduring operating systems in history. It introduced the visual 'Luna' theme, a modernized Start menu, and improved stability with the Windows NT kernel, bridging the gap between consumer and business operating systems.",
    'macosx': "Mac OS X (now macOS) was introduced in 2001, completely replacing the classic Mac OS. Built on a Unix-based foundation (Darwin), it featured the iconic and glossy 'Aqua' user interface. It brought preemptive multitasking, protected memory, and a rock-solid core to Apple computers.",
    'ubuntu': "Ubuntu is a popular Linux distribution based on Debian, first released in October 2004 by Canonical. With the motto 'Linux for human beings', it focused on usability, security, and regular release cycles. It has become one of the most widely used Linux distributions for both desktops and servers."
};

let typeIntervals = {};

function startTypingAnimation(textareaId, text) {
    const area = document.getElementById(textareaId);
    if (!area) return;
    area.value = '';
    clearInterval(typeIntervals[textareaId]);
    let i = 0;
    typeIntervals[textareaId] = setInterval(() => {
        area.value += text.charAt(i);
        i++;
        if (i >= text.length) clearInterval(typeIntervals[textareaId]);
    }, 40); // 40ms per character
}

setTimeout(() => {
    if (document.getElementById('view-windowsxp')?.classList.contains('active')) {
        startTypingAnimation('xp-notepad-area', osHistories.windowsxp);
    }
}, 1000);
