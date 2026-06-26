<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>OS-tro | Booting</title>
    <link rel="stylesheet" href="pages/css/index.css">
    <link href="https://fonts.cdnfonts.com/css/public-pixel" rel="stylesheet">
    <link rel="preconnect" href="[fonts.googleapis.com](https://fonts.googleapis.com)" />
    <link rel="preconnect" href="[fonts.gstatic.com](https://fonts.gstatic.com)" crossorigin />
    <link href="[fonts.googleapis.com](https://fonts.googleapis.com/css2?family=VT323&family=Share+Tech+Mono&display=swap)" rel="stylesheet" />


</head>

<body>
<svg class="crt-filters" aria-hidden="true" focusable="false">
    <defs>
        <!-- Barrel / pincushion curvature -->
        <filter id="barrel">
            <feImage
                    result="map"
                    xlink:href="data:image/svg+xml;utf8,
          %3Csvg xmlns='[w3.org](http://www.w3.org/2000/svg)' width='100' height='100'%3E
          %3CradialGradient id='g' cx='50%25' cy='50%25' r='65%25'%3E
          %3Cstop offset='0%25' stop-color='%23808080'/%3E
          %3Cstop offset='100%25' stop-color='%23000000'/%3E
          %3C/radialGradient%3E
          %3Crect width='100' height='100' fill='url(%23g)'/%3E%3C/svg%3E"/>
            <feDisplacementMap
                    in="SourceGraphic" in2="map"
                    scale="14"
                    xChannelSelector="R" yChannelSelector="R"/>
        </filter>
        <!-- Chromatic aberration: split R/B channels a hair apart -->
        <filter id="aberration" x="-5%" y="-5%" width="110%" height="110%">
            <feOffset in="SourceGraphic" dx="0.7" dy="0" result="r"/>
            <feOffset in="SourceGraphic" dx="-0.7" dy="0" result="b"/>
            <feComponentTransfer in="r" result="rr">
                <feFuncR type="identity"/><feFuncG type="discrete" tableValues="0"/><feFuncB type="discrete" tableValues="0"/>
            </feComponentTransfer>
            <feComponentTransfer in="b" result="bb">
                <feFuncR type="discrete" tableValues="0"/><feFuncG type="discrete" tableValues="0"/><feFuncB type="identity"/>
            </feComponentTransfer>
            <feBlend in="rr" in2="bb" mode="screen" result="rb"/>
            <feBlend in="SourceGraphic" in2="rb" mode="screen"/>
        </filter>
        <!-- Subtle wobble distortion driven by animated turbulence -->
        <filter id="crt-distort">
            <feTurbulence type="fractalNoise" baseFrequency="0 0.0009"
                          numOctaves="1" seed="3" result="noise">
                <animate attributeName="baseFrequency"
                         dur="9s" values="0 0.0008;0 0.0011;0 0.0008"
                         repeatCount="indefinite"/>
            </feTurbulence>
            <feDisplacementMap in="SourceGraphic" in2="noise"
                               scale="2" xChannelSelector="R" yChannelSelector="G"/>
        </filter>
    </defs>
</svg>

    <section class="adam">

        <section bootMenu id="bootMenu">
            <!--
            SVG filters live once in the DOM and are referenced by CSS `filter`.
            - #barrel : displacement map = subtle barrel distortion (screen curvature)
            - #aberration : offsets R/B channels for chromatic fringing
          -->
            <svg class="crt-filters" aria-hidden="true">
                <defs>
                    <!-- BARREL DISTORTION: a radial gradient drives a displacement map.
                         Increase `scale` for more bulge. -->
                    <filter id="barrel">
                        <feImage
                                href="data:image/svg+xml,%3Csvg xmlns='[w3.org](http://www.w3.org/2000/svg)' width='100' height='100'%3E%3CradialGradient id='g' cx='50%25' cy='50%25' r='75%25'%3E%3Cstop offset='0%25' stop-color='%23808080'/%3E%3Cstop offset='100%25' stop-color='%23ffffff'/%3E%3C/radialGradient%3E%3Crect width='100' height='100' fill='url(%23g)'/%3E%3C/svg%3E"
                                result="map" x="0" y="0" width="100%" height="100%" preserveAspectRatio="none" />
                        <feDisplacementMap in="SourceGraphic" in2="map" scale="14"
                                           xChannelSelector="R" yChannelSelector="G" />
                    </filter>
                    <!-- CHROMATIC ABERRATION: split RGB, nudge R left and B right, recombine.
                         Tune the dx values for stronger fringing. -->
                    <filter id="aberration" x="-5%" y="-5%" width="110%" height="110%">
                        <feColorMatrix type="matrix" result="red"
                                       values="1 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 1 0" in="SourceGraphic" />
                        <feOffset in="red" dx="-1.2" dy="0" result="redS" />
                        <feColorMatrix type="matrix" result="blue"
                                       values="0 0 0 0 0  0 0 0 0 0  0 0 1 0 0  0 0 0 1 0" in="SourceGraphic" />
                        <feOffset in="blue" dx="1.2" dy="0" result="blueS" />
                        <feColorMatrix type="matrix" result="green"
                                       values="0 0 0 0 0  0 1 0 0 0  0 0 0 0 0  0 0 0 1 0" in="SourceGraphic" />
                        <feBlend in="redS" in2="green" mode="screen" result="rg" />
                        <feBlend in="rg" in2="blueS" mode="screen" />
                    </filter>
                </defs>
            </svg>
            <!--
              .crt-screen : the curved tube content (barrel filter applied here)
              .crt-overlay : scanlines + flicker + vignette + noise (sits above content)
            -->
            <div class="crt-power" id="crtPower">
                <div class="crt-screen">
                    <div class="crt-content">
                        <!-- ===================== BOOT MENU ===================== -->
                        <section bootMenu class="screen boot-screen" id="bootScreen">
          <pre class="banner">
 ██████╗ ███████╗   ██╗  ██╗██╗███████╗████████╗ ██████╗ ██████╗ ██╗   ██╗
██╔═══██╗██╔════╝   ██║  ██║██║██╔════╝╚══██╔══╝██╔═══██╗██╔══██╗╚██╗ ██╔╝
██║   ██║███████╗   ███████║██║███████╗   ██║   ██║   ██║██████╔╝ ╚████╔╝
██║   ██║╚════██║   ██╔══██║██║╚════██║   ██║   ██║   ██║██╔══██╗  ╚██╔╝
╚██████╔╝███████║   ██║  ██║██║███████║   ██║   ╚██████╔╝██║  ██║   ██║
 ╚═════╝ ╚══════╝   ╚═╝  ╚═╝╚═╝╚══════╝   ╚═╝    ╚═════╝ ╚═╝  ╚═╝   ╚═╝
          </pre>
                            <div class="post-block">
                                <p class="line">PHOENIX BIOS v4.51 — OS HISTORY TERMINAL</p>
                                <p class="line">Copyright (C) 1985-1998. All rights reserved.</p>
                                <hr />
                                <table class="post-table">
                                    <tr><td>CPU</td><td>Intel 80486DX2 @ 66 MHz</td><td class="ok">[ OK ]</td></tr>
                                    <tr><td>Memory Test</td><td>16384 KB</td><td class="ok">[ OK ]</td></tr>
                                    <tr><td>Storage</td><td>Conner CFA540A — 540 MB IDE</td><td class="ok">[ OK ]</td></tr>
                                    <tr><td>Display</td><td>Trident TVGA9000 1 MB VGA</td><td class="ok">[ OK ]</td></tr>
                                    <tr><td>Floppy</td><td>3.5" 1.44 MB (A:)</td><td class="ok">[ OK ]</td></tr>
                                </table>
                                <hr />
                                <p class="line">Detecting boot devices... done.</p>
                            </div>
                            <nav class="menu" id="bootMenuNav" role="menu" aria-label="Boot options">
                                <button class="menu-item" data-action="boot" role="menuitem">
                                    &gt; Continue Booting
                                </button>
                                <button class="menu-item" data-action="forum" role="menuitem">
                                    &gt; Go to Forum
                                </button>
                            </nav>
                            <p class="hint">Use ↑ ↓ to select · ENTER to confirm</p>
                        </section>
                        <!-- =================== BOOT SEQUENCE =================== -->
                        <section class="screen boot-sequence" id="bootSequence" hidden>
                            <div class="seq-log" id="seqLog"></div>
                            <div class="progress">
                                <span class="progress-label" id="progressLabel">LOADING</span>
                                <span class="progress-bar"><span id="progressFill"></span></span>
                            </div>
                        </section>
                        <!-- ===================== UNIX SCREEN ===================== -->
                        <section unixMenu class="screen unix-screen" id="unixScreen" style="display:none;">
                            <pre class="line">UNIX System V Release — OS History Terminal</pre>
                            <pre class="line">login: <span class="user">guest</span> (auto)</pre>
                            <pre class="line">Last login: Mon Jun 15 on tty1</pre>
                            <pre class="line">&nbsp;</pre>
                            <pre class="line">Type <span class="user">/help</span> for available commands.</pre>
                            <pre class="prompt">user@unix:~$ <span class="cursor">█</span></pre>
                        </section>
                    </div>
                </div>
                <!-- OVERLAY LAYERS: scanlines, flicker, vignette, grain. Pointer-events off. -->
                <div class="crt-overlay scanlines"  aria-hidden="true"></div>
                <div class="crt-overlay flicker"    aria-hidden="true"></div>
                <div class="crt-overlay vignette"   aria-hidden="true"></div>
                <div class="crt-overlay grain"      aria-hidden="true"></div>
        </section>
        <section id="unixMenu" class="crt-content unix-screen" aria-label="Unix terminal">
  <pre class="banner">
 _   _ _   _ _____  __
