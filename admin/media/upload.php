<?php
/**
 * Upload Handler - AJAX File Upload
 * Handles multiple file uploads with validation
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

header('Content-Type: application/json');

try {
    // Check if files were uploaded
    if (!isset($_FILES['files']) || empty($_FILES['files']['name'][0])) {
        throw new Exception('No se seleccionaron archivos');
    }

    // Get folder parameter
    $folder = isset($_POST['folder']) ? $_POST['folder'] : 'gallery';
    $allowed_folders = ['blog', 'services', 'gallery', 'members', 'news', 'partners'];
    
    if (!in_array($folder, $allowed_folders)) {
        throw new Exception('Carpeta no válida');
    }

    // Allowed file types
    $allowed_types = [
        'image/jpeg' => 'jpg',
        'image/jpg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        'application/pdf' => 'pdf'
    ];

    // Max file size: 10MB
    $max_size = 10 * 1024 * 1024;

    // Get database connection
    $conn = get_pdo_connection();
    if (!$conn) {
        throw new Exception('Error de conexiune la baza de date');
    }

    // Get current user ID
    $user_id = $_SESSION['admin_user_id'] ?? 1;

    // Upload directory
    $upload_dir = __DIR__ . '/../../assets/images/upload/' . $folder . '/';
    
    // Create directory if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $uploaded_files = [];
    $errors = [];

    // Process each file
    $file_count = count($_FILES['files']['name']);
    
    for ($i = 0; $i < $file_count; $i++) {
        $file_name = $_FILES['files']['name'][$i];
        $file_tmp = $_FILES['files']['tmp_name'][$i];
        $file_size = $_FILES['files']['size'][$i];
        $file_error = $_FILES['files']['error'][$i];

        // Skip if error
        if ($file_error !== UPLOAD_ERR_OK) {
            $errors[] = "$file_name: Error en la carga";
            continue;
        }

        // Check file size
        if ($file_size > $max_size) {
            $errors[] = "$file_name: El archivo excede el tamaño máximo de 10MB";
            continue;
        }

        // Get file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $file_tmp);
        finfo_close($finfo);

        // Validate file type
        if (!isset($allowed_types[$file_type])) {
            $errors[] = "$file_name: Tipo de archivo no permitido";
            continue;
        }

        // Generate unique filename
        $extension = $allowed_types[$file_type];
        $unique_name = uniqid(time() . '_', true) . '.' . $extension;
        $destination = $upload_dir . $unique_name;

        // Move uploaded file
        if (!move_uploaded_file($file_tmp, $destination)) {
            $errors[] = "$file_name: Eroare la mover fișierul";
            continue;
        }

        // Get image dimensions if it's an image
        $width = null;
        $height = null;
        if (strpos($file_type, 'image/') === 0 && $file_type !== 'image/svg+xml') {
            $image_info = getimagesize($destination);
            if ($image_info) {
                $width = $image_info[0];
                $height = $image_info[1];
            }
        }

        // File path relative to project root
        $file_path = 'assets/images/upload/' . $folder . '/' . $unique_name;

        try {
            // Insert into database
            $sql = "INSERT INTO media_library (
                        filename, 
                        original_filename, 
                        file_path, 
                        file_type, 
                        file_size, 
                        width, 
                        height, 
                        uploaded_by, 
                        folder
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $unique_name,
                $file_name,
                $file_path,
                $file_type,
                $file_size,
                $width,
                $height,
                $user_id,
                $folder
            ]);

            $file_id = $conn->lastInsertId();

            $uploaded_files[] = [
                'id' => $file_id,
                'filename' => $unique_name,
                'original_filename' => $file_name,
                'file_path' => $file_path,
                'url' => '/' . $file_path,
                'file_type' => $file_type,
                'file_size' => $file_size,
                'file_size_formatted' => formatFileSize($file_size),
                'width' => $width,
                'height' => $height,
                'folder' => $folder,
                'is_image' => strpos($file_type, 'image/') === 0
            ];

        } catch (PDOException $e) {
            // Delete the uploaded file if database insert fails
            unlink($destination);
            $errors[] = "$file_name: Eroare la guardar en la base de datos";
            error_log("Database insert error: " . $e->getMessage());
            continue;
        }
    }

    // Prepare response
    $response = [
        'success' => !empty($uploaded_files),
        'files' => $uploaded_files,
        'uploaded_count' => count($uploaded_files),
        'total_count' => $file_count
    ];

    if (!empty($errors)) {
        $response['errors'] = $errors;
        $response['message'] = count($uploaded_files) . ' de ' . $file_count . ' archivos subidos correctamente';
    } else {
        $response['message'] = 'Todos fișierele se subieron correctamente';
    }

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Upload error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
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
