<?php
// dosen/route.php

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($page) {
    case 'dashboard':
        if (file_exists("dashboard.php")) {
            include "dashboard.php";
        } else {
            echo "<div class='alert alert-warning'>File dashboard.php belum ada.</div>";
        }
        break;

    case 'guild-bulletin':
        if (file_exists("guild-bulletin.php")) {
            include "guild-bulletin.php";
        } else {
            echo "<div class='alert alert-warning'>File guild-bulletin.php belum ada.</div>";
        }
        break;
    case 'form-bulletin':
        if (file_exists("form-bulletin.php")) {
            include "form-bulletin.php";
        } else {
            echo "<div class='alert alert-warning'>File form-bulletin.php belum ada.</div>";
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