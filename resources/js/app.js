import '../css/template-surat.css';

let templateEditor;
let templateQueriesHidden = false;

function setTemplateQueriesHidden(hidden) {
    const panel = document.querySelector('[data-template-query-panel]');
    const editorColumn = document.querySelector('[data-template-editor-column]');
    const toggle = document.querySelector('[data-toggle-template-queries]');
    if (!panel || !editorColumn || !toggle) {
        return;
    }

    templateQueriesHidden = hidden;
    panel.hidden = hidden;
    editorColumn.classList.toggle('col-lg-8', !hidden);
    editorColumn.classList.toggle('col-lg-12', hidden);
    toggle.setAttribute('aria-expanded', String(!hidden));

    const label = toggle.querySelector('[data-query-toggle-label]');
    const icon = toggle.querySelector('[data-query-toggle-icon]');
    if (label) {
        label.textContent = hidden ? 'Tampilkan Query' : 'Sembunyikan Query';
    }
    if (icon) {
        icon.className = `bi ${hidden ? 'bi-eye' : 'bi-eye-slash'} me-1`;
    }
}

function syncTemplateEditorStatus() {
    const value = templateEditor?.getData() ?? '';
    const text = document.createElement('div');
    text.innerHTML = value;
    const plainText = text.textContent ?? '';
    const wordCount = plainText.trim().match(/\S+/g)?.length ?? 0;
    const wordCountElement = document.querySelector('[data-template-word-count]');
    if (wordCountElement) {
        wordCountElement.textContent = `${wordCount.toLocaleString('id-ID')} kata`;
    }

    document.querySelectorAll('[data-template-query-token]').forEach((queryItem) => {
        const token = queryItem.dataset.templateQueryToken;
        const indicator = queryItem.querySelector('[data-template-query-used]');
        const insertButton = queryItem.querySelector('[data-insert-template-query]');
        const count = token ? plainText.split(token).length - 1 : 0;

        if (indicator) {
            indicator.hidden = count === 0;
            indicator.textContent = count > 1 ? `Dipakai ${count}×` : 'Sudah dipakai';
        }
        if (insertButton) {
            insertButton.textContent = count > 0 ? 'Sisipkan lagi' : 'Sisipkan';
        }
    });
}

