<?php
/**
 * Gestionar Tag-uri del Blog
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Tag-uri del Blog';

$error = '';
$success = '';

// Handle merge tags
if (isset($_POST['merge_tags']) && isset($_POST['source_tag']) && isset($_POST['target_tag'])) {
    $source_id = intval($_POST['source_tag']);
    $target_id = intval($_POST['target_tag']);
    
    if ($source_id === $target_id) {
        $error = 'No puedes fusionar una etiqueta consigo misma.';
    } else {
        $conn = get_pdo_connection();
        
        if ($conn) {
            try {
                // Move all post associations from source to target
                $stmt = $conn->prepare("
                    UPDATE IGNORE blog_post_tags 
                    SET tag_id = ? 
                    WHERE tag_id = ?
                ");
                $stmt->execute([$target_id, $source_id]);
                
                // Delete duplicate associations
                $stmt = $conn->prepare("
                    DELETE FROM blog_post_tags 
                    WHERE tag_id = ?
                ");
                $stmt->execute([$source_id]);
                
                // Delete source tag
                $stmt = $conn->prepare("DELETE FROM blog_tags WHERE id = ?");
                $stmt->execute([$source_id]);
                
                $success = 'Tag-uri fusionadas correctamente.';
            } catch (PDOException $e) {
                error_log("Merge error: " . $e->getMessage());
                $error = 'Eroare la fusionar tag-urile.';
            }
        }
    }
}

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            // Delete tag (cascade will handle post_tags)
            $stmt = $conn->prepare("DELETE FROM blog_tags WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Etiqueta eliminada correctamente.";
        } catch (PDOException $e) {
            error_log("Delete error: " . $e->getMessage());
            $error = "Eroare la eliminar tag-ul.";
        }
    }
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['merge_tags'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name_ro = trim($_POST['name_ro'] ?? '');
    $name_es = trim($_POST['name_es'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    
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
                    $stmt = $conn->prepare("SELECT id FROM blog_tags WHERE slug = ? AND id != ?");
                    $stmt->execute([$slug, $id]);
                } else {
                    $stmt = $conn->prepare("SELECT id FROM blog_tags WHERE slug = ?");
                    $stmt->execute([$slug]);
                }
                
                if ($stmt->fetch()) {
                    $error = 'Este slug ya está en uso.';
                } else {
                    if ($id > 0) {
                        // Update
                        $stmt = $conn->prepare("
                            UPDATE blog_tags 
                            SET slug = ?, name_ro = ?, name_es = ?
                            WHERE id = ?
                        ");
                        $stmt->execute([$slug, $name_ro, $name_es, $id]);
                        $success = 'Etiqueta actualizada correctamente.';
                    } else {
                        // Insert
                        $stmt = $conn->prepare("
                            INSERT INTO blog_tags (slug, name_ro, name_es)
                            VALUES (?, ?, ?)
                        ");
                        $stmt->execute([$slug, $name_ro, $name_es]);
                        $success = 'Etiqueta agregada correctamente.';
                    }
                }
            } catch (PDOException $e) {
                error_log("Tag error: " . $e->getMessage());
                $error = 'Eroare la guardar tag-ul.';
            }
        }
    }
}

// Get all tags with post count
$tags = [];
$conn = get_pdo_connection();
if ($conn) {
    try {
        $stmt = $conn->query("
            SELECT bt.*, COUNT(bpt.post_id) as post_count
            FROM blog_tags bt
            LEFT JOIN blog_post_tags bpt ON bt.id = bpt.tag_id
            GROUP BY bt.id
            ORDER BY bt.name_es
        ");
        $tags = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Query error: " . $e->getMessage());
    }
}

// Get tag for editing if ID is set
$edit_tag = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    foreach ($tags as $tag) {
        if ($tag['id'] == $edit_id) {
            $edit_tag = $tag;
            break;
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Tags Management -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Tag-uri del Blog</h2>
            <p class="text-gray-600 mt-1">Gestiona tag-urile para clasificar tus posts</p>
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
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add/Edit Tag Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <?php echo $edit_tag ? 'Editează Etiqueta' : 'Adaugă Nouă Etiqueta'; ?>
                </h3>
                
                <form method="POST" class="space-y-4">
                    <?php if ($edit_tag): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_tag['id']; ?>">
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
                                   value="<?php echo htmlspecialchars($edit_tag['name_ro'] ?? ''); ?>"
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
                                   value="<?php echo htmlspecialchars($edit_tag['name_es'] ?? ''); ?>"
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
                               value="<?php echo htmlspecialchars($edit_tag['slug'] ?? ''); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                        <p class="text-sm text-gray-500 mt-1">Se genera automáticamente del nombre Franceza si se deja vacío</p>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-3">
                        <?php if ($edit_tag): ?>
                        <a href="tags.php" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                            Anulează
                        </a>
                        <?php endif; ?>
                        <button type="submit" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                            <?php echo $edit_tag ? 'Actualizar' : 'Adaugă'; ?> Etiqueta
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Merge Tags Tool -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Fusionar Tag-uri</h3>
                <p class="text-sm text-gray-600 mb-4">
                    Fusiona dos etiquetas moviendo todos los posts de una etiqueta a otra.
                </p>
                
                <form method="POST" class="space-y-4" onsubmit="return confirmMerge()">
                    <div>
                        <label for="source_tag" class="block text-sm font-medium text-gray-700 mb-2">
                            Etiqueta origen (se eliminará)
                        </label>
                        <select id="source_tag" 
                                name="source_tag" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                            <option value="">Selecteazăr...</option>
                            <?php foreach ($tags as $tag): ?>
                            <option value="<?php echo $tag['id']; ?>">
                                <?php echo htmlspecialchars($tag['name_es']); ?> (<?php echo $tag['post_count']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="text-center text-gray-400">
                        ↓ fusionar en ↓
                    </div>
                    
                    <div>
                        <label for="target_tag" class="block text-sm font-medium text-gray-700 mb-2">
                            Etiqueta destino (se mantendrá)
                        </label>
                        <select id="target_tag" 
                                name="target_tag" 
                                required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                            <option value="">Selecteazăr...</option>
                            <?php foreach ($tags as $tag): ?>
                            <option value="<?php echo $tag['id']; ?>">
                                <?php echo htmlspecialchars($tag['name_es']); ?> (<?php echo $tag['post_count']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <button type="submit" 
                            name="merge_tags" 
                            class="w-full bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition-colors">
                        Fusionar Tag-uri
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Tags List -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <?php if (empty($tags)): ?>
        <div class="p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-600 mb-2">Nu există etiquetas</h3>
            <p class="text-gray-500">Agrega tu primera etiqueta usando el formulario arriba</p>
        </div>
        <?php else: ?>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nume</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Postări</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acțiuni</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($tags as $tag): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">
                            <?php echo htmlspecialchars($tag['name_es']); ?>
                        </div>
                        <div class="text-xs text-gray-500">
                            RO: <?php echo htmlspecialchars($tag['name_ro']); ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($tag['slug']); ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            <?php echo $tag['post_count']; ?> post(s)
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="?edit=<?php echo $tag['id']; ?>" 
                           class="text-blue-600 hover:text-blue-900" 
                           title="Editează">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <a href="?delete=<?php echo $tag['id']; ?>" 
                           class="text-red-600 hover:text-red-900" 
                           title="Șterge"
                           onclick="return confirmDelete('¿Estás seguro de eliminar esta etiqueta? Se eliminará de todos los posts asociados.');">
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

// Confirm merge
function confirmMerge() {
    const sourceSelect = document.getElementById('source_tag');
    const targetSelect = document.getElementById('target_tag');
    const sourceName = sourceSelect.options[sourceSelect.selectedIndex].text;
    const targetName = targetSelect.options[targetSelect.selectedIndex].text;
    
    return confirm(`¿Estás seguro de fusionar "${sourceName}" en "${targetName}"?\n\nLa etiqueta origen será eliminada y todos sus posts se moverán a tag-ul destino.`);
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
