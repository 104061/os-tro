const FORUM_THEME_STORAGE_KEY = 'ostro_forum_theme';
const COOKIE_CONSENT_STORAGE_KEY = 'ostro_cookie_consent_v1';

function getCookieConsentChoice() {
    try {
        return localStorage.getItem(COOKIE_CONSENT_STORAGE_KEY);
    } catch (error) {
        return null;
    }
}

function setCookieConsentChoice(value) {
    try {
        localStorage.setItem(COOKIE_CONSENT_STORAGE_KEY, value);
    } catch (error) {
        // Ignore private mode or blocked storage.
    }
}

function closeThemeMenu() {
    const menu = document.getElementById('themeMenu');
    if (menu) {
        menu.classList.remove('open');
    }
}

function applyForumTheme(themeName) {
    if (!themeName) {
        return;
    }

    document.body.setAttribute('data-theme', themeName);
    if (getCookieConsentChoice() === 'accepted') {
        try {
            localStorage.setItem(FORUM_THEME_STORAGE_KEY, themeName);
        } catch (error) {
            // Ignore private mode or blocked storage.
        }
    }
}

function ensureCookieConsentBanner() {
    if (getCookieConsentChoice()) {
        return;
    }

    if (document.querySelector('.cookie-consent-banner')) {
        return;
    }

    const banner = document.createElement('div');
    banner.className = 'cookie-consent-banner';
    banner.innerHTML = `
        <div class="cookie-consent-content">
            <p class="cookie-consent-title">Cookie instellingen</p>
            <p class="cookie-consent-text">
                We gebruiken noodzakelijke cookies voor login en beveiliging. Met extra toestemming slaan we ook voorkeuren op, zoals je thema.
            </p>
            <div class="cookie-consent-actions">
                <button type="button" class="cookie-btn cookie-btn-secondary" data-cookie-choice="essential">Alleen noodzakelijke</button>
                <button type="button" class="cookie-btn cookie-btn-primary" data-cookie-choice="accepted">Alles accepteren</button>
            </div>
        </div>
    `;

    const renderEssentialOnlyInfo = () => {
        banner.innerHTML = `
            <div class="cookie-consent-content">
                <p class="cookie-consent-title">Alleen noodzakelijke cookies gekozen</p>
                <p class="cookie-consent-text">Dit mis je zonder extra toestemming:</p>
                <ul class="cookie-consent-missed">
                    <li>Thema wordt niet onthouden na vernieuwen of paginawissel.</li>
                    <li>Toekomstige persoonlijke voorkeuren worden niet opgeslagen.</li>
                </ul>
                <div class="cookie-consent-actions">
                    <button type="button" class="cookie-btn cookie-btn-primary" data-cookie-dismiss="1">Begrepen</button>
                </div>
            </div>
        `;

        const dismissButton = banner.querySelector('[data-cookie-dismiss="1"]');
        if (dismissButton) {
            dismissButton.addEventListener('click', () => {
                banner.remove();
            });
        }
    };

    banner.querySelectorAll('[data-cookie-choice]').forEach((button) => {
        button.addEventListener('click', () => {
            const choice = button.getAttribute('data-cookie-choice') || 'essential';
            setCookieConsentChoice(choice);

            if (choice === 'accepted') {
                try {
                    localStorage.setItem(FORUM_THEME_STORAGE_KEY, document.body.getAttribute('data-theme') || 'blue');
                } catch (error) {
                    // Ignore private mode or blocked storage.
                }
                banner.remove();
                return;
            }

            renderEssentialOnlyInfo();
        });
    });

    document.body.appendChild(banner);
}

