<?php
session_start();
error_reporting(0);

if (isset($_SESSION['login'])) {
    if (isset($_SESSION['contributor'])) {
        header("location: ./contributor");
        exit;
    } elseif (isset($_SESSION['hunter'])) {
        header("location: ./hunter");
        exit;
    } elseif (isset($_SESSION['guild_admin'])) {
        header("location: ./guild_admin");
        exit;
    }
} else {
    require_once 'config.php';
    $db = new Database();

    if (isset($_POST['clogin'])) {
        $tuser = trim($_POST['tuser']);//password pada database menggunakan password_hash() jadi tidak bisa menggunakan countWhere yang langsung mengambil password dari database.
        $tpass = $_POST['tpass'];

        $d = $db->get("users", ['user' => $tuser]);

        if ($d && password_verify($tpass, $d['pass'])) {//untuk memverifikasi hash secara kriptografi.
            $_SESSION['login'] = true;
            $_SESSION['user']  = $d['user'];
            $_SESSION['role']  = $d['role'];

            if ($d['role'] == "contributor") {
                $_SESSION['contributor'] = true;
                header("location: ./contributor");
                exit;
            } elseif ($d['role'] == "hunter") {
                $_SESSION['hunter'] = true;
                header("location: ./hunter");
                exit;
            } elseif ($d['role'] == "guild_admin") {
                $_SESSION['guild_admin'] = true;
                header("location: ./guild_admin");
                exit;
            }
        } else {
            echo "<script>alert('Username atau Password Salah!');</script>";
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>MHW Guild Portal | Hunter Login</title>

    <!--begin::Theme Init-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }
        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {}
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'dark'; // Default ke dark mode agar bernuansa Guild
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="preload" href="assets/css/adminlte.css" as="style" />

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
      /* Kustomisasi Tema Monster Hunter Guild Hall */
      body.login-page {
        background: linear-gradient(rgba(10, 12, 15, 0.8), rgba(15, 20, 25, 0.95)), url('assets/img/mhw-bg-login.jpg') center/cover no-repeat fixed;
        background-color: #0d1117;
      }
      .login-box .card {
        background: rgba(24, 29, 38, 0.95);
        border: 2px solid #c59b27; /* Aksen emas perunggu Guild */
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.8);
      }
      .login-logo a {
        color: #f39c12 !important;
        font-weight: 800;
        text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.9);
        letter-spacing: 0.5px;
        font-size: 1.8rem;
      }
      .login-box-msg {
        color: #a0aec0;
        font-weight: 600;
        font-size: 0.95rem;
      }
      .form-control {
        background-color: #12161d !important;
        color: #fff !important;
        border-color: #3a4454 !important;
      }
      .form-control:focus {
        border-color: #c59b27 !important;
        box-shadow: 0 0 0 0.2rem rgba(197, 155, 39, 0.25);
      }
      .input-group-text {
        background-color: #1a222d !important;
        color: #c59b27 !important;
        border-color: #3a4454 !important;
      }
      .btn-primary {
        background-color: #c59b27 !important;
        border-color: #b0881f !important;
        color: #fff !important;
        font-weight: bold;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 12px rgba(197, 155, 39, 0.3);
      }
      .btn-primary:hover {
        background-color: #d4a72c !important;
        border-color: #c59b27 !important;
      }
    </style>
  </head>
  <!--end::Head-->

  <!--begin::Body-->
  <body class="login-page bg-body-secondary">
    <main class="login-box">
      <div class="login-logo">
        <a href="#"><b>MHW Guild</b> Portal</a>
      </div>
      <!-- /.login-logo -->
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg"><i class="fas fa-shield-alt text-warning mr-1"></i> Lapor Masuk, Hunter & Pengurus</p>

          <form action="" method="post">
            <label class="visually-hidden" for="loginUser">User</label>
            <div class="input-group mb-3">
              <input id="loginUser" type="text" class="form-control" name="tuser" placeholder="Hunter ID / Username" required autocomplete="off" />
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>

            <label class="visually-hidden" for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input
                id="loginPassword"
                type="password"
                name="tpass"
                class="form-control"
                placeholder="Password" required
              />
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>

            <!--begin::Row-->
            <div class="row">
              <div class="col-12 text-center mt-2">
                <button type="submit" name="clogin" class="btn btn-primary btn-block px-4 py-2">Masuk Guild Hall</button>
              </div>
            </div>
            <!--end::Row-->
          </form>
        </div>
        <!-- /.login-card-body -->
        <div class="text-center mt-3">
            <a href="register.php" class="text-warning small text-decoration-none">
              <i class="fas fa-user-plus me-1"></i> Belum punya akun? Daftar Hunter baru
            </a>
          </div>
      </div>
    </main>
    <!-- /.login-box -->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    
    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->

    <!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <script src="../js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
  </body>
</html>