/**
 * Media Management JavaScript
 * Handles upload, delete, edit, filters, and UI interactions
 */

// Global state
let currentPage = 1;
let currentFilters = {
    folder: 'all',
    type: 'all',
    search: '',
    date_range: 'all',
    sort: 'newest'
};
let selectedFiles = new Set();
let uploadFiles = [];

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
    loadFiles();
});

/**
 * Initialize all event listeners
 */
function initializeEventListeners() {
    // Upload modal
    const btnUpload = document.getElementById('btn-upload');
    const closeUploadModal = document.getElementById('close-upload-modal');
    const uploadModal = document.getElementById('upload-modal');
    
    if (btnUpload) {
        btnUpload.addEventListener('click', () => {
            uploadModal.classList.remove('hidden');
            resetUploadForm();
        });
    }
    
    if (closeUploadModal) {
        closeUploadModal.addEventListener('click', () => {
            uploadModal.classList.add('hidden');
        });
    }

    // File input and drop zone
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    
    if (dropZone && fileInput) {
        dropZone.addEventListener('click', () => fileInput.click());
        fileInput.addEventListener('change', handleFileSelect);
        
        // Drag and drop
        dropZone.addEventListener('dragover', handleDragOver);
        dropZone.addEventListener('dragleave', handleDragLeave);
        dropZone.addEventListener('drop', handleDrop);
    }

    // Upload actions
    document.getElementById('start-upload')?.addEventListener('click', startUpload);
    document.getElementById('clear-files')?.addEventListener('click', clearUploadFiles);

    // Filters
    document.getElementById('filter-folder')?.addEventListener('change', handleFilterChange);
    document.getElementById('filter-type')?.addEventListener('change', handleFilterChange);
    document.getElementById('filter-date')?.addEventListener('change', handleFilterChange);
    document.getElementById('sort-select')?.addEventListener('change', handleFilterChange);
    
    // Search with debounce
    let searchTimeout;
    document.getElementById('search-input')?.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentFilters.search = e.target.value;
            currentPage = 1;
            loadFiles();
        }, 500);
    });

    // Pagination
    document.getElementById('prev-page')?.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            loadFiles();
        }
    });
    
    document.getElementById('next-page')?.addEventListener('click', () => {
        currentPage++;
        loadFiles();
    });

    // Bulk actions
    document.getElementById('bulk-delete')?.addEventListener('click', bulkDelete);
    document.getElementById('bulk-move')?.addEventListener('click', showBulkMoveModal);
    document.getElementById('deselect-all')?.addEventListener('click', deselectAll);
    
    // Bulk move modal
    document.getElementById('cancel-bulk-move')?.addEventListener('click', () => {
        document.getElementById('bulk-move-modal').classList.add('hidden');
    });
    document.getElementById('confirm-bulk-move')?.addEventListener('click', confirmBulkMove);

    // Edit modal
    document.getElementById('close-edit-modal')?.addEventListener('click', closeEditModal);
    document.getElementById('cancel-edit')?.addEventListener('click', closeEditModal);
    document.getElementById('save-edit')?.addEventListener('click', saveEdit);

    // View modal
    document.getElementById('close-view-modal')?.addEventListener('click', closeViewModal);
}

/**
 * Load files from server based on current filters and pagination
 */
function loadFiles() {
    const params = new URLSearchParams({
        page: currentPage,
        folder: currentFilters.folder,
        type: currentFilters.type,
        search: currentFilters.search,
        date_range: currentFilters.date_range,
        sort: currentFilters.sort
    });

    showLoading();

    fetch(`get-files.php?${params}`)
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                renderFiles(data.files);
                renderPagination(data.pagination);
            } else {
                showError(data.error || 'Error al cargar los archivos');
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            showError('Error al cargar los archivos');
        });
}

/**
 * Render files in grid
 */
function renderFiles(files) {
    const grid = document.getElementById('media-grid');
    const emptyState = document.getElementById('empty-state');
    
    grid.innerHTML = '';
    
    if (files.length === 0) {
        grid.classList.add('hidden');
        emptyState.classList.remove('hidden');
        return;
    }
    
    grid.classList.remove('hidden');
    emptyState.classList.add('hidden');
    
    files.forEach(file => {
        const card = createFileCard(file);
        grid.appendChild(card);
    });
}

