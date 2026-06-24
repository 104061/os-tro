(() => {
    const form = document.getElementById('profileImageUploadForm');
    const fileInput = document.getElementById('profileImageInput');
    const targetInput = document.getElementById('profileUploadTargetInput');
    const editor = document.getElementById('profileImageEditor');
    const editorImage = document.getElementById('profileImageEditorImage');
    const editorStage = document.getElementById('profileImageEditorStage');
    const editorHint = document.getElementById('profileImageEditorHint');
    const editorZoom = document.getElementById('profileImageEditorZoom');
    const editorClose = document.getElementById('profileImageEditorClose');
    const editorCancel = document.getElementById('profileImageEditorCancel');
    const editorSave = document.getElementById('profileImageEditorSave');

    if (!form || !fileInput || !targetInput || !editor || !editorImage || !editorStage || !editorZoom) {
        return;
    }

    const targetConfig = {
        avatar: {
            aspect: 1,
            label: 'avatar',
            hint: 'Drag to choose the visible part of your avatar. Use zoom if needed.',
            outputWidth: 1024,
            outputHeight: 1024,
        },
        banner: {
            aspect: 16 / 5,
            label: 'banner',
            hint: 'Drag to choose the visible part of your banner. Use zoom if needed.',
            outputWidth: 1600,
            outputHeight: 500,
        },
    };

    const state = {
        file: null,
        target: 'avatar',
        url: '',
        imageLoaded: false,
        scale: 1,
        minScale: 1,
        maxScale: 3,
        offsetX: 0,
        offsetY: 0,
        dragging: false,
        dragStartX: 0,
        dragStartY: 0,
        dragOriginX: 0,
        dragOriginY: 0,
    };

    let hasOpened = false;

    function getConfig() {
        return targetConfig[state.target] || targetConfig.avatar;
    }

    function stageRect() {
        return editorStage.getBoundingClientRect();
    }

    function clampOffsets() {
        const rect = stageRect();
        const imageWidth = editorImage.naturalWidth * state.scale;
        const imageHeight = editorImage.naturalHeight * state.scale;

        const minX = rect.width - imageWidth;
        const minY = rect.height - imageHeight;

        state.offsetX = Math.min(0, Math.max(minX, state.offsetX));
        state.offsetY = Math.min(0, Math.max(minY, state.offsetY));
    }

    function renderImage() {
        editorImage.style.width = `${editorImage.naturalWidth}px`;
        editorImage.style.height = `${editorImage.naturalHeight}px`;
        editorImage.style.transform = `translate(${state.offsetX}px, ${state.offsetY}px) scale(${state.scale})`;
    }

    function centerImage() {
        const rect = stageRect();
        const displayWidth = editorImage.naturalWidth * state.scale;
        const displayHeight = editorImage.naturalHeight * state.scale;

        state.offsetX = Math.round((rect.width - displayWidth) / 2);
        state.offsetY = Math.round((rect.height - displayHeight) / 2);
        clampOffsets();
        renderImage();
    }

    function syncZoomBounds() {
        const config = getConfig();
        state.minScale = Math.max(
            stageRect().width / editorImage.naturalWidth,
            stageRect().height / editorImage.naturalHeight
        );
        state.maxScale = state.minScale * 4;
        state.scale = state.minScale;

        editorZoom.min = String(state.minScale);
        editorZoom.max = String(state.maxScale);
        editorZoom.step = '0.01';
        editorZoom.value = String(state.scale);
        editorStage.style.setProperty('--editor-aspect', String(config.aspect));
    }

    function openEditor(file) {
        state.file = file;
        state.target = (targetInput.value === 'banner' ? 'banner' : 'avatar');

        // For the banner, measure the live display element so the editor stage matches
        // the exact aspect ratio that will be shown on-screen. This prevents
        // object-fit: cover from re-cropping the saved image differently on wider screens.
        if (state.target === 'banner') {
            const bannerEl = document.querySelector('.profile-banner-area');
            if (bannerEl) {
                const br = bannerEl.getBoundingClientRect();
                if (br.width > 0 && br.height > 0) {
                    const liveAspect = br.width / br.height;
                    targetConfig.banner.aspect = liveAspect;
                    // Keep output height fixed; derive width from the live ratio so the
                    // canvas pixel dimensions match the stage's displayed proportions.
                    const outH = 500;
                    targetConfig.banner.outputWidth  = Math.round(outH * liveAspect);
                    targetConfig.banner.outputHeight = outH;
                }
            }
        }

        const config = getConfig();
        editorHint.textContent = config.hint;
        editorImage.alt = config.label;
        editorStage.style.setProperty('--editor-aspect', String(config.aspect));

        if (state.url) {
            URL.revokeObjectURL(state.url);
        }

        state.url = URL.createObjectURL(file);
        editorImage.onload = () => {
            state.imageLoaded = true;
            syncZoomBounds();
            centerImage();
        };
        editorImage.src = state.url;

        editor.classList.add('open');
        editor.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        hasOpened = true;
    }

    document.querySelectorAll('[data-profile-upload-target]').forEach((element) => {
        element.addEventListener('click', () => {
            const target = element.getAttribute('data-profile-upload-target');
            if (target === 'avatar' || target === 'banner') {
                targetInput.value = target;
                fileInput.click();
            }
        });
    });

    function closeEditor(clearInput = true) {
        editor.classList.remove('open');
        editor.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';

        state.dragging = false;
        state.imageLoaded = false;

        if (state.url) {
            URL.revokeObjectURL(state.url);
            state.url = '';
        }

        if (clearInput) {
            fileInput.value = '';
        }
    }

    function buildCroppedFile() {
        const config = getConfig();
        const canvas = document.createElement('canvas');
        canvas.width = config.outputWidth;
        canvas.height = config.outputHeight;

        // Use live bounding rects so the crop matches exactly what is visible on screen,
        // regardless of any layout shift between image-load and save time.
        const stageR = editorStage.getBoundingClientRect();
        const imgR   = editorImage.getBoundingClientRect();

        // Scale factor: how many natural image pixels per CSS pixel
        const scaleX = editorImage.naturalWidth  / imgR.width;
        const scaleY = editorImage.naturalHeight / imgR.height;

        // Stage origin in image-pixel space
        const sourceX = Math.max(0, (stageR.left - imgR.left) * scaleX);
        const sourceY = Math.max(0, (stageR.top  - imgR.top)  * scaleY);

        // How many image pixels fit in the stage (clamped to natural image bounds)
        const sourceWidth  = Math.min(stageR.width  * scaleX, editorImage.naturalWidth  - sourceX);
        const sourceHeight = Math.min(stageR.height * scaleY, editorImage.naturalHeight - sourceY);

        const context = canvas.getContext('2d');
        if (!context) {
            throw new Error('Canvas context unavailable.');
        }

        context.drawImage(
            editorImage,
            sourceX,
            sourceY,
            sourceWidth,
            sourceHeight,
            0,
            0,
            canvas.width,
            canvas.height
        );

        return new Promise((resolve, reject) => {
            canvas.toBlob((blob) => {
                if (!blob) {
                    reject(new Error('Failed to create cropped image.'));
                    return;
                }

                const ext = blob.type === 'image/jpeg' ? 'jpg' : 'png';
                resolve(new File([blob], `${config.label}.${ext}`, { type: blob.type || 'image/png' }));
            }, 'image/png');
        });
    }

    function submitCroppedImage(file) {
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        fileInput.files = dataTransfer.files;
        form.submit();
    }

    fileInput.addEventListener('change', () => {
        const selected = fileInput.files && fileInput.files[0] ? fileInput.files[0] : null;
        if (!selected) {
            return;
        }

        openEditor(selected);
    });

    editorClose.addEventListener('click', () => closeEditor());
    editorCancel.addEventListener('click', () => closeEditor());

    editor.addEventListener('click', (event) => {
        if (event.target === editor) {
            closeEditor();
        }
    });

    editorZoom.addEventListener('input', () => {
        if (!state.imageLoaded) {
            return;
        }

        const rect = stageRect();
        const previousScale = state.scale;
        const nextScale = Math.max(state.minScale, Math.min(state.maxScale, parseFloat(editorZoom.value)));
        const centerX = (rect.width / 2 - state.offsetX) / previousScale;
        const centerY = (rect.height / 2 - state.offsetY) / previousScale;

        state.scale = nextScale;
        state.offsetX = rect.width / 2 - centerX * nextScale;
        state.offsetY = rect.height / 2 - centerY * nextScale;
        clampOffsets();
        renderImage();
    });

    editorStage.addEventListener('pointerdown', (event) => {
        if (!state.imageLoaded) {
            return;
        }

        state.dragging = true;
        state.dragStartX = event.clientX;
        state.dragStartY = event.clientY;
        state.dragOriginX = state.offsetX;
        state.dragOriginY = state.offsetY;
        editorStage.setPointerCapture(event.pointerId);
        event.preventDefault();
    });

    editorStage.addEventListener('pointermove', (event) => {
        if (!state.dragging) {
            return;
        }

        state.offsetX = state.dragOriginX + (event.clientX - state.dragStartX);
        state.offsetY = state.dragOriginY + (event.clientY - state.dragStartY);
        clampOffsets();
        renderImage();
    });

    editorStage.addEventListener('pointerup', (event) => {
        state.dragging = false;
        if (editorStage.hasPointerCapture(event.pointerId)) {
            editorStage.releasePointerCapture(event.pointerId);
        }
    });

    editorStage.addEventListener('pointercancel', () => {
        state.dragging = false;
    });

    editorSave.addEventListener('click', async () => {
        if (!state.file || !state.imageLoaded) {
            return;
        }

        try {
            const croppedFile = await buildCroppedFile();
            closeEditor(false);
            submitCroppedImage(croppedFile);
        } catch (error) {
            editorHint.textContent = 'Could not prepare the cropped image. Please try again.';
        }
    });

    window.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && editor.classList.contains('open')) {
            closeEditor();
        }
    });

    // If the page opened with the hidden input already populated, keep the editor clean.
    if (hasOpened) {
        closeEditor();
    }
})();

/* ── Edit / View mode toggle ─────────────────────────────── */
(() => {
    const STORAGE_KEY = 'ostro_profile_edit_mode';
    const toggleBtn   = document.getElementById('profileModeToggle');
    const shell       = document.querySelector('.profile-shell');

    if (!toggleBtn || !shell) return;

    function applyMode(editMode) {
        shell.classList.toggle('is-edit-mode', editMode);
        toggleBtn.setAttribute('aria-pressed', String(editMode));
        const icon  = toggleBtn.querySelector('.profile-mode-toggle-icon');
        const label = toggleBtn.querySelector('.profile-mode-toggle-label');
        if (editMode) {
            if (icon)  icon.textContent  = '👁';
            if (label) label.textContent = 'View Mode';
        } else {
            if (icon)  icon.textContent  = '✏️';
            if (label) label.textContent = 'Edit Profile';
        }
    }

    /* Restore persisted state */
    const saved = localStorage.getItem(STORAGE_KEY) === 'true';
    applyMode(saved);

    toggleBtn.addEventListener('click', () => {
        const next = !shell.classList.contains('is-edit-mode');
        applyMode(next);
        localStorage.setItem(STORAGE_KEY, String(next));
    });
})();
