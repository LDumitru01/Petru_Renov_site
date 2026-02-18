<?php
/**
 * TinyMCE Image Upload Handler
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';

// Require authentication
requireAuth();

header('Content-Type: application/json');

if (!isset($_FILES['file'])) {
    echo json_encode(['success' => false, 'error' => 'No file uploaded']);
    exit;
}

$file = $_FILES['file'];

// Validate file
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($file_extension, $allowed_extensions)) {
    echo json_encode(['success' => false, 'error' => 'Tipo de archivo no permitido']);
    exit;
}

// Check file size (max 5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    echo json_encode(['success' => false, 'error' => 'El archivo es demasiado grande (máx. 5MB)']);
    exit;
}

// Create upload directory
$upload_dir = __DIR__ . '/../../assets/images/upload/blog/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Generate unique filename
$file_name = uniqid() . '_' . uniqid() . '.' . $file_extension;
$file_path = $upload_dir . $file_name;

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $file_path)) {
    $web_path = '/assets/images/upload/blog/' . $file_name;
    echo json_encode(['success' => true, 'location' => $web_path]);
} else {
    echo json_encode(['success' => false, 'error' => 'Eroare la guardar fișierul']);
}
