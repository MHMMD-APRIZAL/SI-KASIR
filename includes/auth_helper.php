<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* URL HELPER */
if (!function_exists('app_url')) {
    function app_url($path = '')
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $segments = explode('/', trim($scriptName, '/'));
        $baseFolder = $segments[0] ?? 'SI-KASIR2';

        return '/' . $baseFolder . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset_url')) {
    function asset_url($path = '')
    {
        return app_url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('current_path_contains')) {
    function current_path_contains($needle)
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

        return strpos($scriptName, $needle) !== false;
    }
}

/* FORMATTER & SECURITY */
if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('rupiah')) {
    function rupiah($value)
    {
        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }
}

/* AUTH HELPER */
function is_login()
{
    return isset($_SESSION['id_user']);
}

function require_login()
{
    if (!is_login()) {
        $_SESSION['error'] = 'Silakan login terlebih dahulu.';
        header('Location: ' . app_url('modules/auth/login.php'));
        exit;
    }
}

function require_admin()
{
    require_login();

    if ($_SESSION['role'] !== 'Admin') {
        header('Location: ' . app_url('modules/transaksi/index.php'));
        exit;
    }
}

function require_kasir()
{
    require_login();

    if ($_SESSION['role'] !== 'Kasir') {
        header('Location: ' . app_url('dashboard/admin_dashboard.php'));
        exit;
    }
}

function require_kasir_or_admin()
{
    require_login();

    if (!in_array($_SESSION['role'], ['Admin', 'Kasir'], true)) {
        header('Location: ' . app_url('modules/auth/login.php'));
        exit;
    }
}

/* FLASH MESSAGE */
function flash($key)
{
    if (!isset($_SESSION[$key])) {
        return '';
    }

    $message = $_SESSION[$key];
    unset($_SESSION[$key]);

    return $message;
}

function show_flash_messages()
{
    $success = flash('success');
    $error = flash('error');

    if ($success !== '') {
        echo '<div class="flash success">' . e($success) . '</div>';
    }

    if ($error !== '') {
        echo '<div class="flash error">' . e($error) . '</div>';
    }
}
?>