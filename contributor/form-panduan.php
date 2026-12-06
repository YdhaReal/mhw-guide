<?php
$id = $_GET['id'] ?? '';
$data = [];
if (!empty($id)) {
  $data = $db->get("panduan_berburu", ['id' => $id]) ?? [];
}

if (!empty($_POST['csimpan'])) {
  $tjudul = trim($_POST['tjudul'] ?? '');
  $tkategori = trim($_POST['tkategori'] ?? 'Monster Hunt');
  $tmonster = trim($_POST['tmonster'] ?? '');
  $tkelemahan = trim($_POST['tkelemahan'] ?? '');
  $tisi = trim($_POST['tisi'] ?? '');

  $sesiPenulis = $_SESSION['user'] ?? '';

  $tfile = $_FILES['tfile'] ?? null;
  $namafileLama = $data['gambar'] ?? '';
  $namafile = $namafileLama;

  if (!empty($tfile['name'])) {
    $namafileBaru = basename($tfile['name']);
    $targetPath = "../assets/img2/" . $namafileBaru;

    if (move_uploaded_file($tfile['tmp_name'], $targetPath)) {
      if (!empty($namafileLama) && $namafileLama !== $namafileBaru) {
        $oldPath = "../assets/img2/" . basename($namafileLama);
        if (file_exists($oldPath)) {
          unlink($oldPath);
        }
      }
      $namafile = $namafileBaru;
    }
  }

  $waktu = date("Y-m-d H:i:s");

  $payload = [
    'judul' => $tjudul,
    'kategori' => $tkategori,
    'nama_monster' => $tmonster,
    'kelemahan_elemen' => $tkelemahan,
    'isi_panduan' => $tisi,
    'gambar' => $namafile,
    'penulis'=> $sesiPenulis,
    'tanggal' => $waktu
  ];

  if (empty($id)) {
    $db->insert("panduan_berburu", $payload);
  } else {
    $db->save("panduan_berburu", $payload, ['id' => $id]);
  }

  echo "<script>window.location.assign('./?page=panduan-berburu');</script>";
  exit;
}

$kategoriAktif = $data['kategori'] ?? 'Monster Hunt';
?>

<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-bold text-warning">
            <i class="fas fa-book-open me-2"></i>Form Panduan Berburu
          </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="./" class="text-decoration-none">Dashboard Guild</a></li>
              <li class="breadcrumb-item active" aria-current="page">Form Panduan Berburu</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <!--begin::Card-->
          <div class="card bg-dark text-white border-secondary shadow-sm" style="border-top: 3px solid #c59b27 !important;">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0 text-light">
                <i class="fas fa-compass me-2 text-warning"></i><?= empty($id) ? 'Tambah Panduan Berburu' : 'Edit Panduan Berburu' ?>
              </h3>
              <div class="card-tools">
                <button
                  type="button"
                  class="btn btn-tool text-light"
                  data-lte-toggle="card-collapse"
                  aria-label="Collapse card"
                >
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
              </div>
            </div>
            <!-- /.card-header -->

            <form method="post" action="#" enctype="multipart/form-data">
              <div class="card-body">
                <div class="row g-3 mb-3">
                  <div class="col-md-8">
                    <label class="form-label text-warning fw-semibold">Judul Panduan</label>
                    <input
                      type="text"
                      name="tjudul"
                      class="form-control bg-dark text-white border-secondary"
                      required
                      value="<?= htmlspecialchars($data['judul'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-4">
                    <label class="form-label text-warning fw-semibold">Kategori Panduan</label>
                    <select name="tkategori" class="form-select bg-dark text-white border-secondary" required>
                      <option value="Monster Hunt" <?= ($kategoriAktif === 'Monster Hunt') ? 'selected' : '' ?>>Monster Hunt</option>
                      <option value="Mekanik Dasar" <?= ($kategoriAktif === 'Mekanik Dasar') ? 'selected' : '' ?>>Mekanik Dasar</option>
                      <option value="Tips Pemula" <?= ($kategoriAktif === 'Tips Pemula') ? 'selected' : '' ?>>Tips Pemula</option>
                    </select>
                  </div>
                </div>

                <div class="row g-3 mb-3">
                  <div class="col-md-6">
                    <label class="form-label text-warning fw-semibold">Target Monster (Opsional)</label>
                    <input
                      type="text"
                      name="tmonster"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Rathalos, Diablos, Nergigante"
                      value="<?= htmlspecialchars($data['nama_monster'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-warning fw-semibold">Kelemahan Elemen / Status (Opsional)</label>
                    <input
                      type="text"
                      name="tkelemahan"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Dragon, Ice, Paralysis"
                      value="<?= htmlspecialchars($data['kelemahan_elemen'] ?? '') ?>"
                    >
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label text-warning fw-semibold">Isi Panduan</label>
                  <textarea
                    rows="6"
                    class="form-control bg-dark text-white border-secondary"
                    name="tisi"
                    required
                  ><?= htmlspecialchars($data['isi_panduan'] ?? ($data['isi'] ?? '')) ?></textarea>
                </div>

                <div class="mb-2">
                  <label class="form-label text-warning fw-semibold">Lampiran Gambar</label>
                  <input type="file" name="tfile" class="form-control bg-dark text-white border-secondary">
                  <?php if (!empty($data['gambar'])): ?>
                    <div class="form-text text-white-50">
                      File saat ini: <strong class="text-light"><?= htmlspecialchars(basename($data['gambar'])) ?></strong> (kosongkan jika tidak ingin mengganti gambar).
                    </div>
                  <?php endif; ?>
                </div>
              </div>
              <!-- /.card-body -->

              <div class="card-footer border-secondary d-flex justify-content-end gap-2">
                <a href="./?page=panduan-berburu" class="btn btn-outline-light btn-sm">Kembali</a>
                <input type="submit" name="csimpan" value="Simpan" class="btn btn-warning btn-sm fw-semibold text-dark">
              </div>
              <!-- /.card-footer -->
            </form>
          </div>
          <!--end::Card-->
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content-->
</main>