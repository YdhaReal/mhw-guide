<?php
$id = $_GET['id'] ?? '';
$data = [];
if (!empty($id)) {
  $data = $db->get("rekomendasi_build", ['id' => (int) $id]) ?? [];
}

if (!empty($_POST['csimpan'])) {
  $tjudul     = trim($_POST['tjudul'] ?? '');
  $tkategori  = trim($_POST['tkategori'] ?? 'Meta DPS');
  $tsenjata   = trim($_POST['tsenjata'] ?? '');
  $thelm      = trim($_POST['thelm'] ?? '');
  $tchest     = trim($_POST['tchest'] ?? '');
  $tarms      = trim($_POST['tarms'] ?? '');
  $twaist     = trim($_POST['twaist'] ?? '');
  $tlegs      = trim($_POST['tlegs'] ?? '');
  $tcharm     = trim($_POST['tcharm'] ?? '');
  $tskill     = trim($_POST['tskill'] ?? '');
  $tcatatan   = trim($_POST['tcatatan'] ?? '');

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
    'judul_build'   => $tjudul,
    'kategori'      => $tkategori,
    'senjata'       => $tsenjata,
    'helm'          => $thelm,
    'chest'         => $tchest,
    'arms'          => $tarms,
    'waist'         => $twaist,
    'legs'          => $tlegs,
    'charm'         => $tcharm,
    'skill_utama'   => $tskill,
    'catatan_build' => $tcatatan,
    'gambar'        => $namafile,
    'penulis'       => $sesiPenulis,
    'tanggal'       => $waktu
  ];

  if (empty($id)) {
    $db->insert("rekomendasi_build", $payload);
  } else {
    $db->save("rekomendasi_build", $payload, ['id' => (int) $id]);
  }

  echo "<script>window.location.assign('./?page=rekomendasi-build');</script>";
  exit;
}

$kategoriAktif = $data['kategori'] ?? 'Meta DPS';
?>

<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-bold text-warning">
            <i class="fas fa-shield-alt me-2"></i>Form Rekomendasi Build
          </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="./" class="text-decoration-none">Dashboard Guild</a></li>
              <li class="breadcrumb-item active" aria-current="page">Form Rekomendasi Build</li>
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
                <i class="fas fa-tools me-2 text-warning"></i><?= empty($id) ? 'Tambah Rekomendasi Build' : 'Edit Rekomendasi Build' ?>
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
                    <label class="form-label text-warning fw-semibold">Judul Build</label>
                    <input
                      type="text"
                      name="tjudul"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Greatsword Master's Touch Early MR"
                      required
                      value="<?= htmlspecialchars($data['judul_build'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-4">
                    <label class="form-label text-warning fw-semibold">Kategori Build</label>
                    <select name="tkategori" class="form-select bg-dark text-white border-secondary" required>
                      <option value="Meta DPS" <?= ($kategoriAktif === 'Meta DPS') ? 'selected' : '' ?>>Meta DPS</option>
                      <option value="Comfort Build" <?= ($kategoriAktif === 'Comfort Build') ? 'selected' : '' ?>>Comfort Build</option>
                      <option value="Progression" <?= ($kategoriAktif === 'Progression') ? 'selected' : '' ?>>Progression</option>
                      <option value="Support" <?= ($kategoriAktif === 'Support') ? 'selected' : '' ?>>Support</option>
                    </select>
                  </div>
                </div>

                <div class="row g-3 mb-3">
                  <div class="col-md-6">
                    <label class="form-label text-warning fw-semibold">Senjata (Weapon)</label>
                    <input
                      type="text"
                      name="tsenjata"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Lightbreak Blade / Wyvern Ignition"
                      required
                      value="<?= htmlspecialchars($data['senjata'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-warning fw-semibold">Charm</label>
                    <input
                      type="text"
                      name="tcharm"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Challenger Charm V / Focus Charm III"
                      value="<?= htmlspecialchars($data['charm'] ?? '') ?>"
                    >
                  </div>
                </div>

                <hr class="border-secondary">
                <div class="text-warning fw-semibold small text-uppercase mb-2">
                  <i class="fas fa-user-shield me-1"></i>Komposisi Armor Set Per Bagian
                </div>

                <div class="row g-3 mb-3">
                  <div class="col-md-4">
                    <label class="form-label text-light">Helm (Head)</label>
                    <input
                      type="text"
                      name="thelm"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Kaiser Crown β+"
                      value="<?= htmlspecialchars($data['helm'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-4">
                    <label class="form-label text-light">Chest (Torso)</label>
                    <input
                      type="text"
                      name="tchest"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Damascus Mail β+"
                      value="<?= htmlspecialchars($data['chest'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-4">
                    <label class="form-label text-light">Arms (Gloves)</label>
                    <input
                      type="text"
                      name="tarms"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Kaiser Vambraces β+"
                      value="<?= htmlspecialchars($data['arms'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-light">Waist (Coil)</label>
                    <input
                      type="text"
                      name="twaist"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Kaiser Coil β+"
                      value="<?= htmlspecialchars($data['waist'] ?? '') ?>"
                    >
                  </div>

                  <div class="col-md-6">
                    <label class="form-label text-light">Legs (Greaves)</label>
                    <input
                      type="text"
                      name="tlegs"
                      class="form-control bg-dark text-white border-secondary"
                      placeholder="Contoh: Garuga Greaves β+"
                      value="<?= htmlspecialchars($data['legs'] ?? '') ?>"
                    >
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label text-warning fw-semibold">Skill Utama & Dekorasi</label>
                  <textarea
                    rows="3"
                    class="form-control bg-dark text-white border-secondary"
                    name="tskill"
                    placeholder="Contoh: Critical Eye Lv.7, Weakness Exploit Lv.3, Critical Boost Lv.3, Focus Lv.3"
                  ><?= htmlspecialchars($data['skill_utama'] ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                  <label class="form-label text-warning fw-semibold">Catatan Build & Playstyle</label>
                  <textarea
                    rows="5"
                    class="form-control bg-dark text-white border-secondary"
                    name="tcatatan"
                    placeholder="Jelaskan alur main, mantle yang dipakai, atau alternatif piece armor..."
                    required
                  ><?= htmlspecialchars($data['catatan_build'] ?? '') ?></textarea>
                </div>

                <div class="mb-2">
                  <label class="form-label text-warning fw-semibold">Lampiran Screenshot Build</label>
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
                <a href="./?page=rekomendasi-build" class="btn btn-outline-light btn-sm">Kembali</a>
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