| | | | \ | |_ _\ \/ /
| | | |  \| || | \  /
| |_| | |\  || | /  \
 \___/|_| \_|___/_/\_\   System V  Release 4.2
</pre>
            <div class="line">Welcome to UNIX (tty1)</div>
            <div class="line hint">Type <span class="user">help</span> for a list of commands.</div>
            <!-- Scrollback output -->
            <div id="unixOutput" class="unix-output" aria-live="polite"></div>
            <!-- Active input line -->
            <div class="unix-prompt-line">
                <span class="unix-prompt"><span class="user">user@unix</span>:<span class="path" id="unixPath">~</span>$&nbsp;</span><span
                    id="unixInput"
                    class="unix-cmd"
                    contenteditable="true"
                    spellcheck="false"
                    autocapitalize="off"
                    autocorrect="off"
            ></span><span class="cursor" id="unixCursor">█</span>
            </div>
        </section>
            <section ms-dosMenu class="ms-dosMenuContainer" id="ms-dosMenu" hidden="">
                <div class="crt-overlay">
                    <div class="crt-scanlines"></div>
                    <div class="crt-flicker"></div>
                    <div class="crt-vignette"></div>
                </div>
                <div class="ms-dos_Screen" id="dosScreen">
                    <div class="ms-dos_BootHeader">
      <pre class="ms-dos_Brand">
Microsoft(R) MS-DOS(R)  Version 6.22
            (C)Copyright Microsoft Corp 1981-1994.
      </pre>
                    </div>
                    <div class="ms-dos_Body" id="dosBody">
                        <div id="dosOutput" class="ms-dos_Output">
                            <p>HIMEM is testing extended memory...done.</p>
                            <p>&nbsp;</p>
                            <p>C:\&gt; Type <span class="dos-hl">HELP</span> for a list of commands.</p>
                            <p>C:\&gt; Type <span class="dos-hl">INFO</span> to learn about System.</p>
                            <p>C:\&gt; Type <span class="dos-hl">UPGRADE</span> to install Macintosh System.</p>
                            <p>&nbsp;</p>
                        </div>
                        <div class="ms-dos_Prompt">
                            <span class="ms-dos_PromptLabel" id="dosPromptLabel">C:\&gt;</span>
                            <span class="ms-dos_InputWrap">
          <input
                  id="dosInput"
                  class="ms-dos_Input"
                  type="text"
                  autocomplete="off"
                  spellcheck="false"
                  maxlength="120"
                  autofocus
          />
          <span class="ms-dos_Caret" id="dosCaret">_</span>
        </span>
                        </div>
                    </div>
                </div>
            </section>
        <section macOS_V1 id="macOS_V1">
            <!-- CRT filter defs (same approach as the unix/boot screens) -->
            <svg class="crt-filters" aria-hidden="true">
                <defs>
                    <filter id="mac1-barrel">
                        <feImage
                                href="data:image/svg+xml,%3Csvg xmlns='[w3.org](http://www.w3.org/2000/svg)' width='100' height='100'%3E%3CradialGradient id='g' cx='50%25' cy='50%25' r='75%25'%3E%3Cstop offset='0%25' stop-color='%23808080'/%3E%3Cstop offset='100%25' stop-color='%23ffffff'/%3E%3C/radialGradient%3E%3Crect width='100' height='100' fill='url(%23g)'/%3E%3C/svg%3E"
                                result="map" x="0" y="0" width="100%" height="100%" preserveAspectRatio="none" />
                        <feDisplacementMap in="SourceGraphic" in2="map" scale="8"
                                           xChannelSelector="R" yChannelSelector="G" />
                    </filter>
                </defs>
            </svg>

            <div class="mac1-crt">
                <div class="mac1-screen">
                    <div class="mac1-content">

                        <!-- ===== Menu bar ===== -->
                        <div class="mac1-menubar">
                            <span class="mac1-apple"></span>
                            <span class="mac1-menu-item">File</span>
                            <span class="mac1-menu-item">Edit</span>
                            <span class="mac1-menu-item">View</span>
                            <span class="mac1-menu-item">Special</span>
                            <span class="mac1-clock" id="mac1Clock"></span>
                        </div>

                        <!-- ===== Desktop ===== -->
                        <div class="mac1-desktop" id="mac1Desktop">

                            <!-- Disk / app icons (top-right, like real System 1) -->
                            <div class="mac1-disk-icons">
                                <div class="mac1-icon" data-open="about" tabindex="0">
                                    <div class="mac1-icon-glyph mac1-glyph-disk"></div>
                                    <span class="mac1-icon-label">Macintosh HD</span>
                                </div>
                                <div class="mac1-icon" data-open="notes" tabindex="0">
                                    <div class="mac1-icon-glyph mac1-glyph-note"></div>
                                    <span class="mac1-icon-label">About.txt</span>
                                </div>
                                <div class="mac1-icon" data-open="paint" tabindex="0">
                                    <div class="mac1-icon-glyph mac1-glyph-paint"></div>
                                    <span class="mac1-icon-label">MacPaint</span>
                                </div>

                                <!-- Upgrade icon — keeps upgrade-btn hook for the existing system -->
                                <div class="mac1-icon upgrade-btn mac1-upgrade" data-os="macos1" tabindex="0">
                                    <div class="mac1-icon-glyph mac1-glyph-upgrade"></div>
                                    <span class="mac1-icon-label">Upgrade…</span>
                                </div>

                                <div class="mac1-icon mac1-trash" data-open="trash" tabindex="0">
                                    <div class="mac1-icon-glyph mac1-glyph-trash"></div>
                                    <span class="mac1-icon-label">Trash</span>
                                </div>
                            </div>

                            <!-- ===== Notepad window (auto-open, draggable) ===== -->
                            <div class="mac1-window" id="mac1NotesWin"
                                 style="left:40px; top:60px; width:380px;">
                                <div class="mac1-titlebar" data-drag="mac1NotesWin">
                                    <span class="mac1-close" data-close="mac1NotesWin"></span>
                                    <span class="mac1-title-lines"></span>
                                    <span class="mac1-title-text">About This Macintosh</span>
                                    <span class="mac1-title-lines"></span>
                                </div>
                                <div class="mac1-note-body">
                                    <span class="mac1-h">Macintosh System Software 1.0</span>
                                    <span class="mac1-rule">════════════════════════════════</span>

                                    Released: January 24, 1984
                                    Maker:    Apple Computer, Inc.

                                    The first Macintosh shipped with a
                                    graphical user interface, a mouse,
                                    and the "desktop metaphor" — folders,
                                    icons, windows, and a trash can.

                                    <span class="mac1-h">Highlights</span>
                                    • Bitmapped black & white display
                                    (512 × 342, 1-bit)
                                    • Mouse-driven point-and-click UI
                                    • Pull-down menus & overlapping
                                    windows
                                    • MacPaint & MacWrite bundled
                                    • 128 KB of RAM, 400 KB floppy

                                    <span class="mac1-h">The Machine</span>
                                    CPU   :  Motorola 68000 @ 7.83 MHz
                                    RAM   :  128 KB
                                    Disk  :  400 KB 3.5" floppy
                                    Screen:  9" CRT, 512 × 342

                                    Double-click MacPaint to draw.
                                </div>
                            </div>

                            <!-- ===== MacPaint window (draggable) ===== -->
                            <div class="mac1-window mac1-paint-win" id="mac1PaintWin"
                                 style="left:300px; top:150px; width:360px;">
                                <div class="mac1-titlebar" data-drag="mac1PaintWin">
                                    <span class="mac1-close" data-close="mac1PaintWin"></span>
                                    <span class="mac1-title-lines"></span>
                                    <span class="mac1-title-text">untitled — MacPaint</span>
                                    <span class="mac1-title-lines"></span>
                                </div>
                                <div class="mac1-paint-area">
                                    <div class="mac1-tools">
                                        <button class="mac1-tool selected" data-tool="pen"
                                                title="Pencil">✎</button>
                                        <button class="mac1-tool" data-tool="brush"
                                                title="Brush">●</button>
                                        <button class="mac1-tool" data-tool="erase"
                                                title="Eraser">▢</button>
                                        <button class="mac1-tool" data-clear
                                                title="Clear">✕</button>
                                    </div>
                                    <canvas id="mac1Canvas" class="mac1-canvas"
                                            width="300" height="220"></canvas>
                                </div>
                            </div>

                        </div><!-- /desktop -->
                    </div><!-- /content -->
                </div><!-- /screen -->

                <!-- CRT overlays (scanlines, vignette) -->
                <div class="mac1-overlay mac1-scanlines" aria-hidden="true"></div>
                <div class="mac1-overlay mac1-vignette" aria-hidden="true"></div>
            </div>
        </section>

        </div>
    </section>

    <section class="tristan" id="tristan-section">

        <!-- ══ Linux Mint — Cinnamon DE ══ -->
        <div class="os-fullscreen-view active" id="view-mint"
             style="background-image:url('media/images/images_tristan/Mint/Rectangle%2074.png');background-size:cover;background-position:center;">
            <div class="os-desktop">

                <!-- ── Mint Desktop App Icons (top-left) ── -->
                <div class="mint-desktop-icons">
                    <div class="os-desktop-icon upgrade-btn tristan-upgrade-icon" data-os="mint">
                        <div class="os-desktop-icon-glyph">🔄</div>
                        <span class="os-desktop-icon-label">Update Manager</span>
                    </div>

                </div>

                <!-- ── Gedit Window 1 ── -->
                <div class="draggable-window mint-window" id="mint-window-1">
                    <div class="mint-win-titlebar" data-drag-handle="mint-window-1">
                        <div class="mint-win-title-left">
                            <span class="mint-win-icon">📝</span>
                            <span>untitled.txt – gedit</span>
                        </div>
                        <div class="mint-win-controls">
                            <button class="mint-win-btn mint-btn-close"  onclick="closeWin('mint-window-1')"    title="Close"></button>
                            <button class="mint-win-btn mint-btn-min"    onclick="minimizeWin('mint-window-1')" title="Minimize"></button>
                            <button class="mint-win-btn mint-btn-max"                                           title="Maximize"></button>
                        </div>
                    </div>
                    <div class="mint-win-toolbar">
                        <button class="mint-tb-btn" title="Save">💾</button>
                        <button class="mint-tb-btn" title="Undo">↩</button>
                        <span class="mint-tb-sep"></span>
                        <button class="mint-tb-btn" title="Cut">✂</button>
                        <button class="mint-tb-btn" title="Copy">📋</button>
                    </div>
                    <div class="mint-win-textarea os-text-readonly" spellcheck="false"><span class="txt-heading">Linux Mint 21.3 "Virginia"</span>
