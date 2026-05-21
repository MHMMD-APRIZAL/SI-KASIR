<?php
session_start();

require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../modules/auth/login.php');
    exit;
}

/* validasi brute force login */
if (!isset($_SESSION['login_attempt'])) {
    $_SESSION['login_attempt'] = 0;
}

if (!isset($_SESSION['login_time'])) {
    $_SESSION['login_time'] = time();
}

if ($_SESSION['login_attempt'] >= 5) {
    $selisih = time() - $_SESSION['login_time'];

    if ($selisih < 300) {
        $_SESSION['error'] = 'Terlalu banyak percobaan, tunggu 5 menit.';
        header('Location: ../modules/auth/login.php');
        exit;
    }

    $_SESSION['login_attempt'] = 0;
    $_SESSION['login_time'] = time();
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    $_SESSION['error'] = 'Username dan Password wajib diisi!';
    header('Location: ../modules/auth/login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT id_user, username, password, role
    FROM m_user
    WHERE username = ?
    LIMIT 1
");

$stmt->execute([$username]);
$user = $stmt->fetch();

/* password_verify digunakan untuk mencocokkan password dengan hash di database */
if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['login_attempt']++;
    $_SESSION['login_time'] = time();
    $_SESSION['error'] = 'Username atau password salah.';

    header('Location: ../modules/auth/login.php');
    exit;
}

session_regenerate_id(true);

/* reset percobaan login setelah berhasil */
$_SESSION['login_attempt'] = 0;
$_SESSION['login_time'] = time();

$_SESSION['id_user'] = (int) $user['id_user'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

if ($user['role'] === 'Admin') {
    header('Location: ../dashboard/admin_dashboard.php');
    exit;
}

header('Location: ../modules/transaksi/index.php');
exit;
?>