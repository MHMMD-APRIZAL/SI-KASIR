<?php
require_once '../../includes/auth_helper.php';
require_admin();

require_once '../../config/database.php';

$stmtUsers = $pdo->query("
    SELECT id_user, username, role
    FROM m_user
    ORDER BY id_user DESC
");

$users = $stmtUsers->fetchAll();

$totalUser = (int) $pdo->query("SELECT COUNT(*) FROM m_user")->fetchColumn();

$totalAdmin = (int) $pdo->query("
    SELECT COUNT(*)
    FROM m_user
    WHERE role = 'Admin'
")->fetchColumn();

$totalKasir = (int) $pdo->query("
    SELECT COUNT(*)
    FROM m_user
    WHERE role = 'Kasir'
")->fetchColumn();

include '../../includes/header.php';
?>

<div class="page-action-header">
    <div>
        <h1>Manajemen User</h1>
        <p>Kelola akun pengguna sistem</p>
    </div>

    <button class="btn-primary-only" onclick="openModal('modalUser')">
        <i class="fa-solid fa-plus"></i>
        Tambah User
    </button>
</div>

<div class="product-stats user-stats">
    <div class="card mini-stat-card">
        <div class="mini-circle blue-light">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <p>Total User</p>
            <h2><?= $totalUser; ?></h2>
        </div>
    </div>

    <div class="card mini-stat-card">
        <div class="mini-circle navy-light">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div>
            <p>Admin</p>
            <h2><?= $totalAdmin; ?></h2>
        </div>
    </div>

    <div class="card mini-stat-card">
        <div class="mini-circle orange-light">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div>
            <p>Kasir</p>
            <h2><?= $totalKasir; ?></h2>
        </div>
    </div>
</div>

<div class="card search-filter-card">
    <div class="search-field">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="tableSearch" placeholder="Cari user berdasarkan username...">
    </div>
</div>

<div class="table-card product-table">
    <table id="dataTable">
        <thead>
            <tr>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($users) === 0): ?>
                <tr>
                    <td colspan="3" class="empty-state">Belum ada user.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($users as $user): ?>
                <?php
                $idUser = (int) $user['id_user'];
                $username = $user['username'];
                $role = $user['role'];
                $isKasir = $role === 'Kasir';
                ?>

                <tr>
                    <td>
                        <div class="user-table-cell">
                            <div class="avatar mini-avatar <?= $isKasir ? 'orange-avatar' : ''; ?>">
                                <?= e(strtoupper(substr($username, 0, 1))); ?>
                            </div>

                            <strong><?= e($username); ?></strong>
                        </div>
                    </td>

                    <td>
                        <span class="badge <?= $role === 'Admin' ? 'badge-admin' : 'badge-kasir'; ?>">
                            <?= e($role); ?>
                        </span>
                    </td>

                    <td>
                        <button
                            class="table-icon"
                            onclick='openEditUser(<?= json_encode($user, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                        >
                            <i class="fa-solid fa-pen"></i>
                        </button>

                        <button class="table-icon" onclick="openPasswordUser(<?= $idUser; ?>)">
                            <i class="fa-solid fa-key"></i>
                        </button>

                        <form
                            action="../../process/user_process.php"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Hapus user ini?')"
                        >
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id_user" value="<?= $idUser; ?>">

                            <button class="table-icon" type="submit">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal" id="modalUser">
    <div class="modal-box">
        <div class="modal-head">
            <h2 id="modalUserTitle">Tambah User Baru</h2>

            <button onclick="closeModal('modalUser')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form class="modal-form" action="../../process/user_process.php" method="POST">
            <input type="hidden" name="action" id="userAction" value="create">
            <input type="hidden" name="id_user" id="idUser">

            <div class="form-control">
                <label>Username</label>
                <input type="text" name="username" id="usernameUser" required>
            </div>

            <div class="form-control" id="passwordCreateBox">
                <label>Password</label>
                <input type="password" name="password" id="passwordUser">
            </div>

            <div class="form-control">
                <label>Role</label>

                <select name="role" id="roleUser" required>
                    <option value="Admin">Admin</option>
                    <option value="Kasir">Kasir</option>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('modalUser')">Batal</button>
                <button class="btn-submit" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal" id="modalPassword">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Ubah Password</h2>

            <button onclick="closeModal('modalPassword')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form class="modal-form" action="../../process/user_process.php" method="POST">
            <input type="hidden" name="action" value="password">
            <input type="hidden" name="id_user" id="passIdUser">

            <div class="form-control">
                <label>Password Baru</label>
                <input type="password" name="password" required>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('modalPassword')">Batal</button>
                <button class="btn-submit" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
