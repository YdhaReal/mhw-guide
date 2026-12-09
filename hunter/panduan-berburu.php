<?php
// Panggil konfigurasi dan buat objek database
require_once __DIR__ . '/../config.php';
$db = new Database();

// Tangkap keyword pencarian & filter kategori dari URL (jika ada)
$keyword = trim($_GET['q'] ?? '');
$filterkategori = trim($_GET['kategori'] ?? '');

$conditions = [];
if ($keyword !== '') {
    $keyword_safe = addslashes($keyword);
    $conditions[] = "(judul LIKE '%$keyword_safe%' OR isi_panduan LIKE '%$keyword_safe%' OR nama_monster LIKE '%$keyword_safe%')";
}
if ($filterkategori !== '') {
    $safeKat = addslashes($filterkategori);
    $conditions[] = "LOWER(TRIM(kategori)) = LOWER(TRIM('$safeKat'))";
}

if (!empty($conditions)) {
    $whereClause = implode(" AND ", $conditions);
    $data_panduan = $db->sql("SELECT * FROM panduan_berburu WHERE $whereClause ORDER BY id DESC");
} else {
    $data_panduan = $db->sql("SELECT * FROM panduan_berburu ORDER BY id DESC");
}

if (!is_array($data_panduan)) {
    $data_panduan = [];
}
?>
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3 fw-bold text-warning">
                        <i class="nav-icon bi bi-journal-bookmark"></i>Panduan Berburu
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <span class="badge text-bg-secondary">
                        Total: <?= count($data_panduan); ?> Panduan Tersedia
                    </span>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!-- Form Pencarian & Filter Kategori -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4">
                <div class="card-body py-3">
                    <form action="index.php" method="GET" class="row g-2 align-items-center">
                        <input type="hidden" name="page" value="<?= htmlspecialchars($_GET['page'] ?? 'panduan-berburu', ENT_QUOTES, 'UTF-8'); ?>">

                        <div class="col-md-3 col-sm-4">
                            <select
                                name="kategori"
                                class="form-select bg-dark text-white border-secondary"
                                onchange="this.form.submit()"
                            >
                                <option value="">-- Semua Kategori --</option>
                                <option value="Monster Hunt" <?= ($filterkategori === 'Monster Hunt') ? 'selected' : '' ?>>Monster Hunt</option>
                                <option value="Mekanik Dasar" <?= ($filterkategori === 'Mekanik Dasar') ? 'selected' : '' ?>>Mekanik Dasar</option>
                                <option value="Tips Pemula" <?= ($filterkategori === 'Tips Pemula') ? 'selected' : '' ?>>Tips Pemula</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-sm-8">
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-warning border-secondary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    type="search"
                                    name="q"
                                    class="form-control bg-dark text-white border-secondary"
                                    placeholder="Cari judul, monster, atau isi panduan..."
                                    value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>"
                                >
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-12 d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-dark fw-semibold w-100">
                                Cari / Filter
                            </button>
                            <?php if ($keyword !== '' || $filterkategori !== ''): ?>
                                <a href="index.php?page=<?= htmlspecialchars($_GET['page'] ?? 'panduan-berburu', ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-light">
                                    Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($keyword !== '' || $filterkategori !== ''): ?>
                <div class="mb-3 text-white-50 small">
                    Filter aktif:
                    <?php if ($filterkategori !== ''): ?>
                        <span class="badge bg-warning text-dark me-1"><?= htmlspecialchars($filterkategori, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php endif; ?>
                    <?php if ($keyword !== ''): ?>
                        Kata kunci: <strong class="text-warning">"<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>"</strong>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Daftar Panduan -->
            <?php if (!empty($data_panduan)): ?>
                <div class="row g-3">
                    <?php foreach ($data_panduan as $row): ?>
                        <?php
                        $katRow = htmlspecialchars((string) ($row['kategori'] ?? 'Umum'), ENT_QUOTES, 'UTF-8');
                        $monster = trim((string) ($row['nama_monster'] ?? ''));

                        $badgeClass = 'bg-secondary';
                        if (strcasecmp($katRow, 'Monster Hunt') === 0) $badgeClass = 'bg-danger';
                        elseif (strcasecmp($katRow, 'Mekanik Dasar') === 0) $badgeClass = 'bg-primary';
                        elseif (strcasecmp($katRow, 'Tips Pemula') === 0) $badgeClass = 'bg-success';

                        $isi_teks = (string) ($row['isi_panduan'] ?? '');
                        $cuplikan = mb_strlen($isi_teks) > 140
                            ? mb_substr($isi_teks, 0, 140) . '...'
                            : $isi_teks;
                        ?>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 bg-dark text-white border-secondary shadow-sm" style="border-top: 3px solid #c59b27 !important;">
                                <div class="card-body d-flex flex-column">
                                    <!-- Badge Kategori & Tanggal Publikasi -->
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <span class="badge <?= $badgeClass; ?>"><?= $katRow; ?></span>
                                        <div class="text-white-50 small">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            <?= htmlspecialchars((string) ($row['tanggal'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    </div>

                                    <!-- Judul -->
                                    <h5 class="card-title fw-bold text-warning mb-1">
                                        <?= htmlspecialchars((string) ($row['judul'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                    </h5>

                                    <!-- Target Monster (jika ada) -->
                                    <?php if ($monster !== ''): ?>
                                        <div class="text-warning small fw-semibold mb-2">
                                            <i class="bi bi-crosshair me-1"></i>Target: <?= htmlspecialchars($monster, ENT_QUOTES, 'UTF-8'); ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Cuplikan Isi -->
                                    <p class="card-text text-light mb-4 flex-grow-1" style="white-space: pre-line;">
                                        <?= htmlspecialchars($cuplikan, ENT_QUOTES, 'UTF-8'); ?>
                                    </p>

                                    <!-- Tombol link menuju halaman detail -->
                                    <div class="pt-2 border-top border-secondary">
                                        <a href="index.php?page=detail-panduan&id=<?= (int) ($row['id'] ?? 0); ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                                            <i class="bi bi-book-open me-1"></i> Baca Panduan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card bg-dark text-white border-secondary shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-inbox fs-1 text-warning d-block mb-2"></i>
                        <?php if ($keyword !== '' || $filterkategori !== ''): ?>
                            <p class="mb-2">Tidak ada panduan yang cocok dengan filter atau kata kunci yang dipilih.</p>
                            <a href="index.php?page=<?= htmlspecialchars($_GET['page'] ?? 'panduan-berburu', ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-outline-warning btn-sm">
                                Tampilkan Semua Panduan
                            </a>
                        <?php else: ?>
                            <p class="mb-0 text-white-50">Belum ada panduan yang tersedia.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>