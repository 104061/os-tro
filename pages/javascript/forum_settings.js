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

function runThemeTransition(theme) {
    const body = document.body;
    const themeSelect = document.getElementById('theme');
    const reduceMotion = body.getAttribute('data-reduce-motion') === '1';

    if (themeSelect && themeSelect.value !== theme) {
        themeSelect.value = theme;
    }

    updateThemeOptionState(theme);

    if (reduceMotion) {
        body.setAttribute('data-theme', theme);
        closeThemeMenu();
        return;
    }

    body.classList.add('theme-transition-ready');
    body.classList.add('is-theme-switching');

    window.setTimeout(function () {
        body.setAttribute('data-theme', theme);
    }, 90);

    window.setTimeout(function () {
        body.classList.remove('is-theme-switching');
    }, 420);

    closeThemeMenu();
}

function setTheme(theme) {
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
            runThemeTransition(themeSelect.value);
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

    updateThemeOptionState(body.getAttribute('data-theme') || 'aero');
});
