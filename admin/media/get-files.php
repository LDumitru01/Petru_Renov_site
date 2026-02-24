<?php
/**
 * Get Files - AJAX Endpoint
 * Returns filtered and paginated media files
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

header('Content-Type: application/json');

try {
    $conn = get_pdo_connection();
    
    if (!$conn) {
        throw new Exception('Database connection failed');
    }

    // Get parameters
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $per_page = 30;
    $offset = ($page - 1) * $per_page;
    
    $folder = isset($_GET['folder']) ? $_GET['folder'] : 'all';
    $type = isset($_GET['type']) ? $_GET['type'] : 'all';
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $date_range = isset($_GET['date_range']) ? $_GET['date_range'] : 'all';
    $sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

    // Build query
    $where_conditions = [];
    $params = [];

    // Folder filter
    if ($folder !== 'all') {
        $where_conditions[] = 'folder = ?';
        $params[] = $folder;
    }

    // Type filter
    if ($type === 'images') {
        $where_conditions[] = 'file_type LIKE ?';
        $params[] = 'image/%';
    } elseif ($type === 'documents') {
        $where_conditions[] = 'file_type LIKE ?';
        $params[] = 'application/%';
    }

    // Search filter
    if (!empty($search)) {
        $where_conditions[] = '(original_filename LIKE ? OR alt_text_ro LIKE ? OR alt_text_es LIKE ?)';
        $search_param = '%' . $search . '%';
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }

    // Date range filter
    if ($date_range === 'week') {
        $where_conditions[] = 'upload_date >= DATE_SUB(NOW(), INTERVAL 1 WEEK)';
    } elseif ($date_range === 'month') {
        $where_conditions[] = 'upload_date >= DATE_SUB(NOW(), INTERVAL 1 MONTH)';
    }

    // Build WHERE clause
    $where_sql = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

    // Determine sort order
    $order_by = 'upload_date DESC'; // default
    switch ($sort) {
        case 'oldest':
            $order_by = 'upload_date ASC';
            break;
        case 'name_asc':
            $order_by = 'original_filename ASC';
            break;
        case 'name_desc':
            $order_by = 'original_filename DESC';
            break;
        case 'size':
            $order_by = 'file_size DESC';
            break;
        case 'newest':
        default:
            $order_by = 'upload_date DESC';
            break;
    }

    // Get total count
    $count_sql = "SELECT COUNT(*) as total FROM media_library $where_sql";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->execute($params);
    $total = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Get files
    $sql = "SELECT 
                id,
                filename,
                original_filename,
                file_path,
                file_type,
                file_size,
                width,
                height,
                alt_text_ro,
                alt_text_es,
                folder,
                upload_date,
                uploaded_by
            FROM media_library 
            $where_sql 
            ORDER BY $order_by 
            LIMIT $per_page OFFSET $offset";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $files = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Process files - add full URL and format data (respect subdirectory e.g. /petru_renov)
    $base_url = defined('BASE_PATH') ? rtrim(BASE_PATH, '/') . '/' : '/';
    foreach ($files as &$file) {
        $file['url'] = $base_url . $file['file_path'];
        $file['file_size_formatted'] = formatFileSize($file['file_size']);
        $file['is_image'] = strpos($file['file_type'], 'image/') === 0;
        $file['upload_date_formatted'] = date('d/m/Y H:i', strtotime($file['upload_date']));
        
        // Add extension
        $file['extension'] = strtoupper(pathinfo($file['filename'], PATHINFO_EXTENSION));
    }

    // Calculate pagination
    $total_pages = ceil($total / $per_page);

    // Return response
    echo json_encode([
        'success' => true,
        'files' => $files,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $per_page,
            'total' => $total,
            'total_pages' => $total_pages,
            'has_prev' => $page > 1,
            'has_next' => $page < $total_pages
        ]
    ]);

} catch (Exception $e) {
    error_log("Get files error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Eroare la cargar fișierele'
    ]);
}

/**
 * Format file size in human-readable format
 */
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
