<?php
/**
 * Database Connection for Panel
 * Compatible cu sistemul existent de panel
 */

// Include configurația noastră
require_once __DIR__ . '/../../config/database.php';

// Crează conexiune globală pentru panel
try {
    // Panel folosește $conn (mysqli)
    $conn = get_db_connection();
    
    if (!$conn) {
        throw new Exception("Failed to connect to database");
    }
    
    // Și PDO pentru anumite operații
    $pdo = get_pdo_connection();
    
} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection failed. Please check configuration.");
}

// Funcție helper pentru panel (compatibility)
function getConnection() {
    global $conn;
    return $conn;
}
?>
