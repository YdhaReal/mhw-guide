<?php
// 1. Panggil konfigurasi utama dan mulai sesi
require_once __DIR__ . '/../config.php';
session_start();

$db = new Database();

// 2. Simulasi identitas hunter sementara jika session belum dipakai
$nama_hunter = $_SESSION['user'];

// 3. Validasi apakah form dikirim via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $panduan_id   = $_POST['panduan_id'] ?? null;
    $isi_tanggapan = trim($_POST['pesan'] ?? '');

    // Validasi data kosong
    if (empty($panduan_id) || empty($isi_tanggapan)) {
        echo "<script>alert('Tanggapan tidak boleh kosong!'); window.history.back();</script>";
        exit;
    }

    // 4. Pastikan bulletin dengan ID tersebut tersedia di database
    $cek_panduan = $db->get('panduan_berburu', ['id' => $panduan_id]);

    if (!$cek_panduan) {
        echo "<script>alert('Panduan tidak ditemukan atau sudah dihapus!'); window.location='index.php?page=panduan-berburu';</script>";
        exit;
    }

    // 5. Simpan tanggapan ke database menggunakan method insert()
    $simpan = $db->insert('tanggapan_panduan', [
        'panduan_id' => $panduan_id,
        'pesan'   => $isi_tanggapan,
        'tanggal'     => date('Y-m-d H:i:s'),
        'nama_hunter' =>$nama_hunter
    ]);

    if ($simpan) {
        echo "<script>alert('Tanggapan berhasil dikirim!'); window.location='index.php?page=detail-panduan&id={$panduan_id}';</script>";
    } else {
        echo "<script>alert('Gagal mengirim tanggapan. Silakan coba lagi!'); window.history.back();</script>";
    }
} else {
    // Jika diakses langsung tanpa POST
    header("Location: index.php?page=panduan-berburu");
    exit;
}