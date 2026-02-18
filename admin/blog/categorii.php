<?php
/**
 * Gestionar Categories del Blog
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Categories del Blog';

$error = '';
$success = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            // Check if category is used in posts
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM blog_posts WHERE category_id = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                $error = "No se puede eliminar categoria porque está siendo usada en {$result['count']} post(s).";
            } else {
                $stmt = $conn->prepare("DELETE FROM blog_categories WHERE id = ?");
                $stmt->execute([$id]);
                $success = "Categorie eliminada correctamente.";
            }
        } catch (PDOException $e) {
            error_log("Delete error: " . $e->getMessage());
            $error = "Eroare la eliminar categoria.";
        }
    }
}

// Handle toggle active
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            $stmt = $conn->prepare("UPDATE blog_categories SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Status de categoria actualizado.";
        } catch (PDOException $e) {
            error_log("Toggle error: " . $e->getMessage());
            $error = "Eroare la actualizar categoria.";
        }
    }
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name_ro = trim($_POST['name_ro'] ?? '');
    $name_es = trim($_POST['name_es'] ?? '');
    $description_ro = trim($_POST['description_ro'] ?? '');
    $description_es = trim($_POST['description_es'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Auto-generate slug if empty
    if (empty($slug) && !empty($name_es)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name_es), '-'));
    }
    
    if (empty($name_ro) || empty($name_es)) {
        $error = 'Los nombres en ambos idiomas son obligatorios.';
    } elseif (empty($slug)) {
        $error = 'El slug es obligatorio.';
    } else {
        $conn = get_pdo_connection();
        
        if ($conn) {
            try {
                // Check if slug exists
                if ($id > 0) {
                    $stmt = $conn->prepare("SELECT id FROM blog_categories WHERE slug = ? AND id != ?");
                    $stmt->execute([$slug, $id]);
                } else {
                    $stmt = $conn->prepare("SELECT id FROM blog_categories WHERE slug = ?");
                    $stmt->execute([$slug]);
                }
                
                if ($stmt->fetch()) {
                    $error = 'Este slug ya está en uso.';
                } else {
                    if ($id > 0) {
                        // Update
                        $stmt = $conn->prepare("
                            UPDATE blog_categories 
                            SET slug = ?, name_ro = ?, name_es = ?, description_ro = ?, description_es = ?, is_active = ?
                            WHERE id = ?
                        ");
                        $stmt->execute([$slug, $name_ro, $name_es, $description_ro, $description_es, $is_active, $id]);
                        $success = 'Categorie actualizada correctamente.';
                    } else {
                        // Insert
                        $stmt = $conn->prepare("
                            INSERT INTO blog_categories (slug, name_ro, name_es, description_ro, description_es, is_active)
                            VALUES (?, ?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([$slug, $name_ro, $name_es, $description_ro, $description_es, $is_active]);
                        $success = 'Categorie agregada correctamente.';
                    }
                }
            } catch (PDOException $e) {
                error_log("Category error: " . $e->getMessage());
                $error = 'Eroare la guardar categoria.';
            }
        }
    }
}

// Get all categories with post count
$categories = [];
$conn = get_pdo_connection();
if ($conn) {
    try {
        $stmt = $conn->query("
            SELECT bc.*, COUNT(bp.id) as post_count
            FROM blog_categories bc
            LEFT JOIN blog_posts bp ON bc.id = bp.category_id
            GROUP BY bc.id
            ORDER BY bc.name_es
        ");
        $categories = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Query error: " . $e->getMessage());
    }
}

// Get category for editing if ID is set
$edit_category = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    foreach ($categories as $cat) {
        if ($cat['id'] == $edit_id) {
            $edit_category = $cat;
            break;
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Categories Management -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Categories del Blog</h2>
            <p class="text-gray-600 mt-1">Gestiona las categorías para organizar tus posts</p>
        </div>
        <a href="lista.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            ← Înapoi a Postări
        </a>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative alert-auto-hide">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative alert-auto-hide">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <!-- Add/Edit Category Form -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <?php echo $edit_category ? 'Editează Categorie' : 'Adaugă Nouă Categorie'; ?>
        </h3>
        
        <form method="POST" class="space-y-4">
            <?php if ($edit_category): ?>
            <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
            <?php endif; ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Name RO -->
                <div>
                    <label for="name_ro" class="block text-sm font-medium text-gray-700 mb-2">
                        Nume (Română) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name_ro" 
                           name="name_ro" 
                           required
                           value="<?php echo htmlspecialchars($edit_category['name_ro'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                </div>
                
                <!-- Name ES -->
                <div>
                    <label for="name_es" class="block text-sm font-medium text-gray-700 mb-2">
                        Nume (Franceză) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           id="name_es" 
                           name="name_es" 
                           required
                           value="<?php echo htmlspecialchars($edit_category['name_es'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                </div>
            </div>
            
            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                    Slug <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="slug" 
                       name="slug" 
                       value="<?php echo htmlspecialchars($edit_category['slug'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Se genera automáticamente del nombre Franceza si se deja vacío</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Description RO -->
                <div>
                    <label for="description_ro" class="block text-sm font-medium text-gray-700 mb-2">
                        Descriere (Română)
                    </label>
                    <textarea id="description_ro" 
                              name="description_ro" 
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"><?php echo htmlspecialchars($edit_category['description_ro'] ?? ''); ?></textarea>
                </div>
                
                <!-- Description ES -->
                <div>
                    <label for="description_es" class="block text-sm font-medium text-gray-700 mb-2">
                        Descriere (Franceză)
                    </label>
                    <textarea id="description_es" 
                              name="description_es" 
                              rows="3"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"><?php echo htmlspecialchars($edit_category['description_es'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <!-- Active Checkbox -->
            <div class="flex items-center">
                <input type="checkbox" 
                       id="is_active" 
                       name="is_active" 
                       <?php echo (!isset($edit_category) || $edit_category['is_active']) ? 'checked' : ''; ?>
                       class="w-4 h-4 text-accent bg-gray-100 border-gray-300 rounded focus:ring-accent">
                <label for="is_active" class="ml-2 block text-sm text-gray-700">
                    Categorie Activa
                </label>
            </div>
            
            <!-- Form Actions -->
            <div class="flex justify-end space-x-3">
                <?php if ($edit_category): ?>
                <a href="categorii.php" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Anulează
                </a>
                <?php endif; ?>
                <button type="submit" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                    <?php echo $edit_category ? 'Actualizar' : 'Adaugă'; ?> Categorie
                </button>
            </div>
        </form>
    </div>
    
    <!-- Categories List -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <?php if (empty($categories)): ?>
        <div class="p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-600 mb-2">Nu există categorías</h3>
            <p class="text-gray-500">Agrega tu primera categoría usando el formulario arriba</p>
        </div>
        <?php else: ?>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nume</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Postări</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acțiuni</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($categories as $category): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">
                            <?php echo htmlspecialchars($category['name_es']); ?>
                        </div>
                        <div class="text-xs text-gray-500">
                            RO: <?php echo htmlspecialchars($category['name_ro']); ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($category['slug']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo $category['post_count']; ?> post(s)
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <?php if ($category['is_active']): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Activa
                            </span>
                        <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Inactiva
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="?edit=<?php echo $category['id']; ?>" 
                           class="text-blue-600 hover:text-blue-900" 
                           title="Editează">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <a href="?toggle=<?php echo $category['id']; ?>" 
                           class="text-yellow-600 hover:text-yellow-900" 
                           title="<?php echo $category['is_active'] ? 'Desactivar' : 'Activar'; ?>">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                        </a>
                        <a href="?delete=<?php echo $category['id']; ?>" 
                           class="text-red-600 hover:text-red-900" 
                           title="Șterge"
                           onclick="return confirmDelete('¿Estás seguro de eliminar esta categoría?');">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
// Auto-generate slug from Spanish name
document.getElementById('name_es').addEventListener('input', function() {
    const slugField = document.getElementById('slug');
    if (slugField.value === '' || slugField.dataset.autogenerated === 'true') {
        const slug = this.value
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        slugField.value = slug;
        slugField.dataset.autogenerated = 'true';
    }
});

document.getElementById('slug').addEventListener('input', function() {
    if (this.value !== '') {
        this.dataset.autogenerated = 'false';
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