<span class="txt-rule">━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━</span>

Linux Mint is an Ubuntu-based distribution
designed for ease of use and elegance.
It ships with the Cinnamon desktop — a
modern, traditional-style desktop built
on top of GNOME technologies.

<span class="txt-section">Key Features</span>
  • Cinnamon 5.8 desktop environment
  • Based on Ubuntu 22.04 LTS (Jammy)
  • Built-in media codecs &amp; drivers
  • Software Manager (graphical APT frontend)
  • Update Manager with safety levels
  • Timeshift system snapshots

<span class="txt-section">System Info</span>
  Kernel  :  5.15.0-91-generic
  Shell   :  bash 5.1.16
  DE      :  Cinnamon 5.8.4
  WM      :  Mutter (Muffin)
  Theme   :  Mint-Y-Dark
  RAM     :  8.0 GiB
  Disk    :  240 GB SSD</div>
                    <div class="mint-win-statusbar">
                        <span>Ln 1, Col 1</span>
                        <span>Tab Width: 8 | LF | UTF-8</span>
                    </div>
                </div>

                <!-- ── Gedit Window 2 ── -->
                <div class="draggable-window mint-window" id="mint-window-2">
                    <div class="mint-win-titlebar" data-drag-handle="mint-window-2">
                        <div class="mint-win-title-left">
                            <span class="mint-win-icon">📝</span>
                            <span>notes.txt – gedit</span>
                        </div>
                        <div class="mint-win-controls">
                            <button class="mint-win-btn mint-btn-close"  onclick="closeWin('mint-window-2')"    title="Close"></button>
                            <button class="mint-win-btn mint-btn-min"    onclick="minimizeWin('mint-window-2')" title="Minimize"></button>
                            <button class="mint-win-btn mint-btn-max"                                           title="Maximize"></button>
                        </div>
                    </div>
                    <div class="mint-win-toolbar">
                        <button class="mint-tb-btn" title="Save">💾</button>
                        <button class="mint-tb-btn" title="Undo">↩</button>
                        <span class="mint-tb-sep"></span>
                        <button class="mint-tb-btn" title="Cut">✂</button>
                        <button class="mint-tb-btn" title="Copy">📋</button>
                    </div>
                    <div class="mint-win-textarea os-text-readonly" spellcheck="false"><span class="txt-heading">Quick Tips — Linux Mint</span>
<span class="txt-rule">━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━</span>

<span class="txt-section">Keyboard Shortcuts</span>
  Ctrl+Alt+T     Open Terminal
  Super          Open App Menu
  Alt+F4         Close Window
  Ctrl+Alt+D     Show Desktop
  PrtSc          Screenshot

<span class="txt-section">Package Management</span>
  sudo apt update          Update package lists
  sudo apt upgrade         Upgrade installed packages
  sudo apt install &lt;pkg&gt;   Install a package
  sudo apt remove &lt;pkg&gt;    Remove a package
  apt search &lt;keyword&gt;     Search packages

