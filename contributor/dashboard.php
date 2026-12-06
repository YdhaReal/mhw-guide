<!--begin::Row-->
<div class="row">
  <div class="col-lg-12">
    <!-- Banner Sambutan Guild Hall -->
    <div class="card bg-dark text-white border-warning mb-4 shadow-lg" style="border: 2px solid #c59b27 !important;">
      <div class="card-body p-4">
        <h2 class="fw-bold text-warning"><i class="fas fa-campground me-2"></i> Selamat Datang kembali, Hunter <?= htmlspecialchars($_SESSION['user']); ?>!</h2>
        <p class="lead mb-2 text-light">
          Commission mencatat kontribusi aktifmu di Research Base. Gunakan panel ini untuk mencatat data taktik monster baru dan berbagi rekomendasi *build* senjata terbaik bagi para Hunter yang lain.
        </p>
        <hr class="bg-warning">
        <p class="mb-0 text-muted small"><i class="fas fa-info-circle me-1"></i> Status Sesi: <span class="text-success fw-bold">Online (Active Guild Member)</span></p>
      </div>
    </div>
  </div>
</div>
<!--end::Row-->

<!--begin::Row - Kotak Statistik / Quick Info -->
<?php
$jumlahBuild = 0;
$jumlahPanduan = 0;

if (isset($db) && is_object($db)) {
  $resBuild = $db->sql("SELECT COUNT(*) AS total FROM rekomendasi_build");
  if (!empty($resBuild)) {
    $jumlahBuild = (int) ($resBuild[0]['total'] ?? count($resBuild));
  }

  $resPanduan = $db->sql("SELECT COUNT(*) AS total FROM panduan_berburu");
  if (!empty($resPanduan)) {
    $jumlahPanduan = (int) ($resPanduan[0]['total'] ?? count($resPanduan));
  }
}

$sesiUser = $_SESSION['user'] ?? '';
?>

<div class="row">
  <!-- Kolom Statistik 1: Rekomendasi Build -->
  <div class="col-lg-4 col-6">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #f39c12 !important;">
      <div class="inner">
        <h3><?= $jumlahBuild ?></h3>
        <p>Build Senjata Dicatat</p>
      </div>
      <div class="icon text-warning opacity-25">
        <i class="fas fa-shield-alt"></i>
      </div>
      <a href="index.php?page=form-build" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Tambah Build Baru <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>

  <!-- Kolom Statistik 2: Panduan Berburu -->
  <div class="col-lg-4 col-6">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #3498db !important;">
      <div class="inner">
        <h3><?= $jumlahPanduan ?></h3>
        <p>Catatan Taktik / Panduan</p>
      </div>
      <div class="icon text-primary opacity-25">
        <i class="fas fa-book-atlas"></i>
      </div>
      <a href="index.php?page=panduan-berburu" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Lihat Arsip <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>

  <!-- Kolom Statistik 3: Akses Contributor -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #2ecc71 !important;">
      <div class="inner">
        <h3>Rank 1</h3>
        <p>Level Akses Contributor</p>
      </div>
      <div class="icon text-success opacity-25">
        <i class="fas fa-medal"></i>
      </div>
      <span class="small-box-footer bg-secondary bg-opacity-25 p-2 d-block text-center text-white-50">
        Aktif sebagai: <strong class="text-light"><?= $sesiUser ?></strong>
      </span>
    </div>
  </div>
</div>
<!--end::Row-->