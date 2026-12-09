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

    case 'manajemen-user':
        if (file_exists("manajemen-user.php")) {
            include "manajemen-user.php";
        } else {
            echo "<div class='alert alert-warning'>File manajemen-user.php belum ada.</div>";
        }
        break;
    case 'guild-bulletin':
        if (file_exists("guild-bulletin.php")) {
            include "guild-bulletin.php";
        } else {
            echo "<div class='alert alert-warning'>File guild-bulletin.php belum ada.</div>";
        }
        break;
    case 'moderasi-konten':
        if (file_exists("moderasi-konten.php")) {
            include "moderasi-konten.php";
        } else {
            echo "<div class='alert alert-warning'>File moderasi-konten.php belum ada.</div>";
        }
        break;
   
    default:
        echo "<div class='alert alert-danger'><h3>404</h3> Halaman tidak ditemukan.</div>";
        break;
}
?>