<span class="txt-section">Useful Commands</span>
  inxi -Fxz               Full system info
  lsblk                   List block devices
  df -h                   Disk usage
  free -h                 RAM usage
  htop                    Process viewer</div>
                    <div class="mint-win-statusbar">
                        <span>Ln 1, Col 1</span>
                        <span>Tab Width: 8 | LF | UTF-8</span>
                    </div>
                </div>

            </div>
            <!-- Cinnamon Bottom Panel -->
            <div class="mint-taskbar">
                <button class="mint-menu-btn" data-menu="mint-menu">
                    <span class="mint-logo-circle">M</span>
                    Menu
                </button>
                <div class="mint-panel-apps">
                    <div class="mint-panel-app app-active">📝 Text Editor</div>
                    <div class="mint-panel-app">📁 Files</div>
                </div>
                <div class="mint-panel-tray">
                    <span class="mint-tray-icon">🔊</span>
                    <span class="mint-tray-icon">🌐</span>
                    <span class="mint-tray-icon">🔋</span>
                    <span class="mint-clock live-clock"></span>
                </div>
                <!-- Mint Applications Menu -->
                <div class="mint-start-menu" id="mint-menu">
                    <div class="mint-search-bar">
                        <input type="text" placeholder="Type to search…">
                    </div>
                    <div class="mint-menu-body">
                        <div class="mint-categories">
                            <div class="mint-category active">
                                <span class="mint-category-icon">⭐</span> Favorites
                            </div>
                            <div class="mint-category">
                                <span class="mint-category-icon">🌐</span> Internet
                            </div>
                            <div class="mint-category">
                                <span class="mint-category-icon">📝</span> Office
                            </div>
                            <div class="mint-category">
                                <span class="mint-category-icon">🎮</span> Games
                            </div>
                            <div class="mint-category">
                                <span class="mint-category-icon">🖼️</span> Graphics
                            </div>
                            <div class="mint-category">
                                <span class="mint-category-icon">🔧</span> System Tools
                            </div>
                        </div>
                        <div class="mint-apps-list">
                            <div class="mint-app-item"><span class="mint-app-icon">🌐</span> Firefox</div>
                            <div class="mint-app-item"><span class="mint-app-icon">📁</span> Files</div>
                            <div class="mint-app-item"><span class="mint-app-icon">⬛</span> Terminal</div>
                            <div class="mint-app-item"><span class="mint-app-icon">📝</span> Text Editor</div>
                            <div class="mint-app-item"><span class="mint-app-icon">📦</span> Software Manager</div>
                            <div class="mint-app-item"><span class="mint-app-icon">⚙️</span> System Settings</div>
                            <div class="mint-app-item"><span class="mint-app-icon">🖥️</span> System Monitor</div>
                        </div>
                    </div>
                    <div class="mint-menu-footer">
                        <button class="mint-footer-btn">🔒 Lock</button>
                        <button class="mint-footer-btn">⏻ Quit</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ Debian — KDE Plasma 5 ══ -->
        <div class="os-fullscreen-view" id="view-debian"
             style="background-image:url('media/images/images_tristan/Debian/Rectangle%206.png');background-size:cover;background-position:center;">
            <div class="os-desktop">

                <!-- ── KDE Desktop App Icons (top-left) ── -->
                <div class="kde-desktop-icons">
                    <div class="os-desktop-icon upgrade-btn tristan-upgrade-icon" data-os="debian">
                        <div class="os-desktop-icon-glyph">🔧</div>
                        <span class="os-desktop-icon-label">Software Updater</span>
                    </div>
                </div>

                <!-- ── KWrite Window ── -->
                <div class="draggable-window kde-window" id="deb-window-1">
                    <div class="kde-win-titlebar" data-drag-handle="deb-window-1">
                        <div class="kde-win-title-left">
                            <span class="kde-win-icon">📝</span>
                            <span>Untitled — KWrite</span>
                        </div>
                        <div class="kde-win-controls">
                            <button class="kde-win-btn kde-btn-min"   onclick="minimizeWin('deb-window-1')" title="Minimize">─</button>
                            <button class="kde-win-btn kde-btn-max"                                         title="Maximize">□</button>
                            <button class="kde-win-btn kde-btn-close" onclick="closeWin('deb-window-1')"   title="Close">✕</button>
                        </div>
                    </div>
                    <div class="kde-win-menubar">
                        <span class="kde-menu-item">File</span>
                        <span class="kde-menu-item">Edit</span>
                        <span class="kde-menu-item">View</span>
                        <span class="kde-menu-item">Settings</span>
                    </div>
                    <div class="kde-win-textarea os-text-readonly" spellcheck="false"><span class="txt-heading">Debian GNU/Linux 12 "Bookworm"</span>
<span class="txt-rule">━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━</span>

Debian is one of the oldest and most stable
Linux distributions, first released in 1993.
This system runs KDE Plasma 5 — a powerful,
modular, and highly customisable desktop.

<span class="txt-section">Release Details</span>
  Version     :  Debian 12 (Bookworm)
  Codename    :  bookworm
  Released    :  June 10, 2023
  Kernel      :  Linux 6.1.0-18-amd64
  Desktop     :  KDE Plasma 5.27.5
  Qt          :  5.15.8
  Architecture:  amd64

<span class="txt-section">About KDE Plasma</span>
  KDE Plasma is a free, open-source desktop
  environment renowned for its flexibility.
  It is the flagship project of the KDE
  community, started in 1996.

<span class="txt-section">Package Stats</span>
  Available  :  79,000+ packages
  Installed  :  ~2,400 packages</div>
                </div>

                <!-- ── Konsole Terminal Window ── -->
                <div class="draggable-window kde-window kde-term-window" id="deb-window-2">
                    <div class="kde-win-titlebar" data-drag-handle="deb-window-2">
                        <div class="kde-win-title-left">
                            <span class="kde-win-icon">🖥️</span>
                            <span>Konsole</span>
                        </div>
                        <div class="kde-win-controls">
                            <button class="kde-win-btn kde-btn-min"   onclick="minimizeWin('deb-window-2')" title="Minimize">─</button>
                            <button class="kde-win-btn kde-btn-max"                                         title="Maximize">□</button>
                            <button class="kde-win-btn kde-btn-close" onclick="closeWin('deb-window-2')"   title="Close">✕</button>
                        </div>
                    </div>
                    <div class="kde-term-tabs">
                        <div class="kde-term-tab active">Shell 1</div>
                    </div>
                    <div class="kde-term-textarea os-text-readonly" spellcheck="false">user@debian:~$ uname -a
Linux debian 6.1.0-18-amd64 #1 SMP Debian 6.1.76-1 x86_64 GNU/Linux

user@debian:~$ help
GNU bash, version 5.2.15(1)-release
Type 'help name' to find out more about the function 'name'.

  cd [dir]           Change the current directory
  echo [string]      Display a line of text
  export [var=val]   Set an environment variable
  exit [n]           Exit the shell with status n
  history            Show command history
  jobs               List active jobs
  kill [pid]         Terminate a process
  pwd                Print working directory
  read [name]        Read a line from stdin
  set                Set shell options
  source [file]      Execute commands from file
  type [name]        Describe a command
  unset [name]       Unset a variable or function

user@debian:~$ apt list --installed 2>/dev/null | wc -l
2418

user@debian:~$ df -h /
Filesystem      Size  Used Avail Use% Mounted on
/dev/sda1        59G   12G   44G  22% /

