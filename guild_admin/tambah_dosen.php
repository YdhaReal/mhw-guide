<?php
require_once "../config.php";

// Inisialisasi objek Database
$db = new Database();

$user = "dosen02";
$pass = "Dosen456!";
$role = "dosen";

// PERBAIKAN: Tambahkan tanda "$" di depan dataBaru
$dataBaru = [
    'user' => $user,
    'pass' => password_hash($pass, PASSWORD_DEFAULT),
    'role' => $role
];

// Panggil method insert dari class Database
$eksekusi = $db->insert("users", $dataBaru);

if ($eksekusi == 1) {
    echo "Pengguna berhasil ditambahkan!";
} else {
    echo "Gagal menambahkan pengguna (kemungkinan username sudah ada).";
}
?>