/**
 * Create a file card element
 */
function createFileCard(file) {
    const card = document.createElement('div');
    card.className = 'bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow group relative';
    card.dataset.fileId = file.id;
    
    const isImage = file.is_image;
    
    card.innerHTML = `
        <div class="aspect-square relative bg-gray-100">
            ${isImage ? `
                <img src="${file.url}" alt="${file.original_filename}" class="w-full h-full object-cover">
            ` : `
                <div class="w-full h-full flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-gray-400">${file.extension}</div>
                        <div class="text-xs text-gray-500 mt-2">${file.file_size_formatted}</div>
                    </div>
                </div>
            `}
            
            <!-- Checkbox -->
            <div class="absolute top-2 left-2">
                <input type="checkbox" class="file-checkbox w-5 h-5 rounded border-gray-300 text-[#8B6A45] focus:ring-[#8B6A45]" 
                    data-file-id="${file.id}" ${selectedFiles.has(file.id) ? 'checked' : ''}>
            </div>
            
            <!-- Actions overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-60 transition-opacity flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
                ${isImage ? `
                    <button class="action-btn view-btn bg-white text-gray-800 p-2 rounded-lg hover:bg-gray-100" 
                        data-file-id="${file.id}" title="Ver">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                ` : ''}
                <button class="action-btn edit-btn bg-white text-gray-800 p-2 rounded-lg hover:bg-gray-100" 
                    data-file-id="${file.id}" title="Editar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                <button class="action-btn copy-btn bg-white text-gray-800 p-2 rounded-lg hover:bg-gray-100" 
                    data-url="${file.url}" title="Copiar URL">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                    </svg>
                </button>
                <button class="action-btn delete-btn bg-red-600 text-white p-2 rounded-lg hover:bg-red-700" 
                    data-file-id="${file.id}" title="Eliminar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <div class="p-3">
            <p class="text-sm font-medium text-gray-800 truncate" title="${file.original_filename}">${file.original_filename}</p>
            <div class="flex justify-between items-center mt-2 text-xs text-gray-500">
                <span>${file.file_size_formatted}</span>
                ${file.width && file.height ? `<span>${file.width}x${file.height}</span>` : ''}
            </div>
            <div class="mt-1 text-xs text-gray-400">${file.upload_date_formatted}</div>
        </div>
    `;
    
    // Add event listeners
    card.querySelector('.file-checkbox')?.addEventListener('change', handleCheckboxChange);
    card.querySelector('.view-btn')?.addEventListener('click', () => viewFile(file));
    card.querySelector('.edit-btn')?.addEventListener('click', () => editFile(file));
    card.querySelector('.copy-btn')?.addEventListener('click', (e) => copyURL(e.target.closest('.copy-btn').dataset.url));
    card.querySelector('.delete-btn')?.addEventListener('click', () => deleteFile(file.id));
    
    return card;
}

/**
 * Render pagination
 */
function renderPagination(pagination) {
    const paginationContainer = document.getElementById('pagination');
    const pageNumbers = document.getElementById('page-numbers');
    const prevBtn = document.getElementById('prev-page');
    const nextBtn = document.getElementById('next-page');
    
    if (pagination.total_pages <= 1) {
        paginationContainer.classList.add('hidden');
        return;
    }
    
    paginationContainer.classList.remove('hidden');
    pageNumbers.innerHTML = '';
    
    // Previous button state
    prevBtn.disabled = !pagination.has_prev;
    nextBtn.disabled = !pagination.has_next;
    
    // Page numbers
    const maxPages = 5;
    let startPage = Math.max(1, pagination.current_page - Math.floor(maxPages / 2));
    let endPage = Math.min(pagination.total_pages, startPage + maxPages - 1);
    
    if (endPage - startPage < maxPages - 1) {
        startPage = Math.max(1, endPage - maxPages + 1);
    }
    
    for (let i = startPage; i <= endPage; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        btn.className = `px-4 py-2 rounded-lg ${i === pagination.current_page ? 'bg-[#8B6A45] text-white' : 'border border-gray-300 hover:bg-gray-50'}`;
        btn.addEventListener('click', () => {
            currentPage = i;
            loadFiles();
        });
        pageNumbers.appendChild(btn);
    }
}

