<?php
require_once __DIR__ . '/../config.php';
$db = new Database();

require_once "../auth.php";
wajibRole(['guild_admin']);

// Hapus panduan berburu beserta tanggapannya
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_panduan'])) {
    $idTarget = (int) ($_POST['id_target'] ?? 0);
    if ($idTarget > 0) {
        // Hapus tanggapan terkait dulu jika FK tidak memakai ON DELETE CASCADE
        $db->del('tanggapan_panduan', ['panduan_id' => $idTarget]);

        if ($db->del('panduan_berburu', ['id' => $idTarget])) {
            echo "<script>alert('Panduan berburu beserta tanggapannya berhasil dihapus.'); window.location='index.php?page=moderasi-konten';</script>";
        } else {
            echo "<script>alert('Gagal menghapus panduan berburu!'); window.location='index.php?page=moderasi-konten';</script>";
        }
    } else {
        echo "<script>alert('ID panduan tidak valid!'); window.location='index.php?page=moderasi-konten';</script>";
    }
    exit;
}

// Hapus rekomendasi build beserta tanggapannya
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_build'])) {
    $idTarget = (int) ($_POST['id_target'] ?? 0);
    if ($idTarget > 0) {
        // Hapus tanggapan terkait dulu jika FK tidak memakai ON DELETE CASCADE
        $db->del('tanggapan_build', ['build_id' => $idTarget]);

        if ($db->del('rekomendasi_build', ['id' => $idTarget])) {
            echo "<script>alert('Rekomendasi build beserta tanggapannya berhasil dihapus.'); window.location='index.php?page=moderasi-konten';</script>";
        } else {
            echo "<script>alert('Gagal menghapus rekomendasi build!'); window.location='index.php?page=moderasi-konten';</script>";
        }
    } else {
        echo "<script>alert('ID build tidak valid!'); window.location='index.php?page=moderasi-konten';</script>";
    }
    exit;
}

// Hapus tanggapan / komentar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_tanggapan'])) {
    $idTarget    = trim($_POST['id_target'] ?? '');
    $tabelTarget = trim($_POST['tabel_target'] ?? '');
    $allowedCommentTables = ['tanggapan_bulletin', 'tanggapan_panduan', 'tanggapan_build'];

    if ($idTarget !== '' && in_array($tabelTarget, $allowedCommentTables, true) && $db->del($tabelTarget, ['id' => $idTarget])) {
        echo "<script>alert('Tanggapan berhasil dihapus.'); window.location='index.php?page=moderasi-konten';</script>";
    } else {
        echo "<script>alert('Gagal menghapus tanggapan!'); window.location='index.php?page=moderasi-konten';</script>";
    }
    exit;
}

$daftar_panduan = $db->show('panduan_berburu');
$daftar_build   = $db->show('rekomendasi_build');

if (!is_array($daftar_panduan)) {
    $daftar_panduan = [];
}
if (!is_array($daftar_build)) {
    $daftar_build = [];
}

// Kumpulkan tanggapan dari tabel yang tersedia
$daftar_tanggapan = [];
foreach (['tanggapan_bulletin', 'tanggapan_panduan', 'tanggapan_build'] as $tblKomen) {
    $rows = $db->show($tblKomen);
    if (is_array($rows)) {
        foreach ($rows as $r) {
            $r['_sumber_tabel'] = $tblKomen;
            $daftar_tanggapan[] = $r;
        }
    }
}
?>

