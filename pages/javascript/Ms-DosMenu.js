(function () {
    "use strict";

    const dosInput   = document.getElementById("dosInput");
    const dosOutput  = document.getElementById("dosOutput");
    const dosCaret   = document.getElementById("dosCaret");
    const dosScreen  = document.getElementById("dosScreen");

    if (!dosInput || !dosOutput) return;

    // ---- Virtual file system (for DIR / TREE flavor) ----
    const FS = {
        "C:\\": ["DOS", "GAMES", "DOCS", "AUTOEXEC.BAT", "CONFIG.SYS", "COMMAND.COM"],
        "C:\\DOS": ["HIMEM.SYS", "EMM386.EXE", "EDIT.COM", "FORMAT.COM"],
        "C:\\GAMES": ["DOOM.EXE", "PRINCE.EXE", "KEEN.EXE"],
        "C:\\DOCS": ["README.TXT", "NOTES.TXT"]
    };

    let cwd = "C:\\";

    // ---- Output helpers ----
    function print(text, cls) {
        const p = document.createElement("p");
        if (cls) p.className = cls;
        // preserve spacing, allow empty lines
        p.innerHTML = text === "" ? "&nbsp;" : escapeHtml(text);
        dosOutput.appendChild(p);
        scrollBottom();
    }

    function printRaw(html) {
        const div = document.createElement("div");
        div.innerHTML = html;
        while (div.firstChild) dosOutput.appendChild(div.firstChild);
        scrollBottom();
    }

    function escapeHtml(s) {
        return String(s)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");
    }

    function scrollBottom() {
        dosOutput.scrollTop = dosOutput.scrollHeight;
    }

    function echoCommand(raw) {
        print(promptLabel() + " " + raw);
    }

    function promptLabel() {
        return cwd + ">";
    }

    // ---- Caret position follows typed text ----
    const measure = document.createElement("span");
    measure.style.cssText =
        "position:absolute;visibility:hidden;white-space:pre;font:inherit;letter-spacing:inherit;";
    dosScreen.appendChild(measure);

    function updateCaret() {
        measure.style.font = getComputedStyle(dosInput).font;
        measure.style.letterSpacing = getComputedStyle(dosInput).letterSpacing;
        measure.textContent = dosInput.value || "";
        const w = measure.getBoundingClientRect().width;
        dosCaret.style.left = w + "px";
    }

    dosInput.addEventListener("input", updateCaret);
    dosInput.addEventListener("focus", updateCaret);
    window.addEventListener("resize", updateCaret);

    // keep focus on the input when clicking the screen
    dosScreen.addEventListener("click", function () {
        dosInput.focus();
    });

    // ---- Command history ----
    const history = [];
    let histIndex = -1;

    // ---- Commands ----
    function runCommand(raw) {
        const trimmed = raw.trim();
        echoCommand(raw);

        if (trimmed === "") return;

        history.push(raw);
        histIndex = history.length;

        const parts = trimmed.split(/\s+/);
        const cmd = parts[0].toUpperCase();
        const arg = parts.slice(1).join(" ");

        switch (cmd) {
            case "HELP":
                cmdHelp(arg);
                break;

            case "DIR":
                cmdDir();
                break;

            case "CD":
            case "CHDIR":
                cmdCd(arg);
                break;

            case "CLS":
                dosOutput.innerHTML = "";
                break;

            case "VER":
                print("MS-DOS Version 6.22");
                break;

            case "DATE":
                print("Current date is " + new Date().toLocaleDateString());
                break;

            case "TIME":
                print("Current time is " + new Date().toLocaleTimeString());
                break;

            case "ECHO":
                print(arg.length ? arg : "ECHO is on.");
                break;

            case "TYPE":
                cmdType(arg);
                break;

            case "TREE":
                cmdTree();
                break;

            case "EXIT":
                print("Cannot exit COMMAND.COM — this is the primary shell.", "dos-err");
                break;

            case "UPGRADE":
                cmdUpgrade();
                break;

            case "INFO":
                cmdInfo();
                break;

            default:
                print("Bad command or file name", "dos-err");
        }

        print("");
    }
    function cmdInfo() {
        print("MS-DOS Operating System Information");
        print("===================================");
        print("");
        print("Full Name: Microsoft Disk Operating System");
        print("Released: 1981");
        print("Developer: Microsoft Corporation");
        print("");
        print("MS-DOS was one of the most widely used");
        print("operating systems for IBM-compatible PCs");
        print("during the 1980s and early 1990s.");
        print("");
        print("Key Features:");
        print(" - Command-line interface");
        print(" - Single-user operation");
        print(" - Single-tasking environment");
        print(" - FAT file system support");
        print("");
        print("Notable Versions:");
        print(" - MS-DOS 3.3 (1987)");
        print(" - MS-DOS 5.0 (1991)");
        print(" - MS-DOS 6.22 (1994)");
        print("");
        print("This system is currently emulating");
        print("MS-DOS Version 6.22.");
    }
    function cmdHelp(topic) {
        const t = (topic || "").toUpperCase();
        if (!t) {
            print("Available commands:");
            print("  HELP    DIR     CD      CLS     VER");
            print("  DATE    TIME    ECHO    TYPE    TREE");
            print("  UPGRADE");
            print("");
            print("Type HELP <command> for more, or HELP MSDOS.");
            return;
        }
        switch (t) {
            case "MSDOS":
                print("MS-DOS is a command-line operating system created by Microsoft.");
                print("It was widely used on early PCs before Windows became popular.");
                break;
            case "DIR":     print("DIR    - Lists files and folders in the current directory."); break;
            case "CD":      print("CD     - Changes the current directory. Usage: CD <folder> or CD .."); break;
            case "CLS":     print("CLS    - Clears the screen."); break;
            case "TYPE":    print("TYPE   - Displays the contents of a text file."); break;
            case "UPGRADE": print("UPGRADE - Installs and boots the Macintosh System."); break;
            default:        print('No help available for "' + topic + '".', "dos-err");
        }
    }

    function cmdDir() {
        const entries = FS[cwd] || [];
        print(" Volume in drive C is MS-DOS_622");
        print(" Directory of " + cwd);
        print("");
        let fileCount = 0, dirCount = 0;
        entries.forEach(function (name) {
            const isDir = !name.includes(".");
            if (isDir) {
                dirCount++;
                print(pad(name, 14) + "<DIR>");
            } else {
                fileCount++;
                const size = (name.length * 137) % 65536;
                print(pad(name, 14) + pad(String(size), 10) + " 01-01-94");
            }
        });
        print("");
        print("   " + fileCount + " file(s)");
        print("   " + dirCount + " dir(s)   536,346,624 bytes free");
    }

    function pad(s, n) {
        s = String(s);
        return s.length >= n ? s + " " : s + " ".repeat(n - s.length);
    }

    function cmdCd(arg) {
        if (!arg) { print(cwd); return; }
        const target = arg.toUpperCase();

        if (target === "\\" || target === "C:\\") { cwd = "C:\\"; updatePrompt(); return; }
        if (target === "..") {
            if (cwd !== "C:\\") cwd = "C:\\";
            updatePrompt();
            return;
        }

        const candidate = cwd === "C:\\" ? "C:\\" + target : cwd + "\\" + target;
        if (FS[candidate]) { cwd = candidate; updatePrompt(); }
        else print("Invalid directory", "dos-err");
    }

    function cmdType(arg) {
        if (!arg) { print("Required parameter missing", "dos-err"); return; }
        const name = arg.toUpperCase();
        const entries = FS[cwd] || [];
        if (!entries.includes(name)) { print("File not found - " + arg, "dos-err"); return; }
        if (name === "README.TXT") {
            print("MS-DOS 6.22 README");
            print("Type UPGRADE to move on to the next operating system.");
        } else if (name === "NOTES.TXT") {
            print("Remember: DIR lists files, CD changes folders.");
        } else {
            print("(binary file - cannot display)", "dos-err");
        }
    }

    function cmdTree() {
        print("C:.");
        print("├───DOS");
        print("├───GAMES");
        print("└───DOCS");
    }

    function updatePrompt() {
        const label = document.getElementById("dosPromptLabel");
        if (label) label.textContent = promptLabel();
    }

    // ---- UPGRADE -> Macintosh ----
    function cmdUpgrade() {
        print("Launching Macintosh...");
        dosInput.disabled = true;
        dosCaret.style.display = "none";

        setTimeout(function () {
            const dosEl = document.querySelector("[ms-dosMenu]");
            const macEl = document.querySelector("[macOS_V1]");

            if (dosEl) dosEl.style.display = "none";
            if (macEl) macEl.style.display = "block";

            // Auto-show the upgrade dialog after 5 seconds (preserved behavior)
            setTimeout(function () {
                if (typeof window.showMacV1UpgradeDialog === "function") {
                    window.showMacV1UpgradeDialog();
                }
            }, 5000);
        }, 2000);
    }

    // ---- Key handling ----
    dosInput.addEventListener("keydown", function (event) {
        if (event.key === "Enter") {
            const raw = dosInput.value;
            dosInput.value = "";
            updateCaret();
            runCommand(raw);
            return;
        }

        if (event.key === "ArrowUp") {
            event.preventDefault();
            if (history.length && histIndex > 0) {
                histIndex--;
                dosInput.value = history[histIndex];
                updateCaret();
            }
        }

        if (event.key === "ArrowDown") {
            event.preventDefault();
            if (histIndex < history.length - 1) {
                histIndex++;
                dosInput.value = history[histIndex];
            } else {
                histIndex = history.length;
                dosInput.value = "";
            }
            updateCaret();
        }
    });

    // initial focus + caret
    updatePrompt();
    updateCaret();
    dosInput.focus();
})();

