function toggleThemeMenu(event) {
    event.stopPropagation();

    const menu = document.getElementById('themeMenu');
    if (menu) {
        menu.classList.toggle('open');
    }
}

function closeThemeMenu() {
    const menu = document.getElementById('themeMenu');
    if (menu) {
        menu.classList.remove('open');
    }
}

function updateThemeOptionState(theme) {
    const themeOptions = document.querySelectorAll('.theme-option[data-theme-value]');
    themeOptions.forEach(function (option) {
        const isActive = option.getAttribute('data-theme-value') === theme;
        option.classList.toggle('active', isActive);
    });
}

// Tracks timers so rapid theme switches don't overlap and leave the
// body stuck in a half-transitioned state.
let themeTransitionTimers = [];

function clearThemeTransitionTimers() {
    themeTransitionTimers.forEach(function (id) {
        window.clearTimeout(id);
    });
    themeTransitionTimers = [];
}

function runThemeTransition(theme) {
    const body = document.body;
    const themeSelect = document.getElementById('theme');
    const reduceMotion = body.getAttribute('data-reduce-motion') === '1';

    if (themeSelect && themeSelect.value !== theme) {
        themeSelect.value = theme;
    }

    updateThemeOptionState(theme);

    // Reduced motion: swap instantly, no veil, no fade.
    if (reduceMotion) {
        clearThemeTransitionTimers();
        body.classList.remove('is-theme-switching');
        body.setAttribute('data-theme', theme);
        closeThemeMenu();
        return;
    }

    // If a switch is already in flight, cancel its pending timers so the
    // new one controls the sequence cleanly.
    clearThemeTransitionTimers();

    // Mark the body so the long-duration transition rules apply, and
    // begin fading the veil in.
    body.classList.add('theme-transition-ready');

    // Force a reflow so the browser registers the starting state before
    // is-theme-switching kicks off the veil fade-in. Without this, a
    // back-to-back switch can skip the fade.
    void body.offsetWidth;

    body.classList.add('is-theme-switching');

    // Swap the theme once the veil is near peak opacity (~mid-point of
    // the 0.42s veil fade). The gradient cut happens hidden behind it.
    themeTransitionTimers.push(window.setTimeout(function () {
        body.setAttribute('data-theme', theme);
    }, 240));

    // After a brief opaque hold, fade the veil back out to reveal the
    // freshly swapped theme.
    themeTransitionTimers.push(window.setTimeout(function () {
        body.classList.remove('is-theme-switching');
    }, 360));

    closeThemeMenu();
}

function setTheme(theme) {
    // Persist to cookie (read by PHP on every page load).
    const maxAge = 60 * 60 * 24 * 365;
    document.cookie = 'forum_theme=' + encodeURIComponent(theme) +
        '; path=/; max-age=' + maxAge + '; SameSite=Lax';
    // Keep localStorage in sync so other scripts (forum_account_creation.js)
    // that read from localStorage don't re-apply a stale theme on the next load.
    try { localStorage.setItem('ostro_forum_theme', theme); } catch (e) {}
    runThemeTransition(theme);
}

document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const themeButton = document.getElementById('themeBtn');
    const themeOptions = document.querySelectorAll('.theme-option[data-theme-value]');
    const navButtons = document.querySelectorAll('.settings-nav-btn');
    const sections = document.querySelectorAll('.settings-section');
    const themeSelect = document.getElementById('theme');
    const newPassword = document.getElementById('new_password');
    const confirmPassword = document.getElementById('confirm_password');
    const passwordMatchHelp = document.getElementById('passwordMatchHelp');
    const passwordSubmit = document.getElementById('passwordSubmit');
    const profilePic = document.querySelector('.profile-pic[data-avatar-url]');
    const reduceMotionCheckbox = document.getElementById('reduce_motion');
    const compactCheckbox = document.getElementById('compact');

    if (themeButton) {
        themeButton.addEventListener('click', toggleThemeMenu);
    }

    themeOptions.forEach(function (option) {
        option.addEventListener('click', function (event) {
            event.stopPropagation();
            const theme = option.getAttribute('data-theme-value');
            if (theme) {
                setTheme(theme);
            }
        });
    });

    document.addEventListener('click', function () {
        closeThemeMenu();
    });

    const themeMenu = document.getElementById('themeMenu');
    if (themeMenu) {
        themeMenu.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    }

    navButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.getAttribute('data-settings-target');

            navButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            sections.forEach(function (section) {
                section.classList.remove('active');
            });

            button.classList.add('active');

            const activeSection = document.querySelector('[data-settings-section="' + target + '"]');
            if (activeSection) {
                activeSection.classList.add('active');
            }
        });
    });

    if (themeSelect) {
        themeSelect.addEventListener('change', function () {
            setTheme(themeSelect.value);
        });
    }

    if (reduceMotionCheckbox) {
        reduceMotionCheckbox.addEventListener('change', function () {
            body.setAttribute('data-reduce-motion', reduceMotionCheckbox.checked ? '1' : '0');
        });
    }

    if (compactCheckbox) {
        compactCheckbox.addEventListener('change', function () {
            body.setAttribute('data-compact', compactCheckbox.checked ? '1' : '0');
        });
    }

    function checkPasswordMatch() {
        if (!newPassword || !confirmPassword || !passwordMatchHelp) {
            return;
        }

        if (confirmPassword.value === '') {
            passwordMatchHelp.textContent = '';
            if (passwordSubmit) {
                passwordSubmit.disabled = false;
            }
            return;
        }

        if (newPassword.value === confirmPassword.value) {
            passwordMatchHelp.textContent = 'Passwords match.';
            passwordMatchHelp.style.color = '#1b5a29';
            if (passwordSubmit) {
                passwordSubmit.disabled = false;
            }
        } else {
            passwordMatchHelp.textContent = 'Passwords do not match.';
            passwordMatchHelp.style.color = '#8d1f1f';
            if (passwordSubmit) {
                passwordSubmit.disabled = true;
            }
        }
    }

    if (newPassword && confirmPassword) {
        newPassword.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
    }

    if (profilePic) {
        const url = profilePic.getAttribute('data-avatar-url');
        if (url) {
            profilePic.style.backgroundImage = "url('" + url + "')";
            profilePic.style.backgroundSize = 'cover';
            profilePic.style.backgroundPosition = 'center';
            profilePic.classList.add('has-avatar');
        }
    }

    // forum_account_creation.js fires its own DOMContentLoaded before this one
    // and re-applies the theme from localStorage, which may differ from the
    // server-set cookie. Re-apply the cookie value here so it always wins.
    const cookieTheme = (document.cookie.split(';')
        .map(function (c) { return c.trim(); })
        .find(function (c) { return c.startsWith('forum_theme='); }) || '')
        .replace('forum_theme=', '');
    if (cookieTheme) {
        body.setAttribute('data-theme', decodeURIComponent(cookieTheme));
    }

    updateThemeOptionState(body.getAttribute('data-theme') || 'aero');
});
