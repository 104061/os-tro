<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" name="viewport"/>
  <meta content="ie=edge" http-equiv="X-UA-Compatible"/>
  <title>
   Os-Tro Archive – Post Detail
  </title>
  <link href="css/forumn_homepage.css" rel="stylesheet"/>
  <link href="css/forum_detail_view.css" rel="stylesheet"/>
 </head>
 <body data-theme="aero">
  <div class="window">
   <!-- ════════════ HEADER ════════════ -->
   <div class="window-header">
    <div class="globe-wrap">
     <svg class="globe-svg" viewbox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
      <defs>
       <radialgradient cx="38%" cy="32%" id="gBg" r="65%">
        <stop offset="0%" stop-color="#70d2f8">
        </stop>
        <stop offset="100%" stop-color="#1260c4">
        </stop>
       </radialgradient>
      </defs>
      <circle cx="32" cy="32" fill="url(#gBg)" r="30" stroke="rgba(255,255,255,0.55)" stroke-width="1.5">
      </circle>
      <ellipse cx="32" cy="32" fill="none" rx="30" ry="10" stroke="rgba(255,255,255,0.28)" stroke-width="1">
      </ellipse>
      <ellipse cx="32" cy="32" fill="none" rx="30" ry="20" stroke="rgba(255,255,255,0.2)" stroke-width="1">
      </ellipse>
      <ellipse cx="32" cy="32" fill="none" rx="13" ry="30" stroke="rgba(255,255,255,0.25)" stroke-width="1">
      </ellipse>
      <line stroke="rgba(255,255,255,0.25)" stroke-width="1" x1="32" x2="32" y1="2" y2="62">
      </line>
      <path d="M18 19 Q24 13 33 17 L35 26 Q27 30 18 25 Z" fill="#3dbe52" opacity="0.9">
      </path>
      <path d="M30 28 Q38 22 47 27 L48 37 Q39 42 30 36 Z" fill="#3dbe52" opacity="0.9">
      </path>
      <path d="M12 31 Q17 27 22 31 L22 39 Q16 41 12 37 Z" fill="#3dbe52" opacity="0.9">
      </path>
      <path d="M35 41 Q39 39 43 41 L42 46 Q38 47 35 44 Z" fill="#3dbe52" opacity="0.9">
      </path>
      <ellipse cx="22" cy="20" fill="rgba(255,255,255,0.2)" rx="7" ry="5" transform="rotate(-20 22 20)">
      </ellipse>
     </svg>
    </div>
    <div class="header-text">
     <h1>
      Os-Tro Archive
     </h1>
     <p>
      the one stop shop for all your os needs
     </p>
    </div>
    <div class="header-right">
     <div class="theme-dropdown">
      <button class="theme-btn" id="themeBtn" onclick="toggleThemeMenu(event)">
       🎨 Theme ▾
      </button>
      <div class="theme-menu" id="themeMenu">
       <button class="theme-option" onclick="setTheme('aero')">
        🌿 Frutiger Aero
       </button>
       <button class="theme-option" onclick="setTheme('eco')">
        🌳 Frutiger Eco
       </button>
       <button class="theme-option" onclick="setTheme('aqua')">
        🌊 Frutiger Aqua
       </button>
       <button class="theme-option" onclick="setTheme('miku')">
        🎶 Hatsune Miku
       </button>
       <button class="theme-option" onclick="setTheme('teto')">
        🥖 Kasane Teto
       </button>
       <button class="theme-option" onclick="setTheme('neru')">
        🤳 Akita Neru
       </button>
       <button class="theme-option" onclick="setTheme('ussr')">
        ☭ Communism
       </button>
      </div>
     </div>
     <div class="profile-pic" title="Profile Picture">
     </div>
    </div>
   </div>
   <!-- /.window-header -->
   <!-- ════════════ BODY ════════════ -->
   <div class="window-body">
    <nav class="sidebar-nav">
     <button class="nav-btn">
      🏠 Home
     </button>
     <button class="nav-btn active">
      📋 Posts
     </button>
     <button class="nav-btn">
      🔍 Browse
     </button>
     <button class="nav-btn">
      👥 Members
     </button>
     <button class="nav-btn">
      📢 News
     </button>
     <button class="nav-btn">
      ⚙️ Settings
     </button>
    </nav>
    <div class="posts-panel">
     <div class="posts-banner">
      POST DETAIL
     </div>
     <!-- posts-grid-container is the scroll viewport -->
     <div class="posts-grid-container">
      <div class="dv-layout">
       <!-- ════ LEFT: sticky user card ════ -->
       <aside class="dv-user-card">
        <div class="dv-avatar">
         <div class="dv-avatar-head">
         </div>
         <div class="dv-avatar-shoulders">
         </div>
        </div>
        <div class="dv-username-bar">
         xXSysAdminXx
        </div>
        <div class="dv-user-meta">
         <div class="dv-meta-line">
          Senior Member
         </div>
         <div class="dv-meta-line">
          Posts: 1,204
         </div>
         <div class="dv-meta-line">
          Joined: 2018
         </div>
        </div>
       </aside>
       <!-- /.dv-user-card -->
       <!-- ════ RIGHT: stacked content column ════ -->
       <div class="dv-content-column">
        <!-- 1. Post canvas -->
        <div class="dv-content-canvas">
         <div class="dv-title-row">
          <span class="dv-post-title">
           Guide: Setting Up a Minimal Arch Linux Install in 2024
          </span>
          <span class="dv-post-meta">
           14 March 2024 · Linux
          </span>
         </div>
         <div class="dv-scroll-area">
          <div class="dv-content-block">
           <h3>
            Introduction
           </h3>
           <p>
            Arch Linux is a lightweight, rolling-release distro that gives you full control over what goes on your system. This guide walks through a minimal install — no bloat, no display manager, just a clean base you can build on.
           </p>
           <h3>
            1. Boot the ISO
           </h3>
           <p>
            Download the latest ISO from
            <code>
             archlinux.org
            </code>
            , flash it to a USB with
            <code>
             dd
            </code>
            or Rufus, and boot into the live environment. Once you land at the shell, verify your internet:
           </p>
           <pre>ping -c 3 archlinux.org</pre>
           <h3>
            2. Partition the disk
           </h3>
           <p>
            Use
            <code>
             fdisk
            </code>
            or
            <code>
             cfdisk
            </code>
            for a simple layout. For a UEFI system you need at minimum a 512 MB EFI partition and a root partition:
           </p>
           <pre>cfdisk /dev/sda</pre>
           <p>
            Format them after:
           </p>
           <pre>mkfs.fat -F32 /dev/sda1
