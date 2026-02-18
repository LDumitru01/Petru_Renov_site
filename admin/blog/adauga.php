<?php
/**
 * Ad augă Post del Blog
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Adaugă Nou Post';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? '';
    $excerpt = trim($_POST['excerpt'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? 'draft';
    $published_at = ($status === 'published' && !empty($_POST['published_at'])) ? $_POST['published_at'] : null;
    $tags = $_POST['tags'] ?? [];
    
    // Auto-generate slug if empty
    if (empty($slug) && !empty($title)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    }
    
    // Validation
    if (empty($title)) {
        $error = 'Titlul este obligatoriu.';
    } elseif (empty($slug)) {
        $error = 'Slug-ul este obligatoriu.';
    } elseif (empty($category_id)) {
        $error = 'Trebuie să selectați o categorie.';
    } elseif ($status === 'published' && empty($content)) {
        $error = 'Conținutul este obligatoriu pentru publicare.';
    } else {
        $conn = get_pdo_connection();
        
        if ($conn) {
            try {
                // Check if slug exists
                $stmt = $conn->prepare("SELECT id FROM blog_posts WHERE slug = ?");
                $stmt->execute([$slug]);
                if ($stmt->fetch()) {
                    $error = 'Acest slug este deja folosit. Vă rugăm să alegeți altul.';
                } else {
                    // Handle image upload
                    $featured_image = '';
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
                                $featured_image = 'assets/images/upload/blog/' . $file_name;
                            }
                        }
                    }
                    
                    // Set published_at if publishing
                    if ($status === 'published' && !$published_at) {
                        $published_at = date('Y-m-d H:i:s');
                    }
                    
                    // Get current user ID
                    $author_id = $_SESSION['user_id'] ?? 1;
                    
                    // Insert into database - store in both language fields for compatibility
                    $stmt = $conn->prepare("
                        INSERT INTO blog_posts (slug, title_ro, title_es, content_ro, content_es, 
                                               excerpt_ro, excerpt_es, featured_image, category_id, 
                                               status, author_id, published_at, meta_description_ro, meta_description_es)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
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
                        $author_id,
                        $published_at,
                        $meta_description,  // Store in RO field
                        $meta_description   // Store in ES field
                    ]);
                    
                    $post_id = $conn->lastInsertId();
                    
                    // Insert tags
                    if (!empty($tags) && is_array($tags)) {
                        $stmt_tag = $conn->prepare("INSERT INTO blog_post_tags (post_id, tag_id) VALUES (?, ?)");
                        foreach ($tags as $tag_id) {
                            if (is_numeric($tag_id)) {
                                $stmt_tag->execute([$post_id, intval($tag_id)]);
                            }
                        }
                    }
                    
                    header('Location: lista.php?success=1');
                    exit;
                }
            } catch (PDOException $e) {
                error_log("Insert error: " . $e->getMessage());
                $error = 'Eroare la salvarea postării. Vă rugăm să încercați din nou.';
            }
        } else {
            $error = 'Eroare de conexiune la baza de date.';
        }
    }
}

// Get categories
$categories = [];
$conn = get_db_connection();
if ($conn) {
    $result = $conn->query("SELECT id, name_es FROM blog_categories WHERE is_active = 1 ORDER BY name_es");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }
    $conn->close();
}

// Get tags
$tags_list = [];
$conn = get_db_connection();
if ($conn) {
    $result = $conn->query("SELECT id, name_es FROM blog_tags ORDER BY name_es");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $tags_list[] = $row;
        }
    }
    $conn->close();
}

// Include header
include __DIR__ . '/../includes/header.php';
?>

<!-- TinyMCE CDN - Free Community Key -->
<script src="https://cdn.tiny.cloud/1/qagffr3pkuv17a8on1afax661irst1hbr4e6tbv888sz91jc/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>

<!-- Add Post Form -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Adaugă Nou Post</h2>
            <p class="text-gray-600 mt-1">Completați formularul pentru a adăuga un articol de blog</p>
        </div>
        <a href="lista.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            ← Înapoi
        </a>
    </div>
    
    <!-- Error Message -->
    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
        <?php echo htmlspecialchars($error); ?>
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
                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                       placeholder="Titlul articolului">
            </div>
            
            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                    Slug (URL) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="slug" 
                       name="slug" 
                       value="<?php echo htmlspecialchars($_POST['slug'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                       placeholder="mon-article-exemple">
                <p class="text-sm text-gray-500 mt-1">Généré automatiquement du titre si laissé vide</p>
            </div>
            
            <!-- Content -->
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                    Con?inut <span class="text-red-500">*</span>
                </label>
                <textarea id="content" 
                          name="content" 
                          class="tinymce-editor"><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>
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
                          placeholder="Bref résumé de l'article..."><?php echo htmlspecialchars($_POST['excerpt'] ?? ''); ?></textarea>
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
                          placeholder="Description pour les moteurs de recherche..."><?php echo htmlspecialchars($_POST['meta_description'] ?? ''); ?></textarea>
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
                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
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
                               <?php echo (isset($_POST['tags']) && in_array($tag['id'], $_POST['tags'])) ? 'checked' : ''; ?>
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
                <input type="file" 
                       id="featured_image" 
                       name="featured_image" 
                       accept="image/*"
                       onchange="previewImage(this)"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Formats autorisés: JPG, PNG, GIF, WEBP</p>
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
                    <option value="draft" <?php echo (!isset($_POST['status']) || $_POST['status'] === 'draft') ? 'selected' : ''; ?>>Ciorna</option>
                    <option value="published" <?php echo (isset($_POST['status']) && $_POST['status'] === 'published') ? 'selected' : ''; ?>>Publié</option>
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
                       value="<?php echo $_POST['published_at'] ?? ''; ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Lasa?i gol pentru a folosi data ?i ora curente</p>
            </div>
        </div>
        
        <!-- Form Footer -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-between items-center">
            <button type="button" 
                    onclick="saveDraft()" 
                    class="text-gray-600 hover:text-gray-800 text-sm">
                💾 Salveaza Ciorna local
            </button>
            <div class="flex space-x-3">
                <a href="lista.php" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Anulare
                </a>
                <button type="submit" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                    Salveaza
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

// Auto-generate slug from title
document.getElementById('title').addEventListener('input', function() {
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

// Auto-save to localStorage
function saveDraft() {
    const formData = {
        title: document.getElementById('title').value,
        slug: document.getElementById('slug').value,
        content: tinymce.get('content').getContent(),
        excerpt: document.getElementById('excerpt').value,
        meta_description: document.getElementById('meta_description').value,
        category_id: document.getElementById('category_id').value,
        timestamp: new Date().toISOString()
    };
    
    localStorage.setItem('blog_draft', JSON.stringify(formData));
    alert('Ciorna enregistré localement');
}

// Load draft on page load
window.addEventListener('load', function() {
    const draft = localStorage.getItem('blog_draft');
    if (draft && confirm('Un Ciorna a été trouvé. Voulez-vous le charger?')) {
        const data = JSON.parse(draft);
        document.getElementById('title').value = data.title || '';
        document.getElementById('slug').value = data.slug || '';
        document.getElementById('excerpt').value = data.excerpt || '';
        document.getElementById('meta_description').value = data.meta_description || '';
        document.getElementById('category_id').value = data.category_id || '';
        
        // Set TinyMCE content after editors are initialized
        setTimeout(function() {
            tinymce.get('content').setContent(data.content || '');
        }, 500);
    }
});

// Clear draft on successful submit
document.getElementById('blogForm').addEventListener('submit', function() {
    localStorage.removeItem('blog_draft');
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

