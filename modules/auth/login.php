<?php
require_once '../../includes/auth_helper.php';

/* redirect jika user sudah login */
if (isset($_SESSION['id_user'])) {
    if ($_SESSION['role'] === 'Admin') {
        header('Location: ../../dashboard/admin_dashboard.php');
        exit;
    }

    header('Location: ../../modules/transaksi/index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SI-KASIR</title>

    <link rel="stylesheet" href="<?= asset_url('css/style.css'); ?>">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >
</head>

<body class="login-body">
    
    <main class="login-wrapper">
        <section class="login-card">

            <div class="login-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>

            <h1 class="login-title">SI-<span>KASIR</span></h1>
            <p class="login-subtitle">Sistem Informasi Kasir Terintegrasi</p>

            <div class="store-badge">
                <i class="fa-solid fa-store"></i>
                Toko Swalayan Maju Jaya
            </div>

            <?php if ($error = flash('error')): ?>
                <div class="alert-error">
                    <?= e($error); ?>
                </div>
            <?php endif; ?>

            <form action="../../process/login_process.php" method="POST" class="login-form">
                <div class="form-group">
                    <label>Username</label>

                    <div class="input-icon">
                        <span><i class="fa-regular fa-user"></i></span>
                        <input type="text" name="username" placeholder="Masukkan username">
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>

                    <div class="input-icon">
                        <span><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="passwordInput" placeholder="Masukkan password">

                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <div class="demo-box">
                <p>Demo Credentials</p>

                <div class="demo-grid">
                    <div>
                        <strong>Admin</strong>
                        <span>admin / admin123</span>
                    </div>

                    <div>
                        <strong>Kasir</strong>
                        <span>kasir / kasir123</span>
                    </div>
                </div>
            </div>

            <div class="login-footer">
                Created by: <strong>MUHAMAD APRIJAL GANTENG</strong>
            </div>
        </section>
    </main>

    <script src="<?= asset_url('js/script.js'); ?>"></script>
</body>
</html>
