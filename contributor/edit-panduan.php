<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "<script>alert('ID Panduan tidak valid!'); window.location.assign('./?page=panduan-berburu');</script>";
    exit;
}

// Ambil data panduan lama berdasarkan ID
$data = $db->get('panduan_berburu', ['id' => $id]);
if (!$data) {
    echo "<script>alert('Data panduan tidak ditemukan!'); window.location.assign('./?page=panduan-berburu');</script>";
    exit;
}

$uploadDir = __DIR__ . '/../assets/img2/';
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Proses jika tombol Simpan Perubahan ditekan
if (isset($_POST['update'])) {
    $judul     = trim($_POST['judul'] ?? '');
    $kategori  = trim($_POST['kategori'] ?? 'Monster Hunt');
    $monster   = trim($_POST['nama_monster'] ?? '');
    $kelemahan = trim($_POST['kelemahan_elemen'] ?? '');
    $isi       = trim($_POST['isi_panduan'] ?? '');
    $tanggal   = trim($_POST['tanggal'] ?? '');
    $gambar    = $data['gambar'] ?? '';

    $penulisAktif = $_SESSION['user'] ?? '';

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

            $newFileName = 'panduan_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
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
        'judul'            => $judul,
        'kategori'         => $kategori,
        'nama_monster'     => $monster,
        'kelemahan_elemen' => $kelemahan,
        'isi_panduan'      => $isi,
        'gambar'           => $gambar,
        'penulis'          => $penulisAktif,
        'tanggal'          => $tanggal
    ];

    $condition = [
        'id' => $id
    ];

    $update = $db->save('panduan_berburu', $setvals, $condition);

    if ($update) {
        echo "<script>alert('Panduan berburu berhasil diperbarui!'); window.location.assign('./?page=panduan-berburu');</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui panduan berburu!');</script>";
    }
}

$kategoriAktif = $data['kategori'] ?? 'Monster Hunt';
$isiLama = $data['isi_panduan'] ?? ($data['isi'] ?? '');
?>

<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3 fw-bold text-warning">
                        <i class="fas fa-edit me-2"></i>Edit Panduan Berburu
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
            <div class="row">
                <div class="col-12">
                    <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                        <div class="card-header border-secondary">
                            <h3 class="card-title mb-0 fw-bold text-warning">
                                <i class="fas fa-book-open me-2"></i>Form Edit Panduan Berburu
                            </h3>
                        </div>
                        <!--begin::Form-->
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-8">
                                        <label for="judul" class="form-label text-light">Judul Panduan</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="judul"
                                            name="judul"
                                            value="<?= htmlspecialchars($data['judul'] ?? ''); ?>"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-4">
                                        <label for="kategori" class="form-label text-light">Kategori Panduan</label>
                                        <select
                                            class="form-select bg-dark text-white border-secondary"
                                            id="kategori"
                                            name="kategori"
                                            required
                                        >
                                            <option value="Monster Hunt" <?= ($kategoriAktif === 'Monster Hunt') ? 'selected' : '' ?>>Monster Hunt</option>
                                            <option value="Mekanik Dasar" <?= ($kategoriAktif === 'Mekanik Dasar') ? 'selected' : '' ?>>Mekanik Dasar</option>
                                            <option value="Tips Pemula" <?= ($kategoriAktif === 'Tips Pemula') ? 'selected' : '' ?>>Tips Pemula</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="nama_monster" class="form-label text-light">Target Monster</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="nama_monster"
                                            name="nama_monster"
                                            placeholder="Contoh: Rathalos, Nergigante"
                                            value="<?= htmlspecialchars($data['nama_monster'] ?? ''); ?>"
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label for="kelemahan_elemen" class="form-label text-light">Kelemahan Elemen / Status</label>
                                        <input
                                            type="text"
                                            class="form-control bg-dark text-white border-secondary"
                                            id="kelemahan_elemen"
                                            name="kelemahan_elemen"
                                            placeholder="Contoh: Dragon, Thunder, Blast"
                                            value="<?= htmlspecialchars($data['kelemahan_elemen'] ?? ''); ?>"
                                        >
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="isi_panduan" class="form-label text-light">Isi Panduan</label>
                                    <textarea
                                        class="form-control bg-dark text-white border-secondary"
                                        id="isi_panduan"
                                        name="isi_panduan"
                                        rows="6"
                                        required
                                    ><?= htmlspecialchars($isiLama); ?></textarea>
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
                                                alt="Gambar Panduan Saat Ini"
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
                                <a href="./?page=panduan-berburu" class="btn btn-outline-secondary text-light">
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