/**
 * Handle filter changes
 */
function handleFilterChange(e) {
    const id = e.target.id;
    
    if (id === 'filter-folder') currentFilters.folder = e.target.value;
    if (id === 'filter-type') currentFilters.type = e.target.value;
    if (id === 'filter-date') currentFilters.date_range = e.target.value;
    if (id === 'sort-select') currentFilters.sort = e.target.value;
    
    currentPage = 1;
    loadFiles();
}

/**
 * Handle checkbox change for bulk selection
 */
function handleCheckboxChange(e) {
    const fileId = parseInt(e.target.dataset.fileId);
    
    if (e.target.checked) {
        selectedFiles.add(fileId);
    } else {
        selectedFiles.delete(fileId);
    }
    
    updateBulkActionsUI();
}

/**
 * Update bulk actions UI
 */
function updateBulkActionsUI() {
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');
    
    if (selectedFiles.size > 0) {
        bulkActions.classList.remove('hidden');
        bulkActions.classList.add('flex');
        selectedCount.textContent = `${selectedFiles.size} archivo(s) seleccionado(s)`;
    } else {
        bulkActions.classList.add('hidden');
        bulkActions.classList.remove('flex');
    }
}

/**
 * Deselect all files
 */
function deselectAll() {
    selectedFiles.clear();
    document.querySelectorAll('.file-checkbox').forEach(checkbox => {
        checkbox.checked = false;
    });
    updateBulkActionsUI();
}

/**
 * View file in lightbox
 */
function viewFile(file) {
    const modal = document.getElementById('view-modal');
    const img = document.getElementById('view-image');
    
    img.src = file.url;
    img.alt = file.original_filename;
    modal.classList.remove('hidden');
}

/**
 * Close view modal
 */
function closeViewModal() {
    document.getElementById('view-modal').classList.add('hidden');
}

/**
 * Edit file
 */
function editFile(file) {
    const modal = document.getElementById('edit-modal');
    
    document.getElementById('edit-file-id').value = file.id;
    document.getElementById('edit-filename').value = file.filename.replace(/\.[^/.]+$/, '');
    document.getElementById('edit-folder').value = file.folder;
    document.getElementById('edit-alt-ro').value = file.alt_text_ro || '';
    document.getElementById('edit-alt-es').value = file.alt_text_es || '';
    
    if (file.is_image) {
        document.getElementById('edit-preview').src = file.url;
        document.getElementById('edit-preview').classList.remove('hidden');
    } else {
        document.getElementById('edit-preview').classList.add('hidden');
    }
    
    modal.classList.remove('hidden');
}

/**
 * Close edit modal
 */
function closeEditModal() {
    document.getElementById('edit-modal').classList.add('hidden');
}

/**
 * Save edit
 */
function saveEdit() {
    const fileId = document.getElementById('edit-file-id').value;
    const filename = document.getElementById('edit-filename').value.trim();
    const folder = document.getElementById('edit-folder').value;
    const altRo = document.getElementById('edit-alt-ro').value.trim();
    const altEs = document.getElementById('edit-alt-es').value.trim();
    
    const data = {
        id: fileId,
        filename: filename,
        folder: folder,
        alt_text_ro: altRo,
        alt_text_es: altEs
    };
    
    fetch('edit.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess(data.message || 'Archivo actualizado correctamente');
            closeEditModal();
            loadFiles();
        } else {
            showError(data.error || 'Error al actualizar el archivo');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Error al actualizar el archivo');
    });
}

/**
 * Delete file
 */
function deleteFile(fileId) {
    if (!confirm('¿Estás seguro de que quieres eliminar este archivo?')) {
        return;
    }
    
    fetch('delete.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id: fileId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess(data.message || 'Archivo eliminado correctamente');
            if (data.warnings && data.warnings.length > 0) {
                data.warnings.forEach(warning => showWarning(warning));
            }
            loadFiles();
        } else {
            showError(data.error || 'Error al eliminar el archivo');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Error al eliminar el archivo');
    });
}

/**
 * Bulk delete
 */
