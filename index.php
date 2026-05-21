<?php
session_start();

if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] === 'Admin') {
        header('Location: dashboard/admin_dashboard.php');
        exit;
    }

    header('Location: modules/transaksi/index.php');
    exit;
}

header('Location: modules/auth/login.php');
exit;
?>
