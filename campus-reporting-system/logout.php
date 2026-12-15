<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$wasAdmin = is_admin_logged_in();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

session_start();
set_flash('success', 'You have been logged out successfully.');

if ($wasAdmin) {
    redirect('admin/login.php');
} else {
    redirect('login.php');
}
