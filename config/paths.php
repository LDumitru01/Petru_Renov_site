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

/**
 * Get the base path for URLs. If BASE_PATH is set, use it.
 * Otherwise detect from REQUEST_URI so that links work when site is in a subdirectory (e.g. /petru_renov).
 */
function get_base_path() {
    if (defined('BASE_PATH') && BASE_PATH !== '') {
        return rtrim(BASE_PATH, '/');
    }
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $uri = strtok($uri, '?');
    $uri = trim($uri, '/');
    if ($uri !== '' && strpos($uri, '/') !== false) {
        return '/' . strtok($uri, '/');
    }
    if ($uri !== '') {
        return '/' . $uri;
    }
    return '';
}

// Base URL helper function
function base_url($path = '') {
    $path = ltrim($path, '/');
    $base = get_base_path();
    return $base . ($path ? '/' . $path : '');
}

// Asset URL helper
function asset_url($path) {
    return base_url('assets/' . ltrim($path, '/'));
}
