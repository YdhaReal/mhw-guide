<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "<script>alert('ID Build tidak valid!'); window.location.assign('./?page=rekomendasi-build');</script>";
    exit;
}

// Ambil data build lama berdasarkan ID
$data = $db->get('rekomendasi_build', ['id' => $id]);
if (!$data) {
    echo "<script>alert('Data build tidak ditemukan!'); window.location.assign('./?page=rekomendasi-build');</script>";
    exit;
}

$uploadDir = __DIR__ . '/../assets/img2/';
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Proses jika tombol Simpan Perubahan ditekan
if (isset($_POST['update'])) {
    $judul    = trim($_POST['judul_build'] ?? '');
    $kategori = trim($_POST['kategori'] ?? 'Meta DPS');
    $senjata  = trim($_POST['senjata'] ?? '');
    $helm     = trim($_POST['helm'] ?? '');
    $chest    = trim($_POST['chest'] ?? '');
    $arms     = trim($_POST['arms'] ?? '');
    $waist    = trim($_POST['waist'] ?? '');
    $legs     = trim($_POST['legs'] ?? '');
    $charm    = trim($_POST['charm'] ?? '');
    $skill    = trim($_POST['skill_utama'] ?? '');
    $catatan  = trim($_POST['catatan_build'] ?? '');
    $tanggal  = trim($_POST['tanggal'] ?? '');
    $gambar   = $data['gambar'] ?? '';

    $sesiPenulis = $_SESSION['user'] ?? '';

    // Cek jika ada upload gambar baru
    if (!empty($_FILES['gambar']['name']) && ($_FILES['gambar']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['gambar']['tmp_name'];
        $origName = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt, true)) {
            echo "<script>alert('Format gambar tidak didukung! Gunakan JPG, JPEG, PNG, GIF, atau WEBP.');</script>";
        } else {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $newFileName = 'build_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetPath = $uploadDir . $newFileName;

            if (move_uploaded_file($tmpName, $targetPath)) {
                // Hapus gambar lama jika ada dan berbeda
                $oldFile = basename($data['gambar'] ?? '');
                if ($oldFile !== '' && $oldFile !== $newFileName) {
                    $oldPath = $uploadDir . $oldFile;
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $gambar = $newFileName;
            } else {
                echo "<script>alert('Gagal mengunggah file gambar baru!');</script>";
            }
        }
    }

    $setvals = [
        'judul_build'   => $judul,
        'kategori'      => $kategori,
        'senjata'       => $senjata,
        'helm'          => $helm,
        'chest'         => $chest,
        'arms'          => $arms,
        'waist'         => $waist,
        'legs'          => $legs,
        'charm'         => $charm,
        'skill_utama'   => $skill,
        'catatan_build' => $catatan,
        'gambar'        => $gambar,
        'penulis'       => $sesiPenulis,
        'tanggal'       => $tanggal !== '' ? $tanggal : date('Y-m-d H:i:s')
    ];

    $condition = [
        'id' => $id
    ];

    $update = $db->save('rekomendasi_build', $setvals, $condition);

    if ($update) {
        echo "<script>alert('Rekomendasi build berhasil diperbarui!'); window.location.assign('./?page=rekomendasi-build');</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui rekomendasi build!');</script>";
    }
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
                        <i class="fas fa-edit me-2"></i>Edit Rekomendasi Build
                    </h1>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <a href="./?page=rekomendasi-build" class="btn btn-outline-light btn-sm">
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
            <div class="row">
                <div class="col-12">
                    <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                        <div class="card-header border-secondary">
                            <h3 class="card-title mb-0 fw-bold text-warning">
                                <i class="fas fa-shield-alt me-2"></i>Form Edit Rekomendasi Build
                            </h3>
                        </div>
                        <!--begin::Form-->
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-8">
                                        <label for="judul_build" class="form-label text-light">Judul Build</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="judul_build"
                                            name="judul_build"
                                            value="<?= htmlspecialchars($data['judul_build'] ?? ''); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kategori" class="form-label text-light">Kategori Build</label>
                                        <select
                                            class="form-select bg-dark text-white border-secondary"
                                            id="kategori"
                                            name="kategori"
                                            required
                                        >
                                            <option value="Meta DPS" <?= ($kategoriAktif === 'Meta DPS') ? 'selected' : '' ?>>Meta DPS</option>
                                            <option value="Comfort Build" <?= ($kategoriAktif === 'Comfort Build') ? 'selected' : '' ?>>Comfort Build</option>
                                            <option value="Progression" <?= ($kategoriAktif === 'Progression') ? 'selected' : '' ?>>Progression</option>
                                            <option value="Support" <?= ($kategoriAktif === 'Support') ? 'selected' : '' ?>>Support</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="senjata" class="form-label text-light">Senjata (Weapon)</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="senjata"
                                            name="senjata"
                                            value="<?= htmlspecialchars($data['senjata'] ?? ''); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label for="charm" class="form-label text-light">Charm</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="charm"
                                            name="charm"
                                            value="<?= htmlspecialchars($data['charm'] ?? ''); ?>"
                                        >
                                    </div>
                                </div>

                                <hr class="border-secondary">
                                <div class="text-warning fw-semibold small text-uppercase mb-2">
                                    <i class="fas fa-user-shield me-1"></i>Komposisi Armor Set Per Bagian
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-4">
                                        <label for="helm" class="form-label text-light">Helm (Head)</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="helm"
                                            name="helm"
                                            value="<?= htmlspecialchars($data['helm'] ?? ''); ?>"
                                        >
                                    </div>

                                    <div class="col-md-4">
                                        <label for="chest" class="form-label text-light">Chest (Torso)</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="chest"
                                            name="chest"
                                            value="<?= htmlspecialchars($data['chest'] ?? ''); ?>"
                                        >
                                    </div>

                                    <div class="col-md-4">
                                        <label for="arms" class="form-label text-light">Arms (Gloves)</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="arms"
                                            name="arms"
                                            value="<?= htmlspecialchars($data['arms'] ?? ''); ?>"
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label for="waist" class="form-label text-light">Waist (Coil)</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="waist"
                                            name="waist"
                                            value="<?= htmlspecialchars($data['waist'] ?? ''); ?>"
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label for="legs" class="form-label text-light">Legs (Greaves)</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="legs"
                                            name="legs"
                                            value="<?= htmlspecialchars($data['legs'] ?? ''); ?>"
                                        >
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="skill_utama" class="form-label text-light">Skill Utama & Dekorasi</label>
                                    <textarea
                                        class="form-control bg-dark text-white border-secondary"
                                        id="skill_utama"
                                        name="skill_utama"
                                        rows="3"
                                    ><?= htmlspecialchars($data['skill_utama'] ?? ''); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="catatan_build" class="form-label text-light">Catatan Build & Playstyle</label>
                                    <textarea
                                        class="form-control bg-dark text-white border-secondary"
                                        id="catatan_build"
                                        name="catatan_build"
                                        rows="5"
                                        required
                                    ><?= htmlspecialchars($data['catatan_build'] ?? ''); ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="tanggal" class="form-label text-light">Tanggal</label>
                                    <input
                                        type="datetime-local"
                                        class="form-control bg-dark text-white border-secondary"
                                        id="tanggal"
                                        name="tanggal"
                                        value="<?= !empty($data['tanggal']) ? date('Y-m-d\TH:i', strtotime($data['tanggal'])) : ''; ?>"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="gambar" class="form-label text-light">Gambar Lampiran</label>
                                    <?php if (!empty($data['gambar'])): ?>
                                        <div class="mb-2">
                                            <img
                                                src="../assets/img2/<?= htmlspecialchars(basename($data['gambar'])); ?>"
                                                alt="Gambar Build Saat Ini"
                                                class="img-thumbnail bg-dark border-secondary"
                                                style="max-height: 200px; object-fit: contain;"
                                            >
                                            <div class="form-text text-white-50">
                                                File saat ini: <code><?= htmlspecialchars(basename($data['gambar'])); ?></code>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <input
                                        type="file"
                                        class="form-control bg-dark text-white border-secondary"
                                        id="gambar"
                                        name="gambar"
                                        accept=".jpg,.jpeg,.png,.gif,.webp"
                                    >
                                    <div class="form-text text-white-50">
                                        Kosongkan jika tidak ingin mengganti gambar.
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer border-secondary d-flex gap-2">
                                <button type="submit" name="update" class="btn btn-warning text-dark fw-semibold">
                                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                                </button>
                                <a href="./?page=rekomendasi-build" class="btn btn-outline-secondary text-light">
                                    Batal
                                </a>
                            </div>
                        </form>
                        <!--end::Form-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content-->
</main>