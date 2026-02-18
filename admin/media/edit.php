<?php
/**
 * Edit Handler - AJAX File Edit
 * Updates file metadata and optionally moves/renames files
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

header('Content-Type: application/json');

try {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Datos de entrada no válidos');
    }

    // Validate required fields
    if (!isset($input['id']) || !is_numeric($input['id'])) {
        throw new Exception('ID de archivo no válido');
    }

    $file_id = intval($input['id']);
    $new_folder = isset($input['folder']) ? $input['folder'] : null;
    $new_filename = isset($input['filename']) ? trim($input['filename']) : null;
    $alt_text_ro = isset($input['alt_text_ro']) ? trim($input['alt_text_ro']) : null;
    $alt_text_es = isset($input['alt_text_es']) ? trim($input['alt_text_es']) : null;

    // Get database connection
    $conn = get_pdo_connection();
    if (!$conn) {
        throw new Exception('Error de conexiune la baza de date');
    }

    // Get current file info
    $stmt = $conn->prepare("SELECT * FROM media_library WHERE id = ?");
    $stmt->execute([$file_id]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$file) {
        throw new Exception('Fișier no encontrado');
    }

    // Prepare update data
    $updates = [];
    $params = [];
    $needs_file_move = false;
    $old_path = __DIR__ . '/../../' . $file['file_path'];
    $new_path = null;

    // Update alt texts
    if ($alt_text_ro !== null) {
        $updates[] = 'alt_text_ro = ?';
        $params[] = $alt_text_ro;
    }
    
    if ($alt_text_es !== null) {
        $updates[] = 'alt_text_es = ?';
        $params[] = $alt_text_es;
    }

    // Check if folder needs to change
    $allowed_folders = ['blog', 'services', 'gallery', 'members', 'news', 'partners'];
    if ($new_folder && $new_folder !== $file['folder'] && in_array($new_folder, $allowed_folders)) {
        $needs_file_move = true;
        $updates[] = 'folder = ?';
        $params[] = $new_folder;
    } else {
        $new_folder = $file['folder'];
    }

    // Check if filename needs to change
    $current_extension = pathinfo($file['filename'], PATHINFO_EXTENSION);
    if ($new_filename && $new_filename !== pathinfo($file['filename'], PATHINFO_FILENAME)) {
        // Sanitize filename
        $new_filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $new_filename);
        $new_filename_full = $new_filename . '.' . $current_extension;
        
        // Check if filename already exists in target folder
        $check_stmt = $conn->prepare("SELECT id FROM media_library WHERE filename = ? AND folder = ? AND id != ?");
        $check_stmt->execute([$new_filename_full, $new_folder, $file_id]);
        if ($check_stmt->fetch()) {
            throw new Exception('Ya existe un archivo con ese nombre en la carpeta de destino');
        }
        
        $needs_file_move = true;
        $updates[] = 'filename = ?';
        $params[] = $new_filename_full;
    } else {
        $new_filename_full = $file['filename'];
    }

    // Handle file system operations if needed
    if ($needs_file_move) {
        $new_file_path = 'assets/images/upload/' . $new_folder . '/' . $new_filename_full;
        $new_path = __DIR__ . '/../../' . $new_file_path;
        
        // Create target directory if it doesn't exist
        $target_dir = dirname($new_path);
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        // Check if source file exists
        if (!file_exists($old_path)) {
            throw new Exception('El archivo original no existe');
        }

        // Move/rename the file
        if (!rename($old_path, $new_path)) {
            throw new Exception('Eroare la mover/renombrar fișierul');
        }

        // Update file path in database
        $updates[] = 'file_path = ?';
        $params[] = $new_file_path;
    }

    // Execute update if there are changes
    if (!empty($updates)) {
        $params[] = $file_id;
        $sql = "UPDATE media_library SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        // Get updated file info
        $stmt = $conn->prepare("SELECT * FROM media_library WHERE id = ?");
        $stmt->execute([$file_id]);
        $updated_file = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'success' => true,
            'message' => 'Fișier actualizat cu succes',
            'file' => [
                'id' => $updated_file['id'],
                'filename' => $updated_file['filename'],
                'original_filename' => $updated_file['original_filename'],
                'file_path' => $updated_file['file_path'],
                'url' => '/' . $updated_file['file_path'],
                'file_type' => $updated_file['file_type'],
                'file_size' => $updated_file['file_size'],
                'width' => $updated_file['width'],
                'height' => $updated_file['height'],
                'alt_text_ro' => $updated_file['alt_text_ro'],
                'alt_text_es' => $updated_file['alt_text_es'],
                'folder' => $updated_file['folder'],
                'is_image' => strpos($updated_file['file_type'], 'image/') === 0
            ]
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Nu există cambios que guardar'
        ]);
    }

} catch (Exception $e) {
    error_log("Edit file error: " . $e->getMessage());
    
    // If file was moved but database update failed, try to move it back
    if (isset($new_path) && isset($old_path) && file_exists($new_path)) {
        rename($new_path, $old_path);
    }
    
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
