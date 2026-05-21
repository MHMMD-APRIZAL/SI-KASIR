<?php
require_once '../../includes/auth_helper.php';
require_admin();

$_SESSION['error'] = 'Penghapusan user dilakukan melalui tombol Hapus pada tabel user.';
header('Location: index.php');
exit;
?>