<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3 fw-bold text-warning">
                        <i class="bi bi-shield-check me-2"></i>Moderasi Konten & Tanggapan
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
            <!-- Moderasi Panduan Berburu -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="bi bi-journal-text me-2"></i>Panduan Berburu
                    </h3>
                    <span class="badge text-bg-secondary"><?= count($daftar_panduan) ?> Data</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($daftar_panduan)): ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-warning">
                                        <th style="width: 55px;">#</th>
                                        <th>Judul / Topik</th>
                                        <th style="width: 150px;">Contributor</th>
                                        <th style="width: 110px;">Moderasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($daftar_panduan as $row): ?>
                                        <?php
                                        $idRow      = (string) ($row['id'] ?? '');
                                        $judulRow   = (string) ($row['judul'] ?? $row['judul_panduan'] ?? $row['monster'] ?? 'Tanpa Judul');
                                        $penulisRow = (string) ($row['user'] ?? $row['penulis'] ?? $row['contributor'] ?? '-');
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($judulRow, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td class="text-warning small"><?= htmlspecialchars($penulisRow, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>
                                                <form method="POST" action="" onsubmit="return confirm('Hapus panduan ini?');">
                                                    <input type="hidden" name="id_target" value="<?= htmlspecialchars($idRow, ENT_QUOTES, 'UTF-8') ?>">
                                                    <button type="submit" name="hapus_panduan" class="btn btn-sm btn-outline-danger">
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
                        <p class="text-white-50 text-center py-2 mb-0">Belum ada data panduan berburu.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Moderasi Rekomendasi Build -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="bi bi-tools me-2"></i>Rekomendasi Build
                    </h3>
                    <span class="badge text-bg-secondary"><?= count($daftar_build) ?> Data</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($daftar_build)): ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-warning">
                                        <th style="width: 55px;">#</th>
                                        <th>Nama / Judul Build</th>
                                        <th style="width: 150px;">Contributor</th>
                                        <th style="width: 110px;">Moderasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($daftar_build as $row): ?>
                                        <?php
                                        $idRow      = (string) ($row['id'] ?? '');
                                        $judulRow   = (string) ($row['judul'] ?? $row['nama_build'] ?? $row['senjata'] ?? 'Tanpa Judul');
                                        $penulisRow = (string) ($row['user'] ?? $row['penulis'] ?? $row['contributor'] ?? '-');
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="fw-semibold"><?= htmlspecialchars($judulRow, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td class="text-warning small"><?= htmlspecialchars($penulisRow, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td>
                                                <form method="POST" action="" onsubmit="return confirm('Hapus build ini?');">
                                                    <input type="hidden" name="id_target" value="<?= htmlspecialchars($idRow, ENT_QUOTES, 'UTF-8') ?>">
                                                    <button type="submit" name="hapus_build" class="btn btn-sm btn-outline-danger">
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
                        <p class="text-white-50 text-center py-2 mb-0">Belum ada data rekomendasi build.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Moderasi Tanggapan -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="bi bi-chat-left-text me-2"></i>Tanggapan Pengguna
                    </h3>
                    <span class="badge text-bg-secondary"><?= count($daftar_tanggapan) ?> Tanggapan</span>
                </div>
                <div class="card-body">
                    <?php if (!empty($daftar_tanggapan)): ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle mb-0">
                                <thead>
                                    <tr class="text-warning">
                                        <th style="width: 55px;">#</th>
                                        <th>Isi Tanggapan</th>
                                        <th style="width: 140px;">Pengguna</th>
                                        <th style="width: 150px;">Sumber</th>
                                        <th style="width: 110px;">Moderasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($daftar_tanggapan as $row): ?>
                                        <?php
                                        $idRow     = (string) ($row['id'] ?? '');
                                        $isiRow    = (string) ($row['pesan'] ?? '');
                                        $userRow   = (string) ($row['nama_hunter'] ?? '-');
                                        $sumberRow = (string) ($row['_sumber_tabel'] ?? '');
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= htmlspecialchars($isiRow, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td class="text-info small"><?= htmlspecialchars($userRow, ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><span class="badge text-bg-secondary"><?= htmlspecialchars($sumberRow, ENT_QUOTES, 'UTF-8') ?></span></td>
                                            <td>
                                                <form method="POST" action="" onsubmit="return confirm('Hapus tanggapan ini?');">
                                                    <input type="hidden" name="id_target" value="<?= htmlspecialchars($idRow, ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="tabel_target" value="<?= htmlspecialchars($sumberRow, ENT_QUOTES, 'UTF-8') ?>">
                                                    <button type="submit" name="hapus_tanggapan" class="btn btn-sm btn-outline-danger">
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
                        <p class="text-white-50 text-center py-2 mb-0">Belum ada tanggapan untuk dimoderasi.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>