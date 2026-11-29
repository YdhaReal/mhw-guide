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

    <!-- Kotak Informasi / Fitur Cepat -->
    <div class="row">
        <div class="col-lg-6 col-12">
            <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #f39c12 !important;">
                <div class="inner">
                    <h3>Panduan</h3>
                    <p>Lihat Arsip Berita & Taktik Guild</p>
                </div>
                <div class="icon text-warning opacity-25">
                    <i class="fas fa-book-open"></i>
                </div>
                <a href="index.php?page=pengumuman" class="small-box-footer link-light link-underline-opacity-0 bg-secondary bg-opacity-25 p-2 d-block text-center">
                    Buka Arsip <i class="fas fa-arrow-circle-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-6 col-12">
            <div class="small-box text-bg-dark border border-secondary shadow-sm" style="border-left: 5px solid #3498db !important;">
                <div class="inner">
                    <h3>Status</h3>
                    <p>Akses Pembaca / Hunter Terverifikasi</p>
                </div>
                <div class="icon text-primary opacity-25">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <span class="small-box-footer bg-secondary bg-opacity-25 p-2 d-block text-center text-muted">
                    Ready for Hunt
                </span>
            </div>
        </div>
    </div>
</div>