window.mountSipanduTemplateEditor = async () => {
    const sourceElement = document.querySelector('[data-template-editor]');
    if (!sourceElement || sourceElement.dataset.editorReady === 'true') {
        return;
    }

    sourceElement.dataset.editorReady = 'true';
    const status = sourceElement.parentElement.querySelector('[data-template-editor-status]');

    try {
        const [ckeditor] = await Promise.all([
            import('ckeditor5'),
            import('ckeditor5/ckeditor5.css'),
            import('ckeditor5/translations/id.js'),
        ]);
        const editor = await ckeditor.ClassicEditor.create(sourceElement, {
            licenseKey: 'GPL',
            plugins: [
                ckeditor.Essentials,
                ckeditor.BlockQuote,
                ckeditor.Paragraph,
                ckeditor.Heading,
                ckeditor.Bold,
                ckeditor.Italic,
                ckeditor.Underline,
                ckeditor.Strikethrough,
                ckeditor.Subscript,
                ckeditor.Superscript,
                ckeditor.FontFamily,
                ckeditor.FontSize,
                ckeditor.FontColor,
                ckeditor.FontBackgroundColor,
                ckeditor.Highlight,
                ckeditor.Alignment,
                ckeditor.List,
                ckeditor.ListProperties,
                ckeditor.Indent,
                ckeditor.IndentBlock,
                ckeditor.Link,
                ckeditor.HorizontalLine,
                ckeditor.FindAndReplace,
                ckeditor.SelectAll,
                ckeditor.SpecialCharacters,
                ckeditor.SpecialCharactersEssentials,
                ckeditor.SpecialCharactersLatin,
                ckeditor.SpecialCharactersCurrency,
                ckeditor.SpecialCharactersMathematical,
                ckeditor.SpecialCharactersArrows,
                ckeditor.Table,
                ckeditor.TableToolbar,
                ckeditor.TableProperties,
                ckeditor.TableCellProperties,
                ckeditor.PasteFromOffice,
                ckeditor.RemoveFormat,
            ],
            toolbar: {
                items: [
                    'undo', 'redo', '|', 'findAndReplace', 'selectAll', '|',
                    'heading', 'fontFamily', 'fontSize', '|',
                    'bold', 'italic', 'underline', 'strikethrough', 'subscript', 'superscript', '|',
                    'fontColor', 'fontBackgroundColor', 'highlight', 'removeFormat', '|',
                    'alignment', 'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                    'link', 'blockQuote', 'horizontalLine', 'specialCharacters', '|',
                    'insertTable',
                ],
                shouldNotGroupWhenFull: false,
            },
            fontFamily: {
                options: ['default', 'Arial', 'Times New Roman', 'Calibri', 'Cambria', 'Georgia'],
                supportAllValues: false,
            },
            fontSize: {
                options: [9, 10, 11, 12, 14, 16, 18, 20, 24, 28, 36, 'default'],
            },
            fontColor: {
                colors: [
                    { color: '#000000', label: 'Hitam' },
                    { color: '#072f1f', label: 'Hijau SIPANDU' },
                    { color: '#1f4e79', label: 'Biru' },
                    { color: '#c00000', label: 'Merah' },
                    { color: '#666666', label: 'Abu-abu' },
                ],
            },
            fontBackgroundColor: {
                colors: [
                    { color: '#fff2cc', label: 'Kuning muda' },
                    { color: '#e2f0d9', label: 'Hijau muda' },
                    { color: '#d9eaf7', label: 'Biru muda' },
                    { color: '#fce4d6', label: 'Jingga muda' },
                    { color: '#ffffff', label: 'Putih' },
                ],
            },
            highlight: {
                options: [
                    { model: 'yellowMarker', class: 'marker-yellow', title: 'Kuning', color: '#ffff00', type: 'marker' },
                    { model: 'greenMarker', class: 'marker-green', title: 'Hijau', color: '#00ff00', type: 'marker' },
                    { model: 'pinkMarker', class: 'marker-pink', title: 'Merah muda', color: '#ff00ff', type: 'marker' },
                    { model: 'blueMarker', class: 'marker-blue', title: 'Biru', color: '#00ffff', type: 'marker' },
                    { model: 'redPen', class: 'pen-red', title: 'Pena merah', color: '#ff0000', type: 'pen' },
                    { model: 'greenPen', class: 'pen-green', title: 'Pena hijau', color: '#00ff00', type: 'pen' },
                ],
            },
            alignment: {
                options: ['left', 'center', 'right', 'justify'],
            },
            language: 'id',
            table: {
                contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties'],
            },
        });

        templateEditor = editor;
        if (status) {
            status.remove();
        }
        syncTemplateEditorStatus();
        editor.model.document.on('change:data', () => {
            const valueField = document.querySelector('#template-editor-value');
            if (valueField) {
                valueField.value = editor.getData();
                valueField.dispatchEvent(new Event('input', { bubbles: true }));
            }
            syncTemplateEditorStatus();
        });
    } catch (error) {
        sourceElement.dataset.editorReady = 'false';
        if (status) {
            status.className = 'alert alert-danger m-3';
            status.setAttribute('role', 'alert');
            status.textContent = 'Editor surat tidak dapat dimuat. Muat ulang halaman atau hubungi administrator.';
        }
        console.error('CKEditor gagal dimuat.', error);
    }
};

document.addEventListener('DOMContentLoaded', () => window.mountSipanduTemplateEditor());
document.addEventListener('livewire:navigated', () => window.mountSipanduTemplateEditor());
document.addEventListener('livewire:init', () => {
    Livewire.hook('morphed', () => {
        setTemplateQueriesHidden(templateQueriesHidden);
        syncTemplateEditorStatus();
    });
});

document.addEventListener('click', (event) => {
    const toggle = event.target instanceof Element ? event.target.closest('[data-toggle-template-queries]') : null;
    if (toggle) {
        setTemplateQueriesHidden(!templateQueriesHidden);
    }
});

document.addEventListener('click', (event) => {
    const button = event.target instanceof Element ? event.target.closest('[data-insert-template-query]') : null;
    if (!button || !templateEditor) {
        return;
    }

    templateEditor.model.change((writer) => {
        templateEditor.model.insertContent(writer.createText(button.dataset.insertTemplateQuery));
    });
    templateEditor.editing.view.focus();
});

const photoPickers = new WeakMap();

function clampCropPosition(value, renderedSize, stageSize) {
    return Math.min(0, Math.max(stageSize - renderedSize, value));
}

function renderCrop(picker) {
    const crop = photoPickers.get(picker);
    if (!crop?.image) {
        return;
    }

    const stage = picker.querySelector('[data-photo-stage]');
    const stageWidth = stage.clientWidth;
    const stageHeight = stage.clientHeight;
    const baseScale = Math.max(stageWidth / crop.image.naturalWidth, stageHeight / crop.image.naturalHeight);
    const scale = baseScale * crop.zoom;
    const width = crop.image.naturalWidth * scale;
    const height = crop.image.naturalHeight * scale;

    crop.scale = scale;
    crop.width = width;
    crop.height = height;
    crop.x = clampCropPosition(crop.x, width, stageWidth);
    crop.y = clampCropPosition(crop.y, height, stageHeight);

    const image = picker.querySelector('[data-photo-source]');
    image.style.width = `${width}px`;
    image.style.height = `${height}px`;
    image.style.transform = `translate(${crop.x}px, ${crop.y}px)`;
}

