<?php
session_start();
require_once "../auth.php";

// Cek apakah sudah login dan rolenya benar-benar guild_admin
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true || $_SESSION['role'] !== 'guild_admin') {
    // Kalau belum atau salah role, tendang balik ke halaman login utama
    header("Location: ../index.php");
    exit;
}
// Tangkap parameter page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Guild Admin Panel | MHW Guild Guide</title>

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
        let resolved = 'dark'; // Dipatok ke dark mode agar senada dengan Guild Hall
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
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />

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

    <!-- Font Awesome untuk ikon MHW -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <style>
      /* Kustomisasi Tambahan Tema Guild Admin */
      .app-sidebar {
        background-color: #12161d !important;
        border-right: 1px solid #3a4454;
      }
      .brand-link {
        border-bottom: 1px solid #3a4454 !important;
      }
      .sidebar-brand .brand-text {
        color: #f39c12 !important;
        font-weight: 800 !important;
        letter-spacing: 0.5px;
      }
      .nav-sidebar .nav-item .nav-link.active {
        background-color: #c59b27 !important;
        color: #fff !important;
        font-weight: bold;
      }
      .nav-sidebar .nav-item .nav-link:hover {
        color: #f39c12;
      }
      .app-header {
        border-bottom: 1px solid #3a4454 !important;
      }
    </style>
  </head>
  <!--end::Head-->

  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">

          <!--begin::Navbar Search-->
          <form
            class="navbar-search d-none d-xl-block ms-3"
            role="search"
            action="index.php"
            method="GET"
          >
            <input type="hidden" name="page" value="pengumuman">
            <label for="navbar-search-input" class="visually-hidden">Search</label>
            <div class="navbar-search-field">
              <input
                type="search"
                id="navbar-search-input"
                name="q"
                class="form-control"
                placeholder="Cari data sistem..."
                value="<?= htmlspecialchars($_GET['q'] ?? ''); ?>"
                autocomplete="off"
              />
              <button class="navbar-search-submit" type="submit" aria-label="Submit search">
                <i class="bi bi-search" aria-hidden="true"></i>
              </button>
            </div>
          </form>
          <!--end::Navbar Search-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
              <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
                aria-label="Toggle fullscreen"
              >
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-user-shield text-warning me-1"></i>
                <span class="d-none d-xl-inline"><?= htmlspecialchars($_SESSION['user']); ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-dark" style="border-bottom: 1px solid #c59b27;">
                  <p class="text-warning font-weight-bold">
                    <?= htmlspecialchars($_SESSION['user']); ?>
                    <small class="text-muted">Role: Guild Admin (Commander)</small>
                  </p>
                </li>
                <!--end::User Image-->
                <!--begin::Menu Footer-->
                <li class="user-footer bg-body">
                  <a href="../logout.php" class="btn btn-outline-danger btn-sm float-end"><i class="fas fa-sign-out-alt"></i> Keluar Guild</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->

      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <a href="index.php?page=dashboard" class="brand-link text-decoration-none">
            <span class="brand-text fw-bold"><i class="fas fa-crown text-warning me-2"></i> GUILD COMMAND</span>
          </a>
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <!-- Menu Dashboard -->
              <li class="nav-item">
                <a href="index.php?page=dashboard" class="nav-link <?php echo ($page == 'dashboard') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard Command</p>
                </a>
              </li>  

              <!-- Menu Manajemen User -->
              <li class="nav-item">
                <a href="index.php?page=users" class="nav-link <?php echo ($page == 'users') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-people"></i>
                  <p>Manajemen User Guild</p>
                </a>
              </li>

              <!-- Menu Kelola Data / Monster & Build -->
              <li class="nav-item">
                <a href="index.php?page=pengumuman" class="nav-link <?php echo ($page == 'pengumuman') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-journal-text"></i>
                  <p>Arsip & Pengumuman</p>
                </a>
              </li>

              <!-- Menu Tambah Data / Entri -->
              <li class="nav-item">
                <a href="index.php?page=tambah_pengumuman" class="nav-link <?php echo ($page == 'tambah_pengumuman') ? 'active' : ''; ?>">
                  <i class="nav-icon bi bi-plus-square"></i>
                  <p>Entri Data Baru</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <main class="app-main">
        <div class="app-content">
          <div class="container-fluid pt-4"> 
            <?php 
            // Memanggil file router terpisah
            include "route.php"; 
            ?>
          </div>
        </div>
      </main>
      <!--end::App Main-->

      <!--begin::Footer-->
      <footer class="app-footer text-muted small">
        <div class="float-end d-none d-sm-inline">Monster Hunter World Guide Project</div>
        <strong>Copyright &copy; 2026 <span class="text-warning">Research Commission</span>.</strong> All rights reserved.
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    <!--begin::Script-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="../assets/js/adminlte.js"></script>

    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::Script-->
  </body>
</html>