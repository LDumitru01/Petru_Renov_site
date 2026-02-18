<?php
/**
 * Admin Logout
 * Petru Renov
 */

require_once __DIR__ . '/includes/auth.php';

// Logout user
logoutUser();

// Redirect to login page
header('Location: /admin/login.php');
exit;
?>
