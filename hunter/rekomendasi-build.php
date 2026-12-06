<?php
// Panggil konfigurasi dan buat objek database
require_once __DIR__ . '/../config.php';
$db = new Database();

// Tangkap keyword pencarian dan filter kategori dari URL (jika ada)
$keyword = trim($_GET['q'] ?? '');
$filterKategori = trim($_GET['kategori'] ?? '');

$conditions = [];
if ($keyword !== '') {
    $keyword_safe = addslashes($keyword);
    $conditions[] = "(judul_build LIKE '%$keyword_safe%' OR senjata LIKE '%$keyword_safe%' OR skill_utama LIKE '%$keyword_safe%' OR catatan_build LIKE '%$keyword_safe%')";
}
if ($filterKategori !== '') {
    $kategori_safe = addslashes($filterKategori);
    $conditions[] = "LOWER(TRIM(kategori)) = LOWER(TRIM('$kategori_safe'))";
}

if (!empty($conditions)) {
    $whereClause = implode(' AND ', $conditions);
    $data_build = $db->sql("SELECT * FROM rekomendasi_build WHERE $whereClause ORDER BY id DESC");
} else {
    $data_build = $db->sql("SELECT * FROM rekomendasi_build ORDER BY id DESC");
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
                        <i class="bi bi-shield-shaded me-2"></i>Rekomendasi Build
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <span class="badge text-bg-secondary">
                        Total: <?= is_array($data_build) ? count($data_build) : 0; ?> Build Tersedia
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
                        <input type="hidden" name="page" value="<?= htmlspecialchars($_GET['page'] ?? 'rekomendasi-build'); ?>">

                        <div class="col-md-3 col-sm-4">
                            <select
                                name="kategori"
                                class="form-select bg-dark text-white border-secondary"
                                onchange="this.form.submit()"
                            >
                                <option value="">-- Semua Kategori --</option>
                                <option value="Meta DPS" <?= ($filterKategori === 'Meta DPS') ? 'selected' : ''; ?>>Meta DPS</option>
                                <option value="Comfort Build" <?= ($filterKategori === 'Comfort Build') ? 'selected' : ''; ?>>Comfort Build</option>
                                <option value="Progression" <?= ($filterKategori === 'Progression') ? 'selected' : ''; ?>>Progression</option>
                                <option value="Support" <?= ($filterKategori === 'Support') ? 'selected' : ''; ?>>Support</option>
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
                                    placeholder="Cari Judul Build, Senjata, atau Skill..."
                                    value="<?= htmlspecialchars($keyword); ?>"
                                >
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-12 d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-dark fw-semibold w-100">
                                Cari
                            </button>
                            <?php if ($keyword !== '' || $filterKategori !== ''): ?>
                                <a href="index.php?page=<?= htmlspecialchars($_GET['page'] ?? 'rekomendasi-build'); ?>" class="btn btn-outline-light">
                                    Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($keyword !== '' || $filterKategori !== ''): ?>
                <div class="mb-3 text-white-50 small">
                    Menampilkan hasil filter
                    <?php if ($filterKategori !== ''): ?>
                        kategori <strong class="text-warning"><?= htmlspecialchars($filterKategori); ?></strong>
                    <?php endif; ?>
                    <?php if ($keyword !== ''): ?>
                        dengan kata kunci <strong class="text-warning">"<?= htmlspecialchars($keyword); ?>"</strong>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Daftar Rekomendasi Build -->
            <?php if (!empty($data_build)): ?>
                <div class="row g-3">
                    <?php foreach ($data_build as $row): ?>
                        <?php
                        $katRow = trim($row['kategori'] ?? 'Meta DPS');
                        if ($katRow === '') {
                            $katRow = 'Meta DPS';
                        }

                        $badgeClass = 'bg-secondary';
                        if (strcasecmp($katRow, 'Meta DPS') === 0) {
                            $badgeClass = 'bg-danger';
                        } elseif (strcasecmp($katRow, 'Comfort Build') === 0) {
                            $badgeClass = 'bg-success';
                        } elseif (strcasecmp($katRow, 'Progression') === 0) {
                            $badgeClass = 'bg-primary';
                        } elseif (strcasecmp($katRow, 'Support') === 0) {
                            $badgeClass = 'bg-info text-dark';
                        }

                        $senjataRow = trim($row['senjata'] ?? '-');
                        $skillRow = trim($row['skill_utama'] ?? '');
                        $catatanTeks = (string) ($row['catatan_build'] ?? '');
                        $cuplikan = mb_strlen($catatanTeks) > 130
                            ? mb_substr($catatanTeks, 0, 130) . '...'
                            : $catatanTeks;
                        ?>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 bg-dark text-white border-secondary shadow-sm" style="border-top: 3px solid #c59b27 !important;">
                                <div class="card-body d-flex flex-column">
                                    <!-- Header Kartu: Judul & Badge Kategori -->
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                        <h5 class="card-title fw-bold text-warning mb-0">
                                            <?= htmlspecialchars($row['judul_build'] ?? ''); ?>
                                        </h5>
                                        <span class="badge <?= htmlspecialchars($badgeClass); ?> flex-shrink-0">
                                            <?= htmlspecialchars($katRow); ?>
                                        </span>
                                    </div>

                                    <!-- Tanggal & Penulis -->
                                    <div class="text-white-50 small mb-3">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        <?= htmlspecialchars($row['tanggal'] ?? ''); ?>
                                        <?php if (!empty($row['penulis'])): ?>
                                            <span class="mx-1">•</span>
                                            <i class="bi bi-person-fill me-1 text-warning"></i>
                                            <?= htmlspecialchars($row['penulis']); ?>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Ringkasan Senjata & Skill Utama -->
                                    <div class="p-2 rounded bg-black bg-opacity-25 border border-secondary mb-3 small">
                                        <div class="mb-1">
                                            <span class="text-white-50">Weapon:</span>
                                            <strong class="text-warning"><?= htmlspecialchars($senjataRow); ?></strong>
                                        </div>
                                        <?php if ($skillRow !== ''): ?>
                                            <div class="text-truncate">
                                                <span class="text-white-50">Skill:</span>
                                                <span class="text-info"><?= htmlspecialchars($skillRow); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Cuplikan Catatan Build -->
                                    <p class="card-text text-light mb-4 flex-grow-1" style="white-space: pre-line;">
                                        <?= htmlspecialchars($cuplikan); ?>
                                    </p>

                                    <!-- Tombol link menuju halaman detail -->
                                    <div class="pt-2 border-top border-secondary">
                                        <a href="index.php?page=detail-build&id=<?= (int) $row['id']; ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                                            <i class="bi bi-shield-check me-1"></i> Lihat Detail Build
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
                        <?php if ($keyword !== '' || $filterKategori !== ''): ?>
                            <p class="mb-2">Tidak ada rekomendasi build yang cocok dengan filter atau kata kunci tersebut.</p>
                            <a href="index.php?page=<?= htmlspecialchars($_GET['page'] ?? 'rekomendasi-build'); ?>" class="btn btn-outline-warning btn-sm">
                                Tampilkan Semua Build
                            </a>
                        <?php else: ?>
                            <p class="mb-0 text-white-50">Belum ada rekomendasi build yang tersedia.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>