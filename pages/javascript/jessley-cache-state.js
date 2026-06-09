(() => {
  const KEY_SECTION = 'jessley_last_section';
  const KEY_MAC_NOTE = 'jessley_last_mac_note';

  const KEY_W7_ACTIVE = 'jessley_last_w7_active_window';
  const KEY_W7_OPEN = 'jessley_last_w7_open';

  const KEY_W10_ACTIVE = 'jessley_last_w10_active_window';
  const KEY_W10_OPEN = 'jessley_last_w10_open';

  function safeGet(key) {
    try {
      return sessionStorage.getItem(key);
    } catch {
      return null;
    }
  }

  function safeSet(key, value) {
    try {
      sessionStorage.setItem(key, value);
    } catch {
      // ignore
    }
  }

  function setSection(sectionId) {
    safeSet(KEY_SECTION, sectionId);
  }

  function getSection() {
    return safeGet(KEY_SECTION);
  }

  function setMacNote(noteKey) {
    if (!noteKey) return;
    safeSet(KEY_MAC_NOTE, noteKey);
  }

  function getMacNote() {
    return safeGet(KEY_MAC_NOTE);
  }

  function setW7ActiveWindow(id) {
    if (!id) return;
    safeSet(KEY_W7_ACTIVE, id);
    safeSet(KEY_W7_OPEN, '1');
    setSection('windows-7');
  }

  function setW10ActiveWindow(id) {
    if (!id) return;
    safeSet(KEY_W10_ACTIVE, id);
    safeSet(KEY_W10_OPEN, '1');
    setSection('windows10');
  }

  function getW7ActiveWindow() {
    return safeGet(KEY_W7_ACTIVE);
  }

  function getW10ActiveWindow() {
    return safeGet(KEY_W10_ACTIVE);
  }

  function wasW7Open() {
    return safeGet(KEY_W7_OPEN) === '1';
  }

  function wasW10Open() {
    return safeGet(KEY_W10_OPEN) === '1';
  }

  function showSection(sectionId) {
    if (!sectionId) return;

    const w7 = document.getElementById('windows-7');
    const mac = document.getElementById('macOs-latest');
    const w10 = document.getElementById('windows10');

    if (!w7 || !mac || !w10) return;

    // Important: don't hide other OS sections during early startup.
    // This prevents breaking Windows 7 taskbar pinned UI (notepad-group).
    const el =
      sectionId === 'windows-7' ? w7 :
      sectionId === 'macOs-latest' ? mac :
      sectionId === 'windows10' ? w10 :
      null;

    if (el) el.style.display = 'block';
  }

  function restoreSection() {
    const section = getSection();

    // Default behaviour if nothing stored: keep existing initial state (windows-7 visible, others hidden).
    if (!section) return;

    showSection(section);
  }

  // Restore after initial DOM+window init scripts have run.
  // We rely on each OS script to have already created their notepad windows by window.onload,
  // so we schedule restoration shortly.
  function selectMacNoteTab(noteKey) {
    if (typeof window.switchMacNote !== 'function') return;

    // Robust tab lookup: find element whose onclick contains the noteKey
    const items = document.querySelectorAll('.mac-list-item');
    for (const el of items) {
      const onclick = el.getAttribute('onclick') || '';
      if (onclick.includes(`switchMacNote('${noteKey}'`)) {
        window.switchMacNote(noteKey, el);
        return;
      }
    }
  }

  function restoreLater() {
    const section = getSection();
    if (!section) return;

    // Ensure correct section visible first
    showSection(section);

    // macOS tab restoration (if macOS is currently cached)
    const macNote = getMacNote();
    if (section === 'macOs-latest' && macNote) {
      selectMacNoteTab(macNote);
    }

    // Windows 7 focus restoration
    const w7Active = getW7ActiveWindow();
    if (section === 'windows-7' && w7Active) {
      const win = document.getElementById(w7Active);
      if (win) {
        win.style.display = 'flex';
        if (typeof window.bringToFront === 'function') {
          window.bringToFront(w7Active);
        }
      }
    }

    // Windows 10 focus restoration
    const w10Active = getW10ActiveWindow();
    if (section === 'windows10' && w10Active) {
      const win = document.getElementById(w10Active);
      if (win) {
        win.style.display = 'flex';
        if (typeof window.bringToFront10 === 'function') {
          window.bringToFront10(w10Active);
        }
      }
    }
  }

  // Expose tiny API for the other JS files to call.
  window.jessleyCacheState = {
    setSection,
    getSection,
    setMacNote,
    setW7ActiveWindow,
    setW10ActiveWindow,
    restoreSection,
    restoreLater
  };

  function forceRestoreLoop(maxMs) {
    const start = Date.now();

    const tick = () => {
      restoreSection();
      restoreLater();

      if (Date.now() - start < maxMs) {
        requestAnimationFrame(tick);
      }
    };

    setTimeout(tick, 10);
  }

  document.addEventListener('DOMContentLoaded', () => {
    // Don't immediately hide/show sections on DOMContentLoaded;
    // windows7.js/windows10.js build their DOM on window.onload.
    setTimeout(() => restoreSection(), 350);
    setTimeout(() => forceRestoreLoop(1200), 400);
  });
})();
