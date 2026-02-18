<!-- Upload Modal -->
<div id="upload-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b sticky top-0 bg-white z-10">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Încarcă Fișiers</h3>
                <button id="close-upload-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="p-6">
            <!-- Folder Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Carpeta de Destino</label>
                <select id="upload-folder" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                    <option value="gallery">Galería</option>
                    <option value="blog">Blog</option>
                    <option value="services">Servicii</option>
                    <option value="members">Equipo</option>
                    <option value="news">Noticias</option>
                    <option value="partners">Socios</option>
                </select>
            </div>

            <!-- Drop Zone -->
            <div id="drop-zone" class="border-3 border-dashed border-gray-300 rounded-lg p-12 text-center transition-colors hover:border-[#8B6A45] cursor-pointer">
                <input type="file" id="file-input" multiple accept="image/*,.pdf,.svg" class="hidden">
                
                <div id="drop-zone-prompt">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-lg font-medium text-gray-700 mb-2">Arrastra y suelta archivos aquí</p>
                    <p class="text-sm text-gray-500 mb-4">o haz clic para seleccionar</p>
                    <div class="inline-block px-6 py-3 bg-[#8B6A45] text-white rounded-lg hover:bg-[#6d5436] transition-colors">
                        Selecteazăr Fișiers
                    </div>
                    <p class="text-xs text-gray-400 mt-4">Tipos permitidos: JPG, PNG, GIF, WEBP, PDF, SVG (máx. 10MB)</p>
                </div>

                <div id="drop-zone-active" class="hidden">
                    <svg class="w-16 h-16 mx-auto text-[#8B6A45] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                    <p class="text-lg font-medium text-[#8B6A45]">Suelta fișierele aquí</p>
                </div>
            </div>

            <!-- File Preview Area -->
            <div id="file-preview" class="mt-6 space-y-3 hidden">
                <h4 class="font-semibold text-gray-800 mb-3">Fișiers Selecteazădos</h4>
                <div id="file-list" class="space-y-2 max-h-96 overflow-y-auto">
                    <!-- File items will be added here via JavaScript -->
                </div>
            </div>

            <!-- Upload Actions -->
            <div id="upload-actions" class="mt-6 flex gap-3 hidden">
                <button id="start-upload" class="flex-1 bg-[#8B6A45] hover:bg-[#6d5436] text-white px-6 py-3 rounded-lg transition-colors flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span>Încarcă <span id="file-count">0</span> Fișier(s)</span>
                </button>
                <button id="clear-files" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                    Limpiar
                </button>
            </div>

            <!-- Upload Progress -->
            <div id="upload-progress" class="mt-6 hidden">
                <h4 class="font-semibold text-gray-800 mb-3">Progreso de Subida</h4>
                <div id="progress-list" class="space-y-2">
                    <!-- Progress items will be added here via JavaScript -->
                </div>
            </div>
        </div>
    </div>
</div>

<style>
#drop-zone.drag-over {
    border-color: #8B6A45;
    background-color: #f9f7f4;
}

.file-preview-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    background: #f9fafb;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.file-preview-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
}

.file-preview-item .file-icon {
    width: 60px;
    height: 60px;
    background: #e5e7eb;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #6b7280;
}

.file-preview-item .file-info {
    flex: 1;
}

.file-preview-item .file-name {
    font-weight: 500;
    color: #1f2937;
    margin-bottom: 4px;
}

.file-preview-item .file-size {
    font-size: 0.875rem;
    color: #6b7280;
}

.file-preview-item .remove-file {
    color: #ef4444;
    cursor: pointer;
    padding: 8px;
}

.file-preview-item .remove-file:hover {
    color: #dc2626;
}

.progress-item {
    padding: 12px;
    background: #f9fafb;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
}

.progress-item .progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.progress-item .progress-bar-container {
    width: 100%;
    height: 8px;
    background: #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
}

.progress-item .progress-bar {
    height: 100%;
    background: #8B6A45;
    border-radius: 4px;
    transition: width 0.3s ease;
}

.progress-item.success .progress-bar {
    background: #10b981;
}

.progress-item.error .progress-bar {
    background: #ef4444;
}

.progress-item .status-icon {
    width: 20px;
    height: 20px;
}

.progress-item.success .status-icon {
    color: #10b981;
}

.progress-item.error .status-icon {
    color: #ef4444;
}
</style>
