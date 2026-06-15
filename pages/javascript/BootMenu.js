/* ============================================================
   crt.js — boot menu wiring, power-on, boot sequence, transition
   ============================================================ */
(() => {
  'use strict';

  const power        = document.getElementById('crtPower');
  const bootScreen   = document.getElementById('bootScreen');
  const bootSequence = document.getElementById('bootSequence');
  const seqLog       = document.getElementById('seqLog');
  const progressFill = document.getElementById('progressFill');
  const progressLbl  = document.getElementById('progressLabel');
  const menuItems    = Array.from(document.querySelectorAll('.menu-item'));

  const FORUM_URL = 'pages/forumn/forum_homepage.php';

  const reduceMotion =
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- 1. POWER-ON ANIMATION ---------- */
  function powerOn() {
    if (reduceMotion) { focusItem(0); return; }
    power.classList.add('powering-on');
    // Remove the class once the keyframe finishes so it can be replayed.
    power.addEventListener('animationend', function done(e) {
      if (e.animationName === 'turn-on') {
        power.classList.remove('powering-on');
        power.removeEventListener('animationend', done);
        focusItem(0);
      }
    });
  }

  /* ---------- 2. KEYBOARD-NAVIGABLE MENU ---------- */
  let selected = 0;
  function focusItem(i) {
    selected = (i + menuItems.length) % menuItems.length;
    menuItems.forEach((el, idx) => el.classList.toggle('selected', idx === selected));
    menuItems[selected].focus();
  }

  document.addEventListener('keydown', (e) => {
    // Only act when the boot menu is the visible screen.
    if (bootScreen.hidden || bootScreen.style.display === 'none') return;
    if (e.key === 'ArrowDown') { e.preventDefault(); focusItem(selected + 1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); focusItem(selected - 1); }
    else if (e.key === 'Enter') { e.preventDefault(); activate(menuItems[selected]); }
  });

  menuItems.forEach((btn, idx) => {
    btn.addEventListener('mouseenter', () => focusItem(idx));
    btn.addEventListener('click', () => activate(btn));
  });

  function activate(btn) {
    const action = btn.dataset.action;
    if (action === 'forum') {
      window.location.href = FORUM_URL;
    } else if (action === 'boot') {
      runBootSequence();
    }
  }

  /* ---------- 3. BOOT SEQUENCE (POST scroll + progress) ---------- */
  const BOOT_LINES = [
    'Loading kernel image............... done',
    'Initializing virtual memory........ 16384K',
    'Probing IDE bus 0.................. Conner CFA540A',
    'Mounting root filesystem (/)....... read-write',
    'Starting system logger............. [ ok ]',
    'Bringing up loopback interface..... [ ok ]',
    'Starting init, entering runlevel 3. [ ok ]',
    'Spawning getty on tty1............. [ ok ]',
  ];

  function runBootSequence() {
    bootScreen.style.display = 'none';
    bootSequence.hidden = false;

    if (reduceMotion) { showProgressInstant(); return; }

    let i = 0;
    const printNext = () => {
      if (i < BOOT_LINES.length) {
        seqLog.textContent += BOOT_LINES[i++] + '\n';
        setTimeout(printNext, 180);
      } else {
        animateProgress();
      }
    };
    printNext();
  }

  function animateProgress() {
    let pct = 0;
    const tick = () => {
      // Slightly irregular increments feel more "real" than linear.
      pct += Math.random() * 14 + 4;
      if (pct >= 100) pct = 100;
      progressFill.style.width = pct + '%';
      progressLbl.textContent = 'LOADING ' + Math.floor(pct) + '%';
      if (pct < 100) setTimeout(tick, 120);
      else setTimeout(goToUnix, 450);
    };
    tick();
  }

  function showProgressInstant() {
    seqLog.textContent = BOOT_LINES.join('\n');
    progressFill.style.width = '100%';
    progressLbl.textContent = 'LOADING 100%';
    goToUnix();
  }

  /* ---------- 4. BOOT → UNIX TRANSITION ---------- */
  function goToUnix() {
    const reveal = () => {
      bootSequence.hidden = true;
      // Exact required snippet:
      document.getElementById('bootMenu').style.display = 'none';
      document.getElementById('unixMenu').style.display = 'block';

    };

    if (reduceMotion) { reveal(); return; }

    // Quick CRT refresh blink to sell the switch.
    power.classList.add('refresh');
    setTimeout(reveal, 160);                 // swap content mid-blink
    power.addEventListener('animationend', function off(e) {
      if (e.animationName === 'refresh-blink') {
        power.classList.remove('refresh');
        power.removeEventListener('animationend', off);
      }
    });
  }

  /* ---------- kick things off ---------- */
  window.addEventListener('load', powerOn);
})();

/* ---------- Optional: degauss jitter on menu navigation ---------- */
function degaussBlip() {
  if (reduceMotion) return;
  power.classList.add('degauss');
  setTimeout(() => power.classList.remove('degauss'), 600);
}

// Fire a subtle jitter the first time the menu gets focus.
let firstFocus = true;
const origFocusItem = focusItem;
focusItem = function (i) {
  origFocusItem(i);
  if (firstFocus) { firstFocus = false; degaussBlip(); }
};

