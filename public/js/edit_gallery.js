document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('gallery_input');
    const dropzone = document.getElementById('upload-dropzone');
    const previewGrid = document.getElementById('gallery-preview-grid');
    const deletedContainer = document.getElementById('deleted-media-container');

    // 1. Load existing media passed from Laravel
    // Format expected: [{ id: 1, url: '...' }, { id: 2, url: '...' }]
    let galleryItems = window.existingMedia || []; 
    let draggedIndex = null;

    dropzone.addEventListener('click', () => fileInput.click());

    // Handle newly selected files
    fileInput.addEventListener('change', function (e) {
        const newFiles = Array.from(e.target.files);
        
        // Push new files into our unified galleryItems array as object types
        newFiles.forEach(file => {
            galleryItems.push({
                type: 'new',
                file: file,
                url: URL.createObjectURL(file) // temporary local preview URL
            });
        });

        renderGallery();
        updateInputFiles();
    });

    function renderGallery() {
        previewGrid.innerHTML = '';

        galleryItems.forEach((itemData, index) => {
            const item = document.createElement('div');
            item.className = 'gallery-preview-item';
            item.draggable = true;
            item.dataset.index = index;
            item.style.cssText = 'position: relative; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb; background: #fff; cursor: grab;';

            // First item is always the Cover photo
            let coverBadge = index === 0 
                ? `<span style="position: absolute; top: 8px; left: 8px; z-index: 10; background: yellow; color: #000; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px; pointer-events: none;">Cover</span>` 
                : '';

            item.innerHTML = `
                ${coverBadge}
                <img src="${itemData.url}" style="width: 100%; height: 140px; object-fit: cover; display: block; pointer-events: none;">
                <button type="button" class="remove-btn" style="position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,0.6); color: #fff; border: none; border-radius: 50%; width: 24px; height: 24px; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; pointer-events: auto;">&times;</button>
            `;

            // --- Drag and Drop Handlers ---
            item.addEventListener('dragstart', (e) => {
                draggedIndex = index;
                e.dataTransfer.effectAllowed = 'move';
            });

            item.addEventListener('dragover', (e) => {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
            });

            item.addEventListener('drop', (e) => {
                e.preventDefault();
                if (draggedIndex !== null && draggedIndex !== index) {
                    const movedItem = galleryItems.splice(draggedIndex, 1)[0];
                    galleryItems.splice(index, 0, movedItem);
                    draggedIndex = null;
                    renderGallery();
                    updateInputFiles();
                    updateOrderInputs();
                }
            });

            // --- Remove Button Handler ---
            item.querySelector('.remove-btn').addEventListener('click', (ev) => {
                ev.stopPropagation();
                
                // If it's an existing item, track its ID for deletion on the backend
                if (itemData.type === 'existing') {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'delete_media_ids[]';
                    input.value = itemData.id;
                    deletedContainer.appendChild(input);
                }

                galleryItems.splice(index, 1);
                renderGallery();
                updateInputFiles();
                updateOrderInputs();
            });

            previewGrid.appendChild(item);
        });

        updateOrderInputs();
    }

    // Sync only newly added files to the hidden file input via DataTransfer
    function updateInputFiles() {
        const dataTransfer = new DataTransfer();
        galleryItems.forEach(item => {
            if (item.type === 'new') {
                dataTransfer.items.add(item.file);
            }
        });
        fileInput.files = dataTransfer.files;
    }

    // Pass the exact final sequence of existing media IDs to the backend so it can reorder them
    function updateOrderInputs() {
        // Remove old order inputs
        document.querySelectorAll('.media-order-input').forEach(el => el.remove());

        galleryItems.forEach((item, index) => {
            if (item.type === 'existing') {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `media_order[${index}]`;
                input.value = item.id;
                input.className = 'media-order-input';
                deletedContainer.appendChild(input);
            }
        });
    }

    // Initial render on page load
    renderGallery();
});