function bulkDelete() {
    if (selectedFiles.size === 0) return;
    
    if (!confirm(`¿Estás seguro de que quieres eliminar ${selectedFiles.size} archivo(s)?`)) {
        return;
    }
    
    fetch('delete.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ ids: Array.from(selectedFiles) })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess(data.message || 'Archivos eliminados correctamente');
            if (data.warnings && data.warnings.length > 0) {
                data.warnings.forEach(warning => showWarning(warning));
            }
            deselectAll();
            loadFiles();
        } else {
            showError(data.error || 'Error al eliminar los archivos');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Error al eliminar los archivos');
    });
}

/**
 * Show bulk move modal
 */
function showBulkMoveModal() {
    document.getElementById('bulk-move-modal').classList.remove('hidden');
}

/**
 * Confirm bulk move
 */
function confirmBulkMove() {
    const targetFolder = document.getElementById('bulk-move-folder').value;
    
    // Bulk edit to change folder
    const promises = Array.from(selectedFiles).map(fileId => {
        return fetch('edit.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ id: fileId, folder: targetFolder })
        }).then(response => response.json());
    });
    
    Promise.all(promises)
        .then(results => {
            const successCount = results.filter(r => r.success).length;
            showSuccess(`${successCount} archivo(s) movido(s) correctamente`);
            document.getElementById('bulk-move-modal').classList.add('hidden');
            deselectAll();
            loadFiles();
        })
        .catch(error => {
            console.error('Error:', error);
            showError('Error al mover los archivos');
        });
}

/**
 * Copy URL to clipboard
 */
function copyURL(url) {
    // Use full URL
    const fullUrl = window.location.origin + url;
    
    navigator.clipboard.writeText(fullUrl)
        .then(() => {
            showSuccess('URL copiada al portapapeles');
        })
        .catch(() => {
            // Fallback for older browsers
            const input = document.createElement('input');
            input.value = fullUrl;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            showSuccess('URL copiada al portapapeles');
        });
}

/**
 * Handle file selection from input
 */
function handleFileSelect(e) {
    const files = Array.from(e.target.files);
    addFilesToUpload(files);
}

/**
 * Handle drag over
 */
function handleDragOver(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.add('drag-over');
    document.getElementById('drop-zone-prompt').classList.add('hidden');
    document.getElementById('drop-zone-active').classList.remove('hidden');
}

/**
 * Handle drag leave
 */
function handleDragLeave(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.remove('drag-over');
    document.getElementById('drop-zone-prompt').classList.remove('hidden');
    document.getElementById('drop-zone-active').classList.add('hidden');
}

/**
 * Handle file drop
 */
function handleDrop(e) {
    e.preventDefault();
    e.stopPropagation();
    e.currentTarget.classList.remove('drag-over');
    document.getElementById('drop-zone-prompt').classList.remove('hidden');
    document.getElementById('drop-zone-active').classList.add('hidden');
    
    const files = Array.from(e.dataTransfer.files);
    addFilesToUpload(files);
}

/**
 * Add files to upload list
 */
function addFilesToUpload(files) {
    uploadFiles = uploadFiles.concat(files);
    renderUploadPreview();
}

/**
 * Render upload preview
 */
