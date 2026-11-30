<?php
$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<script>alert('ID Bulletin tidak valid!'); window.location.assign('./?page=guild-bulletin');</script>";
    exit;
}

$detail = $db->get('guild_bulletin', ['id' => $id]);
if (!$detail) {
    echo "<script>alert('Data bulletin tidak ditemukan!'); window.location.assign('./?page=guild-bulletin');</script>";
    exit;
}

$daftar_tanggapan = $db->getWhere('tanggapan_bulletin', ['bulletin_id' => $id]) ?? [];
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
                        <i class="fas fa-scroll me-2"></i>Detail Guild Bulletin
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <a href="./?page=guild-bulletin" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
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
            <!-- Card Detail Bulletin -->
            <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0 fw-bold text-warning">
                        <i class="fas fa-bullhorn me-2"></i><?= htmlspecialchars($detail['judul'] ?? '') ?>
                    </h3>
                </div>
                <div class="card-body">
                    <p class="text-white-50 small mb-3">
                        <i class="fas fa-calendar-alt me-1 text-warning"></i>
                        Dipublikasikan pada:
                        <strong class="text-light"><?= htmlspecialchars($detail['tanggal'] ?? '') ?></strong>
                    </p>
                    <hr class="border-secondary">

                    <?php if (!empty($detail['gambar'])): ?>
                        <div class="mb-4 text-center">
                            <img
                                src="../assets/img2/<?= htmlspecialchars(basename($detail['gambar'])) ?>"
                                alt="<?= htmlspecialchars($detail['judul'] ?? 'Lampiran Bulletin') ?>"
                                class="img-fluid rounded border border-secondary"
                                style="max-height: 420px; object-fit: contain;"
                            >
                        </div>
                    <?php endif; ?>

                    <div class="fs-6 text-light" style="white-space: pre-line; line-height: 1.8;">
                        <?= htmlspecialchars($detail['isi'] ?? '') ?>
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
                            Belum ada tanggapan untuk bulletin ini.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>