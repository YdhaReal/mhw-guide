<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    echo "<script>alert('ID Bulletin tidak valid!'); window.location.assign('./?page=guild-bulletin');</script>";
    exit;
}

// Ambil data bulletin lama berdasarkan ID
$data = $db->get('guild_bulletin', ['id' => $id]);
if (!$data) {
    echo "<script>alert('Data bulletin tidak ditemukan!'); window.location.assign('./?page=guild-bulletin');</script>";
    exit;
}

$uploadDir = __DIR__ . '/../assets/img2/';
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Proses jika tombol Simpan Perubahan ditekan
if (isset($_POST['update'])) {
    $judul   = trim($_POST['judul'] ?? '');
    $isi     = trim($_POST['isi'] ?? '');
    $tanggal = trim($_POST['tanggal'] ?? '');
    $gambar  = $data['gambar'] ?? '';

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

            $newFileName = 'bulletin_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $targetPath = $uploadDir . $newFileName;

            if (move_uploaded_file($tmpName, $targetPath)) {
                // Hapus gambar lama jika ada dan berbeda
                $oldFile = basename($data['gambar'] ?? '');
                if ($oldFile !== '') {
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
        'judul'   => $judul,
        'isi'     => $isi,
        'gambar'  => $gambar,
        'tanggal' => $tanggal
    ];

    $condition = [
        'id' => $id
    ];

    $update = $db->save('guild_bulletin', $setvals, $condition);

    if ($update) {
        echo "<script>alert('Bulletin berhasil diperbarui!'); window.location.assign('./?page=guild-bulletin');</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui bulletin!');</script>";
    }
}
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
                        <i class="fas fa-edit me-2"></i>Edit Guild Bulletin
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
            <!--begin::Row-->
            <div class="row">
                <div class="col-12">
                    <div class="card bg-dark text-white border-secondary shadow-sm mb-4" style="border-top: 3px solid #c59b27 !important;">
                        <div class="card-header border-secondary">
                            <h3 class="card-title mb-0 fw-bold text-warning">
                                <i class="fas fa-scroll me-2"></i>Form Edit Bulletin
                            </h3>
                        </div>
                        <!--begin::Form-->
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="judul" class="form-label text-light">Judul Bulletin</label>
                                    <input
                                        type="text"
                                        class="form-control bg-dark text-white border-secondary"
                                        id="judul"
                                        name="judul"
                                        value="<?= htmlspecialchars($data['judul'] ?? ''); ?>"
                                        required
                                    >
                                </div>

                                <div class="mb-3">
                                    <label for="isi" class="form-label text-light">Isi Bulletin</label>
                                    <textarea
                                        class="form-control bg-dark text-white border-secondary"
                                        id="isi"
                                        name="isi"
                                        rows="6"
                                        required
                                    ><?= htmlspecialchars($data['isi'] ?? ''); ?></textarea>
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
                                                alt="Gambar Bulletin Saat Ini"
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
                                <a href="./?page=guild-bulletin" class="btn btn-outline-secondary text-light">
                                    Batal
                                </a>
                            </div>
                        </form>
                        <!--end::Form-->
                    </div>
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>