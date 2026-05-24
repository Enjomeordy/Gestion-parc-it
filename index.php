<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireAuth();

$page_title = 'Dashboard';
$user_role = $_SESSION['role'];

if ($user_role === 'admin') {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
} elseif ($user_role === 'it') {
    header('Location: ' . BASE_URL . '/it/dashboard.php');
} else {
    header('Location: ' . BASE_URL . '/employe/dashboard.php');
}
?>