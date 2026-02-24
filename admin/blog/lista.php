<?php
/**
 * Listă Postări Blog
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Blog Postări';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            // Delete post (cascade will handle tags)
            $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Post șters cu succes.";
        } catch (PDOException $e) {
            error_log("Delete error: " . $e->getMessage());
            $error = "Eroare la eliminar postarea.";
        }
    }
}

// Handle toggle status
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            // Toggle status
            $stmt = $conn->prepare("
                UPDATE blog_posts 
                SET status = CASE WHEN status = 'published' THEN 'draft' ELSE 'published' END,
                    published_at = CASE WHEN status = 'draft' THEN NOW() ELSE published_at END
                WHERE id = ?
            ");
            $stmt->execute([$id]);
            $success = "Status dpostarea actualizado.";
        } catch (PDOException $e) {
            error_log("Toggle error: " . $e->getMessage());
            $error = "Eroare la actualizar postarea.";
        }
    }
}

// Get filters
$filter_status = $_GET['status'] ?? 'all';
$filter_category = $_GET['category'] ?? 'all';
$search = $_GET['search'] ?? '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Build query
$where_conditions = [];
$params = [];

if ($filter_status !== 'all') {
    $where_conditions[] = "bp.status = ?";
    $params[] = $filter_status;
}

if ($filter_category !== 'all' && is_numeric($filter_category)) {
    $where_conditions[] = "bp.category_id = ?";
    $params[] = intval($filter_category);
}

if (!empty($search)) {
    $where_conditions[] = "(bp.title_ro LIKE ? OR bp.title_es LIKE ?)";
    $search_term = '%' . $search . '%';
    $params[] = $search_term;
    $params[] = $search_term;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Get posts
$posts = [];
$total_posts = 0;
$conn = get_pdo_connection();

if ($conn) {
    try {
        // Count total
        $count_sql = "
            SELECT COUNT(*) as total
            FROM blog_posts bp
            $where_clause
        ";
        $stmt = $conn->prepare($count_sql);
        $stmt->execute($params);
        $total_posts = $stmt->fetch()['total'];
        
        // Get posts
        $sql = "
            SELECT bp.*, 
                   bc.name_es as category_name,
                   au.username as author_name
            FROM blog_posts bp
            LEFT JOIN blog_categories bc ON bp.category_id = bc.id
            LEFT JOIN admin_users au ON bp.author_id = au.id
            $where_clause
            ORDER BY bp.created_at DESC
            LIMIT ? OFFSET ?
        ";
        $params[] = $per_page;
        $params[] = $offset;
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $posts = $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Query error: " . $e->getMessage());
    }
}

// Get categories for filter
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

$total_pages = ceil($total_posts / $per_page);

// Include header
include __DIR__ . '/../includes/header.php';
?>

<!-- Blog Postări List -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Postări Blog</h2>
            <p class="text-gray-600 mt-1">Gestionează articolele din blog</p>
        </div>
        <div class="flex flex-wrap gap-2 sm:space-x-3">
            <a href="categorii.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Categories
            </a>
            <a href="tags.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors inline-flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                </svg>
                Tag-uri
            </a>
            <a href="adauga.php" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors inline-flex items-center min-h-[44px] touch-manipulation">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Nou Post
            </a>
        </div>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if (isset($success)): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative alert-auto-hide">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative alert-auto-hide">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <input type="text" 
                       name="search" 
                       value="<?php echo htmlspecialchars($search); ?>"
                       placeholder="Caută por título..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
            </div>
            
            <!-- Status Filter -->
            <div>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                    <option value="all" <?php echo $filter_status === 'all' ? 'selected' : ''; ?>>Todos los estados</option>
                    <option value="draft" <?php echo $filter_status === 'draft' ? 'selected' : ''; ?>>Draftes</option>
                    <option value="published" <?php echo $filter_status === 'published' ? 'selected' : ''; ?>>Publicats</option>
                </select>
            </div>
            
            <!-- Category Filter -->
            <div>
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                    <option value="all" <?php echo $filter_category === 'all' ? 'selected' : ''; ?>>Todas las categorías</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $filter_category == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name_es']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Submit -->
            <div class="md:col-span-4 flex justify-end space-x-2">
                <a href="lista.php" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                    Limpiar
                </a>
                <button type="submit" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                    Filtrează
                </button>
            </div>
        </form>
    </div>
    
    <!-- Postări Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <?php if (empty($posts)): ?>
        <div class="p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-600 mb-2">Nu există posts</h3>
            <p class="text-gray-500 mb-4">Comienza agregando tu primer articol de blog</p>
            <a href="adauga.php" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors inline-block">
                Adaugă Post
            </a>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
        <table class="min-w-full divide-y divide-gray-200" style="min-width: 720px;">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titlu</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categorie</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vizualizări</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dată</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acțiuni</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($posts as $post): ?>
                <tr class="hover:bg-gray-50" title="<?php echo htmlspecialchars($post['excerpt_es'] ?? ''); ?>">
                    <td class="px-4 sm:px-6 py-4">
                        <div class="flex items-center">
                            <?php if ($post['featured_image']): ?>
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded object-cover" src="../../<?php echo htmlspecialchars($post['featured_image']); ?>" alt="">
                            </div>
                            <?php endif; ?>
                            <div class="<?php echo $post['featured_image'] ? 'ml-4' : ''; ?>">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($post['title_es']); ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($post['category_name']); ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                        <?php if ($post['status'] === 'published'): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Publicat
                            </span>
                        <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                Draft
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo number_format($post['views']); ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php 
                        $date = $post['status'] === 'published' && $post['published_at'] 
                            ? date('d/m/Y', strtotime($post['published_at']))
                            : date('d/m/Y', strtotime($post['created_at']));
                        echo $date;
                        ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center gap-1 flex-wrap">
                        <a href="preview.php?id=<?php echo $post['id']; ?>" 
                           class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-purple-600 hover:text-purple-900 rounded touch-manipulation" 
                           title="Vizualizare"
                           target="_blank">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </a>
                        <a href="editeaza.php?id=<?php echo $post['id']; ?>" 
                           class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-blue-600 hover:text-blue-900 rounded touch-manipulation" 
                           title="Editează">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <a href="?toggle=<?php echo $post['id']; ?>&<?php echo http_build_query(['status' => $filter_status, 'category' => $filter_category, 'search' => $search, 'page' => $page]); ?>" 
                           class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-yellow-600 hover:text-yellow-900 rounded touch-manipulation" 
                           title="<?php echo $post['status'] === 'published' ? 'Marchează Draft' : 'Publică'; ?>">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                        </a>
                        <a href="?delete=<?php echo $post['id']; ?>&<?php echo http_build_query(['status' => $filter_status, 'category' => $filter_category, 'search' => $search, 'page' => $page]); ?>" 
                           class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-red-600 hover:text-red-900 rounded touch-manipulation" 
                           title="Șterge"
                           onclick="return confirmDelete('Sigur ștergi acest post?');">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        </div>
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="bg-gray-50 px-4 sm:px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="text-sm text-gray-700">
                Afișare <?php echo $offset + 1; ?>–<?php echo min($offset + $per_page, $total_posts); ?> din <?php echo $total_posts; ?> postări
            </div>
            <div class="flex flex-wrap gap-2">
                <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query(['status' => $filter_status, 'category' => $filter_category, 'search' => $search]); ?>" 
                   class="px-3 py-1 border border-gray-300 rounded text-gray-700 hover:bg-gray-50">
                    Anterior
                </a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                <a href="?page=<?php echo $i; ?>&<?php echo http_build_query(['status' => $filter_status, 'category' => $filter_category, 'search' => $search]); ?>" 
                   class="px-3 py-1 border rounded <?php echo $i === $page ? 'bg-accent text-white border-accent' : 'border-gray-300 text-gray-700 hover:bg-gray-50'; ?>">
                    <?php echo $i; ?>
                </a>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query(['status' => $filter_status, 'category' => $filter_category, 'search' => $search]); ?>" 
                   class="px-3 py-2 min-h-[44px] border border-gray-300 rounded text-gray-700 hover:bg-gray-50 touch-manipulation inline-flex items-center">
                    Următorul
                </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
