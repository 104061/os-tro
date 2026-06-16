/* ============================================================
   UnixMenu.js — UNIX terminal with OS jump commands
   - "OStro" prints inline OS jump commands inside the terminal
   - typing one of those commands closes UNIX and opens that OS
   - keeps "upgrade" -> MS-DOS working
   ============================================================ */
(() => {
    'use strict';

    const screenEl = document.getElementById('unixMenu');
    const inputEl = document.getElementById('unixInput');
    const outputEl = document.getElementById('unixOutput');
    const pathEl = document.getElementById('unixPath');
    const promptLine = document.querySelector('.unix-prompt-line');
    const power = document.getElementById('crtPower');

    const reduceMotion =
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Virtual filesystem ---------- */
    const FS = {
        '~': { type: 'dir', children: ['Documents', 'projects', 'readme.txt', '.profile'] },
        '~/Documents': { type: 'dir', children: ['notes.txt', 'todo.txt'] },
        '~/projects': { type: 'dir', children: ['site', 'scripts'] },
        '~/projects/site': { type: 'dir', children: ['index.html'] },
        '~/projects/scripts': { type: 'dir', children: ['backup.sh'] },
    };

    const FILES = {
        '~/readme.txt':
            'UNIX System V R4.2\n' +
            'This terminal is part of the OS History exhibit.\n' +
            'Try: ls, cd, cat, pwd, whoami, uname, clear, help\n' +
            'Type "upgrade" to migrate this machine to MS-DOS.\n' +
            'Type "OStro" to see OS jump commands.',
        '~/.profile':
            '# ~/.profile\nexport PATH=/bin:/usr/bin\nexport PS1="\\u@\\h:\\w\\$ "',
        '~/Documents/notes.txt':
            'Meeting notes:\n - mount the new IDE drive\n - rotate syslog weekly',
        '~/Documents/todo.txt':
            '[ ] back up /home\n[ ] upgrade userland\n[x] reticulate splines',
        '~/projects/site/index.html':
            '<html><body><h1>It works!</h1></body></html>',
        '~/projects/scripts/backup.sh':
            '#!/bin/sh\ntar czf /backup/home.tgz /home',
    };

    let cwd = '~';

    /* ---------- Helpers ---------- */
    function showById(id, display = 'block') {
        const el = document.getElementById(id);
        if (el) el.style.display = display;
    }

    function hideById(id) {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    }

    function hideAllMainSections() {
        hideById('ms-dosMenu');
        hideById('tristan-section');
        hideById('natan-section');
        hideById('jessley-section');
        hideById('windows-7');
        hideById('macOs-latest');
        hideById('windows10');

        const macV1 = document.querySelector('[macOS_V1]');
        if (macV1) macV1.style.display = 'none';

        document.querySelectorAll('.os-fullscreen-view').forEach(v => {
            v.classList.remove('active');
        });
    }

    function closeUnix() {
        const unixMenu = document.getElementById('unixMenu');
        if (unixMenu) unixMenu.style.display = 'none';
    }

    function showMacV1() {
        hideAllMainSections();
        const macV1 = document.querySelector('[macOS_V1]');
        if (macV1) macV1.style.display = 'block';
    }

    function showTristanView(viewId) {
        hideAllMainSections();

        const tristan = document.getElementById('tristan-section');
        if (tristan) tristan.style.display = 'block';

        document.querySelectorAll('#tristan-section .os-fullscreen-view').forEach(v => {
            v.classList.toggle('active', v.id === viewId);
        });

        const target = document.getElementById(viewId);
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    function showNatanView(viewId, initFn) {
        hideAllMainSections();

        const natanSection = document.getElementById('natan-section');
        if (natanSection) {
            natanSection.style.display = 'block';
            natanSection.classList.add('active');
        }

        document.querySelectorAll('#natan-section .os-fullscreen-view').forEach(v => {
            v.classList.remove('active');
        });

        const target = document.getElementById(viewId);
        if (target) {
            target.classList.add('active');
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        if (typeof initFn === 'function') {
            initFn();
        }
    }

    function showJessley(innerId) {
        hideAllMainSections();

        const jessleySection = document.getElementById('jessley-section');
        if (jessleySection) {
            jessleySection.style.display = 'block';
        }

        if (innerId === 'windows-7') {
            const windows7 = document.getElementById('windows-7');
            if (windows7) {
                windows7.style.display = 'block';
                windows7.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
            return;
        }

        const windows7 = document.getElementById('windows-7');
        if (windows7) windows7.style.display = 'none';

        const macOs = document.getElementById('macOs-latest');
        if (macOs) macOs.style.display = innerId === 'macOs-latest' ? 'block' : 'none';

        const windows10 = document.getElementById('windows10');
        if (windows10) windows10.style.display = innerId === 'windows10' ? 'block' : 'none';

        const target = document.getElementById(innerId);
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    /* ---------- OS jump targets ---------- */
    const OS_TARGETS = {
        macos1: () => showMacV1(),

        mint: () => showTristanView('view-mint'),
        debian: () => showTristanView('view-debian'),
        legacy: () => showTristanView('view-andere'),
        windows95: () => showTristanView('view-windows95'),

        windowsxp: () => showNatanView('view-windowsxp'),
        macosx: () => showNatanView('view-macosx'),
        archlinux: () => showNatanView('view-archlinux', () => window.initArch?.()),
        ubuntu: () => showNatanView('view-ubuntu', () => window.initUbuntu?.()),

        windows7: () => showJessley('windows-7'),
        macos: () => showJessley('macOs-latest'),
        windows10: () => showJessley('windows10'),
    };

    /* ---------- Command history ---------- */
    const history = [];
    let histIdx = -1;

    /* ---------- Output helpers ---------- */
    function print(text, cls) {
        const lines = String(text).split('\n');
        for (const ln of lines) {
            const row = document.createElement('div');
            row.className = 'row' + (cls ? ' ' + cls : '');
            row.textContent = ln === '' ? '\u00a0' : ln;
            outputEl.appendChild(row);
        }
        scrollToBottom();
    }

    function echoCommand(cmd) {
        const row = document.createElement('div');
        row.className = 'row echo';
        row.innerHTML =
            '<span class="unix-prompt"><span class="user">user@unix</span>:' +
            '<span class="path">' + escapeHtml(cwd) + '</span>$&nbsp;</span>' +
            escapeHtml(cmd);
        outputEl.appendChild(row);
    }

    function scrollToBottom() {
        screenEl.scrollTop = screenEl.scrollHeight;
    }

    function escapeHtml(s) {
        return s.replace(/[&<>"]/g, c =>
            ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
    }

    /* ---------- Path resolution ---------- */
    function resolve(arg) {
        if (!arg || arg === '~') return '~';
        if (arg === '.') return cwd;
        if (arg === '..') {
            if (cwd === '~') return '~';
            return cwd.split('/').slice(0, -1).join('/') || '~';
        }
        if (arg === '/') return '~';
        if (arg.startsWith('~/')) return arg.replace(/\/+$/, '');
        return (cwd === '~' ? '~/' : cwd + '/') + arg.replace(/\/+$/, '');
    }

    /* ---------- Commands ---------- */
    const COMMANDS = {
        help() {
            return [
                'Available commands:',
                '  ls [dir]       list directory contents',
                '  cd [dir]       change directory',
                '  pwd            print working directory',
                '  cat <file>     show file contents',
                '  whoami         print current user',
                '  uname [-a]     system information',
                '  date           show current date',
                '  echo <text>    print text',
                '  clear          clear the screen',
                '  info           get info about unix',
                '  OStro          show OS jump commands',
                '  upgrade        migrate this system to MS-DOS',
            ].join('\n');
        },

        OStro() {
            return [
                'You can skip to any OS with the following commands:',
                '',
                '  macos1',
                '  mint',
                '  debian',
                '  legacy',
                '  windows95',
                '  windowsxp',
                '  macosx',
                '  archlinux',
                '  ubuntu',
                '  windows7',
                '  macos',
                '  windows10',
            ].join('\n');
        },

        info() {
            return [
                'UNIX Operating System Information',
                '--------------------------------',
                '',
                'Created: 1969',
                'Developed at: Bell Laboratories (Bell Labs)',
                'Original Author: Ken Thompson',
                'Major Contributors: Dennis Ritchie, Brian Kernighan',
                '',
                'UNIX was developed as a multiuser, multitasking operating system.',
                '',
                'Notable Features:',
                ' - Hierarchical file system',
                ' - Multiuser support',
                ' - Multitasking',
                ' - Portable design',
                ' - Powerful shell environment',
                '',
                'UNIX influenced many modern systems:',
                ' - Linux',
                ' - BSD',
                ' - macOS',
                ' - Android (through Linux)',
                '',
                'Current System:',
                'UNIX System V Release 4.2 (simulated)'
            ].join('\n');
        },

        ls(args) {
            const target = resolve(args[0]);
            const node = FS[target];
            if (!node) {
                if (FILES[target]) return target.split('/').pop();
                return { err: 'ls: cannot access \'' + (args[0] || '') + '\': No such file or directory' };
            }
            const rows = node.children.map(name => {
                const childPath = (target === '~' ? '~/' : target + '/') + name;
                const isDir = !!FS[childPath];
                return isDir ? '<DIR>  ' + name : '       ' + name;
            });
            return rows.join('\n');
        },

        cd(args) {
            const target = resolve(args[0] || '~');
            if (FS[target]) {
                cwd = target;
                pathEl.textContent = cwd;
                return '';
            }
            return { err: 'cd: ' + (args[0] || '') + ': No such file or directory' };
        },

        pwd() {
            return cwd === '~' ? '/home/user' : '/home/user' + cwd.slice(1);
        },

        cat(args) {
            if (!args[0]) return { err: 'cat: missing operand' };
            const target = resolve(args[0]);
            if (FILES[target]) return FILES[target];
            if (FS[target]) return { err: 'cat: ' + args[0] + ': Is a directory' };
            return { err: 'cat: ' + args[0] + ': No such file or directory' };
        },

        whoami() {
            return 'user';
        },

        uname(args) {
            if (args.includes('-a')) {
                return 'UNIX unix 4.2 System V Release 4.2 i486 UNIX';
            }
            return 'UNIX';
        },

        date() {
            return new Date().toString();
        },

        echo(args) {
            return args.join(' ');
        },

        clear() {
            outputEl.innerHTML = '';
            return '';
        },
    };

    /* ---------- OS jump ---------- */
    function jumpToOS(name) {
        const reveal = () => {
            closeUnix();

            const boot = document.getElementById('crtPower');
            if (boot) boot.style.display = 'none';

            const fn = OS_TARGETS[name];
            if (fn) fn();
        };

        if (reduceMotion || !power) {
            reveal();
            return;
        }

        power.classList.add('refresh');
        setTimeout(reveal, 160);
        power.addEventListener('animationend', function off(e) {
            if (e.animationName === 'refresh-blink') {
                power.classList.remove('refresh');
                power.removeEventListener('animationend', off);
            }
        });
    }

    /* ---------- Execute a line ---------- */
    function execute(raw) {
        const line = raw.trim();
        echoCommand(line);
        if (line === '') return;

        history.push(line);
        histIdx = history.length;

        const normalized = line === '/upgrade' ? 'upgrade' : line;
        const [rawName, ...args] = normalized.split(/\s+/);

        if (rawName === 'upgrade') {
            runUpgrade();
            return;
        }

        if (OS_TARGETS[rawName]) {
            jumpToOS(rawName);
            return;
        }

        const fn = COMMANDS[rawName];
        if (!fn) {
            print(rawName + ': command not found', 'err');
            return;
        }

        const result = fn(args);
        if (result && typeof result === 'object' && result.err) {
            print(result.err, 'err');
        } else if (result !== '' && result != null) {
            print(result);
        }
    }

    /* ---------- Upgrade -> MS-DOS ---------- */
    function runUpgrade() {
        const steps = [
            'Preparing system migration...',
            'Backing up /home................ [ ok ]',
            'Unmounting UNIX filesystem...... [ ok ]',
            'Writing MS-DOS boot sector...... [ ok ]',
            'Switching runlevel.............. done',
        ];

        const finish = () => switchToDos();

        if (reduceMotion) {
            steps.forEach(s => print(s));
            finish();
            return;
        }

        promptLine.classList.add('busy');
        let i = 0;

        const next = () => {
            if (i < steps.length) {
                print(steps[i++]);
                setTimeout(next, 200);
            } else {
                setTimeout(finish, 400);
            }
        };

        next();
    }

    function switchToDos() {
        const reveal = () => {
            closeUnix();
            const dos = document.getElementById('ms-dosMenu');
            if (dos) dos.style.display = 'block';
        };

        if (reduceMotion || !power) {
            reveal();
            return;
        }

        power.classList.add('refresh');
        setTimeout(reveal, 160);
        power.addEventListener('animationend', function off(e) {
            if (e.animationName === 'refresh-blink') {
                power.classList.remove('refresh');
                power.removeEventListener('animationend', off);
            }
        });
    }

    /* ---------- Input handling ---------- */
    inputEl.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            const cmd = inputEl.textContent;
            inputEl.textContent = '';
            execute(cmd);
            promptLine.classList.remove('busy');
            focusInput();
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (history.length && histIdx > 0) {
                histIdx--;
                inputEl.textContent = history[histIdx];
                placeCaretEnd();
            }
        } else if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (histIdx < history.length - 1) {
                histIdx++;
                inputEl.textContent = history[histIdx];
            } else {
                histIdx = history.length;
                inputEl.textContent = '';
            }
            placeCaretEnd();
        } else if (e.key === 'l' && e.ctrlKey) {
            e.preventDefault();
            outputEl.innerHTML = '';
        }
    });

    function focusInput() {
        inputEl.focus();
    }

    function placeCaretEnd() {
        const range = document.createRange();
        const sel = window.getSelection();
        range.selectNodeContents(inputEl);
        range.collapse(false);
        sel.removeAllRanges();
        sel.addRange(range);
    }

    screenEl.addEventListener('click', () => {
        if (screenEl.style.display !== 'none') focusInput();
    });

    const obs = new MutationObserver(() => {
        if (screenEl.style.display === 'block') {
            focusInput();
            obs.disconnect();
        }
    });
    obs.observe(screenEl, { attributes: true, attributeFilter: ['style'] });
})();
