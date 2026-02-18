<?php
/**
 * Database Configuration for Petru Renov
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'petru_renov_db');
define('DB_USER', 'root');       // Modifică cu userul tău XAMPP
define('DB_PASS', '');           // Modifică cu parola ta XAMPP
define('DB_CHARSET', 'utf8mb4');

/**
 * Crează conexiune mysqli
 * @return mysqli|false
 */
function get_db_connection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        return false;
    }
    
    $conn->set_charset(DB_CHARSET);
    return $conn;
}

/**
 * Crează conexiune PDO (pentru prepared statements)
 * @return PDO|false
 */
function get_pdo_connection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log("PDO connection failed: " . $e->getMessage());
        return false;
    }
}

/**
 * Testează conexiunea la baza de date
 * @return bool
 */
function test_db_connection() {
    $conn = get_db_connection();
    if ($conn) {
        $conn->close();
        return true;
    }
    return false;
}
?>
