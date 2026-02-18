<?php
/**
 * Preview Post del Blog
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

// Get post ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: lista.php');
    exit;
}

// Get language
$lang = isset($_GET['lang']) && in_array($_GET['lang'], ['ro', 'es']) ? $_GET['lang'] : 'es';

// Get post data
$post = null;
$category = null;
$tags = [];

$conn = get_pdo_connection();
if ($conn) {
    try {
        // Get post
        $stmt = $conn->prepare("
            SELECT bp.*, 
                   bc.name_ro as category_name_ro,
                   bc.name_es as category_name_es,
                   au.username as author_name
            FROM blog_posts bp
            LEFT JOIN blog_categories bc ON bp.category_id = bc.id
            LEFT JOIN admin_users au ON bp.author_id = au.id
            WHERE bp.id = ?
        ");
        $stmt->execute([$id]);
        $post = $stmt->fetch();
        
        if (!$post) {
            header('Location: lista.php');
            exit;
        }
        
        // Get tags
        $stmt = $conn->prepare("
            SELECT bt.name_ro, bt.name_es
            FROM blog_tags bt
            INNER JOIN blog_post_tags bpt ON bt.id = bpt.tag_id
            WHERE bpt.post_id = ?
            ORDER BY bt.name_es
        ");
        $stmt->execute([$id]);
        $tags = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        header('Location: lista.php');
        exit;
    }
}

$page_title = 'Vista Previa: ' . ($lang === 'ro' ? $post['title_ro'] : $post['title_es']);
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Petru Renov</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .content-body {
            line-height: 1.8;
        }
        .content-body h1, .content-body h2, .content-body h3 {
            font-weight: bold;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }
        .content-body h1 { font-size: 2rem; }
        .content-body h2 { font-size: 1.5rem; }
        .content-body h3 { font-size: 1.25rem; }
        .content-body p {
            margin-bottom: 1rem;
        }
        .content-body ul, .content-body ol {
            margin-left: 2rem;
            margin-bottom: 1rem;
        }
        .content-body ul {
            list-style-type: disc;
        }
        .content-body ol {
            list-style-type: decimal;
        }
        .content-body img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            margin: 1.5rem 0;
        }
        .content-body a {
            color: #8B6A45;
            text-decoration: underline;
        }
        .content-body a:hover {
            color: #6B5335;
        }
        .preview-banner {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #1F1F1F;
            color: white;
            padding: 1rem;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        body {
            padding-top: 70px;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Preview Banner -->
    <div class="preview-banner">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span class="bg-yellow-500 text-black px-3 py-1 rounded-full text-sm font-semibold">
                    VISTA PREVIA
                </span>
                <span class="text-sm">
                    Status: 
                    <span class="font-semibold <?php echo $post['status'] === 'published' ? 'text-green-400' : 'text-gray-400'; ?>">
                        <?php echo $post['status'] === 'published' ? 'Publicat' : 'Draft'; ?>
                    </span>
                </span>
            </div>
            <div class="flex items-center space-x-3">
                <!-- Language Switcher -->
                <div class="flex bg-gray-700 rounded-lg overflow-hidden">
                    <a href="?id=<?php echo $id; ?>&lang=es" 
                       class="px-4 py-2 text-sm <?php echo $lang === 'es' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-gray-600'; ?>">
                        ES
                    </a>
                    <a href="?id=<?php echo $id; ?>&lang=ro" 
                       class="px-4 py-2 text-sm <?php echo $lang === 'ro' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-gray-600'; ?>">
                        RO
                    </a>
                </div>
                <a href="editeaza.php?id=<?php echo $id; ?>" 
                   class="bg-accent hover:bg-opacity-90 text-white px-4 py-2 rounded-lg text-sm inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Editează
                </a>
                <a href="lista.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">
                    Cerrar
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <article class="max-w-4xl mx-auto px-4 py-8">
        <!-- Featured Image -->
        <?php if ($post['featured_image']): ?>
        <div class="mb-8 rounded-lg overflow-hidden shadow-lg">
            <img src="../../<?php echo htmlspecialchars($post['featured_image']); ?>" 
                 alt="<?php echo htmlspecialchars($lang === 'ro' ? $post['title_ro'] : $post['title_es']); ?>"
                 class="w-full h-auto">
        </div>
        <?php endif; ?>

        <!-- Post Header -->
        <header class="mb-8">
            <!-- Category -->
            <div class="mb-4">
                <span class="inline-block bg-accent text-white px-4 py-1 rounded-full text-sm font-semibold">
                    <?php echo htmlspecialchars($lang === 'ro' ? $post['category_name_ro'] : $post['category_name_es']); ?>
                </span>
            </div>

            <!-- Title -->
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                <?php echo htmlspecialchars($lang === 'ro' ? $post['title_ro'] : $post['title_es']); ?>
            </h1>

            <!-- Excerpt -->
            <?php if ($lang === 'ro' ? $post['excerpt_ro'] : $post['excerpt_es']): ?>
            <p class="text-xl text-gray-600 mb-6 leading-relaxed">
                <?php echo htmlspecialchars($lang === 'ro' ? $post['excerpt_ro'] : $post['excerpt_es']); ?>
            </p>
            <?php endif; ?>

            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600 border-t border-b border-gray-200 py-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <?php echo htmlspecialchars($post['author_name']); ?>
                </div>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <?php 
                    $display_date = $post['status'] === 'published' && $post['published_at'] 
                        ? $post['published_at'] 
                        : $post['created_at'];
                    echo date('d/m/Y', strtotime($display_date));
                    ?>
                </div>
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <?php echo number_format($post['views']); ?> vistas
                </div>
            </div>
        </header>

        <!-- Post Content -->
        <div class="bg-white rounded-lg shadow-sm p-8 md:p-12 mb-8">
            <div class="content-body prose prose-lg max-w-none">
                <?php echo $lang === 'ro' ? $post['content_ro'] : $post['content_es']; ?>
            </div>
        </div>

        <!-- Tags -->
        <?php if (!empty($tags)): ?>
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <?php echo $lang === 'ro' ? 'Etichete' : 'Tag-uri'; ?>
            </h3>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($tags as $tag): ?>
                <span class="inline-block bg-gray-200 text-gray-700 px-4 py-2 rounded-full text-sm">
                    #<?php echo htmlspecialchars($lang === 'ro' ? $tag['name_ro'] : $tag['name_es']); ?>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- SEO Info (visible in preview only) -->
        <?php if ($lang === 'ro' ? $post['meta_description_ro'] : $post['meta_description_es']): ?>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="text-sm font-semibold text-blue-800 mb-2">
                Meta Descriere (SEO)
            </h3>
            <p class="text-sm text-blue-700">
                <?php echo htmlspecialchars($lang === 'ro' ? $post['meta_description_ro'] : $post['meta_description_es']); ?>
            </p>
        </div>
        <?php endif; ?>

        <!-- Back to Edit -->
        <div class="text-center py-8">
            <a href="editeaza.php?id=<?php echo $id; ?>" 
               class="inline-flex items-center bg-accent text-white px-8 py-3 rounded-lg hover:bg-opacity-90 transition-colors text-lg">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Înapoi a Editează
            </a>
        </div>
    </article>

    <!-- Footer -->
    <footer class="bg-gray-100 border-t border-gray-200 py-6 mt-12">
        <div class="max-w-4xl mx-auto px-4 text-center text-sm text-gray-600">
            <p>Esta es una vista previa. El contenido real puede verse diferente en el sitio web público.</p>
        </div>
    </footer>
</body>
</html>
