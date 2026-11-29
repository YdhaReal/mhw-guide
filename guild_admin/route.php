<?php
// guild_admin/route.php

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($page) {
    case 'dashboard':
        if (file_exists("dashboard.php")) {
            include "dashboard.php";
        } else {
            echo "<div class='alert alert-warning'>File dashboard.php belum ada.</div>";
        }
        break;

    case 'pengumuman':
        if (file_exists("pengumuman.php")) {
            include "pengumuman.php";
        } else {
            echo "<div class='alert alert-warning'>File pengumuman.php belum ada.</div>";
        }
        break;
    case 'tambah_pengumuman':
        if (file_exists("tambah_pengumuman.php")) {
            include "tambah_pengumuman.php";
        } else {
            echo "<div class='alert alert-warning'>File tambah_pengumuman.php belum ada.</div>";
        }
        break;
    case 'edit-pengumuman':
        if (file_exists("edit-pengumuman.php")) {
            include "edit-pengumuman.php";
        } else {
            echo "<div class='alert alert-warning'>File edit-pengumuman.php belum ada.</div>";
        }
        break;
    case 'hapus-pengumuman':
        if (file_exists("hapus-pengumuman.php")) {
            include "hapus-pengumuman.php";
        } else {
            echo "<div class='alert alert-warning'>File hapus-pengumuman.php belum ada.</div>";
        }
        break;
         case 'detail-pengumuman':
        if (file_exists("detail-pengumuman.php")) {
            include "detail-pengumuman.php";
        } else {
            echo "<div class='alert alert-warning'>File detail-pengumuman.php belum ada.</div>";
        }
        break;

    default:
        echo "<div class='alert alert-danger'><h3>404</h3> Halaman tidak ditemukan.</div>";
        break;
}
?>