user@debian:~$ _</div>
                </div>

            </div>
            <!-- KDE Plasma Bottom Panel -->
            <div class="debian-taskbar">
                <button class="kde-launcher-btn" data-menu="debian-menu" title="Application Launcher">🌀</button>
                <div class="kde-sep"></div>
                <div class="kde-panel-apps">
                    <div class="kde-panel-app app-active">📝 KWrite — Untitled</div>
                    <div class="kde-panel-app">🖥️ Konsole</div>
                </div>
                <div class="kde-tray">
                    <div class="kde-tray-icon">🔊</div>
                    <div class="kde-tray-icon">🌐</div>
                    <div class="kde-tray-icon">🔋</div>
                    <span class="kde-clock live-clock"></span>
                </div>
                <!-- KDE Application Launcher -->
                <div class="kde-start-menu" id="debian-menu">
                    <div class="kde-menu-header">
                        <input class="kde-menu-search" type="text" placeholder="Search applications…">
                    </div>
                    <div class="kde-menu-tabs">
                        <div class="kde-menu-tab active">Favorites</div>
                        <div class="kde-menu-tab">Applications</div>
                        <div class="kde-menu-tab">Computer</div>
                    </div>
                    <div class="kde-menu-apps">
                        <div class="kde-app-item"><span class="kde-app-icon">🌐</span> Konqueror</div>
                        <div class="kde-app-item"><span class="kde-app-icon">📝</span> KWrite</div>
                        <div class="kde-app-item"><span class="kde-app-icon">🖥️</span> Konsole</div>
                        <div class="kde-app-item"><span class="kde-app-icon">📁</span> Dolphin</div>
                        <div class="kde-app-item"><span class="kde-app-icon">⚙️</span> System Settings</div>
                        <div class="kde-app-item"><span class="kde-app-icon">🔧</span> KDE Control Module</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ Legacy Linux — XFCE 4 ══ -->
        <div class="os-fullscreen-view" id="view-andere"
             style="background-image:url('media/images/images_tristan/andere/Rectangle%207.png');background-size:cover;background-position:center;">
            <div class="os-desktop">

                <!-- ── XFCE Desktop App Icons (top-left) ── -->
                <div class="xfce-desktop-icons">
                    <div class="os-desktop-icon upgrade-btn tristan-upgrade-icon" data-os="andere">
                        <div class="os-desktop-icon-glyph">📦</div>
                        <span class="os-desktop-icon-label">Update Manager</span>
                    </div>

                </div>

                <!-- ── Mousepad Text Editor ── -->
                <div class="draggable-window xfce-window" id="leg-window-2">
                    <div class="xfce-win-titlebar" data-drag-handle="leg-window-2">
                        <div class="xfce-win-controls-left">
                            <button class="xfce-win-btn xfce-btn-close" onclick="closeWin('leg-window-2')"></button>
                        </div>
                        <span class="xfce-win-title-text">📝 system-info.txt — Mousepad</span>
                        <div class="xfce-win-controls-right">
                            <button class="xfce-win-btn xfce-btn-min" onclick="minimizeWin('leg-window-2')"></button>
                            <button class="xfce-win-btn xfce-btn-max"></button>
                        </div>
                    </div>
                    <div class="xfce-term-menubar">
                        <span>File</span><span>Edit</span><span>Search</span><span>View</span><span>Help</span>
                    </div>
                    <div class="xfce-term-textarea os-text-readonly" style="background:#f9f6f0;color:#222;font-family:'DejaVu Sans',Arial,sans-serif;font-size:12.5px;" spellcheck="false">Legacy Linux — XFCE 4 Desktop
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

OS       : Debian GNU/Linux (legacy)
Kernel   : 4.9.0-6-686
Arch     : i686 (32-bit)
Shell    : bash 4.4.12
DE       : XFCE 4.12
WM       : Xfwm4
Theme    : Greybird

About XFCE:
  XFCE is a lightweight desktop environment
  for Unix-like systems. It aims to be fast
  and low on system resources, while still
  being visually appealing and user-friendly.
  First released in 1996, it uses the GTK
  toolkit and remains popular on older
  hardware and minimal installs.

Key Applications:
  Thunar        File manager
  Mousepad      Text editor
  Ristretto     Image viewer
  Xfburn        CD/DVD burner
  Xfce4-term    Terminal emulator

System Resources:
  RAM   : 512 MB total / 187 MB used
  Disk  : 20 GB / 4.2 GB used
  Swap  : 512 MB</div>
                </div>

                <!-- ── XFCE Terminal Emulator ── -->
                <div class="draggable-window xfce-window" id="leg-window-1">
                    <div class="xfce-win-titlebar" data-drag-handle="leg-window-1">
                        <div class="xfce-win-controls-left">
                            <button class="xfce-win-btn xfce-btn-close" onclick="closeWin('leg-window-1')"></button>
                        </div>
                        <span class="xfce-win-title-text">⬛ Terminal Emulator</span>
                        <div class="xfce-win-controls-right">
                            <button class="xfce-win-btn xfce-btn-min" onclick="minimizeWin('leg-window-1')"></button>
                            <button class="xfce-win-btn xfce-btn-max"></button>
                        </div>
                    </div>
                    <div class="xfce-term-menubar">
                        <span>File</span><span>Edit</span><span>View</span><span>Help</span>
                    </div>
                    <div class="xfce-term-textarea os-text-readonly" spellcheck="false">user@legacy:~$ uname -a
Linux legacy 4.9.0-6-686 #1 SMP Debian 4.9.88-1 i686 GNU/Linux

user@legacy:~$ help
Available shell built-in commands:

  ls   [-la]      List directory contents
  cd   [dir]      Change directory
  pwd             Print working directory
  cat  [file]     Show file contents
  cp   [src dst]  Copy file or directory
  mv   [src dst]  Move / rename file
  rm   [file]     Remove file
  mkdir [dir]     Create a directory
  rmdir [dir]     Remove empty directory
  echo [text]     Print text to terminal
  grep [pat]      Search for pattern in text
  find [path]     Search for files
  chmod [mode]    Change file permissions
  ps   aux        List running processes
  kill [pid]      Terminate a process
  top             Interactive process viewer
  df   -h         Disk space usage
  free -h         Memory usage
  ifconfig        Network interface info
  ping [host]     Test network connectivity
  ssh  [user@h]   Connect via secure shell
  man  [cmd]      Show manual page

user@legacy:~$ free -h
              total        used        free
Mem:           512M        187M        325M
Swap:          512M          0B        512M

user@legacy:~$ _</div>
                </div>

            </div>
            <!-- XFCE Top Panel -->
            <div class="legacy-taskbar">
                <button class="xfce-apps-btn" data-menu="legacy-menu">Applications</button>
                <div class="xfce-sep"></div>
                <div class="xfce-panel-apps">
                    <div class="xfce-panel-app app-active">📝 Mousepad</div>
                    <div class="xfce-panel-app">⬛ Terminal</div>
                    <div class="xfce-panel-app">📁 Files</div>
                </div>
                <div class="xfce-spacer"></div>
                <div class="xfce-tray">
                    <span class="xfce-tray-icon">🔊</span>
                    <span class="xfce-tray-icon">🌐</span>
                </div>
                <span class="xfce-clock live-clock"></span>
                <!-- XFCE Applications Menu -->
                <div class="xfce-start-menu" id="legacy-menu">
                    <div class="xfce-menu-section">
                        <div class="xfce-menu-group-label">Internet</div>
                        <div class="xfce-menu-item"><span class="xfce-menu-item-icon">🌐</span> Iceweasel</div>
                        <div class="xfce-menu-item"><span class="xfce-menu-item-icon">💬</span> Pidgin</div>
                    </div>
                    <div class="xfce-menu-section">
                        <div class="xfce-menu-group-label">System</div>
                        <div class="xfce-menu-item"><span class="xfce-menu-item-icon">⬛</span> Terminal Emulator</div>
                        <div class="xfce-menu-item"><span class="xfce-menu-item-icon">📁</span> Thunar File Manager</div>
                        <div class="xfce-menu-item"><span class="xfce-menu-item-icon">⚙️</span> XFCE Settings Manager</div>
                    </div>
                    <div class="xfce-menu-section">
                        <div class="xfce-menu-item"><span class="xfce-menu-item-icon">⏻</span> Log Out… <span class="xfce-menu-item-arrow">▶</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ Windows 95 ══ -->
        <div class="os-fullscreen-view" id="view-windows95">
            <div class="os-desktop">
                <!-- Desktop icons -->
                <div class="win95-icons">
                    <div class="win95-icon">
                        <div class="win95-icon-glyph">🖥️</div>
                        <span class="win95-icon-label">My Computer</span>
                    </div>
                    <div class="win95-icon">
                        <div class="win95-icon-glyph">🗑️</div>
                        <span class="win95-icon-label">Recycle Bin</span>
                    </div>
                    <div class="win95-icon upgrade-btn tristan-upgrade-icon" data-os="windows95">
                        <div class="win95-icon-glyph">⊞</div>
                        <span class="win95-icon-label">Windows Update</span>
                    </div>

                </div>

                <!-- ── Notepad Window 1 ── -->
                <div class="draggable-window win95-window" id="w95-window-1">
                    <div class="win95-win-titlebar" data-drag-handle="w95-window-1">
                        <span class="win95-win-icon">📄</span>
                        <span class="win95-win-title-text">Untitled - Notepad</span>
                        <div class="win95-win-controls">
                            <button class="win95-win-btn" onclick="minimizeWin('w95-window-1')" title="Minimize">_</button>
                            <button class="win95-win-btn"                                       title="Maximize">□</button>
                            <button class="win95-win-btn win95-btn-close" onclick="closeWin('w95-window-1')" title="Close">✕</button>
                        </div>
                    </div>
                    <div class="win95-win-menubar">
                        <span class="win95-menu-item-bar">File</span>
                        <span class="win95-menu-item-bar">Edit</span>
                        <span class="win95-menu-item-bar">Search</span>
                        <span class="win95-menu-item-bar">Help</span>
                    </div>
                    <div class="win95-win-textarea os-text-readonly" spellcheck="false">Windows 95
