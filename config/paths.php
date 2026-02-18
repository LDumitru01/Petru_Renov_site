<?php
/**
 * Path Configuration
 * Petru Renov - Centralized path management
 * 
 * Change BASE_PATH based on environment
 */

// Development (localhost with subdirectory)
define('BASE_PATH', '/petru_renov');

 // Production / Ngrok (root domain)
// define('BASE_PATH', '');

// Base URL helper function
function base_url($path = '') {
    $path = ltrim($path, '/');
    return BASE_PATH . ($path ? '/' . $path : '');
}

// Asset URL helper
function asset_url($path) {
    return base_url('assets/' . ltrim($path, '/'));
}
