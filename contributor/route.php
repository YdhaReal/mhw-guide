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
    case 'edit-bulletin':
        if (file_exists("edit-bulletin.php")) {
            include "edit-bulletin.php";
        } else {
            echo "<div class='alert alert-warning'>File edit-bulletin.php belum ada.</div>";
        }
        break;
    case 'del-bulletin':
        if (file_exists("del-bulletin.php")) {
            include "del-bulletin.php";
        } else {
            echo "<div class='alert alert-warning'>File del-bulletin.php belum ada.</div>";
        }
        break;
         case 'detail-bulletin':
        if (file_exists("detail-bulletin.php")) {
            include "detail-bulletin.php";
        } else {
            echo "<div class='alert alert-warning'>File detail-bulletin.php belum ada.</div>";
        }
        break;

    default:
        echo "<div class='alert alert-danger'><h3>404</h3> Halaman tidak ditemukan.</div>";
        break;
}
?>