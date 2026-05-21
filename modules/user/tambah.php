<?php
require_once '../../includes/auth_helper.php';
require_admin();

$_SESSION['error'] = 'Silakan gunakan tombol Tambah User pada halaman Manajemen User.';
header('Location: index.php');
exit;
?>
