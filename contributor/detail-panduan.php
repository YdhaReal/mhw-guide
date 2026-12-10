<?php
$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>alert('ID Panduan tidak valid!'); window.location.assign('./?page=panduan-berburu');</script>";
    exit;
}

$detail = $db->get('panduan_berburu', ['id' => $id]);
if (!$detail) {
    echo "<script>alert('Data panduan tidak ditemukan!'); window.location.assign('./?page=panduan-berburu');</script>";
    exit;
}

$kategori = $detail['kategori'] ?? 'Umum';
$badgeClass = 'bg-secondary';
if ($kategori === 'Monster Hunt') {
    $badgeClass = 'bg-danger';
} elseif ($kategori === 'Mekanik Dasar') {
    $badgeClass = 'bg-primary';
} elseif ($kategori === 'Tips Pemula') {
    $badgeClass = 'bg-success';
}

$namaMonster = trim($detail['nama_monster'] ?? '');
$kelemahan = trim($detail['kelemahan_elemen'] ?? '');
$isiPanduan = $detail['isi_panduan'];

$daftar_tanggapan = $db->getWhere('tanggapan_panduan', ['panduan_id' => $id]) ?? [];
?>

<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3 fw-bold text-warning">
                        <i class="fas fa-book-open me-2"></i>Detail Panduan Berburu
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <a href="./?page=panduan-berburu" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <!--begin::App Content-->
    <div class="app-content">
        <div class="container-fluid">
            <!-- Card Detail Panduan -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="fas fa-compass me-2"></i><?= htmlspecialchars($detail['judul'] ?? '') ?>
                    </h3>
                    <span class="badge <?= htmlspecialchars($badgeClass) ?> px-3 py-2">
                        <i class="fas fa-tag me-1"></i><?= htmlspecialchars($kategori) ?>
                    </span>
                </div>

                <div class="card-body">
                    <p class="text-white-50 small mb-3">
                        <i class="fas fa-calendar-alt me-1 text-warning"></i>
                        Dipublikasikan pada:
                        <strong class="text-light"><?= htmlspecialchars($detail['tanggal'] ?? '') ?></strong>
                        <?php if (!empty($detail['penulis'])): ?>
                            <span class="mx-2">|</span>
                            <i class="fas fa-user-check me-1 text-warning"></i>
                            Penulis: <strong class="text-light"><?= htmlspecialchars($detail['penulis']) ?></strong>
                        <?php endif; ?>
                    </p>

                    <?php if ($namaMonster !== '' || $kelemahan !== ''): ?>
                        <div class="row g-2 mb-3">
                            <?php if ($namaMonster !== ''): ?>
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-black bg-opacity-25 border border-secondary">
                                        <small class="text-white-50 d-block">Target Monster</small>
                                        <span class="fw-semibold text-warning">
                                            <i class="fas fa-dragon me-1"></i><?= htmlspecialchars($namaMonster) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($kelemahan !== ''): ?>
                                <div class="col-md-6">
                                    <div class="p-2 rounded bg-black bg-opacity-25 border border-secondary">
                                        <small class="text-white-50 d-block">Kelemahan Elemen / Status</small>
                                        <span class="fw-semibold text-info">
                                            <i class="fas fa-bolt me-1"></i><?= htmlspecialchars($kelemahan) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <hr class="border-secondary">

                    <?php if (!empty($detail['gambar'])): ?>
                                <?php
                                $srcGambar = '../assets/img2/' . basename($detail['gambar']);
                                $altGambar = htmlspecialchars($detail['judul'] ?? 'Ilustrasi Panduan', ENT_QUOTES, 'UTF-8');
                                ?>
                                <div class="mb-4 text-center">
                                    <img
                                        src="<?= htmlspecialchars($srcGambar, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= $altGambar ?>"
                                        class="img-fluid rounded border border-secondary shadow-sm"
                                        style="max-height: 420px; object-fit: contain; cursor: zoom-in;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalGambarFull"
                                        onclick="document.getElementById('imgFull').src = this.src; document.getElementById('imgFull').alt = this.alt;"
                                    >
                                </div>

                                <div class="modal fade" id="modalGambarFull" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-fullscreen">
                                        <div class="modal-content bg-dark border-0">
                                            <div class="modal-header border-secondary py-2">
                                                <h6 class="modal-title text-warning mb-0"><?= $altGambar ?></h6>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body d-flex align-items-center justify-content-center p-2">
                                                <img id="imgFull" src="" alt="" class="img-fluid" style="max-height: 92vh; object-fit: contain;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                    <div class="fs-6 text-light" style="white-space: pre-line; line-height: 1.8;">
                        <?= htmlspecialchars($isiPanduan) ?>
                    </div>
                </div>
            </div>

            <!-- Card Daftar Tanggapan -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-light">
                        <i class="fas fa-comments me-2 text-warning"></i>Tanggapan / Catatan Hunter
                        <span class="badge bg-warning text-dark ms-2"><?= count($daftar_tanggapan) ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($daftar_tanggapan)): ?>
                        <?php foreach ($daftar_tanggapan as $tanggapan): ?>
                            <div class="d-flex flex-column border-bottom border-secondary mb-3 pb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-warning">
                                        <i class="fas fa-user-shield me-1"></i><?= htmlspecialchars($tanggapan['nama_hunter'] ?? 'Anonymous Hunter') ?>
                                    </strong>
                                    <small class="text-white-50">
                                        <i class="fas fa-clock me-1"></i><?= htmlspecialchars($tanggapan['tanggal'] ?? '') ?>
                                    </small>
                                </div>
                                <p class="mb-0 text-light" style="white-space: pre-line;">
                                    <?= htmlspecialchars($tanggapan['pesan'] ?? '') ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-white-50 py-4">
                            <i class="fas fa-comment-slash fa-2x d-block mb-2 text-secondary"></i>
                            Belum ada tanggapan dari hunter.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>