function renderUploadPreview() {
    const filePreview = document.getElementById('file-preview');
    const fileList = document.getElementById('file-list');
    const uploadActions = document.getElementById('upload-actions');
    const fileCount = document.getElementById('file-count');
    
    if (uploadFiles.length === 0) {
        filePreview.classList.add('hidden');
        uploadActions.classList.add('hidden');
        return;
    }
    
    filePreview.classList.remove('hidden');
    uploadActions.classList.remove('hidden');
    fileCount.textContent = uploadFiles.length;
    
    fileList.innerHTML = '';
    
    uploadFiles.forEach((file, index) => {
        const item = document.createElement('div');
        item.className = 'file-preview-item';
        
        const isImage = file.type.startsWith('image/');
        
        if (isImage) {
            const reader = new FileReader();
            reader.onload = (e) => {
                item.querySelector('img').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
        
        item.innerHTML = `
            ${isImage ? '<img src="" alt="">' : `<div class="file-icon">${file.name.split('.').pop().toUpperCase()}</div>`}
            <div class="file-info">
                <div class="file-name">${file.name}</div>
                <div class="file-size">${formatFileSize(file.size)}</div>
            </div>
            <button class="remove-file" data-index="${index}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        `;
        
        item.querySelector('.remove-file').addEventListener('click', () => removeUploadFile(index));
        fileList.appendChild(item);
    });
}

/**
 * Remove file from upload list
 */
function removeUploadFile(index) {
    uploadFiles.splice(index, 1);
    renderUploadPreview();
}

/**
 * Clear upload files
 */
function clearUploadFiles() {
    uploadFiles = [];
    document.getElementById('file-input').value = '';
    renderUploadPreview();
}

/**
 * Start upload
 */
function startUpload() {
    if (uploadFiles.length === 0) return;
    
    const folder = document.getElementById('upload-folder').value;
    const formData = new FormData();
    
    uploadFiles.forEach(file => {
        formData.append('files[]', file);
    });
    formData.append('folder', folder);
    
    // Show progress
    document.getElementById('upload-progress').classList.remove('hidden');
    document.getElementById('upload-actions').classList.add('hidden');
    
    const progressList = document.getElementById('progress-list');
    progressList.innerHTML = '';
    
    uploadFiles.forEach((file, index) => {
        const item = document.createElement('div');
        item.className = 'progress-item';
        item.id = `progress-${index}`;
        item.innerHTML = `
            <div class="progress-header">
                <span class="text-sm font-medium">${file.name}</span>
                <span class="status-icon">
                    <svg class="animate-spin w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </span>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar" style="width: 0%"></div>
            </div>
        `;
        progressList.appendChild(item);
    });
    
    // Upload files
    fetch('upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update progress items to success
            uploadFiles.forEach((file, index) => {
                const item = document.getElementById(`progress-${index}`);
                item.classList.add('success');
                item.querySelector('.progress-bar').style.width = '100%';
                item.querySelector('.status-icon').innerHTML = `
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                `;
            });
            
            showSuccess(data.message || 'Archivos subidos correctamente');
            
            setTimeout(() => {
                resetUploadForm();
                document.getElementById('upload-modal').classList.add('hidden');
                loadFiles();
            }, 2000);
        } else {
            showError(data.error || 'Error al subir los archivos');
            document.getElementById('upload-actions').classList.remove('hidden');
        }
        
        if (data.errors && data.errors.length > 0) {
            data.errors.forEach(error => showError(error));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showError('Error al subir los archivos');
        document.getElementById('upload-actions').classList.remove('hidden');
    });
}

/**
 * Reset upload form
 */
function resetUploadForm() {
    clearUploadFiles();
    document.getElementById('upload-progress').classList.add('hidden');
    document.getElementById('upload-folder').value = 'gallery';
}

/**
 * Format file size
 */
function formatFileSize(bytes) {
    if (bytes >= 1073741824) {
        return (bytes / 1073741824).toFixed(2) + ' GB';
    } else if (bytes >= 1048576) {
        return (bytes / 1048576).toFixed(2) + ' MB';
    } else if (bytes >= 1024) {
        return (bytes / 1024).toFixed(2) + ' KB';
    } else {
        return bytes + ' bytes';
    }
}

/**
 * Show loading state
 */
function showLoading() {
    document.getElementById('loading-state').classList.remove('hidden');
    document.getElementById('media-grid').classList.add('hidden');
    document.getElementById('empty-state').classList.add('hidden');
}

/**
 * Hide loading state
 */
function hideLoading() {
    document.getElementById('loading-state').classList.add('hidden');
}

/**
 * Show success toast
 */
function showSuccess(message) {
    showToast(message, 'success');
}

/**
 * Show error toast
 */
function showError(message) {
    showToast(message, 'error');
}

/**
 * Show warning toast
 */
function showWarning(message) {
    showToast(message, 'warning');
}

/**
 * Show toast notification
 */
function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        warning: 'bg-yellow-500',
        info: 'bg-blue-500'
    };
    
    toast.className = `${colors[type]} text-white px-6 py-4 rounded-lg shadow-lg flex items-center gap-3 animate-slide-in`;
    toast.innerHTML = `
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            ${type === 'success' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>' : ''}
            ${type === 'error' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>' : ''}
            ${type === 'warning' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>' : ''}
        </svg>
        <span>${message}</span>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}
