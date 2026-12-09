<?php
// Panggil konfigurasi dan buat objek database
require_once __DIR__ . '/../config.php';
$db = new Database();

// Tangkap keyword pencarian dari URL (jika ada)
$keyword = $_GET['q'] ?? '';

// Urutan prioritas: pinned di atas, lalu aktif, lalu arsip, kemudian id terbaru
$orderBySql = "CASE LOWER(COALESCE(status, 'aktif')) WHEN 'pinned' THEN 1 WHEN 'aktif' THEN 2 WHEN 'arsip' THEN 3 ELSE 4 END, id DESC";

if (!empty($keyword)) {
    // Escape string sederhana untuk mencegah error kutip pada query SQL mentah
    $keyword_safe = addslashes($keyword);

    // Gunakan method sql() yang sudah pasti ada di class Database
    $data_pengumuman = $db->sql("SELECT * FROM guild_bulletin WHERE judul LIKE '%$keyword_safe%' OR isi LIKE '%$keyword_safe%' ORDER BY $orderBySql");
} else {
    // Jika tidak sedang mencari, tampilkan semua pengumuman sesuai urutan prioritas
    $data_pengumuman = $db->sql("SELECT * FROM guild_bulletin ORDER BY $orderBySql");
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
                        <i class="bi bi-megaphone-fill me-2"></i>Daftar Bulletin
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <span class="badge text-bg-secondary">
                        Total: <?= is_array($data_pengumuman) ? count($data_pengumuman) : 0; ?> Guild Bulletin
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
            <!-- Form Pencarian -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4">
                <div class="card-body py-3">
                    <form action="index.php" method="GET" class="row g-2 align-items-center">
                        <input type="hidden" name="page" value="<?= htmlspecialchars($_GET['page'] ?? 'guild-bulletin'); ?>">
                        <div class="col-md-9 col-sm-8">
                            <div class="input-group">
                                <span class="input-group-text bg-dark text-warning border-secondary">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    type="search"
                                    name="q"
                                    class="form-control bg-dark text-white border-secondary"
                                    placeholder="Cari judul atau isi pengumuman..."
                                    value="<?= htmlspecialchars($keyword); ?>"
                                >
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4 d-flex gap-2">
                            <button type="submit" class="btn btn-warning text-dark fw-semibold w-100">
                                Cari
                            </button>
                            <?php if (!empty($keyword)): ?>
                                <a href="index.php?page=<?= htmlspecialchars($_GET['page'] ?? 'guild-bulletin'); ?>" class="btn btn-outline-light">
                                    Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (!empty($keyword)): ?>
                <div class="mb-3 text-white-50 small">
                    Hasil pencarian untuk kata kunci: <strong class="text-warning">"<?= htmlspecialchars($keyword); ?>"</strong>
                </div>
            <?php endif; ?>

            <!-- Daftar Pengumuman -->
            <?php if (!empty($data_pengumuman)): ?>
                <div class="row g-3">
                    <?php foreach ($data_pengumuman as $row): ?>
                        <?php
                        $status_raw = strtolower((string) ($row['status'] ?? 'aktif'));
                        $is_pinned  = ($status_raw === 'pinned');
                        $is_arsip   = ($status_raw === 'arsip');

                        if ($is_pinned) {
                            $card_class  = 'border-warning';
                            $border_top  = '4px solid #ffc107 !important';
                            $badge_class = 'bg-warning text-dark';
                            $badge_label = '<i class="bi bi-pin-angle-fill me-1"></i>PINNED';
                        } elseif ($is_arsip) {
                            $card_class  = 'border-secondary opacity-75';
                            $border_top  = '3px solid #6c757d !important';
                            $badge_class = 'bg-secondary text-white';
                            $badge_label = '<i class="bi bi-archive me-1"></i>ARSIP';
                        } else {
                            $card_class  = 'border-secondary';
                            $border_top  = '3px solid #c59b27 !important';
                            $badge_class = 'bg-success text-white';
                            $badge_label = '<i class="bi bi-check-circle me-1"></i>AKTIF';
                        }

                        $isi_teks = (string) ($row['isi'] ?? '');
                        $cuplikan = mb_strlen($isi_teks) > 140
                            ? mb_substr($isi_teks, 0, 140) . '...'
                            : $isi_teks;
                        ?>
                        <div class="col-12 col-md-6">
                            <div class="card h-100 bg-dark text-white <?= $card_class; ?> shadow-sm" style="border-top: <?= $border_top; ?>">
                                <div class="card-body d-flex flex-column">
                                    <!-- Badge Status + Tanggal Publikasi -->
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <span class="badge <?= $badge_class; ?> fw-semibold">
                                            <?= $badge_label; ?>
                                        </span>
                                        <div class="text-white-50 small">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            <?= htmlspecialchars($row['tanggal']); ?>
                                        </div>
                                    </div>

                                    <!-- Judul -->
                                    <h5 class="card-title fw-bold text-warning mb-2">
                                        <?= htmlspecialchars($row['judul']); ?>
                                    </h5>

                                    <!-- Cuplikan Isi -->
                                    <p class="card-text text-light mb-4 flex-grow-1" style="white-space: pre-line;">
                                        <?= htmlspecialchars($cuplikan); ?>
                                    </p>

                                    <!-- Tombol link menuju halaman detail -->
                                    <div class="pt-2 border-top border-secondary">
                                        <a href="index.php?page=detail-bulletin&id=<?= (int) $row['id']; ?>" class="btn btn-outline-warning btn-sm fw-semibold">
                                            <i class="bi bi-book-open me-1"></i> Baca Pengumuman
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
                        <?php if (!empty($keyword)): ?>
                            <p class="mb-2">Tidak ada pengumuman yang cocok dengan kata kunci <strong>"<?= htmlspecialchars($keyword); ?>"</strong>.</p>
                            <a href="index.php?page=<?= htmlspecialchars($_GET['page'] ?? 'guild-bulletin'); ?>" class="btn btn-outline-warning btn-sm">
                                Tampilkan Semua Pengumuman
                            </a>
                        <?php else: ?>
                            <p class="mb-0 text-white-50">Belum ada pengumuman yang tersedia.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>