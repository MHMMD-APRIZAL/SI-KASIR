<?php
require_once __DIR__ . '/auth_helper.php';
require_once __DIR__ . '/../config/database.php';

$isKasirPage = current_path_contains('/modules/transaksi/');

$role = $_SESSION['role'] ?? ($isKasirPage ? 'Kasir' : 'Admin');

$name = $_SESSION['username'] ?? (
    $role === 'Admin'
        ? 'Administrator'
        : 'Kasir'
);

$avatar = strtoupper(substr($name, 0, 1));

function activeMenuPath($needle)
{
    return current_path_contains($needle) ? 'active' : '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-KASIR</title>

    <link rel="stylesheet" href="<?= asset_url('css/style.css'); ?>">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >
</head>

<body class="admin-body">

<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>

        <div>
            <h2>SI-<span>KASIR</span></h2>
            <p>Maju Jaya</p>
        </div>
    </div>

    <p class="menu-title">MENU UTAMA</p>

    <nav class="menu">
        <?php if ($role === 'Admin'): ?>

            <a
                href="<?= app_url('dashboard/admin_dashboard.php'); ?>"
                class="<?= activeMenuPath('/dashboard/admin_dashboard.php'); ?>"
            >
                <i class="fa-solid fa-table-cells-large"></i>
                Dashboard
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </a>

            <a
                href="<?= app_url('modules/produk/index.php'); ?>"
                class="<?= activeMenuPath('/modules/produk/'); ?>"
            >
                <i class="fa-solid fa-cube"></i>
                Produk
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </a>

            <a
                href="<?= app_url('modules/user/index.php'); ?>"
                class="<?= activeMenuPath('/modules/user/'); ?>"
            >
                <i class="fa-solid fa-users"></i>
                User
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </a>

            <a
                href="<?= app_url('modules/laporan/penjualan.php'); ?>"
                class="<?= activeMenuPath('/modules/laporan/'); ?>"
            >
                <i class="fa-regular fa-file-lines"></i>
                Laporan
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </a>

        <?php else: ?>

            <a
                href="<?= app_url('modules/transaksi/index.php'); ?>"
                class="<?= activeMenuPath('/modules/transaksi/index.php'); ?>"
            >
                <i class="fa-solid fa-cart-shopping"></i>
                Transaksi
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </a>

            <a
                href="<?= app_url('modules/transaksi/riwayat.php'); ?>"
                class="<?= activeMenuPath('/modules/transaksi/riwayat.php'); ?>"
            >
                <i class="fa-regular fa-file-lines"></i>
                Riwayat
                <span><i class="fa-solid fa-chevron-right"></i></span>
            </a>

        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= app_url('modules/auth/logout.php'); ?>" class="logout-link">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            Keluar
        </a>
    </div>
</aside>

<main class="main-content">
    <header class="topbar">
        <div>
            <i class="fa-solid fa-store"></i>
            <span>Toko Swalayan</span>
            <strong>Maju Jaya</strong>
        </div>

        <div class="top-profile">
            <div>
                <strong><?= e($name); ?></strong>
                <span><?= e($role); ?></span>
            </div>

            <div class="avatar">
                <?= e($avatar); ?>
            </div>
        </div>
    </header>

    <section class="content">
        <?php show_flash_messages(); ?>