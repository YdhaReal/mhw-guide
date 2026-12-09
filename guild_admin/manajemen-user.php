<?php
require_once __DIR__ . '/../config.php';
$db = new Database();

// Pastikan hanya guild_admin yang bisa mengakses halaman ini
require_once "../auth.php";
wajibRole(['guild_admin']);

$allowedRoles = ['hunter', 'contributor'];
$activeUser = $_SESSION['user'] ?? '';

// Proses ubah role user (hanya hunter <-> contributor)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_role'])) {
    $targetUser = trim($_POST['target_user'] ?? '');
    $newRole    = trim($_POST['role_baru'] ?? '');

    if ($targetUser === '' || !in_array($newRole, $allowedRoles, true)) {
        echo "<script>alert('Perubahan role tidak valid!'); window.location='index.php?page=manajemen-user';</script>";
        exit;
    }

    $userData = $db->get('users', ['user' => $targetUser]);
    if (!$userData) {
        echo "<script>alert('Akun user tidak ditemukan!'); window.location='index.php?page=manajemen-user';</script>";
        exit;
    }

    if (($userData['role'] ?? '') === 'guild_admin') {
        echo "<script>alert('Role akun Guild Admin tidak dapat diubah!'); window.location='index.php?page=manajemen-user';</script>";
        exit;
    }

    $updated = $db->save('users', ['role' => $newRole], ['user' => $targetUser]);

    if ($updated) {
        echo "<script>alert('Role untuk " . htmlspecialchars($targetUser, ENT_QUOTES, 'UTF-8') . " berhasil diubah menjadi " . htmlspecialchars($newRole, ENT_QUOTES, 'UTF-8') . ".'); window.location='index.php?page=manajemen-user';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui role user!'); window.location='index.php?page=manajemen-user';</script>";
    }
    exit;
}

// Proses hapus user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_user'])) {
    $targetUser = trim($_POST['target_user'] ?? '');

    if ($targetUser === '' || $targetUser === $activeUser) {
        echo "<script>alert('Tidak dapat menghapus akun yang sedang digunakan!'); window.location='index.php?page=manajemen-user';</script>";
        exit;
    }

    $userData = $db->get('users', ['user' => $targetUser]);
    if (!$userData) {
        echo "<script>alert('Akun user tidak ditemukan!'); window.location='index.php?page=manajemen-user';</script>";
        exit;
    }

    if (($userData['role'] ?? '') === 'guild_admin') {
        echo "<script>alert('Akun Guild Admin tidak dapat dihapus!'); window.location='index.php?page=manajemen-user';</script>";
        exit;
    }

    $deleted = $db->del('users', ['user' => $targetUser]);

    if ($deleted) {
        echo "<script>alert('Akun " . htmlspecialchars($targetUser, ENT_QUOTES, 'UTF-8') . " berhasil dihapus.'); window.location='index.php?page=manajemen-user';</script>";
    } else {
        echo "<script>alert('Gagal menghapus akun user!'); window.location='index.php?page=manajemen-user';</script>";
    }
    exit;
}

// Ambil seluruh data user
$daftar_user = $db->show('users');
if (!is_array($daftar_user)) {
    $daftar_user = [];
}

$totalUser        = count($daftar_user);
$totalHunter      = 0;
$totalContributor = 0;
$totalAdmin       = 0;

foreach ($daftar_user as $row) {
    $r = $row['role'] ?? '';
    if ($r === 'hunter') {
        $totalHunter++;
    } elseif ($r === 'contributor') {
        $totalContributor++;
    } elseif ($r === 'guild_admin') {
        $totalAdmin++;
    }
}
?>

<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3 fw-bold text-warning">
                        <i class="bi bi-people-fill me-2"></i>Manajemen Anggota Guild
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <a href="index.php?page=dashboard" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <!-- Ringkasan Jumlah Anggota -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card bg-dark text-white border-secondary shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-white-50 small text-uppercase fw-semibold">Total Akun</div>
                            <div class="fs-3 fw-bold text-warning mt-1"><?= (int) $totalUser ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card bg-dark text-white border-secondary shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-white-50 small text-uppercase fw-semibold">Hunter</div>
                            <div class="fs-3 fw-bold text-info mt-1"><?= (int) $totalHunter ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card bg-dark text-white border-secondary shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-white-50 small text-uppercase fw-semibold">Contributor</div>
                            <div class="fs-3 fw-bold text-success mt-1"><?= (int) $totalContributor ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card bg-dark text-white border-secondary shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-white-50 small text-uppercase fw-semibold">Guild Admin</div>
                            <div class="fs-3 fw-bold text-danger mt-1"><?= (int) $totalAdmin ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Daftar User -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="bi bi-card-list me-2"></i>Daftar Akun Terdaftar
                    </h3>
                    <span class="badge text-bg-secondary"><?= (int) $totalUser ?> Akun</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($daftar_user)): ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-warning">
                                        <th style="width: 60px;">#</th>
                                        <th>Hunter ID / Username</th>
                                        <th>Role Saat Ini</th>
                                        <th style="width: 260px;">Ubah Role</th>
                                        <th style="width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($daftar_user as $row): ?>
                                        <?php
                                        $username = (string) ($row['user'] ?? '');
                                        $role     = (string) ($row['role'] ?? 'hunter');
                                        $isAdmin  = ($role === 'guild_admin');
                                        $isSelf   = ($username === $activeUser);

                                        $roleBadge = 'bg-info text-dark';
                                        if ($role === 'contributor') {
                                            $roleBadge = 'bg-success text-white';
                                        } elseif ($role === 'guild_admin') {
                                            $roleBadge = 'bg-danger text-white';
                                        }
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="fw-semibold">
                                                <i class="bi bi-person-badge me-1 text-warning"></i>
                                                <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>
                                                <?php if ($isSelf): ?>
                                                    <span class="badge bg-warning text-dark ms-1">Anda</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge <?= htmlspecialchars($roleBadge, ENT_QUOTES, 'UTF-8') ?>">
                                                    <?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($isAdmin): ?>
                                                    <span class="text-white-50 small">Terkunci (Guild Admin)</span>
                                                <?php else: ?>
                                                    <form method="POST" action="" class="d-flex gap-2">
                                                        <input type="hidden" name="target_user" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>">
                                                        <select name="role_baru" class="form-select form-select-sm bg-dark text-white border-secondary">
                                                            <option value="hunter" <?= $role === 'hunter' ? 'selected' : '' ?>>hunter</option>
                                                            <option value="contributor" <?= $role === 'contributor' ? 'selected' : '' ?>>contributor</option>
                                                        </select>
                                                        <button type="submit" name="ubah_role" class="btn btn-sm btn-warning text-dark fw-semibold">
                                                            Simpan
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($isAdmin || $isSelf): ?>
                                                    <span class="text-white-50 small">-</span>
                                                <?php else: ?>
                                                    <form method="POST" action="" onsubmit="return confirm('Hapus akun <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>?');">
                                                        <input type="hidden" name="target_user" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>">
                                                        <button type="submit" name="hapus_user" class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-white-50 text-center py-3 mb-0">Belum ada akun user terdaftar.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>