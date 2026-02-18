<!-- Media Picker Modal - For integration with other forms -->
<div id="media-picker-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-6xl w-full max-h-[90vh] flex flex-col">
        <!-- Header -->
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Selecteazăr Imagine</h3>
                <button id="close-picker-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="p-4 border-b bg-gray-50">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search -->
                <div>
                    <input type="text" id="picker-search" placeholder="Caută..." 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                </div>

                <!-- Folder Filter -->
                <div>
                    <select id="picker-folder" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                        <option value="all">Todas las carpetas</option>
                        <option value="blog">Blog</option>
                        <option value="services">Servicii</option>
                        <option value="gallery">Galería</option>
                        <option value="members">Equipo</option>
                        <option value="news">Noticias</option>
                        <option value="partners">Socios</option>
                    </select>
                </div>

                <!-- Upload Button -->
                <div>
                    <button id="picker-upload-btn" class="w-full bg-[#8B6A45] hover:bg-[#6d5436] text-white px-4 py-2 rounded-lg transition-colors">
                        + Încarcă Nouă Imagine
                    </button>
                </div>
            </div>
        </div>

        <!-- Media Grid -->
        <div class="flex-1 overflow-y-auto p-6">
            <div id="picker-grid" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                <!-- Images will be loaded here via JavaScript -->
            </div>

            <!-- Loading State -->
            <div id="picker-loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-[#8B6A45]"></div>
                <p class="text-gray-600 mt-4">Cargando imágenes...</p>
            </div>

            <!-- Empty State -->
            <div id="picker-empty" class="hidden text-center py-12">
                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-600 mt-4">No se encontraron imágenes</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="p-6 border-t bg-gray-50">
            <div class="flex justify-between items-center">
                <div id="picker-selected-info" class="text-sm text-gray-600">
                    <span id="picker-selected-name"></span>
                </div>
                <div class="flex gap-3">
                    <button id="picker-cancel" class="px-6 py-2 border border-gray-300 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                        Anulează
                    </button>
                    <button id="picker-select" disabled class="px-6 py-2 bg-[#8B6A45] hover:bg-[#6d5436] text-white rounded-lg transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Selecteazăr
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Media Picker - JavaScript API
 * Usage: MediaPicker.open((selectedFile) => { console.log(selectedFile); });
 */
window.MediaPicker = {
    callback: null,
    selectedFile: null,

    /**
     * Open the media picker modal
     * @param {Function} callback - Function to call when image is selected
     */
    open: function(callback) {
        this.callback = callback;
        this.selectedFile = null;
        document.getElementById('media-picker-modal').classList.remove('hidden');
        document.getElementById('picker-select').disabled = true;
        this.loadImages();
    },

    /**
     * Close the modal
     */
    close: function() {
        document.getElementById('media-picker-modal').classList.add('hidden');
        this.selectedFile = null;
        this.callback = null;
    },

    /**
     * Load images from server
     */
    loadImages: function() {
        const folder = document.getElementById('picker-folder').value;
        const search = document.getElementById('picker-search').value;
        
        const params = new URLSearchParams({
            folder: folder,
            type: 'images',
            search: search,
            page: 1,
            sort: 'newest'
        });

        document.getElementById('picker-loading').classList.remove('hidden');
        document.getElementById('picker-grid').innerHTML = '';
        document.getElementById('picker-empty').classList.add('hidden');

        fetch(`get-files.php?${params}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('picker-loading').classList.add('hidden');
                
                if (data.success && data.files.length > 0) {
                    this.renderImages(data.files);
                } else {
                    document.getElementById('picker-empty').classList.remove('hidden');
                }
            })
            .catch(error => {
                console.error('Error loading images:', error);
                document.getElementById('picker-loading').classList.add('hidden');
                document.getElementById('picker-empty').classList.remove('hidden');
            });
    },

    /**
     * Render images in grid
     */
    renderImages: function(files) {
        const grid = document.getElementById('picker-grid');
        grid.innerHTML = '';

        files.forEach(file => {
            if (!file.is_image) return;

            const item = document.createElement('div');
            item.className = 'picker-image-item cursor-pointer relative group';
            item.dataset.fileId = file.id;
            item.dataset.fileUrl = file.url;
            item.dataset.fileName = file.original_filename;

            item.innerHTML = `
                <div class="aspect-square overflow-hidden rounded-lg border-2 border-transparent hover:border-[#8B6A45] transition-colors">
                    <img src="${file.url}" alt="${file.original_filename}" 
                        class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-opacity rounded-lg"></div>
                <div class="absolute top-2 right-2 hidden group-hover:block">
                    <div class="bg-white rounded-full p-1">
                        <svg class="w-5 h-5 text-[#8B6A45]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            `;

            item.addEventListener('click', () => this.selectImage(file));
            grid.appendChild(item);
        });
    },

    /**
     * Select an image
     */
    selectImage: function(file) {
        this.selectedFile = file;
        document.getElementById('picker-select').disabled = false;
        document.getElementById('picker-selected-name').textContent = file.original_filename;

        // Update visual selection
        document.querySelectorAll('.picker-image-item').forEach(item => {
            item.classList.remove('selected');
        });
        document.querySelector(`[data-file-id="${file.id}"]`).classList.add('selected');
    },

    /**
     * Confirm selection
     */
    confirmSelection: function() {
        if (this.selectedFile && this.callback) {
            this.callback(this.selectedFile);
        }
        this.close();
    }
};

// Event Listeners
document.addEventListener('DOMContentLoaded', function() {
    // Close modal
    document.getElementById('close-picker-modal')?.addEventListener('click', () => {
        MediaPicker.close();
    });

    document.getElementById('picker-cancel')?.addEventListener('click', () => {
        MediaPicker.close();
    });

    // Select button
    document.getElementById('picker-select')?.addEventListener('click', () => {
        MediaPicker.confirmSelection();
    });

    // Search
    let searchTimeout;
    document.getElementById('picker-search')?.addEventListener('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => MediaPicker.loadImages(), 500);
    });

    // Folder filter
    document.getElementById('picker-folder')?.addEventListener('change', () => {
        MediaPicker.loadImages();
    });

    // Upload button - open main upload modal
    document.getElementById('picker-upload-btn')?.addEventListener('click', () => {
        MediaPicker.close();
        document.getElementById('upload-modal')?.classList.remove('hidden');
    });
});
</script>

<style>
.picker-image-item.selected .aspect-square {
    border-color: #8B6A45 !important;
}

.picker-image-item.selected .absolute.top-2 {
    display: block !important;
}
</style>
