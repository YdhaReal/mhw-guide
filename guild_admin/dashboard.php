<?php
require_once __DIR__ . '/../config.php';
$db = new Database();

$namaAdmin = htmlspecialchars((string) ($_SESSION['user'] ?? 'Commander'), ENT_QUOTES, 'UTF-8');

$totalUsers    = is_array($db->show('users')) ? count($db->show('users')) : 0;
$totalBulletin = is_array($db->show('guild_bulletin')) ? count($db->show('guild_bulletin')) : 0;
$totalPanduan  = is_array($db->show('panduan_berburu')) ? count($db->show('panduan_berburu')) : 0;
$totalBuild    = is_array($db->show('rekomendasi_build')) ? count($db->show('rekomendasi_build')) : 0;
$totalKonten   = $totalPanduan + $totalBuild;
?>

<!--begin::Row-->
<div class="row">
  <div class="col-lg-12">
    <!-- Banner Sambutan Guild Command -->
    <div class="card bg-dark text-white border-warning mb-4 shadow-lg" style="border: 2px solid #c59b27 !important;">
      <div class="card-body p-4">
        <h2 class="fw-bold text-warning"><i class="fas fa-crown me-2"></i> Selamat Datang, Commander <?= $namaAdmin; ?>!</h2>
        <p class="lead mb-2 text-light">
          Research Commission Command Center aktif. Kamu memiliki hak akses penuh untuk mengelola data akun pengguna, mengatur prioritas pengumuman, serta memoderasi panduan berburu dan *build* senjata di portal.
        </p>
        <hr class="bg-warning">
        <p class="mb-0 text-muted small"><i class="fas fa-shield-alt me-1"></i> Status Otoritas: <span class="text-danger fw-bold">Guild Admin / Super Access</span></p>
      </div>
    </div>
  </div>
</div>
<!--end::Row-->

<!--begin::Row - Kotak Statistik / Quick Command-->
<div class="row">
  <!-- Kolom Statistik 1: Manajemen User -->
  <div class="col-lg-4 col-6">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #e74c3c !important;">
      <div class="inner">
        <h3><?= (int) $totalUsers; ?></h3>
        <p>Anggota Guild & Hak Akses</p>
      </div>
      <div class="icon text-danger opacity-25">
        <i class="fas fa-users-cog"></i>
      </div>
      <a href="index.php?page=manajemen-user" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Kelola User <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>

  <!-- Kolom Statistik 2: Kendali Guild Bulletin -->
  <div class="col-lg-4 col-6">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #f39c12 !important;">
      <div class="inner">
        <h3><?= (int) $totalBulletin; ?></h3>
        <p>Bulletin (Pinned / Aktif / Arsip)</p>
      </div>
      <div class="icon text-warning opacity-25">
        <i class="fas fa-bullhorn"></i>
      </div>
      <a href="index.php?page=guild-bulletin" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Atur Bulletin <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>

  <!-- Kolom Statistik 3: Moderasi Konten -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #2ecc71 !important;">
      <div class="inner">
        <h3><?= (int) $totalKonten; ?></h3>
        <p>Panduan & Build Termoderasi</p>
      </div>
      <div class="icon text-success opacity-25">
        <i class="fas fa-shield-alt"></i>
      </div>
      <a href="index.php?page=moderasi-konten" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Moderasi Konten <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>
</div>
<!--end::Row-->