function initMobileSidebar() {
    const sidebar = document.querySelector('.sidebar-nav');
    const header = document.querySelector('.window-header');
    if (!sidebar || !header) {
        return;
    }

    let toggleButton = header.querySelector('.mobile-menu-toggle');
    if (!toggleButton) {
        toggleButton = document.createElement('button');
        toggleButton.type = 'button';
        toggleButton.className = 'mobile-menu-toggle';
        toggleButton.setAttribute('aria-label', 'Open navigation menu');
        toggleButton.setAttribute('aria-expanded', 'false');
        toggleButton.innerHTML = '<span></span><span></span><span></span>';
        header.insertBefore(toggleButton, header.firstChild);
    }

    let overlay = document.querySelector('.mobile-sidebar-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'mobile-sidebar-overlay';
        document.body.appendChild(overlay);
    }

    // Add mobile theme switcher inside hamburger menu.
    if (!sidebar.querySelector('.mobile-theme-section')) {
        const themeSection = document.createElement('div');
        themeSection.className = 'mobile-theme-section';
        themeSection.innerHTML = `
            <button type="button" class="mobile-theme-toggle" aria-expanded="false">Theme</button>
            <div class="mobile-theme-options">
                <button type="button" class="mobile-theme-option" data-mobile-theme="aero">Frutiger Aero</button>
                <button type="button" class="mobile-theme-option" data-mobile-theme="eco">Frutiger Eco</button>
                <button type="button" class="mobile-theme-option" data-mobile-theme="aqua">Frutiger Aqua</button>
                <button type="button" class="mobile-theme-option" data-mobile-theme="miku">Hatsune Miku</button>
                <button type="button" class="mobile-theme-option" data-mobile-theme="teto">Kasane Teto</button>
                <button type="button" class="mobile-theme-option" data-mobile-theme="neru">Akita Neru</button>
                <button type="button" class="mobile-theme-option" data-mobile-theme="ussr">Communism</button>
            </div>
        `;

        const navItems = sidebar.querySelectorAll(':scope > a, :scope > button');
        const lastNavItem = navItems.length > 0 ? navItems[navItems.length - 1] : null;
        if (lastNavItem && lastNavItem.nextSibling) {
            sidebar.insertBefore(themeSection, lastNavItem.nextSibling);
        } else if (lastNavItem) {
            sidebar.appendChild(themeSection);
        } else {
            sidebar.prepend(themeSection);
        }

        const toggleThemeButton = themeSection.querySelector('.mobile-theme-toggle');
        if (toggleThemeButton) {
            toggleThemeButton.addEventListener('click', () => {
                const isOpen = themeSection.classList.toggle('open');
                toggleThemeButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }

        themeSection.querySelectorAll('[data-mobile-theme]').forEach((button) => {
            button.addEventListener('click', () => {
                const themeName = button.getAttribute('data-mobile-theme');
                if (!themeName) {
                    return;
                }

                window.setTheme(themeName);
                if (window.innerWidth <= 900) {
                    themeSection.classList.remove('open');
                    if (toggleThemeButton) {
                        toggleThemeButton.setAttribute('aria-expanded', 'false');
                    }
                    closeSidebar();
                }
            });
        });
    }

    const closeSidebar = () => {
        document.body.classList.remove('is-sidebar-open');
        toggleButton.setAttribute('aria-expanded', 'false');
    };

    const toggleSidebar = () => {
        const isOpen = document.body.classList.toggle('is-sidebar-open');
        toggleButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    };

    toggleButton.addEventListener('click', (event) => {
        event.stopPropagation();
        toggleSidebar();
    });

    overlay.addEventListener('click', closeSidebar);

    sidebar.querySelectorAll(':scope > a, :scope > button').forEach((entry) => {
        entry.addEventListener('click', () => {
            if (window.innerWidth <= 900) {
                closeSidebar();
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) {
            closeSidebar();
        }
    });
}

window.toggleThemeMenu = function toggleThemeMenu(event) {
    if (event) {
        event.stopPropagation();
    }

    const menu = document.getElementById('themeMenu');
    if (menu) {
        menu.classList.toggle('open');
    }
};

window.setTheme = function setTheme(themeName) {
    applyForumTheme(themeName);
    closeThemeMenu();
};

document.addEventListener('DOMContentLoaded', () => {
    ensureCookieConsentBanner();
    initMobileSidebar();

    const profileButtons = Array.from(document.getElementsByClassName('profile-pic'));
    profileButtons.forEach((profileButton) => {
        const avatarUrl = profileButton.dataset.avatarUrl || '';
        if (avatarUrl !== '') {
            profileButton.classList.add('has-avatar');
            profileButton.style.backgroundImage = `url("${avatarUrl}")`;
            profileButton.style.backgroundSize = 'cover';
            profileButton.style.backgroundPosition = 'center';
            profileButton.style.backgroundRepeat = 'no-repeat';
        }

        profileButton.addEventListener('click', () => {
            window.location = profileButton.dataset.profileUrl || 'forum_account_creation.php';
        });
    });

    const storedTheme = getCookieConsentChoice() === 'accepted'
        ? (() => {
            try {
                return localStorage.getItem(FORUM_THEME_STORAGE_KEY);
            } catch (error) {
                return null;
            }
        })()
        : null;

    if (storedTheme) {
        document.body.setAttribute('data-theme', storedTheme);
    }

    document.addEventListener('click', () => {
        closeThemeMenu();
    });
});

