<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_helper.php';

require_admin();

$action = $_POST['action'] ?? '';

function back_user()
{
    header('Location: ../modules/user/index.php');
    exit;
}

try {
    if ($action === 'create') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = $_POST['role'] ?? '';

        if ($username === '' || $password === '' || !in_array($role, ['Admin', 'Kasir'], true)) {
            throw new Exception('Data user belum valid.');
        }

        /* password disimpan dalam bentuk hash */
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO m_user (username, password, role)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([
            $username,
            $hashPassword,
            $role
        ]);

        $_SESSION['success'] = 'User berhasil ditambahkan.';
        back_user();
    }

    if ($action === 'update') {
        $idUser = (int) ($_POST['id_user'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $role = $_POST['role'] ?? '';

        if ($idUser <= 0 || $username === '' || !in_array($role, ['Admin', 'Kasir'], true)) {
            throw new Exception('Data user belum valid.');
        }

        $stmt = $pdo->prepare("
            UPDATE m_user
            SET username = ?, role = ?
            WHERE id_user = ?
        ");

        $stmt->execute([
            $username,
            $role,
            $idUser
        ]);

        $_SESSION['success'] = 'User berhasil diperbarui.';
        back_user();
    }

    if ($action === 'password') {
        $idUser = (int) ($_POST['id_user'] ?? 0);
        $password = trim($_POST['password'] ?? '');

        if ($idUser <= 0 || $password === '') {
            throw new Exception('Password baru wajib diisi.');
        }

        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            UPDATE m_user
            SET password = ?
            WHERE id_user = ?
        ");

        $stmt->execute([
            $hashPassword,
            $idUser
        ]);

        $_SESSION['success'] = 'Password user berhasil diubah.';
        back_user();
    }

    if ($action === 'delete') {
        $idUser = (int) ($_POST['id_user'] ?? 0);

        if ($idUser <= 0) {
            throw new Exception('User tidak valid.');
        }

        if (isset($_SESSION['id_user']) && (int) $_SESSION['id_user'] === $idUser) {
            throw new Exception('User yang sedang login tidak boleh dihapus.');
        }

        $stmtCheck = $pdo->prepare("
            SELECT COUNT(*)
            FROM t_penjualan
            WHERE id_user = ?
        ");

        $stmtCheck->execute([$idUser]);
        $dipakai = (int) $stmtCheck->fetchColumn();

        if ($dipakai > 0) {
            throw new Exception('User tidak boleh dihapus karena sudah memiliki data transaksi.');
        }

        $stmt = $pdo->prepare("
            DELETE FROM m_user
            WHERE id_user = ?
        ");

        $stmt->execute([$idUser]);

        $_SESSION['success'] = 'User berhasil dihapus.';
        back_user();
    }

    throw new Exception('Aksi user tidak dikenal.');
} catch (Throwable $e) {
    $_SESSION['error'] = str_contains($e->getMessage(), 'Duplicate')
        ? 'Username sudah digunakan.'
        : $e->getMessage();

    back_user();
}
?>
