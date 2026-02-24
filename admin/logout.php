<?php
/**
 * Admin Logout
 * Petru Renov
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/paths.php';

// Logout user
logoutUser();

// Redirect to login page
header('Location: ' . base_url('admin/login.php'));
exit;
?>