mkfs.ext4 /dev/sda2</pre>
           <h3>
            3. Mount and pacstrap
           </h3>
           <p>
            Mount root, create the EFI mountpoint, then install the base system:
           </p>
           <pre>mount /dev/sda2 /mnt
mkdir -p /mnt/boot/efi
mount /dev/sda1 /mnt/boot/efi
pacstrap /mnt base linux linux-firmware vim networkmanager</pre>
           <h3>
            4. Configure and chroot
           </h3>
           <p>
            Generate fstab, chroot in, set your timezone and locale, then install a bootloader:
           </p>
           <pre>genfstab -U /mnt &gt;&gt; /mnt/etc/fstab
arch-chroot /mnt
ln -sf /usr/share/zoneinfo/Europe/Amsterdam /etc/localtime
hwclock --systohc
bootctl install</pre>
           <h3>
            Tips
           </h3>
           <ul>
            <li>
             Enable
             <code>
              NetworkManager.service
             </code>
             before rebooting or you'll have no network on next boot.
            </li>
            <li>
             Add a non-root user immediately — running everything as root is asking for trouble.
            </li>
            <li>
             Check the ArchWiki for anything not covered here; it's genuinely the best Linux wiki out there.
            </li>
           </ul>
           <p>
            That's the base. From here you can layer on a window manager, AUR helper, whatever you need. Happy hacking.
           </p>
          </div>
         </div>
        </div>
        <!-- /.dv-content-canvas -->
        <!-- 2. Reactions bar — separate block, outside the canvas -->
        <div class="dv-reactions-bar">
         <div class="dv-reactions">
          <button class="dv-react-btn">
           👍 Like
           <span class="dv-react-count">
            47
           </span>
          </button>
          <button class="dv-react-btn">
           👎 Dislike
           <span class="dv-react-count">
            4
           </span>
          </button>
         </div>
         <span class="dv-reply-count">
          💬 38 replies
         </span>
        </div>
        <!-- /.dv-reactions-bar -->
        <!-- 3. Comment section — separate block, below reactions -->
        <div class="dv-comments-section">
         <div class="dv-comments-header">
          💬 Comments
         </div>
         <!-- Comment list — loop your DB rows here -->
         <div class="dv-comments-list">
          <div class="dv-comment">
           <div class="dv-comment-avatar">
           </div>
           <div class="dv-comment-body">
            <div class="dv-comment-meta">
             <span class="dv-comment-author">
              PenguinLord99
             </span>
             <span class="dv-comment-time">
              14 March 2024, 14:32
             </span>
            </div>
            <div class="dv-comment-text">
             Solid guide. One thing worth adding: if you're on a laptop, install
             <code>
              iwd
             </code>
             instead of NetworkManager for wifi — much lighter.
            </div>
           </div>
          </div>
          <div class="dv-comment">
           <div class="dv-comment-avatar">
           </div>
           <div class="dv-comment-body">
            <div class="dv-comment-meta">
             <span class="dv-comment-author">
              GrubMaster
             </span>
             <span class="dv-comment-time">
              15 March 2024, 09:11
             </span>
            </div>
            <div class="dv-comment-text">
             Why
             <code>
              bootctl
             </code>
             and not GRUB? Most tutorials still recommend GRUB for dual-boot setups.
            </div>
           </div>
          </div>
          <div class="dv-comment">
           <div class="dv-comment-avatar">
           </div>
           <div class="dv-comment-body">
            <div class="dv-comment-meta">
             <span class="dv-comment-author">
              xXSysAdminXx
             </span>
             <span class="dv-comment-time">
              15 March 2024, 10:05
             </span>
            </div>
            <div class="dv-comment-text">
             @GrubMaster — systemd-boot is simpler for single-OS installs and ships with systemd so you already have it. For dual-boot yeah, GRUB is the better pick.
            </div>
           </div>
          </div>
          <!-- Add more <div class="dv-comment"> blocks from DB here -->
         </div>
         <!-- /.dv-comments-list -->
         <!-- Compose row -->
         <div class="dv-comment-compose">
          <input class="dv-comment-input" maxlength="2000" placeholder="Write a comment…" type="text"/>
          <button class="dv-comment-post-btn">
           Post
          </button>
         </div>
        </div>
        <!-- /.dv-comments-section -->
       </div>
       <!-- /.dv-content-column -->
      </div>
      <!-- /.dv-layout -->
     </div>
     <!-- /.posts-grid-container -->
    </div>
    <!-- /.posts-panel -->
   </div>
   <!-- /.window-body -->
  </div>
  <!-- /.window -->
  <script>
   function toggleThemeMenu(e) {
        e.stopPropagation();
        document.getElementById('themeMenu').classList.toggle('open');
    }
    function setTheme(t) {
        document.body.setAttribute('data-theme', t);
        document.getElementById('themeMenu').classList.remove('open');
    }
    document.addEventListener('click', function() {
        document.getElementById('themeMenu').classList.remove('open');
    });
  </script>
 </body>
</html>