══════════════════════════════════════

Released: August 24, 1995
Developer: Microsoft Corporation

Windows 95 was a major release of the
Windows operating system. It introduced
the iconic Start button and taskbar, a
redesigned desktop UI, and native
32-bit application support.

Key Features:
  - Start Menu &amp; Taskbar
  - Long filename support (255 chars)
  - Plug and Play hardware detection
  - Built-in Internet Explorer 1.0
  - MS-DOS 7.0 integrated
  - 32-bit preemptive multitasking

System Requirements:
  CPU  : 386 DX (486 recommended)
  RAM  : 4 MB (8 MB recommended)
  Disk : 55 MB free space</div>
                </div>

                <!-- ── Notepad Window 2 ── -->
                <div class="draggable-window win95-window" id="w95-window-2">
                    <div class="win95-win-titlebar" data-drag-handle="w95-window-2">
                        <span class="win95-win-icon">📄</span>
                        <span class="win95-win-title-text">README.txt - Notepad</span>
                        <div class="win95-win-controls">
                            <button class="win95-win-btn" onclick="minimizeWin('w95-window-2')" title="Minimize">_</button>
                            <button class="win95-win-btn"                                       title="Maximize">□</button>
                            <button class="win95-win-btn win95-btn-close" onclick="closeWin('w95-window-2')" title="Close">✕</button>
                        </div>
                    </div>
                    <div class="win95-win-menubar">
                        <span class="win95-menu-item-bar">File</span>
                        <span class="win95-menu-item-bar">Edit</span>
                        <span class="win95-menu-item-bar">Search</span>
                        <span class="win95-menu-item-bar">Help</span>
                    </div>
                    <div class="win95-win-textarea os-text-readonly" spellcheck="false">README.TXT — Windows 95
══════════════════════════════════════

Quick Tips &amp; Keyboard Shortcuts:

  F1            Open Help
  Alt+F4        Close current window
  Ctrl+Esc      Open Start Menu
  Alt+Tab       Switch between windows
  F2            Rename selected item
  Delete        Move file to Recycle Bin

Common Programs:
  Notepad       Simple text editor
  Paint         Bitmap image editor
  Calculator    Desktop calculator
  Minesweeper   Classic puzzle game
  Solitaire     Classic card game

Drives:
  C:\           Main hard drive
  A:\           Floppy disk drive

  © Microsoft Corporation 1995</div>
                </div>

            </div>
            <!-- Windows 95 Taskbar -->
            <div class="win95-taskbar">
                <button class="win95-start-btn" data-menu="win95-menu">
                    <span class="win95-start-logo">⊞</span>
                    <strong>Start</strong>
                </button>
                <div class="win95-taskbar-divider"></div>
                <div class="win95-taskbar-apps">
                    <div class="win95-taskbar-app app-active">📝 Notepad - Untitled </div>
                </div>
                <span class="win95-system-clock live-clock-w95"></span>
                <!-- Start Menu -->
                <div class="win95-start-menu" id="win95-menu">
                    <div class="win95-menu-stripe">
                        <span class="win95-stripe-text">Windows 95</span>
                    </div>
                    <div class="win95-menu-items">
                        <div class="win95-menu-item">
                            <span class="win95-item-icon">📁</span> Programs
                            <span class="win95-item-arrow">▶</span>
                        </div>
                        <div class="win95-menu-item">
                            <span class="win95-item-icon">📄</span> Documents
                            <span class="win95-item-arrow">▶</span>
                        </div>
                        <div class="win95-menu-item">
                            <span class="win95-item-icon">⚙️</span> Settings
                            <span class="win95-item-arrow">▶</span>
                        </div>
                        <div class="win95-menu-item">
                            <span class="win95-item-icon">🔍</span> Find
                            <span class="win95-item-arrow">▶</span>
                        </div>
                        <div class="win95-menu-item">
                            <span class="win95-item-icon">❓</span> Help
                        </div>
                        <div class="win95-menu-item">
                            <span class="win95-item-icon">🏃</span> Run…
                        </div>
                        <div class="win95-menu-divider"></div>
                        <div class="win95-menu-item">
                            <span class="win95-item-icon">⏻</span> Shut Down…
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>


<!--    natan section  -->

<?php define('NATAN_INCLUDED', true); include 'natanpages/natan_view.php'; ?>

