/* ============================================================
   unix.js — minimal but believable UNIX terminal
   Keeps /upgrade -> MS-DOS. Uses the CRT power element for blink.
   ============================================================ */
(() => {
    'use strict';

    const screenEl = document.getElementById('unixMenu');
    const inputEl  = document.getElementById('unixInput');
    const outputEl = document.getElementById('unixOutput');
    const pathEl   = document.getElementById('unixPath');
    const promptLine = document.querySelector('.unix-prompt-line');
    const power    = document.getElementById('crtPower');

    const reduceMotion =
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Virtual filesystem ---------- */
    const FS = {
        '~': { type: 'dir', children: ['Documents', 'projects', 'readme.txt', '.profile'] },
        '~/Documents': { type: 'dir', children: ['notes.txt', 'todo.txt'] },
        '~/projects':  { type: 'dir', children: ['site', 'scripts'] },
        '~/projects/site':    { type: 'dir', children: ['index.html'] },
        '~/projects/scripts': { type: 'dir', children: ['backup.sh'] },
    };
    const FILES = {
        '~/readme.txt':
            'UNIX System V R4.2\n' +
            'This terminal is part of the OS History exhibit.\n' +
            'Try: ls, cd, cat, pwd, whoami, uname, clear, help\n' +
            'Type "upgrade" to migrate this machine to MS-DOS.',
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
        if (arg === '/' ) return '~';            // pretend ~ is root for this demo
        if (arg.startsWith('~/')) return arg.replace(/\/+$/, '');
        return (cwd === '~' ? '~/' : cwd + '/') + arg.replace(/\/+$/, '');
    }

    /* ---------- Commands ---------- */
    const COMMANDS = {
        help() {
            return [
                'Available commands:',
                '  ls [dir]     list directory contents',
                '  cd [dir]     change directory',
                '  pwd          print working directory',
                '  cat <file>   show file contents',
                '  whoami       print current user',
                '  uname [-a]   system information',
                '  date         show current date',
                '  echo <text>  print text',
                '  clear        clear the screen',
                '  info         get info about unix (reccomended)',
                '  upgrade      migrate this system to MS-DOS',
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
                'UNIX was developed at Bell Labs as a',
                'multiuser, multitasking operating system.',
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
                'Fun Fact:',
                'The C programming language was created',
                'alongside UNIX by Dennis Ritchie and',
                'became the primary language used to',
                'develop the operating system.',
                '',
                'Current System:',
                'UNIX System V Release 4.2 (simulated)'
            ].join('\n');
        },

        ls(args) {
            const target = resolve(args[0]);
            const node = FS[target];
            if (!node) {
                if (FILES[target]) return target.split('/').pop();   // ls on a file
                return { err: 'ls: cannot access \'' + (args[0] || '') + '\': No such file or directory' };
            }
            const rows = node.children.map(name => {
                const childPath = (target === '~' ? '~/' : target + '/') + name;
                const isDir = !!FS[childPath];
                return isDir ? `<DIR>  ${name}` : `       ${name}`;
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


        whoami() { return 'user'; },

        uname(args) {
            if (args.includes('-a')) {
                return 'UNIX unix 4.2 System V Release 4.2 i486 UNIX';
            }
            return 'UNIX';
        },

        date() {
            return new Date().toString();
        },

        echo(args) { return args.join(' '); },

        clear() {
            outputEl.innerHTML = '';
            return '';
        },
    };

    /* ---------- Execute a line ---------- */
    function execute(raw) {
        const line = raw.trim();
        echoCommand(line);
        if (line === '') return;

        history.push(line);
        histIdx = history.length;

        // Keep the /upgrade alias working alongside plain "upgrade".
        const normalized = line === '/upgrade' ? 'upgrade' : line;
        const [name, ...args] = normalized.split(/\s+/);

        if (name === 'upgrade') { runUpgrade(); return; }

        const fn = COMMANDS[name];
        if (!fn) {
            print(name + ': command not found', 'err');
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
            document.getElementById('unixMenu').style.display = 'none';
            const dos = document.getElementById('ms-dosMenu');
            if (dos) dos.style.display = 'block';
        };

        if (reduceMotion || !power) { reveal(); return; }

        // Reuse the boot menu's CRT refresh blink for the transition.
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
    inputEl.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            const cmd = inputEl.textContent;
            inputEl.textContent = '';
            execute(cmd);
            promptLine.classList.remove('busy'); // clear search after non-upgrade cmds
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

    function focusInput() { inputEl.focus(); }
    function placeCaretEnd() {
        const range = document.createRange();
        const sel = window.getSelection();
        range.selectNodeContents(inputEl);
        range.collapse(false);
        sel.removeAllRanges();
        sel.addRange(range);
    }

    // Clicking anywhere on the screen focuses the prompt, like a real terminal.
    screenEl.addEventListener('click', () => {
        if (screenEl.style.display !== 'none') focusInput();
    });

    // When the boot sequence reveals the Unix screen, grab focus.
    const obs = new MutationObserver(() => {
        if (screenEl.style.display === 'block') {
            focusInput();
            obs.disconnect();
        }
    });
    obs.observe(screenEl, { attributes: true, attributeFilter: ['style'] });
})();
