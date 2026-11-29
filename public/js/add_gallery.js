document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('gallery_input');
    const dropzone = document.getElementById('upload-dropzone');
    const previewGrid = document.getElementById('gallery-preview-grid');
    
    let selectedFiles = [];
    let draggedIndex = null;

    dropzone.addEventListener('click', () => fileInput.click());

    fileInput.addEventListener('change', function (e) {
        const newFiles = Array.from(e.target.files);
        selectedFiles = selectedFiles.concat(newFiles);
        updateGalleryUI();
        updateInputFiles();
    });

    async function updateGalleryUI() {
        previewGrid.innerHTML = '';

        // Loop through files and convert them to promises to preserve exact order
        for (let index = 0; index < selectedFiles.length; index++) {
            const file = selectedFiles[index];
            const dataUrl = await readFileAsDataURL(file);

            const item = document.createElement('div');
            item.className = 'gallery-preview-item';
            item.draggable = true;
            item.dataset.index = index;
            item.style.cssText = 'position: relative; border-radius: 8px; overflow: hidden; border: 1px solid #e5e7eb; background: #fff; cursor: grab;';

            // Only the true first item (index 0) gets the Cover badge
            let coverBadge = index === 0 
                ? `<span style="position: absolute; top: 8px; left: 8px; z-index: 10; background: yellow; color: #000; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px; pointer-events: none;">Cover</span>` 
                : '';

            item.innerHTML = `
                ${coverBadge}
                <img src="${dataUrl}" style="width: 100%; height: 140px; object-fit: cover; display: block; pointer-events: none;">
                <button type="button" class="remove-btn" data-index="${index}" style="position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,0.6); color: #fff; border: none; border-radius: 50%; width: 24px; height: 24px; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; pointer-events: auto;">&times;</button>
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
                    const movedItem = selectedFiles.splice(draggedIndex, 1)[0];
                    selectedFiles.splice(index, 0, movedItem);
                    draggedIndex = null;
                    updateGalleryUI();
                    updateInputFiles();
                }
            });

            // --- Remove Button Handler ---
            item.querySelector('.remove-btn').addEventListener('click', (ev) => {
                ev.stopPropagation();
                selectedFiles.splice(index, 1);
                updateGalleryUI();
                updateInputFiles();
            });

            previewGrid.appendChild(item);
        }
    }

    // Helper function to turn FileReader into a Promise
    function readFileAsDataURL(file) {
        return new Promise((resolve) => {
            const reader = new FileReader();
            reader.onload = (e) => resolve(e.target.result);
            reader.readAsDataURL(file);
        });
    }

    function updateInputFiles() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        fileInput.files = dataTransfer.files;
    }
});