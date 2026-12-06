<?php
// dosen/route.php

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

switch ($page) {
    //tampilan utama
    case 'dashboard':
        if (file_exists("dashboard.php")) {
            include "dashboard.php";
        } else {
            echo "<div class='alert alert-warning'>File dashboard.php belum ada.</div>";
        }
        break;
    //tampilan Guild Bulletin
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
    //tampilan Panduan Berburu
    case 'panduan-berburu':
        if (file_exists("panduan-berburu.php")) {
            include "panduan-berburu.php";
        } else {
            echo "<div class='alert alert-warning'>File panduan-berburu.php belum ada.</div>";
        }
        break;
        case 'form-panduan':
        if (file_exists("form-panduan.php")) {
            include "form-panduan.php";
        } else {
            echo "<div class='alert alert-warning'>File form-panduan.php belum ada.</div>";
        }
        break;
    case 'edit-panduan':
        if (file_exists("edit-panduan.php")) {
            include "edit-panduan.php";
        } else {
            echo "<div class='alert alert-warning'>File edit-panduan.php belum ada.</div>";
        }
        break;
    case 'del-panduan':
        if (file_exists("del-panduan.php")) {
            include "del-panduan.php";
        } else {
            echo "<div class='alert alert-warning'>File del-panduan.php belum ada.</div>";
        }
        break;
    case 'detail-panduan':
        if (file_exists("detail-panduan.php")) {
            include "detail-panduan.php";
        } else {
            echo "<div class='alert alert-warning'>File detail-panduan.php belum ada.</div>";
        }
        break;
    //Tampilan Rekomendasi Build
    case 'rekomendasi-build':
        if (file_exists("rekomendasi-build.php")) {
            include "rekomendasi-build.php";
        } else {
            echo "<div class='alert alert-warning'>File rekomendasi-build.php belum ada.</div>";
        }
        break;
        case 'form-build':
        if (file_exists("form-build.php")) {
            include "form-build.php";
        } else {
            echo "<div class='alert alert-warning'>File form-build.php belum ada.</div>";
        }
        break;
    case 'edit-build':
        if (file_exists("edit-build.php")) {
            include "edit-build.php";
        } else {
            echo "<div class='alert alert-warning'>File edit-build.php belum ada.</div>";
        }
        break;
    case 'del-build':
        if (file_exists("del-build.php")) {
            include "del-build.php";
        } else {
            echo "<div class='alert alert-warning'>File del-build.php belum ada.</div>";
        }
        break;
    case 'detail-build':
        if (file_exists("detail-build.php")) {
            include "detail-build.php";
        } else {
            echo "<div class='alert alert-warning'>File detail-build.php belum ada.</div>";
        }
        break;

    default:
        echo "<div class='alert alert-danger'><h3>404</h3> Halaman tidak ditemukan.</div>";
        break;
}
?>