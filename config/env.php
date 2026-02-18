<?php
/**
 * Environment Configuration
 * Modifică acestea când pui site-ul pe server
 */

// === CONFIGURARE MEDIU ===
// Modifică '/petru_renov' cu '/' când pui pe server
define('APP_BASE_PATH', '/petru_renov');

// === CONFIGURARE DATABASE ===
// Modifică acestea cu datele de pe server
define('DB_HOST', 'localhost');
define('DB_NAME', 'petru_renov_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// === GENERARE URL-URI AUTOMATE ===
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];

define('BASE_URL', $protocol . $host . APP_BASE_PATH . '/');
define('PANEL_URL', BASE_URL . 'panel/');

// === ASSET URLs ===
define('ASSETS_URL', BASE_URL . 'assets/');
define('CSS_URL', ASSETS_URL . 'css/');
define('IMAGES_URL', ASSETS_URL . 'images/');

// === PANEL ASSET URLs ===
define('PANEL_ASSETS_URL', PANEL_URL . 'assets/');
define('PANEL_CSS_URL', PANEL_ASSETS_URL . 'css/');
?>
