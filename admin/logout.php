<?php
/**
 * ============================================================
 * ADMIN LOGOUT
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

require_once __DIR__ . '/../config/config.php';

// Clear admin session
unset($_SESSION['admin_id']);
unset($_SESSION['admin_data']);

// Redirect to admin login
setFlash('success', 'You have been logged out successfully.');
redirect('admin/login.php');
