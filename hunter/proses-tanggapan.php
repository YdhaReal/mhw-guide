<?php
// 1. Panggil konfigurasi utama dan mulai sesi
require_once __DIR__ . '/../config.php';
session_start();

$db = new Database();

// 2. Simulasi identitas hunter sementara jika session belum dipakai
$nama_hunter = $_SESSION['user'];

// 3. Validasi apakah form dikirim via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bulletin_id   = $_POST['bulletin_id'] ?? null;
    $isi_tanggapan = trim($_POST['pesan'] ?? '');

    // Validasi data kosong
    if (empty($bulletin_id) || empty($isi_tanggapan)) {
        echo "<script>alert('Tanggapan tidak boleh kosong!'); window.history.back();</script>";
        exit;
    }

    // 4. Pastikan bulletin dengan ID tersebut tersedia di database
    $cek_bulletin = $db->get('guild_bulletin', ['id' => $bulletin_id]);

    if (!$cek_bulletin) {
        echo "<script>alert('Bulletin tidak ditemukan atau sudah dihapus!'); window.location='index.php?page=guild-bulletin';</script>";
        exit;
    }

    // 5. Simpan tanggapan ke database menggunakan method insert()
    $simpan = $db->insert('tanggapan_bulletin', [
        'bulletin_id' => $bulletin_id,
        'pesan'   => $isi_tanggapan,
        'tanggal'     => date('Y-m-d H:i:s'),
        'nama_hunter' =>$nama_hunter
    ]);

    if ($simpan) {
        echo "<script>alert('Tanggapan berhasil dikirim!'); window.location='index.php?page=detail-bulletin&id={$bulletin_id}';</script>";
    } else {
        echo "<script>alert('Gagal mengirim tanggapan. Silakan coba lagi!'); window.history.back();</script>";
    }
} else {
    // Jika diakses langsung tanpa POST
    header("Location: index.php?page=guild-bulletin");
    exit;
}