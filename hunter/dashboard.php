<div class="container-fluid pt-4">
    <!-- Banner Sambutan Utama -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark text-white shadow-lg mb-4" style="border: 2px solid #c59b27 !important;">
                <div class="card-body p-4">
                    <h2 class="fw-bold text-warning mb-2">
                        <i class="fas fa-campground me-2"></i> Selamat Datang, Hunter <?= htmlspecialchars($_SESSION['user']); ?>!
                    </h2>
                    <p class="card-text lead text-light mb-2">
                        Arsip Research Base terbuka. Akses panduan taktik monster dan rekomendasi *build* senjata terbaik untuk menaklukkan ekspedisi selanjutnya.
                    </p>
                    <hr class="bg-warning">
                    <p class="mb-0 text-muted small"><i class="fas fa-info-circle me-1"></i> Status Sesi: <span class="text-success fw-bold">Online (Active Hunter)</span></p>
                </div>
            </div>
        </div>
    </div>
    <?php
    $totalPanduan = 0;
    $totalBuild = 0;

    if (isset($db) && is_object($db)) {
        $resPanduan = $db->sql("SELECT COUNT(*) AS total FROM panduan_berburu");
    if (!empty($resPanduan)) {
        $totalPanduan = (int) ($resPanduan[0]['total'] ?? count($resPanduan));
    }
    $resBuild = $db->sql("SELECT COUNT(*) AS total FROM rekomendasi_build");
    if (!empty($resBuild)) {
        $totalBuild = (int) ($resBuild[0]['total'] ?? count($resBuild));
    }
}
$sesiHunter = $_SESSION['user'] ?? '';
?>

<!-- Kotak Informasi / Fitur Cepat -->
<div class="row g-3">
    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #f39c12 !important;">
            <div class="inner">
                <h3><?= $totalPanduan ?></h3>
                <p>Panduan Berburu & Taktik</p>
            </div>
            <div class="icon text-warning opacity-25">
                <i class="fas fa-book-open"></i>
            </div>
            <a href="index.php?page=panduan-berburu" class="small-box-footer link-light link-underline-opacity-0 bg-secondary bg-opacity-25 p-2 d-block text-center">
                Buka Panduan <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 col-12">
        <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #e67e22 !important;">
            <div class="inner">
                <h3><?= $totalBuild ?></h3>
                <p>Rekomendasi Build & Gear</p>
            </div>
            <div class="icon text-warning opacity-25">
                <i class="fas fa-shield-alt"></i>
            </div>
            <a href="index.php?page=rekomendasi-build" class="small-box-footer link-light link-underline-opacity-0 bg-secondary bg-opacity-25 p-2 d-block text-center">
                Buka Rekomendasi Build <i class="fas fa-arrow-circle-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-4 col-md-12 col-12">
        <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #3498db !important;">
            <div class="inner">
                <h3>Ready</h3>
                <p>Akses Hunter Terverifikasi</p>
            </div>
            <div class="icon text-primary opacity-25">
                <i class="fas fa-compass"></i>
            </div>
            <span class="small-box-footer bg-secondary bg-opacity-25 p-2 d-block text-center text-white-50">
                Hunter Aktif: <strong class="text-light"><?= $sesiHunter ?></strong>
            </span>
        </div>
    </div>
</div>