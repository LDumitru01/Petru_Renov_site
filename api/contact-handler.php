<?php
/**
 * Contact Form Handler
 * Petru Renov - Handles contact form submissions
 * Saves to database and sends to Telegram
 */

header('Content-Type: application/json');

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/telegram.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Get POST data
$nume = isset($_POST['nume']) ? trim($_POST['nume']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$telefon = isset($_POST['telefon']) ? trim($_POST['telefon']) : '';
$serviciu = isset($_POST['serviciu']) ? trim($_POST['serviciu']) : '';
$mesaj = isset($_POST['mesaj']) ? trim($_POST['mesaj']) : '';

// Validation
$errors = [];

if (empty($nume)) {
    $errors[] = 'Le nom est requis';
}

if (empty($email)) {
    $errors[] = 'L\'email est requis';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'L\'email n\'est pas valide';
}

if (empty($mesaj)) {
    $errors[] = 'Le message est requis';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Save to database
$conn = get_db_connection();
if (!$conn) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données']);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO mesaje_contact (nume, email, telefon, serviciu, mesaj, citit, created_at) VALUES (?, ?, ?, ?, ?, 0, NOW())");
    
    if (!$stmt) {
        throw new Exception("Erreur de préparation de la requête");
    }
    
    $stmt->bind_param("sssss", $nume, $email, $telefon, $serviciu, $mesaj);
    
    if (!$stmt->execute()) {
        throw new Exception("Erreur lors de l'enregistrement");
    }
    
    $message_id = $stmt->insert_id;
    $stmt->close();
    
    // Send to Telegram
    $telegram_data = [
        'nume' => $nume,
        'email' => $email,
        'telefon' => $telefon,
        'serviciu' => $serviciu,
        'mesaj' => $mesaj
    ];
    
    $telegram_message = formatTelegramContactMessage($telegram_data);
    $telegram_sent = sendTelegramMessage($telegram_message);
    
    if (!$telegram_sent && TELEGRAM_ENABLED) {
        error_log("Warning: Message saved to database but failed to send to Telegram");
    }
    
    $conn->close();
    
    // Success response
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Merci pour votre message! Nous vous contacterons bientôt.',
        'telegram_sent' => $telegram_sent
    ]);
    
} catch (Exception $e) {
    error_log("Contact form error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Une erreur est survenue. Veuillez réessayer.']);
    
    if (isset($conn)) {
        $conn->close();
    }
}
