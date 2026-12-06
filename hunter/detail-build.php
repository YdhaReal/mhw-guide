<?php
require_once __DIR__ . '/../config.php';
$db = new Database();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "<script>alert('ID build tidak valid!'); window.location='index.php?page=rekomendasi-build';</script>";
    exit;
}

// Ambil data dari tabel 'rekomendasi_build' berdasarkan ID
$detail = $db->get('rekomendasi_build', ['id' => $id]);

if (!$detail) {
    echo "<script>alert('Data build tidak ditemukan!'); window.location='index.php?page=rekomendasi-build';</script>";
    exit;
}

$kategori = trim($detail['kategori'] ?? 'Meta DPS');
if ($kategori === '') {
    $kategori = 'Meta DPS';
}

$badgeClass = 'bg-secondary text-white';
$kategoriIcon = 'bi-bookmark-fill';
if (strcasecmp($kategori, 'Meta DPS') === 0) {
    $badgeClass = 'bg-danger text-white';
    $kategoriIcon = 'bi-fire';
} elseif (strcasecmp($kategori, 'Comfort Build') === 0) {
    $badgeClass = 'bg-success text-white';
    $kategoriIcon = 'bi-shield-check';
} elseif (strcasecmp($kategori, 'Progression') === 0) {
    $badgeClass = 'bg-primary text-white';
    $kategoriIcon = 'bi-graph-up-arrow';
} elseif (strcasecmp($kategori, 'Support') === 0) {
    $badgeClass = 'bg-info text-dark';
    $kategoriIcon = 'bi-heart-pulse-fill';
}

$slots = [
    'Weapon' => $detail['senjata'] ?? '',
    'Head'   => $detail['helm'] ?? '',
    'Chest'  => $detail['chest'] ?? '',
    'Arms'   => $detail['arms'] ?? '',
    'Waist'  => $detail['waist'] ?? '',
    'Legs'   => $detail['legs'] ?? '',
    'Charm'  => $detail['charm'] ?? ''
];

$skillUtama = trim($detail['skill_utama'] ?? '');
$catatanBuild = $detail['catatan_build'] ?? '';
$penulis = trim($detail['penulis'] ?? '');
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
                        <i class="bi bi-shield-shaded me-2"></i>Detail Rekomendasi Build
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <a href="index.php?page=rekomendasi-build" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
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
            <!-- Card Detail Build -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="bi bi-crosshair me-2"></i><?= htmlspecialchars($detail['judul_build'] ?? '') ?>
                    </h3>
                    <span class="badge <?= htmlspecialchars($badgeClass) ?> px-3 py-2 fs-6 fw-semibold">
                        <i class="bi <?= htmlspecialchars($kategoriIcon) ?> me-1"></i><?= htmlspecialchars($kategori) ?>
                    </span>
                </div>

                <div class="card-body">
                    <!-- Metadata Penulis & Tanggal -->
                    <div class="d-flex flex-wrap align-items-center gap-3 text-white-50 small mb-4">
                        <span>
                            <i class="bi bi-calendar-event me-1 text-warning"></i>
                            Dipublikasikan:
                            <strong class="text-light"><?= htmlspecialchars($detail['tanggal'] ?? '-') ?></strong>
                        </span>
                        <?php if ($penulis !== ''): ?>
                            <span>
                                <i class="bi bi-person-badge-fill me-1 text-warning"></i>
                                Penulis:
                                <strong class="text-warning"><?= htmlspecialchars($penulis) ?></strong>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Komposisi Gear Per Slot -->
                    <div class="row g-3 mb-4">
                        <?php foreach ($slots as $labelSlot => $nilaiSlot): ?>
                            <?php
                            $isiSlot = trim((string) $nilaiSlot);
                            $isWeapon = ($labelSlot === 'Weapon');
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="p-3 rounded bg-black bg-opacity-50 border <?= $isWeapon ? 'border-warning border-opacity-75' : 'border-secondary' ?> h-100">
                                    <div class="text-uppercase small <?= $isWeapon ? 'text-warning' : 'text-white-50' ?> fw-semibold mb-1">
                                        <i class="bi <?= $isWeapon ? 'bi-hammer' : 'bi-shield' ?> me-1"></i><?= htmlspecialchars($labelSlot) ?>
                                    </div>
                                    <div class="fw-bold <?= $isiSlot !== '' ? ($isWeapon ? 'text-warning fs-6' : 'text-light') : 'text-white-50' ?>">
                                        <?= $isiSlot !== '' ? htmlspecialchars($isiSlot) : '-' ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Skill Utama & Dekorasi -->
                    <?php if ($skillUtama !== ''): ?>
                        <div class="p-3 rounded bg-black bg-opacity-50 border border-info border-opacity-50 mb-4">
                            <div class="text-uppercase small text-info fw-semibold mb-1">
                                <i class="bi bi-stars me-1"></i>Skill Utama & Dekorasi
                            </div>
                            <div class="text-light" style="white-space: pre-line; line-height: 1.75;">
                                <?= htmlspecialchars($skillUtama) ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <hr class="border-secondary">

                    <?php if (!empty($detail['gambar'])): ?>
                        <div class="mb-4 text-center">
                            <img
                                src="../assets/img2/<?= htmlspecialchars(basename($detail['gambar'])) ?>"
                                alt="<?= htmlspecialchars($detail['judul_build'] ?? 'Ilustrasi Build') ?>"
                                class="img-fluid rounded border border-secondary shadow-sm"
                                style="max-height: 420px; object-fit: contain;"
                            >
                        </div>
                    <?php endif; ?>

                    <div class="fs-6 text-light" style="white-space: pre-line; line-height: 1.85;">
                        <?= htmlspecialchars($catatanBuild) ?>
                    </div>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>