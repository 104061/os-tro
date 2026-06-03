<?php $xp_standalone = !defined('NATAN_INCLUDED'); if ($xp_standalone): ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <title>Natan — OS Section</title>
    <link rel="stylesheet" href="../pages/css/tristan.css">
    <link rel="stylesheet" href="../pages/css/windowsxp.css">
    <link rel="stylesheet" href="../pages/css/macosx.css">
    <link rel="stylesheet" href="../pages/css/archlinux.css">
    <link rel="stylesheet" href="../pages/css/ubuntu.css">
    <style>
        .natan-section { display: block !important; }
        .os-fullscreen-view { display: none; }
        .os-fullscreen-view.active { display: block; }
        body { margin: 0; padding: 0; overflow: hidden; }
    </style>
</head>
<body>
<?php endif; ?>

<section class="natan-section active" id="natan-section">

    <!-- ══════════════════════════════════════════
         Windows XP
    ══════════════════════════════════════════ -->
    <div class="os-fullscreen-view active" id="view-windowsxp">

        <div class="xp-desktop">

            <!-- Desktop icons -->
            <div class="xp-icons">
                <div class="xp-icon"><div class="xp-icon-img">🖥️</div><span>My Computer</span></div>
                <div class="xp-icon"><div class="xp-icon-img">&#127760;</div><span>Internet Explorer</span></div>
                <div class="xp-icon"><div class="xp-icon-img">📝</div><span>Notepad</span></div>
                <div class="xp-icon"><div class="xp-icon-img">📄</div><span>Word</span></div>
            </div>

            <!-- ── Notepad Window ── -->
            <div class="xp-window" id="xp-notepad">
                <div class="xp-titlebar">
                    <div class="xp-titlebar-left">
                        <span class="xp-titlebar-icon">📝</span>
                        <span>Notepad</span>
                    </div>
                    <div class="xp-titlebar-btns">
                        <button class="xp-btn xp-btn-min" title="Minimise">&#8212;</button>
                        <button class="xp-btn xp-btn-max" title="Maximise">&#9633;</button>
                        <button class="xp-btn xp-btn-close" title="Close">&#10005;</button>
                    </div>
                </div>
                <div class="xp-menubar">
                    <span class="xp-menu-item">File</span>
                    <span class="xp-menu-item">Edit</span>
                    <span class="xp-menu-item">Format</span>
                    <span class="xp-menu-item">View</span>
                    <span class="xp-menu-item">Help</span>
                </div>
                <textarea id="xp-notepad-area" class="xp-notepad-area" placeholder="Type something here…" spellcheck="false"></textarea>
            </div>

            <!-- ── Microsoft Word Window ── -->
            <div class="xp-window" id="xp-word">
                <div class="xp-titlebar">
                    <div class="xp-titlebar-left">
                        <span class="xp-titlebar-icon">📘</span>
                        <span>Microsoft Word</span>
                    </div>
                    <div class="xp-titlebar-btns">
                        <button class="xp-btn xp-btn-min" title="Minimise">&#8212;</button>
                        <button class="xp-btn xp-btn-max" title="Maximise">&#9633;</button>
                        <button class="xp-btn xp-btn-close" title="Close">&#10005;</button>
                    </div>
                </div>
                <div class="xp-menubar">
                    <span class="xp-menu-item">File</span>
                    <span class="xp-menu-item">Edit</span>
                    <span class="xp-menu-item">View</span>
                    <span class="xp-menu-item">Insert</span>
                    <span class="xp-menu-item">Format</span>
                    <span class="xp-menu-item">Tools</span>
                    <span class="xp-menu-item">Table</span>
                </div>
                <div class="xp-word-toolbar">
                    <button class="xp-tool-btn" data-cmd="undo" title="Undo">↩</button>
                    <button class="xp-tool-btn" data-cmd="redo" title="Redo">↪</button>
                    <div class="xp-word-tool-sep"></div>
                    <button class="xp-tool-btn" data-cmd="bold"      title="Bold"><b>B</b></button>
                    <button class="xp-tool-btn" data-cmd="italic"    title="Italic"><i>I</i></button>
                    <button class="xp-tool-btn" data-cmd="underline" title="Underline"><u>U</u></button>
                    <button class="xp-tool-btn" data-cmd="strike"    title="Strikethrough"><s>S</s></button>
                    <div class="xp-word-tool-sep"></div>
                    <select class="xp-tool-select xp-font-select" title="Font">
                        <option>Helvetica</option><option>Times New Roman</option>
                        <option>Arial</option><option>Courier New</option>
                    </select>
                    <select class="xp-tool-select xp-size-select" title="Size">
                        <option>10pt</option><option selected>12pt</option>
                        <option>14pt</option><option>16pt</option>
                        <option>18pt</option><option>24pt</option>
                    </select>
                    <select class="xp-tool-select xp-style-select" title="Style">
                        <option selected>Paragraph</option><option>Heading 1</option>
                        <option>Heading 2</option><option>Body Text</option>
                    </select>
                    <div class="xp-word-tool-sep"></div>
                    <button class="xp-tool-btn" title="More">•••</button>
                </div>
                <textarea id="xp-word-area" class="xp-word-area" placeholder="Start typing your document…" spellcheck="true"></textarea>
                <div class="xp-word-statusbar">
                    <span id="xp-word-count">0 words</span>
                    <span>Page 1</span>
                </div>
            </div>

            <!-- ── Windows Update Balloon ── -->
            <div class="xp-update-balloon" id="xp-update-balloon">
                <div class="xp-balloon-header">
                    <span>🛡️</span>
                    <span>Windows Update</span>
                    <button class="xp-balloon-close" id="xp-balloon-close" title="Close">✕</button>
                </div>
                <div class="xp-balloon-body">
                    <p>Updates are available for your computer.</p>
                    <p>Your system can be upgraded to <b>Mac OS X</b>.</p>
                </div>
                <div class="xp-balloon-footer">
                    <button class="xp-balloon-btn xp-balloon-btn-later" id="xp-balloon-later">Remind me later</button>
                    <button class="xp-balloon-btn xp-balloon-btn-upgrade" id="xp-balloon-upgrade">Upgrade Now →</button>
                </div>
            </div>

        </div><!-- end .xp-desktop -->

        <!-- XP Taskbar -->
        <div class="xp-taskbar">
            <button class="xp-start-btn" title="Start Menu">
                <span class="xp-start-logo">⊞</span>
                <span>start</span>
            </button>
            <div class="xp-taskbar-sep"></div>
            <div class="xp-taskbar-apps">
                <div class="xp-taskbar-app app-active">📝 Notepad – Untitled</div>
                <div class="xp-taskbar-app">📘 Microsoft Word – Document1</div>
            </div>
            <div class="xp-tray">
                <span class="xp-tray-icon" title="Volume">🔊</span>
                <span class="xp-tray-icon" title="Network">🌐</span>
                <span class="xp-clock live-clock-xp"></span>
            </div>

            <!-- XP Start Menu -->
            <div class="xp-start-menu" id="xp-start-menu">
                <div class="xp-menu-header">
                    <div class="xp-menu-avatar">👤</div>
                    <span class="xp-menu-username">User</span>
                </div>
                <div class="xp-menu-body">
                    <div class="xp-menu-left">
                        <div class="xp-menu-link">
                            <span class="xp-menu-link-icon">📝</span>
                            <div class="xp-menu-link-text"><span>Notepad</span><span class="xp-menu-link-sub">Text editor</span></div>
                        </div>
                        <div class="xp-menu-link">
                            <span class="xp-menu-link-icon">📘</span>
                            <div class="xp-menu-link-text"><span>Microsoft Word</span><span class="xp-menu-link-sub">Word processor</span></div>
                        </div>
                        <div class="xp-menu-link">
                            <span class="xp-menu-link-icon">🌐</span>
                            <div class="xp-menu-link-text"><span>Internet Explorer</span></div>
                        </div>
                        <div class="xp-menu-divider"></div>
                        <div class="xp-menu-link">
                            <span class="xp-menu-link-icon">📂</span>
                            <div class="xp-menu-link-text"><span>All Programs</span></div>
                        </div>
                    </div>
                    <div class="xp-menu-right">
                        <div class="xp-menu-right-item"><span class="xp-menu-right-icon">🖥️</span><span>My Computer</span></div>
                        <div class="xp-menu-right-item"><span class="xp-menu-right-icon">📁</span><span>My Documents</span></div>
                        <div class="xp-menu-right-item"><span class="xp-menu-right-icon">🖼️</span><span>My Pictures</span></div>
                        <div class="xp-menu-right-item"><span class="xp-menu-right-icon">🎵</span><span>My Music</span></div>
                        <div class="xp-menu-divider"></div>
                        <div class="xp-menu-right-item"><span class="xp-menu-right-icon">⚙️</span><span>Control Panel</span></div>
                        <div class="xp-menu-right-item"><span class="xp-menu-right-icon">🔍</span><span>Search</span></div>
                        <div class="xp-menu-right-item"><span class="xp-menu-right-icon">❓</span><span>Help and Support</span></div>
                    </div>
                </div>
                <div class="xp-menu-footer">
                    <button class="xp-menu-footer-btn">🔒 Log Off</button>
                    <button class="xp-menu-footer-btn">⏻ Turn Off Computer</button>
                </div>
            </div>
        </div><!-- end .xp-taskbar -->

    </div><!-- end #view-windowsxp -->


    <!-- ══════════════════════════════════════════
         Mac OS X (Panther)
    ══════════════════════════════════════════ -->
    <div class="os-fullscreen-view" id="view-macosx">

        <!-- Aqua wallpaper desktop -->
        <div class="macosx-desktop">

            <!-- Hard drive icon -->
            <div class="macosx-desktop-icon">
                <div class="macosx-desktop-icon-img">💽</div>
                <span>Macintosh HD</span>
            </div>

            <!-- TextEdit window -->
            <div class="macosx-window" id="macosx-textedit"
                 style="top:15%;left:9%;width:40%;">
                <div class="macosx-titlebar">
                    <div class="macosx-traffic-lights">
                        <div class="macosx-btn macosx-btn-close" title="Close">✕</div>
                        <div class="macosx-btn macosx-btn-min"   title="Minimise">&#8212;</div>
                        <div class="macosx-btn macosx-btn-max"   title="Zoom">+</div>
                    </div>
                    <div class="macosx-title-text">Untitled</div>
                </div>
                <div class="macosx-window-stripe"></div>
                <textarea id="macosx-textedit-area" class="macosx-textarea" placeholder="TextEdit…" spellcheck="true"></textarea>
                <div class="macosx-resize-bar">
                    <div class="macosx-resize-handle"></div>
                </div>
            </div>

            <!-- Software Update dialog -->
            <div class="macosx-update-dialog" id="macosx-update-dialog">
                <div class="macosx-dialog-titlebar">
                    <div class="macosx-dialog-lights">
                        <div class="macosx-dialog-light red"></div>
                        <div class="macosx-dialog-light yellow"></div>
                        <div class="macosx-dialog-light green"></div>
                    </div>
                    <div class="macosx-dialog-title">Software Update</div>
                </div>
                <div class="macosx-dialog-body">
                    <div class="macosx-dialog-icon">🍎</div>
                    <div class="macosx-dialog-text">
                        <strong>New software is available for your Mac.</strong>
                        An update to <b>Arch Linux</b> is ready to install.
                        Would you like to install it now?
                    </div>
                </div>
                <div class="macosx-dialog-footer">
                    <button class="macosx-dialog-btn macosx-dialog-btn-later"   id="macosx-dialog-later">Later</button>
                    <button class="macosx-dialog-btn macosx-dialog-btn-install" id="macosx-dialog-install">Install</button>
                </div>
            </div>

        </div><!-- end .macosx-desktop -->

        <!-- Mac OS X Menu Bar -->
        <div class="macosx-menubar">
            <span class="macosx-menu-apple" title="Apple Menu">🍎</span>
            <span class="macosx-menu-item bold">Finder</span>
            <span class="macosx-menu-item">File</span>
            <span class="macosx-menu-item">Edit</span>
            <span class="macosx-menu-item">View</span>
            <span class="macosx-menu-item">Go</span>
            <span class="macosx-menu-item">Window</span>
            <span class="macosx-menu-item">Help</span>
            <div class="macosx-menubar-right">
                <span class="macosx-menubar-icon" title="Screen">🖥</span>
                <span class="macosx-menubar-icon" title="Volume">🔊</span>
                <span class="macosx-clock live-clock-mac"></span>
            </div>
        </div>

        <!-- Dock -->
        <div class="macosx-dock-wrap">
            <div class="macosx-dock">
                <div class="macosx-dock-item"><div class="macosx-dock-icon">🗂️</div><div class="macosx-dock-label">Finder</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">📬</div><div class="macosx-dock-label">Mail</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">🌐</div><div class="macosx-dock-label">Internet Explorer</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">🎵</div><div class="macosx-dock-label">iTunes</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">🎬</div><div class="macosx-dock-label">iMovie</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">🔍</div><div class="macosx-dock-label">Sherlock</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">▶️</div><div class="macosx-dock-label">QuickTime</div></div>
                <div class="macosx-dock-sep"></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">⚙️</div><div class="macosx-dock-label">System Preferences</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">💻</div><div class="macosx-dock-label">Terminal</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">📝</div><div class="macosx-dock-label">TextEdit</div></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">📧</div><div class="macosx-dock-label">Mail</div></div>
                <div class="macosx-dock-sep"></div>
                <div class="macosx-dock-item"><div class="macosx-dock-icon">🗑️</div><div class="macosx-dock-label">Trash</div></div>
            </div>
        </div>

    </div><!-- end #view-macosx -->


    <!-- ══════════════════════════════════════════
         Arch Linux
    ══════════════════════════════════════════ -->
    <div class="os-fullscreen-view" id="view-archlinux">
        <!-- Flash overlay for transition -->
        <div class="arch-flash" id="arch-flash"></div>

        <!-- Phase 1: Terminal -->
        <div class="arch-terminal" id="arch-terminal">
            <!-- Boot messages prepopulated -->
            <div class="arch-output dim">Arch Linux 6.8.1-arch1-1 (tty1)</div>
            <div class="arch-output dim"></div>
            <div class="arch-output">[  OK  ] Started <span style="color:#a6e3a1">NetworkManager</span></div>
            <div class="arch-output">[  OK  ] Reached target <span style="color:#a6e3a1">Network</span></div>
            <div class="arch-output dim"></div>
            <div class="arch-output">arch login: <span style="color:#fff">user</span></div>
            <div class="arch-output">Password:</div>
            <div class="arch-output dim"></div>
            <!-- Dynamic content appended here by JS -->
            <div id="arch-terminal-body"></div>
        </div>

        <!-- Phase 2: Riced Hyprland Desktop (hidden until transition) -->
        <div class="arch-riced-desktop" id="arch-riced">

            <!-- Waybar -->
            <div class="arch-waybar">
                <div class="arch-waybar-left">
                    <div class="arch-ws-dot active" title="1"></div>
                    <div class="arch-ws-dot" title="2"></div>
                    <div class="arch-ws-dot" title="3"></div>
                    <div class="arch-ws-dot" title="4"></div>
                </div>
                <div class="arch-waybar-center">kitty — ~/</div>
                <div class="arch-waybar-right">
                    <span class="arch-waybar-icon">🔊</span>
                    <span class="arch-waybar-icon">📶</span>
                    <span class="arch-waybar-icon">🔋</span>
                    <span class="arch-waybar-clock live-clock-arch"></span>
                </div>
            </div>

            <!-- Neofetch window -->
            <div class="arch-hypr-window" id="arch-neofetch-win" style="top:60px;left:40px;width:560px;">
                <div class="arch-hypr-titlebar">
                    <span class="arch-win-title">kitty — neofetch</span>
                </div>
                <div class="arch-hypr-body arch-neofetch-static" id="arch-neofetch-static"></div>
            </div>

            <!-- btop window -->
            <div class="arch-hypr-window" id="arch-btop-win" style="top:60px;right:40px;width:340px;">
                <div class="arch-hypr-titlebar">
                    <span class="arch-win-title">kitty — btop</span>
                </div>
                <div class="arch-hypr-body arch-btop" id="arch-btop-body"></div>
            </div>

            <!-- Dunst upgrade notification -->
            <div class="arch-dunst" id="arch-dunst">
                <div class="arch-dunst-title">📦 System Upgrade Available</div>
                <div class="arch-dunst-msg">Ubuntu is ready to install. Upgrade your system now?</div>
                <div class="arch-dunst-actions">
                    <button class="arch-dunst-btn arch-dunst-btn-later" id="arch-dunst-later">Later</button>
                    <button class="arch-dunst-btn arch-dunst-btn-upgrade" id="arch-dunst-upgrade">Upgrade →</button>
                </div>
            </div>

        </div><!-- end .arch-riced-desktop -->
    </div><!-- end #view-archlinux -->

    <!-- ══════════════════════════════════════════
         Ubuntu
    ══════════════════════════════════════════ -->
    <div class="os-fullscreen-view" id="view-ubuntu">
        <div class="ubuntu-desktop">
            <div class="ubuntu-topbar">
                <div class="ubuntu-topbar-left">Activities</div>
                <div class="ubuntu-topbar-center">Sun 12:00 PM</div>
                <div class="ubuntu-topbar-right">
                    <span class="ubuntu-icon">📶</span>
                    <span class="ubuntu-icon">🔊</span>
                    <span class="ubuntu-icon">🔋</span>
                    <span class="ubuntu-icon">⏻</span>
                </div>
            </div>
            
            <div class="ubuntu-dock">
                <div class="ubuntu-dock-icon">🌐</div>
                <div class="ubuntu-dock-icon">📁</div>
                <div class="ubuntu-dock-icon">📝</div>
                <div class="ubuntu-dock-icon">⌨️</div>
                <div class="ubuntu-dock-icon">🛍️</div>
            </div>

            <!-- LibreOffice Window -->
            <div class="ubuntu-window" id="ubuntu-libreoffice" style="top:10%;left:15%;width:600px;height:450px;">
                <div class="ubuntu-titlebar">
                    <span class="ubuntu-title">Untitled 1 - LibreOffice Writer</span>
                    <div class="ubuntu-window-controls">
                        <button class="ubuntu-btn-min">_</button>
                        <button class="ubuntu-btn-max">□</button>
                        <button class="ubuntu-btn-close">✕</button>
                    </div>
                </div>
                <div class="ubuntu-toolbar">
                    <span class="ubuntu-tool">File</span>
                    <span class="ubuntu-tool">Edit</span>
                    <span class="ubuntu-tool">View</span>
                    <span class="ubuntu-tool">Insert</span>
                    <span class="ubuntu-tool">Format</span>
                </div>
                <div class="ubuntu-toolbar-lower">
                    <select><option>Liberation Serif</option></select>
                    <select><option>12</option></select>
                    <button><b>B</b></button>
                    <button><i>I</i></button>
                    <button><u>U</u></button>
                </div>
                <textarea id="ubuntu-writer-area" class="ubuntu-writer-area" spellcheck="false"></textarea>
            </div>

            <!-- Software Updater Dialog -->
            <div class="ubuntu-updater-dialog" id="ubuntu-updater-dialog">
                <div class="ubuntu-updater-header">
                    Software Updater
                    <button class="ubuntu-updater-close" id="ubuntu-updater-close">✕</button>
                </div>
                <div class="ubuntu-updater-body">
                    <div class="ubuntu-updater-icon">📦</div>
                    <div class="ubuntu-updater-text">
                        <strong>Updated software is available for this computer. Do you want to install it now?</strong>
                        <p>It is recommended that you install these updates to ensure your computer is secure.</p>
                    </div>
                </div>
                <div class="ubuntu-updater-footer">
                    <button class="ubuntu-btn-later" id="ubuntu-updater-later">Remind Me Later</button>
                    <button class="ubuntu-btn-install" id="ubuntu-updater-install">Install Now</button>
                </div>
            </div>
        </div>
    </div>

</section>

<?php if ($xp_standalone): ?>
    <div id="notification-container"></div>
    <script src="../pages/javascript/windowsxp.js"></script>
    <script src="../pages/javascript/archlinux.js"></script>
    <script src="../pages/javascript/ubuntu.js"></script>
</body>
</html>
<?php endif; ?>
