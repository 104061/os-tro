(() => {
    'use strict';

    const root = document.getElementById('macOS_V1');
    if (!root) return;

    const tristanSection = document.getElementById('tristan-section');
    const mintView = document.getElementById('view-mint');

    function showMintDesktop() {
        if (root) {
            root.style.display = 'none';
        }

        const adamSection = document.querySelector('.adam');
        if (adamSection) {
            adamSection.style.display = 'none';
        }

        if (tristanSection) {
            tristanSection.style.display = 'block';
        }

        document.querySelectorAll('#tristan-section .os-fullscreen-view.active').forEach(view => {
            view.classList.remove('active');
        });

        if (mintView) {
            mintView.classList.add('active');
            mintView.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        if (typeof window.initDraggableWindows === 'function') {
            setTimeout(() => {
                window.initDraggableWindows();
            }, 100);
        }
    }

    const clockEl = root.querySelector('#mac1Clock');

    function tickClock() {
        if (!clockEl) return;

        const now = new Date();
        let h = now.getHours();
        const m = String(now.getMinutes()).padStart(2, '0');
        const ampm = h >= 12 ? 'PM' : 'AM';

        h = h % 12 || 12;
        clockEl.textContent = `${h}:${m} ${ampm}`;
    }

    tickClock();
    setInterval(tickClock, 15000);

    let zCounter = 30;

    function bringToFront(win) {
        zCounter += 1;
        win.style.zIndex = String(zCounter);

        root.querySelectorAll('.mac1-window').forEach(w => {
            w.classList.remove('mac1-front');
        });

        win.classList.add('mac1-front');
    }

    root.querySelectorAll('.mac1-window').forEach(win => {
        win.addEventListener('mousedown', () => bringToFront(win));
    });

    function openWin(id) {
        const win = document.getElementById(id);
        if (!win) return;

        win.style.display = 'flex';
        win.style.opacity = '1';
        win.style.transform = 'scale(1)';

        bringToFront(win);
    }

    function closeWinLocal(id) {
        const win = document.getElementById(id);
        if (!win) return;

        win.style.display = 'none';
    }

    root.querySelectorAll('[data-close]').forEach(btn => {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            closeWinLocal(btn.dataset.close);
        });
    });

    root.querySelectorAll('.mac1-icon').forEach(icon => {
        const open = () => {
            if (icon.classList.contains('mac1-upgrade')) {
                showMintDesktop();
                return;
            }

            const target = icon.dataset.open;

            if (target === 'notes' || target === 'about') {
                openWin('mac1NotesWin');
            } else if (target === 'paint') {
                openWin('mac1PaintWin');
            }
        };

        icon.addEventListener('dblclick', open);

        icon.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                open();
            }
        });

        icon.addEventListener('click', () => {
            if (icon.classList.contains('mac1-upgrade')) {
                showMintDesktop();
            }
        });
    });

    let drag = null;

    root.querySelectorAll('[data-drag]').forEach(bar => {
        bar.addEventListener('mousedown', e => {
            if (e.target.classList.contains('mac1-close')) return;

            const win = document.getElementById(bar.dataset.drag);
            if (!win) return;

            const rect = win.getBoundingClientRect();
            const host = root.getBoundingClientRect();

            drag = {
                win,
                offX: e.clientX - rect.left,
                offY: e.clientY - rect.top,
                host
            };

            bringToFront(win);
            e.preventDefault();
        });
    });

    document.addEventListener('mousemove', e => {
        if (!drag) return;

        const { win, offX, offY, host } = drag;

        let x = e.clientX - host.left - offX;
        let y = e.clientY - host.top - offY;

        const maxX = root.clientWidth - 60;
        const maxY = root.clientHeight - 40;

        x = Math.max(0, Math.min(x, maxX));
        y = Math.max(22, Math.min(y, maxY));

        win.style.left = `${x}px`;
        win.style.top = `${y}px`;
    });

    document.addEventListener('mouseup', () => {
        drag = null;
    });

    const canvas = document.getElementById('mac1Canvas');

    if (canvas) {
        const ctx = canvas.getContext('2d');

        if (ctx) {
            ctx.fillStyle = '#fff';
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            ctx.strokeStyle = '#000';
            ctx.fillStyle = '#000';
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            let tool = 'pen';
            let painting = false;
            let lastPos = null;

            const tools = root.querySelectorAll('.mac1-tool[data-tool]');

            tools.forEach(btn => {
                btn.addEventListener('click', () => {
                    tools.forEach(b => b.classList.remove('selected'));
                    btn.classList.add('selected');
                    tool = btn.dataset.tool;
                });
            });

            const clearBtn = root.querySelector('.mac1-tool[data-clear]');

            if (clearBtn) {
                clearBtn.addEventListener('click', () => {
                    ctx.fillStyle = '#fff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);

                    ctx.strokeStyle = '#000';
                    ctx.fillStyle = '#000';
                });
            }

            function getPos(e) {
                const rect = canvas.getBoundingClientRect();
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;

                return {
                    x: (clientX - rect.left) * (canvas.width / rect.width),
                    y: (clientY - rect.top) * (canvas.height / rect.height)
                };
            }

            function drawLine(from, to) {
                if (!from || !to) return;

                ctx.globalCompositeOperation = 'source-over';
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                if (tool === 'erase') {
                    ctx.strokeStyle = '#fff';
                    ctx.fillStyle = '#fff';
                    ctx.lineWidth = 8;
                } else {
                    ctx.strokeStyle = '#000';
                    ctx.fillStyle = '#000';
                    ctx.lineWidth = tool === 'brush' ? 4 : 1;
                }

                ctx.beginPath();
                ctx.moveTo(from.x, from.y);
                ctx.lineTo(to.x, to.y);
                ctx.stroke();
            }

            function drawDot(p) {
                if (!p) return;

                ctx.globalCompositeOperation = 'source-over';

                if (tool === 'erase') {
                    ctx.fillStyle = '#fff';
                    ctx.fillRect(p.x - 4, p.y - 4, 8, 8);
                    ctx.fillStyle = '#000';
                } else {
                    ctx.fillStyle = '#000';

                    const size = tool === 'brush' ? 4 : 1;

                    ctx.fillRect(
                        p.x - Math.floor(size / 2),
                        p.y - Math.floor(size / 2),
                        size,
                        size
                    );
                }
            }

            function startDraw(e) {
                painting = true;
                lastPos = getPos(e);

                drawDot(lastPos);

                e.preventDefault();
            }

            function moveDraw(e) {
                if (!painting) return;

                const currentPos = getPos(e);

                drawLine(lastPos, currentPos);

                lastPos = currentPos;

                e.preventDefault();
            }

            function endDraw() {
                painting = false;
                lastPos = null;
            }

            canvas.addEventListener('mousedown', startDraw);
            canvas.addEventListener('mousemove', moveDraw);
            document.addEventListener('mouseup', endDraw);

            canvas.addEventListener('touchstart', startDraw, { passive: false });
            canvas.addEventListener('touchmove', moveDraw, { passive: false });
            canvas.addEventListener('touchend', endDraw);
            canvas.addEventListener('touchcancel', endDraw);
        }
    }

    const notesWin = document.getElementById('mac1NotesWin');
    const paintWin = document.getElementById('mac1PaintWin');

    if (notesWin) {
        notesWin.style.display = 'flex';
        bringToFront(notesWin);
    }

    if (paintWin) {
        paintWin.style.display = 'flex';
    }
})();