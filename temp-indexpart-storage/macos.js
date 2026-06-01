// macOS Functions

function openMacNotes() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        win.classList.add('active');
        const dot = document.getElementById('dock-dot-notes');
        if (dot) dot.classList.add('active');
    }
}

function closeMacNotes() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        win.classList.remove('active');
        const dot = document.getElementById('dock-dot-notes');
        if (dot) dot.classList.remove('active');
    }
}

function minMacNotes() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        win.classList.remove('active');
    }
}

function makeMacDraggable(element, handle) {
    let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
    handle.onmousedown = dragMouseDown;

    function dragMouseDown(e) {
        e = e || window.event;
        if (e.target.classList.contains('mac-dot') || e.target.closest('.mac-traffic-lights')) return;
        e.preventDefault();
        pos3 = e.clientX;
        pos4 = e.clientY;
        document.onmouseup = closeDragElement;
        document.onmousemove = elementDrag;
    }

    function elementDrag(e) {
        e = e || window.event;
        e.preventDefault();
        pos1 = pos3 - e.clientX;
        pos2 = pos4 - e.clientY;
        pos3 = e.clientX;
        pos4 = e.clientY;
        element.style.top = (element.offsetTop - pos2) + "px";
        element.style.left = (element.offsetLeft - pos1) + "px";
    }

    function closeDragElement() {
        document.onmouseup = null;
        document.onmousemove = null;
    }
}

function initMacWindow() {
    const win = document.getElementById('mac-notes-window');
    if (win) {
        const handle = win.querySelector('.mac-titlebar');
        if (handle) makeMacDraggable(win, handle);
    }
}

// macOS Notes Logic for Tabs
const macNotesData = {
    'sequoia': {
        title: 'macOS 15 Sequoia',
        date: 'May 27, 2026 at 10:41 PM',
        content: `<h1>macOS 15 Sequoia</h1>
                  <p>macOS 15 Sequoia brings powerful new features and beautiful designs to the Mac.</p>
                  <p><strong>Key Highlights:</strong></p>
                  <ul>
                      <li><strong>Apple Intelligence:</strong> Deeply integrated AI that helps you write, express yourself, and get things done effortlessly across the system.</li>
                      <li><strong>iPhone Mirroring:</strong> Access and interact with your entire iPhone right from your Mac desktop natively, complete with notifications and audio.</li>
                      <li><strong>Window Tiling:</strong> Drag windows to the edges of the screen to quickly snap them into place, streamlining multitasking and layout.</li>
                      <li><strong>Passwords App:</strong> A new, secure app for managing all your credentials, Wi-Fi networks, and passkeys across all your Apple devices.</li>
                      <li><strong>Safari Updates:</strong> Enhanced browsing with an overhauled Reader view and smart Highlights that pull key information from webpages dynamically.</li>
                  </ul>`
    },
    'intelligence': {
        title: 'Apple Intelligence',
        date: 'Yesterday at 3:15 PM',
        content: `<h1>Apple Intelligence</h1>
                  <p>Deeply integrated into macOS, Apple Intelligence gives you new ways to enhance your writing and express yourself.</p>
                  <ul>
                    <li><strong>Writing Tools:</strong> Proofread, rewrite, and summarize text seamlessly in almost any app.</li>
                    <li><strong>Image Playground:</strong> Create playful images in seconds right inside Messages and Notes.</li>
                    <li><strong>Siri:</strong> A completely overhauled Siri with richer language understanding and contextual awareness.</li>
                  </ul>`
    }
};

function switchMacNote(noteKey, element) {
    // Highlight the active tab
    const listItems = document.querySelectorAll('.mac-list-item');
    listItems.forEach(item => item.classList.remove('active'));
    if (element) {
        element.classList.add('active');
    }

    // Replace actual content in the view
    const note = macNotesData[noteKey];
    const textArea = document.querySelector('.mac-text-area');
    const toolbarDate = document.getElementById('mac-note-date');
    
    if(textArea && note) {
        textArea.innerHTML = note.content;
    }
    if (toolbarDate && note) {
        toolbarDate.innerText = note.date;
    }
}

// Start macOS scripts independently
window.addEventListener('load', function() {
    initMacWindow();
});
