<?php
require_once '../../includes/auth_helper.php';
require_admin();

$_SESSION['error'] = 'Penghapusan produk dilakukan melalui tombol Hapus pada tabel produk.';
header('Location: index.php');
exit;
?>
