<?php
require_once '../../includes/auth_helper.php';
require_admin();

$_SESSION['error'] = 'Silakan gunakan tombol Tambah Produk pada halaman Manajemen Produk.';
header('Location: index.php');
exit;
?>