function closePhotoCropper(picker, resetFile = false) {
    const crop = photoPickers.get(picker);
    if (crop?.sourceUrl) {
        URL.revokeObjectURL(crop.sourceUrl);
    }

    picker.querySelector('[data-photo-cropper]').hidden = true;
    picker.querySelector('[data-photo-input]').value = '';

    if (resetFile) {
        picker.querySelector('[data-photo-status]').textContent = 'JPG, PNG, atau WEBP, maksimal 2 MB.';
    }
}

function openPhotoCropper(picker, file) {
    const status = picker.querySelector('[data-photo-status]');
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        status.textContent = 'Pilih foto berformat JPG, PNG, atau WEBP.';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        status.textContent = 'Ukuran foto maksimal 2 MB.';
        picker.querySelector('[data-photo-input]').value = '';
        window.Swal?.fire({
            icon: 'warning',
            title: 'Foto terlalu besar',
            text: 'Pilih foto dengan ukuran maksimal 2 MB.',
            confirmButtonColor: '#072F1F',
            confirmButtonText: 'Mengerti',
        });
        return;
    }

    const sourceUrl = URL.createObjectURL(file);
    const image = new Image();
    image.onload = () => {
        const overlay = picker.querySelector('[data-photo-cropper]');
        overlay.hidden = false;

        requestAnimationFrame(() => {
            const stage = picker.querySelector('[data-photo-stage]');
            const zoom = picker.querySelector('[data-photo-zoom]');
            const baseScale = Math.max(stage.clientWidth / image.naturalWidth, stage.clientHeight / image.naturalHeight);
            photoPickers.set(picker, {
                image,
                sourceUrl,
                originalName: file.name,
                zoom: 1,
                scale: baseScale,
                x: (stage.clientWidth - image.naturalWidth * baseScale) / 2,
                y: (stage.clientHeight - image.naturalHeight * baseScale) / 2,
                dragging: false,
            });
            picker.querySelector('[data-photo-source]').src = sourceUrl;
            zoom.value = '1';
            renderCrop(picker);
            overlay.querySelector('[role="dialog"]').focus();
        });
    };
    image.onerror = () => {
        URL.revokeObjectURL(sourceUrl);
        status.textContent = 'Foto tidak dapat dibuka. Pilih file gambar lain.';
    };
    image.src = sourceUrl;
}

async function saveCroppedPhoto(picker, button) {
    const crop = photoPickers.get(picker);
    if (!crop?.image || button.disabled) {
        return;
    }

    const stage = picker.querySelector('[data-photo-stage]');
    const canvas = document.createElement('canvas');
    const outputSize = 512;
    const sourceX = -crop.x / crop.scale;
    const sourceY = -crop.y / crop.scale;
    const sourceSize = stage.clientWidth / crop.scale;
    const context = canvas.getContext('2d');
    canvas.width = outputSize;
    canvas.height = outputSize;
    context.fillStyle = '#ffffff';
    context.fillRect(0, 0, outputSize, outputSize);
    context.drawImage(crop.image, sourceX, sourceY, sourceSize, sourceSize, 0, 0, outputSize, outputSize);

    const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.9));
    if (!blob) {
        picker.querySelector('[data-photo-status]').textContent = 'Foto gagal diproses. Silakan coba lagi.';
        return;
    }

    const croppedFile = new File([blob], `${crop.originalName.replace(/\.[^.]+$/, '')}-profil.jpg`, { type: 'image/jpeg' });
    const componentRoot = picker.closest('[wire\\:id]');
    const component = componentRoot ? Livewire.find(componentRoot.getAttribute('wire:id')) : null;
    const property = picker.dataset.uploadProperty;
    if (!component || !property) {
        picker.querySelector('[data-photo-status]').textContent = 'Foto belum bisa dikirim. Muat ulang halaman lalu coba kembali.';
        return;
    }

    button.disabled = true;
    picker.querySelector('[data-photo-status]').textContent = 'Mengunggah foto...';
    component.upload(property, croppedFile, () => {
        picker.querySelector('[data-photo-status]').textContent = 'Foto siap disimpan.';
        button.disabled = false;
        closePhotoCropper(picker);
        picker.querySelector('[data-photo-trigger]').focus();
    }, () => {
        picker.querySelector('[data-photo-status]').textContent = 'Unggah foto gagal. Silakan coba lagi.';
        button.disabled = false;
    });
}

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    const picker = target?.closest('[data-photo-picker]');
    if (!target || !picker) {
        return;
    }

    if (target.closest('[data-photo-trigger]')) {
        picker.querySelector('[data-photo-input]').click();
    } else if (target.closest('[data-photo-cancel]') || target.matches('[data-photo-cropper]')) {
        closePhotoCropper(picker, true);
        picker.querySelector('[data-photo-trigger]').focus();
    } else if (target.closest('[data-photo-save]')) {
        saveCroppedPhoto(picker, target.closest('[data-photo-save]'));
    }
});

