<?php//menambahkan user secara manual dalam kode program, tidak digunakan pada program utama. hanya menambahkan user awal
require_once "../auth.php";
wajibRole(['guild_admin']);
/*
require_once "config.php";
// 1. Buat instance / objek dari kelas Database
$db = new Database();

// Daftar akun awal untuk praktikum
$akun = [
    ['guild-admin', 'Admin123!', 'guild_admin'],
    ['contributor01', 'Contributor123!', 'contributor'],
    ['hunter01', 'Hunter123!', 'hunter'],
    ['hunter02', 'hunter222!', 'hunter']
];

foreach ($akun as $a) {
    // 2. Cek apakah username sudah ada menggunakan method get() dari kelasmu
    $cek = $db->get("users", ["user" => $a[0]]);

    if (!$cek) {
        // 3. Jika belum ada, masukkan data menggunakan method insert()
        // Menggunakan password_hash() seperti yang diminta!
        $dataSimpan = [
            "user" => $a[0],
            "pass" => password_hash($a[1], PASSWORD_DEFAULT),
            "role" => $a[2]
        ];

        $sukses = $db->insert("users", $dataSimpan);

        if ($sukses) {
            echo "Akun " . $a[0] . " berhasil dibuat.<br>";
        } else {
            echo "Gagal membuat akun " . $a[0] . ".<br>";
        }
    } else {
        echo "Akun " . $a[0] . " sudah tersedia di database.<br>";
    }
}
*/
echo "kode di dalam blok di atas digunakan untuk membuat user awal.";
?>