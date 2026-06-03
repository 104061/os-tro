// ===== Arch Linux — Hyprland Riced Desktop =====

(function () {
    'use strict';

    let _archInitialized = false;

    // ─── Catppuccin Mocha palette ─────────────────────────────────────────────
    const C = {
        base: '#1e1e2e', mantle: '#181825', crust: '#11111b',
        surface0: '#313244', overlay0: '#6c7086',
        text: '#cdd6f4', mauve: '#cba6f7', blue: '#89b4fa',
        green: '#a6e3a1', red: '#f38ba8', yellow: '#f9e2af',
        teal: '#94e2d5', peach: '#fab387',
    };

    // ─── Helpers ─────────────────────────────────────────────────────────────
    function span(text, color, extra) {
        const s = extra ? ` style="color:${color};${extra}"` : ` style="color:${color}"`;
        return `<span${s}>${text}</span>`;
    }

    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    // ─── Boot sequence definition ────────────────────────────────────────────
    function buildSequence() {
        return [
            {
                type: 'cmd',
                content: 'neofetch',
            },
            {
                type: 'output',
                content: buildNeofetchOutput(),
            },
            { type: 'pause', delay: 600 },
            {
                type: 'cmd',
                content: 'sudo pacman -Syu',
            },
            {
                type: 'output',
                content: [
                    span(':: Synchronizing package databases...', C.blue),
                    span(' core', C.mauve) + span('           downloading...', C.overlay0),
                    span(' extra', C.mauve) + span('          downloading...', C.overlay0),
                    span(':: core is up to date', C.green),
                    span(':: extra is up to date', C.green),
                    span(':: Starting full system upgrade...', C.blue),
                    span('resolving dependencies...', C.text),
                    span('looking for conflicting packages...', C.text),
                    '',
                    span('Packages (3)', C.mauve) + ' linux-6.8.1-1  linux-headers-6.8.1  linux-firmware-20240318.1',
                    '',
                    span('Total Download Size:   ', C.text) + span('142.3 MiB', C.yellow),
                    span('Total Installed Size:  ', C.text) + span('897.1 MiB', C.yellow),
                    '',
                    span(':: Proceed with installation? [Y/n] ', C.blue) + span('Y', C.green),
                    span(':: Retrieving packages...', C.blue),
                    buildProgressLine('linux-6.8.1-1', 100),
                    buildProgressLine('linux-headers-6.8.1', 100),
                    buildProgressLine('linux-firmware-20240318', 100),
                    span('(3/3) installing linux...', C.text),
                    span('(3/3) installing linux-headers...', C.text),
                    span('(3/3) installing linux-firmware...', C.text),
                    span(':: Running post-transaction hooks...', C.blue),
                    span('(1/3) Arming ConditionNeedsUpdate...', C.overlay0),
                    span('(2/3) Updating linux initcpios...', C.overlay0),
                    span('(3/3) Updating module dependencies...', C.overlay0),
                    span('✔ System is up to date.', C.green),
                ],
            },
            { type: 'pause', delay: 400 },
            {
                type: 'cmd',
                content: 'sudo pacman -S hyprland waybar rofi kitty nerd-fonts-jetbrains-mono ttf-font-awesome',
            },
            {
                type: 'output',
                content: [
                    span('resolving dependencies...', C.text),
                    span('looking for conflicting packages...', C.text),
                    '',
                    span('Packages (6)', C.mauve) + ' hyprland  waybar  rofi  kitty  nerd-fonts-jetbrains-mono  ttf-font-awesome',
                    '',
                    span('Total Download Size:   ', C.text) + span('87.4 MiB', C.yellow),
                    '',
                    span(':: Proceed with installation? [Y/n] ', C.blue) + span('Y', C.green),
                    span(':: Retrieving packages...', C.blue),
                    buildProgressLine('hyprland', 100),
                    buildProgressLine('waybar', 100),
                    buildProgressLine('rofi', 100),
                    buildProgressLine('kitty', 100),
                    buildProgressLine('nerd-fonts-jetbrains-mono', 100),
                    buildProgressLine('ttf-font-awesome', 100),
                    span('(1/6) installing hyprland...', C.text),
                    span('(2/6) installing waybar...', C.text),
                    span('(3/6) installing rofi...', C.text),
                    span('(4/6) installing kitty...', C.text),
                    span('(5/6) installing nerd-fonts-jetbrains-mono...', C.text),
                    span('(6/6) installing ttf-font-awesome...', C.text),
                    span('✔ Installation complete.', C.green),
                ],
            },
            { type: 'pause', delay: 400 },
            {
                type: 'cmd',
                content: 'git clone https://github.com/natan/dotfiles ~/.config',
            },
            {
                type: 'output',
                content: [
                    span("Cloning into '/home/user/.config'...", C.text),
                    span('remote: Enumerating objects: 847, done.', C.overlay0),
                    span('remote: Counting objects: 100% (847/847), done.', C.overlay0),
                    span('remote: Compressing objects: 100% (412/412), done.', C.overlay0),
                    span('Receiving objects: 100% (847/847), 1.24 MiB | 3.8 MiB/s, done.', C.text),
                    span('Resolving deltas: 100% (289/289), done.', C.text),
                ],
            },
            { type: 'pause', delay: 300 },
            {
                type: 'cmd',
                content: 'chmod +x ~/.config/install.sh && ~/.config/install.sh',
            },
            {
                type: 'output',
                content: [
                    span('[✓] ', C.green) + span('Linking hyprland config', C.text),
                    span('[✓] ', C.green) + span('Linking waybar config', C.text),
                    span('[✓] ', C.green) + span('Linking rofi theme', C.text),
                    span('[✓] ', C.green) + span('Linking kitty config', C.text),
                    span('[✓] ', C.green) + span("All done! Run 'Hyprland' to start.", C.mauve),
                ],
            },
            { type: 'pause', delay: 800 },
            {
                type: 'cmd',
                content: 'Hyprland',
            },
            {
                type: 'output',
                content: [
                    span('[hyprland] Starting...', C.mauve),
                ],
                final: true,
            },
        ];
    }

    function buildProgressLine(name, pct) {
        const filled = Math.round(pct / 5);
        const empty = 20 - filled;
        const bar = span('#'.repeat(filled), C.blue) + span('-'.repeat(empty), C.surface0);
        const padded = (name + ' ').padEnd(30, ' ');
        return `${span(padded, C.text)} [${bar}] ${span(pct + '%', C.yellow)}`;
    }

    function buildNeofetchOutput() {
        const art = [
            '                   -`                ',
            '                  .o+`               ',
            `                 \`ooo/              `,
            `                \`+oooo:             `,
            `               \`+oooooo:            `,
            `               -+oooooo+:           `,
            `             \`/:-:++oooo+:          `,
            `            \`/++++/+++++++:         `,
            `           \`/++++++++++++++:        `,
            `          \`/+++ooooooooooooo/\`      `,
            `         ./ooosssso++osssssso+\`     `,
            `        .oossssso-\`\`\`/ossssss+\`    `,
            `       -osssssso.      :ssssssso.   `,
            `      :osssssss/        osssso+++.  `,
            `     /ossssssss/        +ssssooo/-  `,
            `   \`/ossssso+/:-        -:/+osssso+-`,
            `  \`+sso+:-\`                 \`.-/+oso`,
            ` \`++:.                           \`/`,
            ` .\`                               \/`,
        ].map(l => span(l, C.blue)).join('\n');

        const info = [
            span('user', C.mauve) + span('@', C.text) + span('archlinux', C.blue),
            span('─────────────────', C.surface0),
            span('OS: ', C.mauve) + span('Arch Linux x86_64', C.text),
            span('Host: ', C.mauve) + span('ThinkPad X1 Carbon Gen 11', C.text),
            span('Kernel: ', C.mauve) + span('6.8.1-arch1-1', C.text),
            span('Uptime: ', C.mauve) + span('2 mins', C.text),
            span('Packages: ', C.mauve) + span('1247 (pacman)', C.text),
            span('Shell: ', C.mauve) + span('zsh 5.9', C.text),
            span('Resolution: ', C.mauve) + span('2560x1600', C.text),
            span('WM: ', C.mauve) + span('Hyprland', C.text),
            span('Terminal: ', C.mauve) + span('kitty', C.text),
            span('CPU: ', C.mauve) + span('Intel Core i7-1365U (12) @ 5.2GHz', C.text),
            span('Memory: ', C.mauve) + span('3.1 GiB / 15.4 GiB', C.text),
            '',
            [C.crust,C.red,C.green,C.yellow,C.blue,C.mauve,C.teal,C.text]
                .map(c => `<span style="background:${c};color:${c};border-radius:2px;padding:0 6px">██</span>`)
                .join(' '),
        ].join('\n');

        return [`<div class="arch-neofetch"><div class="nf-art">${art}</div><div class="nf-info">${info}</div></div>`];
    }

    // ─── Terminal rendering ───────────────────────────────────────────────────
    function appendLine(body, html) {
        const div = document.createElement('div');
        div.innerHTML = html;
        body.appendChild(div);
        body.parentElement.scrollTop = body.parentElement.scrollHeight;
    }

    async function typeCommand(body, cmd) {
        const line = document.createElement('div');
        const promptSpan = document.createElement('span');
        promptSpan.className = 'arch-prompt';
        promptSpan.textContent = '[user@arch ~]$ ';
        const cmdSpan = document.createElement('span');
        cmdSpan.className = 'arch-cmd';
        const cursor = document.createElement('span');
        cursor.className = 'arch-cursor';

        line.appendChild(promptSpan);
        line.appendChild(cmdSpan);
        line.appendChild(cursor);
        body.appendChild(line);
        body.parentElement.scrollTop = body.parentElement.scrollHeight;

        for (let i = 0; i < cmd.length; i++) {
            cmdSpan.textContent += cmd[i];
            await sleep(60);
        }

        line.removeChild(cursor);
        body.parentElement.scrollTop = body.parentElement.scrollHeight;
    }

    async function printOutputLines(body, lines) {
        for (const line of lines) {
            const div = document.createElement('div');
            div.innerHTML = line;
            body.appendChild(div);
            body.parentElement.scrollTop = body.parentElement.scrollHeight;
            await sleep(30);
        }
    }

    // ─── Neofetch static (riced window) ──────────────────────────────────────
    function buildStaticNeofetch(container) {
        const artLines = [
            '                   -`',
            '                  .o+`',
            '                 `ooo/',
            '                `+oooo:',
            '               `+oooooo:',
            '               -+oooooo+:',
            '             `/:-:++oooo+:',
            '            `/++++/+++++++:',
            '           `/++++++++++++++:',
            '          `/+++ooooooooooooo/`',
            '         ./ooosssso++osssssso+`',
            '        .oossssso-   /ossssss+`',
            '       -osssssso.      :ssssssso.',
            '      :osssssss/        osssso+++.',
            '     /ossssssss/        +ssssooo/-',
            '   `/ossssso+/:-        -:/+osssso+-',
            '  `+sso+:-`                `.-/+oso',
            ' `++:.                          `/  ',
            ' .`                              /  ',
        ];

        const artEl = document.createElement('pre');
        artEl.className = 'nf-art';
        artEl.style.color = C.blue;
        artEl.textContent = artLines.join('\n');

        const infoEl = document.createElement('div');
        infoEl.className = 'nf-info-block';

        const rows = [
            { key: null, val: null, title: `<span style="color:${C.mauve};font-weight:bold">user</span><span style="color:${C.text}">@</span><span style="color:${C.blue};font-weight:bold">archlinux</span>` },
            { sep: '─────────────────────────' },
            { key: 'OS', val: 'Arch Linux x86_64' },
            { key: 'Host', val: 'ThinkPad X1 Carbon Gen 11' },
            { key: 'Kernel', val: '6.8.1-arch1-1' },
            { key: 'Uptime', val: '4 mins' },
            { key: 'Packages', val: '1247 (pacman)' },
            { key: 'Shell', val: 'zsh 5.9' },
            { key: 'Resolution', val: '2560x1600' },
            { key: 'WM', val: 'Hyprland' },
            { key: 'Terminal', val: 'kitty' },
            { key: 'CPU', val: 'Intel Core i7-1365U (12) @ 5.2GHz' },
            { key: 'Memory', val: '3.1 GiB / 15.4 GiB' },
        ];

        rows.forEach(row => {
            const d = document.createElement('div');
            d.className = 'nf-row';
            if (row.title !== undefined) {
                d.innerHTML = row.title;
            } else if (row.sep !== undefined) {
                d.innerHTML = `<span style="color:${C.surface0}">${row.sep}</span>`;
            } else {
                d.innerHTML = `<span class="nf-key">${row.key}:</span><span class="nf-val">${row.val}</span>`;
            }
            infoEl.appendChild(d);
        });

        // color swatches
        const swatchRow = document.createElement('div');
        swatchRow.className = 'nf-colors';
        [C.crust, C.red, C.green, C.yellow, C.blue, C.mauve, C.teal, C.text].forEach(c => {
            const sw = document.createElement('span');
            sw.className = 'nf-color-swatch';
            sw.style.background = c;
            swatchRow.appendChild(sw);
        });
        infoEl.appendChild(swatchRow);

        container.appendChild(artEl);
        container.appendChild(infoEl);
    }

    // ─── btop panel ──────────────────────────────────────────────────────────
    function buildBtop(container) {
        const stats = [
            { label: 'CPU', key: 'cpu',  pct: 23, color: C.blue },
            { label: 'MEM', key: 'mem',  pct: 47, color: C.green },
            { label: 'SWP', key: 'swap', pct: 5,  color: C.yellow },
            { label: 'NET', key: 'net',  pct: 12, color: C.teal },
        ];

        const title = document.createElement('div');
        title.className = 'arch-btop-title';
        title.textContent = '⬡ btop++';
        container.appendChild(title);

        stats.forEach(s => {
            const row = document.createElement('div');
            row.className = 'arch-btop-row';

            const label = document.createElement('div');
            label.className = 'arch-btop-label';
            label.innerHTML = `<span>${s.label}</span><span class="pct">${s.pct}%</span>`;

            const bg = document.createElement('div');
            bg.className = 'arch-btop-bar-bg';
            const fill = document.createElement('div');
            fill.className = `arch-btop-bar-fill ${s.key}`;
            fill.style.width = '0%';
            bg.appendChild(fill);

            row.appendChild(label);
            row.appendChild(bg);
            container.appendChild(row);

            // Animate bar after a brief delay
            setTimeout(() => { fill.style.width = s.pct + '%'; }, 400);
        });

        // Process list
        const procHeader = document.createElement('div');
        procHeader.className = 'arch-btop-proc-header';
        procHeader.innerHTML = `
            <span class="arch-btop-col-pid">PID</span>
            <span class="arch-btop-col-name">NAME</span>
            <span class="arch-btop-col-cpu">CPU%</span>
            <span class="arch-btop-col-mem">MEM%</span>
        `;
        container.appendChild(procHeader);

        const procs = [
            { pid: 1842, name: 'Hyprland',   cpu: '4.2', mem: '1.8' },
            { pid: 1901, name: 'waybar',      cpu: '0.8', mem: '0.6' },
            { pid: 1965, name: 'kitty',       cpu: '0.5', mem: '1.2' },
            { pid: 2104, name: 'rofi',        cpu: '0.1', mem: '0.4' },
            { pid: 712,  name: 'systemd',     cpu: '0.0', mem: '0.2' },
            { pid: 845,  name: 'NetworkMgr',  cpu: '0.0', mem: '0.3' },
        ];

        procs.forEach(p => {
            const row = document.createElement('div');
            row.className = 'arch-btop-proc-row';
            row.innerHTML = `
                <span class="arch-btop-col-pid">${p.pid}</span>
                <span class="arch-btop-col-name">${p.name}</span>
                <span class="arch-btop-col-cpu">${p.cpu}</span>
                <span class="arch-btop-col-mem">${p.mem}</span>
            `;
            container.appendChild(row);
        });
    }

    // ─── Draggable (copied from windowsxp.js) ────────────────────────────────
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

    // ─── Dunst prompt ─────────────────────────────────────────────────────────
    function scheduleArchPrompt(delay) {
        setTimeout(() => {
            const view = document.getElementById('view-archlinux');
            if (!view || !view.classList.contains('active')) return;
            const dunst = document.getElementById('arch-dunst');
            if (dunst) dunst.classList.add('visible');
        }, delay);
    }

    function setupDunst() {
        const later   = document.getElementById('arch-dunst-later');
        const upgrade = document.getElementById('arch-dunst-upgrade');

        if (later) {
            later.addEventListener('click', () => {
                const dunst = document.getElementById('arch-dunst');
                if (dunst) dunst.classList.remove('visible');
                scheduleArchPrompt(20000);
            });
        }

        if (upgrade) {
            upgrade.addEventListener('click', () => {
                if (typeof window.navigateTo === 'function') {
                    window.navigateTo('ubuntu');
                }
            });
        }
    }

    // ─── Main boot sequence runner ────────────────────────────────────────────
    async function runBootSequence() {
        const terminal = document.getElementById('arch-terminal');
        const body     = document.getElementById('arch-terminal-body');
        if (!terminal || !body) return;

        const sequence = buildSequence();

        for (const step of sequence) {
            if (step.type === 'pause') {
                await sleep(step.delay);
                continue;
            }

            if (step.type === 'cmd') {
                await typeCommand(body, step.content);
                await sleep(80);
                continue;
            }

            if (step.type === 'output') {
                await printOutputLines(body, step.content);

                if (step.final) {
                    // Flash transition to riced desktop
                    await sleep(300);
                    const flash = document.getElementById('arch-flash');
                    const view  = document.getElementById('view-archlinux');

                    if (flash) {
                        flash.classList.add('flash');
                        await sleep(300);
                        flash.classList.remove('flash');
                    }

                    await sleep(200);

                    if (view) {
                        view.classList.remove('phase-cli');
                        view.classList.add('phase-riced');
                    }

                    scheduleArchPrompt(5000);
                }
            }
        }
    }

    // ─── initArch — entry point ───────────────────────────────────────────────
    function initArch() {
        if (_archInitialized) return;
        _archInitialized = true;

        const view = document.getElementById('view-archlinux');
        if (!view) return;

        // Start in CLI phase
        view.classList.add('phase-cli');

        // Populate riced desktop content
        const neofetchContainer = document.getElementById('arch-neofetch-static');
        if (neofetchContainer && !neofetchContainer.hasChildNodes()) {
            buildStaticNeofetch(neofetchContainer);
        }

        const btopContainer = document.getElementById('arch-btop-body');
        if (btopContainer && !btopContainer.hasChildNodes()) {
            buildBtop(btopContainer);
        }

        // Set up draggable windows
        makeDraggable(document.getElementById('arch-neofetch-win'), '.arch-hypr-titlebar', null);
        makeDraggable(document.getElementById('arch-btop-win'),     '.arch-hypr-titlebar', null);

        // Set up dunst buttons
        setupDunst();

        // Kick off the boot sequence
        runBootSequence();
    }

    // ─── Arch clock ──────────────────────────────────────────────────────────
    function updateArchClocks() {
        const now = new Date();
        const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        document.querySelectorAll('.live-clock-arch').forEach(el => {
            el.textContent = timeStr;
        });
    }

    // Start clock updates
    document.addEventListener('DOMContentLoaded', function () {
        updateArchClocks();
        setInterval(updateArchClocks, 1000);
    });

    // ─── Expose globally ─────────────────────────────────────────────────────
    window.initArch = initArch;
    window.scheduleArchPrompt = scheduleArchPrompt;

})();
