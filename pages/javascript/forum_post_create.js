document.addEventListener('DOMContentLoaded', () => {
    const editor = document.getElementById('editorSurface');
    const bodyInput = document.getElementById('bodyHtml');
    const form = document.getElementById('createPostForm');
    const toolbarButtons = Array.from(document.querySelectorAll('[data-command]'));

    if (!editor || !bodyInput || !form) {
        return;
    }

    const syncEditor = () => {
        bodyInput.value = editor.innerHTML.trim();
    };

    const getSelectionContainer = () => {
        const selection = window.getSelection();
        if (!selection || selection.rangeCount === 0) {
            return null;
        }

        const node = selection.anchorNode;
        if (!node) {
            return null;
        }

        return node.nodeType === Node.ELEMENT_NODE ? node : node.parentElement;
    };

    const selectionIsInsideCodeBlock = () => {
        let node = getSelectionContainer();
        while (node && node !== editor) {
            if (node.tagName === 'PRE' || node.tagName === 'CODE') {
                return true;
            }
            node = node.parentElement;
        }

        return false;
    };

    const placeCaretAtEnd = () => {
        editor.focus();

        const range = document.createRange();
        range.selectNodeContents(editor);
        range.collapse(false);

        const selection = window.getSelection();
        selection.removeAllRanges();
        selection.addRange(range);
    };

    const updateToolbarState = () => {
        const states = {
            bold: false,
            italic: false,
            underline: false,
            insertUnorderedList: false,
            insertOrderedList: false,
            codeBlock: selectionIsInsideCodeBlock(),
        };

        try {
            states.bold = document.queryCommandState('bold');
            states.italic = document.queryCommandState('italic');
            states.underline = document.queryCommandState('underline');
            states.insertUnorderedList = document.queryCommandState('insertUnorderedList');
            states.insertOrderedList = document.queryCommandState('insertOrderedList');
        } catch (error) {
            // Ignore browsers that restrict command state checks.
        }

        toolbarButtons.forEach((button) => {
            const command = button.getAttribute('data-command');
            button.classList.toggle('active', Boolean(command && states[command]));
        });
    };

    const escapeHtml = (value) =>
        value
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');

    const insertHtml = (html) => {
        editor.focus();
        const selection = window.getSelection();
        if (!selection || selection.rangeCount === 0 || !editor.contains(getSelectionContainer())) {
            editor.insertAdjacentHTML('beforeend', html);
            placeCaretAtEnd();
            syncEditor();
            return;
        }

        const range = selection.getRangeAt(0);
        range.deleteContents();
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html;
        const fragment = document.createDocumentFragment();
        let node;
        while ((node = wrapper.firstChild)) {
            fragment.appendChild(node);
        }
        range.insertNode(fragment);
        range.collapse(false);
        selection.removeAllRanges();
        selection.addRange(range);
        syncEditor();
    };

    const insertCodeBlock = () => {
        const selectedText = window.getSelection().toString();
        const html = selectedText
            ? `<pre><code>${escapeHtml(selectedText)}</code></pre><p><br></p>`
            : '<pre><code>// code here</code></pre><p><br></p>';
        insertHtml(html);
        updateToolbarState();
    };

    const insertImageFromFile = async (file) => {
        const formData = new FormData();
        formData.append('image', file);

        // Forward the CSRF token from the rendered form so the upload endpoint
        // can validate this isn't a cross-site request.
        const csrfInput = document.querySelector('input[name="csrf_token"]');
        const csrfToken = csrfInput ? csrfInput.value : '';
        if (csrfToken) {
            formData.append('csrf_token', csrfToken);
        }

        try {
            const response = await fetch('./forum_image_upload.php', {
                method: 'POST',
                body: formData,
                headers: csrfToken ? { 'X-CSRF-Token': csrfToken } : {},
            });

            const data = await response.json().catch(() => ({ error: 'Invalid upload response.' }));

            if (!response.ok) {
                alert(`Upload failed: ${data.error || 'Unknown error'}`);
                return;
            }

            if (data.success) {
                insertHtml(`<img src="${data.path}" alt="uploaded image">`);
            } else {
                alert(`Upload failed: ${data.error}`);
            }
        } catch (error) {
            alert(`Upload error: ${error.message}`);
        }
    };

    document.querySelectorAll('[data-command]').forEach((button) => {
        button.addEventListener('click', () => {
            const command = button.getAttribute('data-command');
            editor.focus();

            if (command === 'codeBlock') {
                insertCodeBlock();
            } else if (command === 'createLink') {
                const url = window.prompt('Enter a URL:');
                if (url) {
                    document.execCommand('createLink', false, url);
                    syncEditor();
                }
            } else if (command) {
                document.execCommand(command, false, null);
                syncEditor();
            }

            updateToolbarState();
        });
    });

    editor.addEventListener('input', () => {
        syncEditor();
        updateToolbarState();
    });

    editor.addEventListener('keyup', updateToolbarState);
    editor.addEventListener('mouseup', updateToolbarState);
    editor.addEventListener('focus', updateToolbarState);
    editor.addEventListener('blur', updateToolbarState);

    document.addEventListener('selectionchange', () => {
        if (document.activeElement === editor) {
            updateToolbarState();
        }
    });

    editor.addEventListener('paste', async (event) => {
        const items = Array.from(event.clipboardData?.items || []);
        const imageItem = items.find((item) => item.type.startsWith('image/'));

        if (!imageItem) {
            return;
        }

        event.preventDefault();
        const file = imageItem.getAsFile();
        if (file) {
            await insertImageFromFile(file);
        }
    });

    editor.addEventListener('dragenter', (event) => {
        event.preventDefault();
        event.stopPropagation();
        editor.classList.add('drag-over');
    });

    editor.addEventListener('dragover', (event) => {
        event.preventDefault();
        event.stopPropagation();
        editor.classList.add('drag-over');
    });

    editor.addEventListener('dragleave', (event) => {
        event.preventDefault();
        event.stopPropagation();

        if (event.target === editor) {
            editor.classList.remove('drag-over');
        }
    });

    editor.addEventListener('drop', async (event) => {
        event.preventDefault();
        event.stopPropagation();
        editor.classList.remove('drag-over');

        const files = Array.from(event.dataTransfer?.files || []);
        const imageFiles = files.filter((file) => file.type.startsWith('image/'));

        if (!imageFiles.length) {
            return;
        }

        placeCaretAtEnd();

        for (const file of imageFiles) {
            await insertImageFromFile(file);
        }
    });

    form.addEventListener('submit', () => {
        syncEditor();
    });

    if (bodyInput.value.trim()) {
        editor.innerHTML = bodyInput.value;
    }

    syncEditor();
    updateToolbarState();
});

