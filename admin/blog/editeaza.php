<?php
/**
 * Editează Post del Blog
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Editează Post';

// Get post ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: lista.php');
    exit;
}

$error = '';
$success = '';
$post = null;

// Get current post data
$conn = get_pdo_connection();
if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);
        $post = $stmt->fetch();
        
        if (!$post) {
            header('Location: lista.php');
            exit;
        }
        
        // Get post tags
        $stmt = $conn->prepare("SELECT tag_id FROM blog_post_tags WHERE post_id = ?");
        $stmt->execute([$id]);
        $post_tags = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
    } catch (PDOException $e) {
        $error = 'Eroare la �ncarcarea postarii.';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $post) {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? '';
    $excerpt = trim($_POST['excerpt'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'draft';
    $published_at = $post['published_at'];
    $tags = $_POST['tags'] ?? [];
    
    // Update published_at if changing to published
    if ($status === 'published' && $post['status'] === 'draft') {
        $published_at = !empty($_POST['published_at']) ? $_POST['published_at'] : date('Y-m-d H:i:s');
    } elseif ($status === 'published' && !empty($_POST['published_at'])) {
        $published_at = $_POST['published_at'];
    } elseif ($status === 'draft') {
        $published_at = null;
    }
    
    if (empty($title)) {
        $error = 'Titlul este obligatoriu.';
    } elseif (empty($slug)) {
        $error = 'Slug-ul este obligatoriu.';
    } elseif (empty($category_id)) {
        $error = 'Veuillez sélectionner une catégorie.';
    } elseif ($status === 'published' && empty($content)) {
        $error = 'Con?inutul este obligatoriu pentru publicare.';
    } else {
        try {
            // Check if slug exists (except current post)
            $stmt = $conn->prepare("SELECT id FROM blog_posts WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, $id]);
            if ($stmt->fetch()) {
                $error = 'Ce slug est déjà utilisé. Veuillez en choisir un autre.';
            } else {
                // Handle image upload
                $featured_image = $post['featured_image'];
                if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = __DIR__ . '/../../assets/images/upload/blog/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    
                    if (in_array($file_extension, $allowed_extensions)) {
                        $file_name = uniqid() . '_' . uniqid() . '.' . $file_extension;
                        $file_path = $upload_dir . $file_name;
                        
                        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $file_path)) {
                            // Delete old image
                            if ($featured_image && file_exists(__DIR__ . '/../../' . $featured_image)) {
                                unlink(__DIR__ . '/../../' . $featured_image);
                            }
                            $featured_image = 'assets/images/upload/blog/' . $file_name;
                        }
                    }
                }
                
                // Update database - store in both language fields for compatibility
                $stmt = $conn->prepare("
                    UPDATE blog_posts 
                    SET slug = ?, title_ro = ?, title_es = ?, content_ro = ?, content_es = ?, 
                        excerpt_ro = ?, excerpt_es = ?, featured_image = ?, category_id = ?, 
                        status = ?, published_at = ?, meta_description_ro = ?, meta_description_es = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $slug,
                    $title,      // Store in RO field
                    $title,      // Store in ES field
                    $content,    // Store in RO field
                    $content,    // Store in ES field
                    $excerpt,    // Store in RO field
                    $excerpt,    // Store in ES field
                    $featured_image,
                    $category_id,
                    $status,
                    $published_at,
                    $meta_description,  // Store in RO field
                    $meta_description,  // Store in ES field
                    $id
                ]);
                
                // Update tags - delete old and insert new
                $stmt = $conn->prepare("DELETE FROM blog_post_tags WHERE post_id = ?");
                $stmt->execute([$id]);
                
                if (!empty($tags) && is_array($tags)) {
                    $stmt_tag = $conn->prepare("INSERT INTO blog_post_tags (post_id, tag_id) VALUES (?, ?)");
                    foreach ($tags as $tag_id) {
                        if (is_numeric($tag_id)) {
                            $stmt_tag->execute([$id, intval($tag_id)]);
                        }
                    }
                }
                
                $success = 'Post mis à jour avec succès.';
                
                // Refresh post data
                $stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
                $stmt->execute([$id]);
                $post = $stmt->fetch();
                
                // Refresh tags
                $stmt = $conn->prepare("SELECT tag_id FROM blog_post_tags WHERE post_id = ?");
                $stmt->execute([$id]);
                $post_tags = $stmt->fetchAll(PDO::FETCH_COLUMN);
            }
        } catch (PDOException $e) {
            error_log("Update error: " . $e->getMessage());
            $error = 'Erreur lors de la mise à jour du post.';
        }
    }
}

// Get categories
$categories = [];
$conn_mysqli = get_db_connection();
if ($conn_mysqli) {
    $result = $conn_mysqli->query("SELECT id, name_es FROM blog_categories WHERE is_active = 1 ORDER BY name_es");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    $conn_mysqli->close();
}

// Get tags
$tags_list = [];
$conn_mysqli = get_db_connection();
if ($conn_mysqli) {
    $result = $conn_mysqli->query("SELECT id, name_es FROM blog_tags ORDER BY name_es");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $tags_list[] = $row;
        }
    }
    $conn_mysqli->close();
}

include __DIR__ . '/../includes/header.php';
?>

<!-- TinyMCE CDN - Free Community Key -->
<script src="https://cdn.tiny.cloud/1/qagffr3pkuv17a8on1afax661irst1hbr4e6tbv888sz91jc/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<!-- Edit Post Form -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Editează Post</h2>
            <p class="text-gray-600 mt-1">Modifica?i art icolul de blog</p>
        </div>
        <div class="flex space-x-3">
            <a href="preview.php?id=<?php echo $id; ?>" target="_blank" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                👁 Aperçu
            </a>
            <a href="lista.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                ← Înapoi
            </a>
        </div>
    </div>
    
    <!-- Messages -->
    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>
    
    <!-- Form -->
    <form method="POST" enctype="multipart/form-data" id="blogForm" class="bg-white rounded-lg shadow-sm">
        <div class="p-6 space-y-6">
            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                    Titlu <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="title" 
                       name="title" 
                       required
                       value="<?php echo htmlspecialchars($post['title_es'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                       placeholder="Titlu de l'article">
            </div>
            
            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                    Slug (URL) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="slug" 
                       name="slug" 
                       required
                       value="<?php echo htmlspecialchars($post['slug'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                       placeholder="mon-article-exemple">
            </div>
            
            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                    Con?inut <span class="text-red-500">*</span>
                </label>
                <textarea id="content" 
                          name="content" 
                          class="tinymce-editor"><?php echo htmlspecialchars($post['content_es'] ?? ''); ?></textarea>
            </div>
            
            <!-- Excerpt -->
            <div>
                <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-2">
                    Extras <span class="text-gray-500">(max. 500 caractères)</span>
                </label>
                <textarea id="excerpt" 
                          name="excerpt" 
                          rows="3"
                          maxlength="500"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                          placeholder="Bref résumé de l'article..."><?php echo htmlspecialchars($post['excerpt_es'] ?? ''); ?></textarea>
                <p class="text-sm text-gray-500 mt-1">
                    <span id="excerpt_count">0</span>/500 caractères
                </p>
            </div>
            
            <!-- Descriere Meta -->
            <div>
                <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">
                    Descriere Meta (SEO) <span class="text-gray-500">(max. 160 caractères)</span>
                </label>
                <textarea id="meta_description" 
                          name="meta_description" 
                          rows="2"
                          maxlength="160"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                          placeholder="Description pour les moteurs de recherche..."><?php echo htmlspecialchars($post['meta_description_es'] ?? ''); ?></textarea>
                <p class="text-sm text-gray-500 mt-1">
                    <span id="meta_count">0</span>/160 caractères
                </p>
            </div>
            
            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Catégorie <span class="text-red-500">*</span>
                </label>
                <select id="category_id" 
                        name="category_id" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                    <option value="">Sélectionnez une catégorie...</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo ($post['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name_es']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Tags -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tags
                </label>
                <div class="border border-gray-300 rounded-lg p-4 space-y-2 max-h-48 overflow-y-auto">
                    <?php foreach ($tags_list as $tag): ?>
                    <label class="flex items-center">
                        <input type="checkbox" 
                               name="tags[]" 
                               value="<?php echo $tag['id']; ?>"
                               <?php echo (in_array($tag['id'], $post_tags)) ? 'checked' : ''; ?>
                               class="w-4 h-4 text-accent bg-gray-100 border-gray-300 rounded focus:ring-accent">
                        <span class="ml-2 text-sm text-gray-700"><?php echo htmlspecialchars($tag['name_es']); ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Featured Image -->
            <div>
                <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-2">
                    Image à la une
                </label>
                <?php if (!empty($post['featured_image'])): ?>
                <div class="mb-3">
                    <img src="/<?php echo htmlspecialchars($post['featured_image']); ?>" alt="Current Image" class="max-w-xs rounded-lg shadow">
                    <p class="text-sm text-gray-500 mt-1">Imagine curenta</p>
                </div>
                <?php endif; ?>
                <input type="file" 
                       id="featured_image" 
                       name="featured_image" 
                       accept="image/*"
                       onchange="previewImage(this)"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Formats autorisés: JPG, PNG, GIF, WEBP. Laisser vide pour conserver l'Imagine curenta.</p>
                <div id="imagePreview" class="mt-3 hidden">
                    <img id="preview" src="" alt="Preview" class="max-w-xs rounded-lg shadow">
                </div>
            </div>
            
            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                    Status
                </label>
                <select id="status" 
                        name="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                        onchange="togglePublishedDate(this.value)">
                    <option value="draft" <?php echo ($post['status'] === 'draft') ? 'selected' : ''; ?>>Ciorna</option>
                    <option value="published" <?php echo ($post['status'] === 'published') ? 'selected' : ''; ?>>Publié</option>
                </select>
            </div>
            
            <!-- Published Date -->
            <div id="publishedDateField" style="display: none;">
                <label for="published_at" class="block text-sm font-medium text-gray-700 mb-2">
                    Data publicarii
                </label>
                <input type="datetime-local" 
                       id="published_at" 
                       name="published_at" 
                       value="<?php echo $post['published_at'] ? date('Y-m-d\TH:i', strtotime($post['published_at'])) : ''; ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Lasa?i gol pentru a folosi data ?i ora curente</p>
            </div>
        </div>
        
        <!-- Form Footer -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end items-center">
            <div class="flex space-x-3">
                <a href="lista.php" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Anulare
                </a>
                <button type="submit" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                    Mettre à jour
                </button>
            </div>
        </div>
    </form>
</div>

<script>
// Initialize TinyMCE
tinymce.init({
    selector: '.tinymce-editor',
    height: 400,
    menubar: false,
    language: 'fr_FR',
    plugins: 'link image code lists',
    toolbar: 'bold italic underline strikethrough | alignleft aligncenter alignright | bullist numlist | link image | code',
    content_css: '/assets/css/styles.css',
    images_upload_url: 'upload-image.php',
    automatic_uploads: true,
    images_upload_handler: function (blobInfo, success, failure) {
        let formData = new FormData();
        formData.append('file', blobInfo.blob(), blobInfo.filename());
        
        fetch('upload-image.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                success(result.location);
            } else {
                failure('Error: ' + result.error);
            }
        })
        .catch(() => {
            failure('Erreur lors du téléchargement de l\'image');
        });
    }
});

// Character counters
function updateCounter(textareaId, counterId) {
    const textarea = document.getElementById(textareaId);
    const counter = document.getElementById(counterId);
    if (textarea && counter) {
        counter.textContent = textarea.value.length;
    }
}

['excerpt', 'meta_description'].forEach(id => {
    const textarea = document.getElementById(id);
    if (textarea) {
        updateCounter(id, id + '_count');
        textarea.addEventListener('input', function() {
            updateCounter(id, id + '_count');
        });
    }
});

// Toggle published date field
function togglePublishedDate(status) {
    const field = document.getElementById('publishedDateField');
    field.style.display = status === 'published' ? 'block' : 'none';
}

// Initialize on page load
togglePublishedDate(document.getElementById('status').value);

// Image preview
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const img = document.getElementById('preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