document.addEventListener('change', (event) => {
    if (!(event.target instanceof HTMLInputElement) || !event.target.matches('[data-photo-input]')) {
        return;
    }

    const file = event.target.files?.[0];
    if (file) {
        openPhotoCropper(event.target.closest('[data-photo-picker]'), file);
    }
});

document.addEventListener('input', (event) => {
    if (!(event.target instanceof HTMLInputElement) || !event.target.matches('[data-photo-zoom]')) {
        return;
    }

    const picker = event.target.closest('[data-photo-picker]');
    const crop = photoPickers.get(picker);
    if (!crop) {
        return;
    }

    const centerX = picker.querySelector('[data-photo-stage]').clientWidth / 2;
    const centerY = picker.querySelector('[data-photo-stage]').clientHeight / 2;
    const previousScale = crop.scale;
    crop.zoom = Number(event.target.value);
    const baseScale = Math.max(centerX * 2 / crop.image.naturalWidth, centerY * 2 / crop.image.naturalHeight);
    const nextScale = baseScale * crop.zoom;
    crop.x = centerX - (centerX - crop.x) * nextScale / previousScale;
    crop.y = centerY - (centerY - crop.y) * nextScale / previousScale;
    renderCrop(picker);
});

document.addEventListener('pointerdown', (event) => {
    const stage = event.target instanceof Element ? event.target.closest('[data-photo-stage]') : null;
    if (!stage) {
        return;
    }

    const picker = stage.closest('[data-photo-picker]');
    const crop = photoPickers.get(picker);
    if (!crop) {
        return;
    }

    crop.dragging = true;
    crop.pointerId = event.pointerId;
    crop.startX = event.clientX;
    crop.startY = event.clientY;
    crop.originX = crop.x;
    crop.originY = crop.y;
    stage.setPointerCapture(event.pointerId);
});

document.addEventListener('pointermove', (event) => {
    const stage = event.target instanceof Element ? event.target.closest('[data-photo-stage]') : null;
    const crop = stage ? photoPickers.get(stage.closest('[data-photo-picker]')) : null;
    if (!crop?.dragging || crop.pointerId !== event.pointerId) {
        return;
    }

    crop.x = crop.originX + event.clientX - crop.startX;
    crop.y = crop.originY + event.clientY - crop.startY;
    renderCrop(stage.closest('[data-photo-picker]'));
});

function endPhotoDrag(event) {
    const stage = event.target instanceof Element ? event.target.closest('[data-photo-stage]') : null;
    const crop = stage ? photoPickers.get(stage.closest('[data-photo-picker]')) : null;
    if (crop?.pointerId === event.pointerId) {
        crop.dragging = false;
    }
}

document.addEventListener('pointerup', endPhotoDrag);
document.addEventListener('pointercancel', endPhotoDrag);

document.addEventListener('keydown', (event) => {
    const stage = event.target instanceof Element ? event.target.closest('[data-photo-stage]') : null;
    if (stage && ['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(event.key)) {
        event.preventDefault();
        const picker = stage.closest('[data-photo-picker]');
        const crop = photoPickers.get(picker);
        const step = event.shiftKey ? 20 : 8;
        crop.x += event.key === 'ArrowLeft' ? step : event.key === 'ArrowRight' ? -step : 0;
        crop.y += event.key === 'ArrowUp' ? step : event.key === 'ArrowDown' ? -step : 0;
        renderCrop(picker);
        return;
    }

    if (event.key === 'Escape') {
        const overlay = document.querySelector('[data-photo-cropper]:not([hidden])');
        if (overlay) {
            const picker = overlay.closest('[data-photo-picker]');
            closePhotoCropper(picker, true);
            picker.querySelector('[data-photo-trigger]').focus();
        }
    }
});

document.addEventListener('livewire:init', () => {
    Livewire.on('profile-updated', ({ photoUrl }) => {
        const avatar = document.querySelector('.navbar-profile-img');
        if (avatar && photoUrl) {
            avatar.src = photoUrl;
        }
    });
});
