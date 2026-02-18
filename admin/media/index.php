<?php
/**
 * Media Library - Main Interface
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Biblioteca Multimedia';
$conn = get_pdo_connection();

// Available folders
$folders = ['all' => 'Todas', 'blog' => 'Blog', 'services' => 'Servicii', 'gallery' => 'Galería', 'members' => 'Equipo', 'news' => 'Noticias', 'partners' => 'Socios'];
$file_types = ['all' => 'Todos', 'images' => 'Imágenes', 'documents' => 'Documentos'];
$date_ranges = ['all' => 'Oricând', 'week' => 'Săptămâna aceasta', 'month' => 'Luna aceasta'];
$sort_options = ['newest' => 'Cele mai recente', 'oldest' => 'Cele mai vechi', 'name_asc' => 'Nume A-Z', 'name_desc' => 'Nume Z-A', 'size' => 'Dimensiune'];

include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid px-4 py-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Biblioteca Multimedia</h1>
            <p class="text-gray-600 mt-1">Gestiona todas tus imágenes y archivos</p>
        </div>
        <button id="btn-upload" class="bg-[#8B6A45] hover:bg-[#6d5436] text-white px-6 py-3 rounded-lg transition-colors flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            Încarcă Fișiers
        </button>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Caută</label>
                <input type="text" id="search-input" placeholder="Caută por nombre o texto alternativo..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
            </div>

            <!-- Folder Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Carpeta</label>
                <select id="filter-folder" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                    <?php foreach ($folders as $key => $value): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- File Type Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                <select id="filter-type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                    <?php foreach ($file_types as $key => $value): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Date Range Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Dată</label>
                <select id="filter-date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                    <?php foreach ($date_ranges as $key => $value): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Sort and Actions -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mt-4 pt-4 border-t gap-4">
            <div class="flex items-center gap-4">
                <label class="text-sm font-medium text-gray-700">Ordenar:</label>
                <select id="sort-select" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                    <?php foreach ($sort_options as $key => $value): ?>
                        <option value="<?php echo $key; ?>"><?php echo $value; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Bulk Actions -->
            <div id="bulk-actions" class="hidden items-center gap-3">
                <span id="selected-count" class="text-sm text-gray-600"></span>
                <button id="bulk-move" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Mover Selecteazădos
                </button>
                <button id="bulk-delete" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                    Șterge Selecteazădos
                </button>
                <button id="deselect-all" class="px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                    Deseleccionar
                </button>
            </div>
        </div>
    </div>

    <!-- Media Grid -->
    <div id="media-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <!-- Files will be loaded here via JavaScript -->
    </div>

    <!-- Loading State -->
    <div id="loading-state" class="text-center py-12">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-[#8B6A45]"></div>
        <p class="text-gray-600 mt-4">Cargando archivos...</p>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="hidden text-center py-12">
        <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <h3 class="text-xl font-semibold text-gray-700 mt-4">No se encontraron archivos</h3>
        <p class="text-gray-500 mt-2">Prueba ajustar tus filtros o sube nuevos archivos.</p>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="flex justify-center items-center gap-2 mt-8 hidden">
        <button id="prev-page" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            Anterior
        </button>
        <div id="page-numbers" class="flex gap-2"></div>
        <button id="next-page" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
            Siguiente
        </button>
    </div>
</div>

<!-- Upload Modal -->
<?php include __DIR__ . '/modal-upload.php'; ?>

<!-- Edit Modal -->
<div id="edit-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Editează Fișier</h3>
                <button id="close-edit-modal" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        <div class="p-6">
            <input type="hidden" id="edit-file-id">
            
            <!-- Preview -->
            <div class="mb-6">
                <img id="edit-preview" src="" alt="" class="max-w-full h-auto rounded-lg mx-auto" style="max-height: 300px;">
            </div>

            <!-- Filename -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nume dfișierul</label>
                <input type="text" id="edit-filename" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Sin extensión. Se agregará automáticamente.</p>
            </div>

            <!-- Folder -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Carpeta</label>
                <select id="edit-folder" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                    <option value="blog">Blog</option>
                    <option value="services">Servicii</option>
                    <option value="gallery">Galería</option>
                    <option value="members">Equipo</option>
                    <option value="news">Noticias</option>
                    <option value="partners">Socios</option>
                </select>
            </div>

            <!-- Alt Text RO -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Text alternativo (Română)</label>
                <input type="text" id="edit-alt-ro" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent" placeholder="Descriere în română...">
            </div>

            <!-- Alt Text ES -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Text alternativo (Franceză)</label>
                <input type="text" id="edit-alt-es" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent" placeholder="Descriere în Franceză...">
            </div>

            <!-- Actions -->
            <div class="flex gap-3">
                <button id="save-edit" class="flex-1 bg-[#8B6A45] hover:bg-[#6d5436] text-white px-6 py-3 rounded-lg transition-colors">
                    Salvează Cambios
                </button>
                <button id="cancel-edit" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                    Anulează
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Modal (Lightbox) -->
<div id="view-modal" class="hidden fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4">
    <button id="close-view-modal" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
    <div class="max-w-7xl max-h-full">
        <img id="view-image" src="" alt="" class="max-w-full max-h-[90vh] h-auto rounded-lg">
    </div>
</div>

<!-- Bulk Move Modal -->
<div id="bulk-move-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Mover archivos seleccionados</h3>
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Selecteazăr carpeta de destino</label>
            <select id="bulk-move-folder" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#8B6A45] focus:border-transparent">
                <option value="blog">Blog</option>
                <option value="services">Servicii</option>
                <option value="gallery">Galería</option>
                <option value="members">Equipo</option>
                <option value="news">Noticias</option>
                <option value="partners">Socios</option>
            </select>
        </div>
        <div class="flex gap-3">
            <button id="confirm-bulk-move" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-colors">
                Mover
            </button>
            <button id="cancel-bulk-move" class="px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                Anulează
            </button>
        </div>
    </div>
</div>

<!-- Toast Notifications -->
<div id="toast-container" class="fixed bottom-4 right-4 z-50 space-y-2"></div>

<script src="media.js"></script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
