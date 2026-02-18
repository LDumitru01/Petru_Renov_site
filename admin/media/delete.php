<?php
/**
 * Delete Handler - AJAX File Delete
 * Deletes files from database and filesystem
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

    // Get database connection
    $conn = get_pdo_connection();
    if (!$conn) {
        throw new Exception('Error de conexiune la baza de date');
    }

    $deleted_count = 0;
    $errors = [];
    $warnings = [];

    // Check if it's bulk delete or single delete
    $file_ids = [];
    if (isset($input['ids']) && is_array($input['ids'])) {
        // Bulk delete
        $file_ids = array_map('intval', $input['ids']);
    } elseif (isset($input['id']) && is_numeric($input['id'])) {
        // Single delete
        $file_ids = [intval($input['id'])];
    } else {
        throw new Exception('No se especificaron archivos para eliminar');
    }

    foreach ($file_ids as $file_id) {
        try {
            // Get file info
            $stmt = $conn->prepare("SELECT * FROM media_library WHERE id = ?");
            $stmt->execute([$file_id]);
            $file = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$file) {
                $errors[] = "Fișier ID $file_id no encontrado";
                continue;
            }

            // Check if file is used in blog posts
            $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM blog_posts WHERE featured_image = ?");
            $check_stmt->execute([$file['file_path']]);
            $usage_count = $check_stmt->fetch(PDO::FETCH_ASSOC)['count'];

            if ($usage_count > 0) {
                $warnings[] = "El archivo '{$file['original_filename']}' está siendo usado en $usage_count entrada(s) de blog";
            }

            // Delete from database first
            $delete_stmt = $conn->prepare("DELETE FROM media_library WHERE id = ?");
            $delete_stmt->execute([$file_id]);

            // Delete physical file
            $file_path = __DIR__ . '/../../' . $file['file_path'];
            if (file_exists($file_path)) {
                if (!unlink($file_path)) {
                    $errors[] = "Eroare la eliminar fișierul físico: {$file['original_filename']}";
                    // Note: File is already deleted from DB, so we log but continue
                    error_log("Failed to delete file: $file_path");
                }
            }

            $deleted_count++;

        } catch (Exception $e) {
            error_log("Delete error for file ID $file_id: " . $e->getMessage());
            $errors[] = "Eroare la eliminar archivo ID $file_id: " . $e->getMessage();
        }
    }

    // Prepare response
    $response = [
        'success' => $deleted_count > 0,
        'deleted_count' => $deleted_count,
        'total_count' => count($file_ids)
    ];

    if ($deleted_count > 0) {
        if ($deleted_count === 1) {
            $response['message'] = 'Fișier șters cu succes';
        } else {
            $response['message'] = "$deleted_count archivos eliminados correctamente";
        }
    }

    if (!empty($warnings)) {
        $response['warnings'] = $warnings;
    }

    if (!empty($errors)) {
        $response['errors'] = $errors;
        if ($deleted_count === 0) {
            $response['message'] = 'No se pudieron eliminar fișierele';
        }
    }

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Delete error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
