<script>
function konfirmasi(id) {
  if (confirm("Apakah data akan dihapus?") == true) {
    window.location.assign("./?page=del-bulletin&id=" + id);
  }
}
</script>

<?php
$tcari = $_POST['tcari'] ?? '';
?>
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-bold text-warning">
            <i class="nav-icon bi bi-megaphone"></i> Guild Bulletin
          </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="./" class="text-decoration-none">Dashboard Guild</a></li>
              <li class="breadcrumb-item active" aria-current="page">Guild Bulletin</li>
            </ol>
          </nav>
        </div>
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-12">
          <!--begin::Card-->
          <div class="card bg-dark text-white border-secondary shadow-sm" style="border-top: 3px solid #c59b27 !important;">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0 text-light">
                <i class="fas fa-bullhorn me-2 text-warning"></i>Daftar Guild Bulletin
              </h3>
              <div class="card-tools">
                <button
                  type="button"
                  class="btn btn-tool text-light"
                  data-lte-toggle="card-collapse"
                  aria-label="Collapse card"
                >
                  <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                  <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                </button>
              </div>
            </div>
            <!-- /.card-header -->

            <div class="card-body">
              <form method="post" action="" class="row g-2 align-items-center mb-3">
                <div class="col-auto">
                  <a href="./?page=form-bulletin" class="btn btn-warning btn-sm fw-semibold text-dark">
                    <i class="fas fa-plus me-1"></i>Tambah Bulletin
                  </a>
                </div>
                <div class="col-sm-4 col-md-3">
                  <input
                    type="text"
                    name="tcari"
                    class="form-control form-control-sm bg-dark text-white border-secondary"
                    placeholder="Cari judul bulletin..."
                    value="<?= htmlspecialchars($tcari) ?>"
                  >
                </div>
                <div class="col-auto">
                  <button type="submit" name="ccari" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-search me-1"></i>Cari
                  </button>
                </div>
              </form>

              <div class="table-responsive">
                <table class="table table-dark table-striped table-hover align-middle mb-0 border-secondary">
                  <thead>
                    <tr class="text-warning">
                      <th style="width: 70px;">No</th>
                      <th>Judul Bulletin</th>
                      <th style="width: 130px;">Status</th>
                      <th style="width: 245px;" class="text-center">Opsi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if (empty($tcari)) {
                      $data = $db->show("guild_bulletin");
                    } else {
                      $safeCari = addslashes($tcari);
                      $data = $db->sql("SELECT * FROM guild_bulletin WHERE judul LIKE '%$safeCari%'");
                    }

                    $n = 0;
                    foreach ($data as $d) {
                      $n++;
                      $id = (int) $d['id'];
                      $judul = htmlspecialchars($d['judul']);
                      $status = strtolower((string) ($d['status'] ?? 'aktif'));

                      if ($status === 'pinned') {
                        $tag = "<span class='badge bg-warning text-dark'>PINNED</span>";
                      } elseif ($status === 'arsip') {
                        $tag = "<span class='badge bg-secondary text-white'>ARSIP</span>";
                      } else {
                        $tag = "<span class='badge bg-success text-white'>AKTIF</span>";
                      }

                      echo "<tr>
                        <td>{$n}</td>
                        <td class='fw-medium text-light'>{$judul}</td>
                        <td>{$tag}</td>
                        <td class='text-center'>
                        <a href='./?page=detail-bulletin&id={$id}'class='btn btn-sm btn-info text-white me-1' title='Lihat Detail & Tanggapan'>
                        <i class='fas fa-eye'></i> Detail
                        </a>
                          <a href='./?page=edit-bulletin&id={$id}' class='btn btn-sm btn-warning text-dark me-1'>
                            <i class='fas fa-edit'></i> Edit
                          </a>
                          <a href='javascript:konfirmasi({$id})' class='btn btn-sm btn-danger'>
                            <i class='fas fa-trash'></i> Hapus
                          </a>
                        </td>
                      </tr>";
                    }

                    if ($n == 0) {
                      $safeKeyword = htmlspecialchars($tcari);
                      echo "<tr>
                        <td colspan='4' class='text-center py-3 text-light'>
                          Tidak ditemukan data berdasarkan kata kunci <span class='text-danger fw-semibold'>{$safeKeyword}</span>
                        </td>
                      </tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer border-secondary text-white-50 small">
              <?php
              if ($n > 0 && !empty($tcari)) {
                echo "Ditemukan <span class='text-success fw-bold'>{$n}</span> data berdasarkan kata kunci <span class='text-success fw-bold'>" . htmlspecialchars($tcari) . "</span>.";
              } elseif ($n > 0) {
                echo "Ditampilkan <span class='text-success fw-bold'>{$n}</span> data bulletin.";
              } else {
                echo "Menampilkan <span class='text-warning fw-bold'>0</span> data.";
              }
              ?>
            </div>
            <!-- /.card-footer -->
          </div>
          <!--end::Card-->
        </div>
        <!-- /.col -->
      </div>
      <!--end::Row-->
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>