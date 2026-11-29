<?php
// Memulai session jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
 session_start();
}
// Fungsi untuk memeriksa hak akses
function wajibRole($roleDiizinkan) {
 // Memeriksa apakah pengguna sudah login
 if (
 !isset($_SESSION['login']) ||
 $_SESSION['login'] !== true
 ) {
 header("Location: ../index.php");
 exit;
 }
 // Memeriksa role pengguna
 if (
 !in_array(
 $_SESSION['role'],
 $roleDiizinkan,
 true
 )
 ) {
 http_response_code(403);
 echo "403 - Anda tidak memiliki hak akses!";
 exit;
 }
}
?>//cek sesi dan role setiap kali halaman private dibuka.