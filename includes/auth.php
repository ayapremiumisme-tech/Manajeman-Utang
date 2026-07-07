<?php
session_start();
require_once __DIR__ . '/../config/database.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$auth_pages = ['login.php', 'register.php'];

if (isLoggedIn() && $current_dir === 'auth' && in_array($current_page, $auth_pages)) {
    header('Location: /Manajeman-Utang/dashboard.php');
    exit;
}

if (!isLoggedIn() && !($current_dir === 'auth' && in_array($current_page, $auth_pages))) {
    header('Location: /Manajeman-Utang/auth/login.php');
    exit;
}
