<!--begin::Row-->
<div class="row">
  <div class="col-lg-12">
    <!-- Banner Sambutan Guild Command -->
    <div class="card bg-dark text-white border-warning mb-4 shadow-lg" style="border: 2px solid #c59b27 !important;">
      <div class="card-body p-4">
        <h2 class="fw-bold text-warning"><i class="fas fa-crown me-2"></i> Selamat Datang, Commander <?= htmlspecialchars($_SESSION['user']); ?>!</h2>
        <p class="lead mb-2 text-light">
          Research Commission Command Center aktif. Kamu memiliki hak akses penuh untuk mengelola data akun pengguna, memoderasi taktik monster, serta memantau seluruh arsip *build* senjata di portal.
        </p>
        <hr class="bg-warning">
        <p class="mb-0 text-muted small"><i class="fas fa-shield-alt me-1"></i> Status Otoritas: <span class="text-danger fw-bold">Guild Admin / Super Access</span></p>
      </div>
    </div>
  </div>
</div>
<!--end::Row-->

<!--begin::Row - Kotak Statistik / Quick Command -->
<div class="row">
  <!-- Kolom Statistik 1: Manajemen User -->
  <div class="col-lg-4 col-6">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #e74c3c !important;">
      <div class="inner">
        <h3>User</h3>
        <p>Kelola Pengguna & Hak Akses</p>
      </div>
      <div class="icon text-danger opacity-25">
        <i class="fas fa-users-cog"></i>
      </div>
      <a href="index.php?page=users" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Kelola User <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>

  <!-- Kolom Statistik 2: Manajemen Arsip / Pengumuman -->
  <div class="col-lg-4 col-6">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #f39c12 !important;">
      <div class="inner">
        <h3>Arsip</h3>
        <p>Moderasi Catatan & Pengumuman</p>
      </div>
      <div class="icon text-warning opacity-25">
        <i class="fas fa-journal-whills"></i>
      </div>
      <a href="index.php?page=pengumuman" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Buka Arsip <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>

  <!-- Kolom Statistik 3: Entri Data Baru -->
  <div class="col-lg-4 col-12">
    <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #2ecc71 !important;">
      <div class="inner">
        <h3>Entri</h3>
        <p>Tambah Data & Pengumuman Baru</p>
      </div>
      <div class="icon text-success opacity-25">
        <i class="fas fa-plus-circle"></i>
      </div>
      <a href="index.php?page=tambah_pengumuman" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-75-hover bg-secondary bg-opacity-25 p-2 d-block text-center">
        Buat Entri <i class="fas fa-arrow-circle-right ms-1"></i>
      </a>
    </div>
  </div>
</div>
<!--end::Row-->