<!--    einde natan section-->
<!--    jessley section -->

    <section class="jessley-section" id="jessley-section">

        <section id="windows-7">
            <!-- desktop icons -->
            <div class="desktop-icons">
                <div class="desktop-icon">
                    <img src="media/images/jvd/windows7/recycle%20bin.png" alt="Recycle Bin">
                    <span>Recycle Bin</span>
                </div>
                <div class="desktop-icon" onclick="openNotepad()">
                    <img src="media/images/jvd/windows7/notepad-icon.png" alt="Notepad">
                    <span>Notepad</span>
                </div>
                <div class="desktop-icon" onclick="showUpgradePopup()" style="margin-top: 20px;">
                    <img src="media/images/jvd/windows7/file-explorer.png" style="filter: hue-rotate(90deg);" alt="Upgrade OS">
                    <span>Upgrade OS</span>
                </div>
            </div>

            <!-- notepad container -->
            <div id="windows-container"></div>

            <!-- taskbar -->
            <div class="taskbar">
                <div class="start-btn">
                    <img src="media/images/jvd/windows7/windows-icon.png" alt="Start">
                </div>
                <div class="taskbar-items" id="taskbar-items">
                    <div class="taskbar-item" title="File Explorer">
                        <img src="media/images/jvd/windows7/file-explorer.png" alt="File Explorer">
                    </div>
                    <div class="taskbar-item-wrapper" id="notepad-group" style="display:none;">
                        <div class="taskbar-item active" style="margin: 0; box-shadow: inset 0 0 10px rgba(255,255,255,0.8); background-color: rgba(255,255,255,0.5);">
                            <img src="media/images/jvd/windows7/notepad-icon.png" alt="Notepad">
                        </div>
                        <div class="taskbar-peek" id="notepad-peek"></div>
                    </div>
                    <div class="taskbar-item" title="Windows Media Player">
                        <img src="media/images/jvd/windows7/media-player.png" alt="Media Player">
                    </div>
                    <div class="taskbar-item" title="Edge">
                        <img src="media/images/jvd/windows7/edge.png" alt="Edge">
                    </div>
                </div>
                <div class="system-tray">
                    <img src="media/images/jvd/windows7/dropdown.png" class="sys-icon dropdown-w7" alt="More">
                    <img src="media/images/jvd/windows7/ethernet.png" class="sys-icon" alt="Network">
                    <img src="media/images/jvd/windows7/sound.png" class="sys-icon" alt="Sound">
                    <div class="clock">
                        <span id="sys-time">16:20</span>
                        <span id="sys-date">29/07/2015</span>
                    </div>
                    <div class="show-desktop" onclick="minimizeAllWindows()"></div>
                </div>
            </div>

            <!-- Windows 7 Update Popup Dialog -->
            <div id="w7-update-popup" class="window active-window" style="display: none; width: 350px; height: 180px; left: 50%; top: 50%; transform: translate(-50%, -50%); z-index: 100000; padding: 4px;">
                <div class="title-bar">
                    <div class="title-info"><span>Windows Update</span></div>
                    <div class="window-controls">
                        <div class="win-btn btn-close" onclick="closeUpgradePopup()"></div>
                    </div>
                </div>
                <div class="window-content" style="padding: 15px; text-align: center; display: flex; flex-direction: column; justify-content: space-between; align-items: center;">
                    <div style="font-size: 14px; margin-top: 10px; font-family: 'Segoe UI', sans-serif;">
                        <p style="margin: 0 0 10px 0;">A major upgrade to <strong>macOS</strong> is available.</p>
                        <p style="margin: 0; font-size: 12px; color: #555;">Would you like to install the upgrade now?</p>
                    </div>
                    <div style="display: flex; gap: 10px; margin-bottom: 5px;">
                        <button onclick="commitUpgrade()" style="padding: 5px 20px; font-family: 'Segoe UI'; border: 1px solid #777; background: #e1e1e1; border-radius: 3px; cursor: pointer;">Upgrade</button>
                        <button onclick="closeUpgradePopup()" style="padding: 5px 20px; font-family: 'Segoe UI'; border: 1px solid #777; background: #e1e1e1; border-radius: 3px; cursor: pointer;">Cancel</button>
                    </div>
                </div>
            </div>
        </section>

        <div id="mac10-update-popup" style="display:none;">
            <div class="mac10-popup-panel">
                <div class="mac10-popup-title">Upgrade Available</div>
                <div class="mac10-popup-body">A major upgrade to <strong>Windows 10</strong> is available.</div>
                <div class="mac10-popup-sub">Would you like to upgrade now?</div>
                <div class="mac10-popup-actions">
                    <button class="mac10-popup-btn primary" onclick="commitMacUpgradeToWin10()">Upgrade</button>
                    <button class="mac10-popup-btn" onclick="closeMac10UpgradePopup()">Not now</button>
                </div>
            </div>
        </div>

        <section id="macOs-latest">
            <div class="mac-menubar">
                <div class="mac-menu-left">
                    <span class="mac-apple-icon">
                        <img class="mac-apple-img" src="media/images/jvd/mac-os-latest/apple-logo.png" alt="Apple">
                    </span>
                    <span class="mac-bold mac-menu-item">Notes</span>
                    <span class="mac-menu-item">File</span>
                    <span class="mac-menu-item">Edit</span>
                    <span class="mac-menu-item">Format</span>
                    <span class="mac-menu-item">View</span>
                    <span class="mac-menu-item">Window</span>
                    <span class="mac-menu-item">Help</span>
                </div>
                <div class="mac-menu-right">
                    <span class="mac-status-icon">
                        <svg viewBox="0 0 512 512" width="14" height="14" fill="white"><path d="M256 128c-81.1 0-154.7 31.6-209.6 83.1-6.1 5.7-6.4 15.3-.8 21.3l24.6 26.2c5.4 5.8 14.5 6 20.3 .6C134.7 218 192.1 192 256 192s121.3 26 165.5 67.2c5.8 5.4 14.8 5.2 20.3-.6l24.6-26.2c5.6-6 5.3-15.6-.8-21.3C410.7 159.6 337.1 128 256 128zm0 96c-48.4 0-92.4 18.2-126.1 48-6.1 5.4-6.5 14.9-1 20.9l24.5 26.5c5.3 5.7 14.3 6 20.2 1 20.6-18.7 49-30.3 82.4-30.3s61.8 11.6 82.4 30.3c5.8 5 14.9 4.7 20.2-1l24.5-26.5c5.5-6 5.1-15.5-1-20.9C348.4 242.2 304.4 224 256 224zm0 96c-21.4 0-40.8 7.3-56 19.4-6.3 5.1-6.9 14.3-1.6 20.4l34.4 39.5c5.1 5.8 14.2 6.1 19.6 .9 4.5-4.4 10.6-7.3 17.5-7.3s13 3 17.5 7.3c5.4 5.2 14.5 4.9 19.6-.9l34.4-39.5c5.3-6.1 4.7-15.3-1.6-20.4C296.8 327.3 277.4 320 256 320z"></path></svg>
                    </span>
                    <span class="mac-status-icon">
                        <svg viewBox="0 0 512 512" width="16" height="16" fill="white"><path d="M464 160h-16v-16c0-26.5-21.5-48-48-48H48C21.5 96 0 117.5 0 144v224c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48v-16h16c26.5 0 48-21.5 48-48v-96c0-26.5-21.5-48-48-48zm-48 192v32c0 8.8-7.2 16-16 16H48c-8.8 0-16-7.2-16-16V144c0-8.8 7.2-16 16-16h352c8.8 0 16 7.2 16 16v184c0 0 0 0 0 0zm0-136v96h64v-96h-64z"></path></svg>
                    </span>
                    <span class="mac-status-icon">
                        <svg viewBox="0 0 512 512" width="14" height="14" fill="white" transform="rotate(90)"><path d="M192 128C192 92.7 220.7 64 256 64s64 28.7 64 64V384c0 35.3-28.7 64-64 64s-64-28.7-64-64V128zm-96 32c-35.3 0-64 28.7-64 64V384c0 35.3 28.7 64 64 64s64-28.7 64-64V224C160 188.7 131.3 160 96 160zm192 64c0-35.3 28.7-64 64-64s64 28.7 64 64V384c0 35.3-28.7 64-64 64s-64-28.7-64-64V224z"></path></svg>
                    </span>
                    <span id="mac-clock" style="margin-left: 5px;">Tue 27 May 10:41 PM</span>
                </div>
            </div>

            <div class="mac-desktop-icon">
                <img src="media/images/jvd/mac-os-latest/macintosh-hdd.png" alt="Macintosh HD">
                <span>Macintosh HD</span>
            </div>

            <div id="mac-notes-window" class="mac-window active">
                <div class="mac-titlebar">
                    <div class="mac-traffic-lights">
                        <div class="mac-dot mac-red" onclick="closeMacNotes()"></div>
                        <div class="mac-dot mac-yellow" onclick="minMacNotes()"></div>
                        <div class="mac-dot mac-green"></div>
                    </div>
                    <div class="mac-title-text">Notes</div>
                </div>
                <div class="mac-window-content">
                    <div class="mac-sidebar">
                        <div class="mac-sidebar-header">Folders</div>
                        <div class="mac-sidebar-item active">
                            <img src="media/images/jvd/mac-os-latest/notes.png" class="mac-sidebar-icon" alt=""> All iCloud
                        </div>
                        <div class="mac-sidebar-item">
                            <img src="media/images/jvd/mac-os-latest/notes.png" class="mac-sidebar-icon" alt=""> Notes
                        </div>
                        <div class="mac-sidebar-item">
                            <img src="media/images/jvd/mac-os-latest/trash.png" class="mac-sidebar-icon" alt=""> Recently Deleted
                        </div>
                    </div>
                    <div class="mac-notes-list">
                        <div class="mac-list-item active" onclick="switchMacNote('sequoia', this)">
                            <div class="mac-list-title">macOS Sequoia</div>
                            <div class="mac-list-preview">10:41 PM macOS 15 Sequoia ...</div>
                        </div>
                        <div class="mac-list-item" onclick="switchMacNote('intelligence', this)">
                            <div class="mac-list-title">Apple Intelligence</div>
                            <div class="mac-list-preview">Yesterday Deeply integrated ...</div>
                        </div>
                    </div>
                    <div class="mac-main-content">
                        <div class="mac-note-toolbar">
                            <span style="font-size: 18px; color: #aaa;">Aa</span>
                            <span style="font-size: 18px; color: #aaa;">☑</span>
                            <span id="mac-note-date" style="font-size: 13px; margin-left: auto; color: #aaa;">May 27, 2026 at 10:41 PM</span>
                        </div>
                        <div class="mac-text-area" contenteditable="true">
                            <h1>macOS 15 Sequoia</h1>
                            <p>macOS 15 Sequoia was announced on June 10, 2024, at WWDC24, and released later that year. It serves as the successor to macOS Sonoma and represents a major milestone in Apple's integration of artificial intelligence into its desktop operating system.</p>
                            <p><strong>Key Historical Features &amp; Changes:</strong></p>
                            <ul>
                                <li><strong>Apple Intelligence:</strong> Marked Apple's official transition into generative AI.</li>
                                <li><strong>iPhone Mirroring:</strong> Allowed users to view and control their iPhone directly from their Mac.</li>
                                <li><strong>Window Tiling:</strong> Introduced native window snapping similar to Windows' Aero Snap.</li>
                                <li><strong>Dedicated Passwords App:</strong> Replaced the previously hidden Keychain settings utility.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mac-dock-container">
                <div class="mac-dock">
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/finder.png" alt="Finder">
                        <div class="mac-dock-dot active"></div>
                    </div>
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/app-launcher.png" alt="Launchpad">
                        <div class="mac-dock-dot"></div>
                    </div>
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/safari.png" alt="Safari">
                        <div class="mac-dock-dot"></div>
                    </div>
                    <div class="mac-dock-item" onclick="openMacNotes()">
                        <img src="media/images/jvd/mac-os-latest/notes.png" alt="Notes">
                        <div id="dock-dot-notes" class="mac-dock-dot active"></div>
                    </div>
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/apple-music.png" alt="Music">
                        <div class="mac-dock-dot"></div>
                    </div>
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/gallery.png" alt="Photos">
                        <div class="mac-dock-dot"></div>
                    </div>
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/settings.png" alt="System Settings">
                        <div class="mac-dock-dot"></div>
                    </div>
                    <div class="mac-dock-divider"></div>
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/downloads.png" alt="Downloads">
                        <div class="mac-dock-dot"></div>
                    </div>
                    <div class="mac-dock-item">
                        <img src="media/images/jvd/mac-os-latest/trash.png" alt="Trash">
                        <div class="mac-dock-dot"></div>
                    </div>
                </div>
            </div>
        </section>

        <section id="windows10" style="display:none;">
            <div class="desktop-icons10">
                <div class="desktop-icon10">
                    <img src="media/images/jvd/windows10/bin.png" alt="Recycle Bin">
                    <span>Recycle Bin</span>
                </div>
                <div class="desktop-icon10" onclick="openNotepad10()">
                    <img src="media/images/jvd/windows10/notepad.png" alt="Notepad">
                    <span>Notepad</span>
                </div>
                <div class="desktop-icon10" onclick="showUpgradePopup10()" style="margin-top: 20px;">
                    <img src="media/images/jvd/windows10/file-explorer.png" style="filter: hue-rotate(90deg);" alt="Upgrade OS">
                    <span>Upgrade OS</span>
                </div>
            </div>

            <div id="windows-container10"></div>

            <div class="taskbar10">
                <div class="start-btn10">
                    <img src="media/images/jvd/windows10/windows.png" alt="Start">
                </div>
                <div class="taskbar-items10" id="taskbar-items10">
                    <div class="taskbar-item10" title="Cortana">
                        <img src="media/images/jvd/windows10/cortana.png" alt="Cortana">
                    </div>
                    <div class="taskbar-item10" title="Edge">
                        <img src="media/images/jvd/windows10/edge.png" alt="Edge">
                    </div>
                    <div class="taskbar-item10" title="File Explorer">
                        <img src="media/images/jvd/windows10/file-explorer.png" alt="File Explorer">
                    </div>
                    <div class="taskbar-item10" title="Store">
                        <img src="media/images/jvd/windows10/store.png" alt="Store">
                    </div>
                    <div class="taskbar-item10" title="Google">
                        <img src="media/images/jvd/windows10/google.png" alt="Google">
                    </div>
                    <div class="taskbar-item-wrapper10" id="notepad-group10" style="display:none;">
                        <div class="taskbar-item10 active">
                            <img src="media/images/jvd/windows10/notepad.png" alt="Notepad">
                        </div>
                        <div class="taskbar-peek10" id="notepad-peek10"></div>
                    </div>
                </div>
                <div class="system-tray">
                    <img src="media/images/jvd/windows10/dropdown.png" class="sys-icon dropdown-w10" alt="More">
                    <img src="media/images/jvd/windows7/ethernet.png" class="sys-icon" alt="Network">
                    <img src="media/images/jvd/windows10/sound.png" class="sys-icon" alt="Sound">
                    <div class="clock">
                        <span id="sys-time10">16:20</span>
                        <span id="sys-date10">29/07/2015</span>
                    </div>
                </div>
            </div>

            <!-- Windows 10 Action Center notification (Win11 upgrade) -->
            <div id="w10-win11-notification" style="display:none;">
                <div class="w10-notif-card">
                    <div class="w10-notif-header">
                        <div class="w10-notif-win-logo"><div></div><div></div><div></div><div></div></div>
                        <span class="w10-notif-app-name">Windows Update</span>
                        <span class="w10-notif-time">now</span>
                        <button class="w10-notif-x" onclick="closeW11Notification()">✕</button>
                    </div>
                    <div class="w10-notif-body">
                        <div class="w10-notif-win11-badge">11</div>
                        <div class="w10-notif-text">
                            <div class="w10-notif-title">Windows 11 is ready for your PC</div>
                            <div class="w10-notif-sub">This PC meets the minimum system requirements. The upgrade is free and recommended.</div>
                        </div>
                    </div>
                    <div class="w10-notif-actions">
                        <button class="w10-notif-btn w10-notif-primary" onclick="commitUpgrade10()">Download and install</button>
                        <button class="w10-notif-btn" onclick="closeW11Notification()">Dismiss</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- BSOD Overlay -->
        <div id="w10-bsod">
            <div class="bsod-face">:(</div>
            <div class="bsod-main-text">Your PC ran into a problem and needs to restart. We're<br>just collecting some error info, and then we'll restart for you.</div>
            <div class="bsod-progress"><span id="bsod-percent">0</span>% complete</div>
            <div class="bsod-footer">
                <p>For more information about this issue and possible fixes, visit</p>
                <a class="bsod-url" id="bsod-forum-url" href="pages/forum/forum_homepage.php">#forum</a>
                <p class="bsod-stop-code">Stop code: &nbsp;<strong>CRITICAL_PROCESS_DIED</strong></p>
            </div>
        </div>

        <!-- Forum popup (after BSOD) -->
        <div id="bsod-forum-popup">
            <div class="forum-popup-card">
                <div class="forum-popup-titlebar">
                    <span style="font-size:16px; margin-right:8px;">⚠</span>
                    Windows Recovery Environment
                </div>
                <div class="forum-popup-body-wrap">
                    <div class="forum-popup-icon-img">💻</div>
                    <div>
                        <div class="forum-popup-title-text">System upgrade failed</div>
                        <div class="forum-popup-text">Your PC encountered a critical error during the Windows 11 upgrade and could not recover automatically.<br><br>Visit our support forum to find a solution and get help from the community.</div>
                    </div>
                </div>
                <div class="forum-popup-actions">
                    <button class="forum-btn forum-btn-primary" onclick="goToForum()">Visit Forum</button>
                    <button class="forum-btn" onclick="closeBsodForum()">Close</button>
                </div>
            </div>
        </div>

    </section>

    <!--    einde jessley section-->



    <!-- Custom Notifications (Moved outside so it is not hidden with the tristan section) -->
    <div id="notification-container"></div>

    <script src="pages/javascript/BootMenu.js" defer></script>
    <script src="pages/javascript/UnixMenu.js" defer></script>
    <script src="pages/javascript/Ms-DosMenu.js" defer></script>
    <script src="pages/javascript/macOS_V1.js" defer></script>

    <script src="pages/javascript/tristan.js" defer></script>
    <script src="pages/javascript/mint.js" defer></script>
    <script src="pages/javascript/debian.js" defer></script>
    <script src="pages/javascript/legacy.js" defer></script>
    <script src="pages/javascript/windows95.js" defer></script>
    <script src="pages/javascript/windowsxp.js" defer></script>
    <script src="pages/javascript/archlinux.js" defer></script>
    <script src="pages/javascript/ubuntu.js" defer></script>

    <script src="pages/javascript/jessley-cache-state.js" defer></script>
    <script src="pages/javascript/jessley-windows7.js" defer></script>
    <script src="pages/javascript/jessley-macos.js" defer></script>
    <script src="pages/javascript/jessley-windows10.js" defer></script></body>

</html>
