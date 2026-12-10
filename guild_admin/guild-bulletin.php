<?php
require_once __DIR__ . '/../config.php';
$db = new Database();

require_once "../auth.php";
wajibRole(['guild_admin']);

$allowedStatus = ['pinned', 'aktif', 'arsip'];

// Ubah status prioritas / arsip bulletin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ubah_status_bulletin'])) {
    $idBulletin = trim($_POST['id_bulletin'] ?? '');
    $statusBaru = trim($_POST['status_baru'] ?? '');

    if ($idBulletin === '' || !in_array($statusBaru, $allowedStatus, true)) {
        echo "<script>alert('Status bulletin tidak valid!'); window.location='index.php?page=guild-bulletin';</script>";
        exit;
    }

    $data = $db->get('guild_bulletin', ['id' => $idBulletin]);
    if (!$data) {
        echo "<script>alert('Data bulletin tidak ditemukan!'); window.location='index.php?page=guild-bulletin';</script>";
        exit;
    }

    $updated = $db->save('guild_bulletin', ['status' => $statusBaru], ['id' => $idBulletin]);
    if ($updated) {
        echo "<script>alert('Status bulletin diperbarui menjadi " . htmlspecialchars($statusBaru, ENT_QUOTES, 'UTF-8') . ".'); window.location='index.php?page=guild-bulletin';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui status bulletin!'); window.location='index.php?page=guild-bulletin';</script>";
    }
    exit;
}

// Hapus bulletin beserta tanggapannya
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_bulletin'])) {
    $idBulletin = (int) ($_POST['id_bulletin'] ?? 0);

    if ($idBulletin <= 0) {
        echo "<script>alert('ID bulletin tidak valid!'); window.location='index.php?page=guild-bulletin';</script>";
        exit;
    }

    // Hapus semua tanggapan milik bulletin ini terlebih dahulu
    $db->del('tanggapan_bulletin', ['bulletin_id' => $idBulletin]);

    $deleted = $db->del('guild_bulletin', ['id' => $idBulletin]);
    if ($deleted) {
        echo "<script>alert('Bulletin beserta tanggapannya berhasil dihapus dari papan guild.'); window.location='index.php?page=guild-bulletin';</script>";
    } else {
        echo "<script>alert('Gagal menghapus bulletin!'); window.location='index.php?page=guild-bulletin';</script>";
    }
    exit;
}

$daftar_bulletin = $db->show('guild_bulletin');
if (!is_array($daftar_bulletin)) {
    $daftar_bulletin = [];
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3 fw-bold text-warning">
                        <i class="bi bi-pin-angle-fill me-2"></i>Kendali Prioritas & Arsip Bulletin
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

    <div class="app-content">
        <div class="container-fluid">
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="bi bi-megaphone me-2"></i>Daftar Pengumuman Guild
                    </h3>
                    <span class="badge text-bg-secondary"><?= count($daftar_bulletin) ?> Bulletin</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($daftar_bulletin)): ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-warning">
                                        <th style="width: 55px;">#</th>
                                        <th>Judul Bulletin</th>
                                        <th style="width: 120px;">Status</th>
                                        <th style="width: 240px;">Atur Status</th>
                                        <th style="width: 110px;">Tarik</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($daftar_bulletin as $row): ?>
                                        <?php
                                        $idRow     = (string) ($row['id'] ?? '');
                                        $judulRow  = (string) ($row['judul'] ?? '');
                                        $statusRow = (string) ($row['status'] ?? 'aktif');

                                        $badgeClass = 'bg-success text-white';
                                        if ($statusRow === 'pinned') {
                                            $badgeClass = 'bg-warning text-dark';
                                        } elseif ($statusRow === 'arsip') {
                                            $badgeClass = 'bg-secondary text-white';
                                        }
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($judulRow, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>
                                                <span class="badge <?= htmlspecialchars($badgeClass, ENT_QUOTES, 'UTF-8') ?>">
                                                    <?= htmlspecialchars($statusRow, ENT_QUOTES, 'UTF-8') ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" action="" class="d-flex gap-2">
                                                    <input type="hidden" name="id_bulletin" value="<?= htmlspecialchars($idRow, ENT_QUOTES, 'UTF-8') ?>">
                                                    <select name="status_baru" class="form-select form-select-sm bg-dark text-white border-secondary">
                                                        <option value="pinned" <?= $statusRow === 'pinned' ? 'selected' : '' ?>>pinned (prioritas)</option>
                                                        <option value="aktif" <?= $statusRow === 'aktif' ? 'selected' : '' ?>>aktif</option>
                                                        <option value="arsip" <?= $statusRow === 'arsip' ? 'selected' : '' ?>>arsip</option>
                                                    </select>
                                                    <button type="submit" name="ubah_status_bulletin" class="btn btn-sm btn-warning text-dark fw-semibold">
                                                        Simpan
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <form method="POST" action="" onsubmit="return confirm('Hapus bulletin ini?');">
                                                    <input type="hidden" name="id_bulletin" value="<?= htmlspecialchars($idRow, ENT_QUOTES, 'UTF-8') ?>">
                                                    <button type="submit" name="hapus_bulletin" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-white-50 text-center py-3 mb-0">Belum ada bulletin di database.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>