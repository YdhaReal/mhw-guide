<script>
function konfirmasi(id) {
  if (confirm("Apakah data panduan akan dihapus?") == true) {
    window.location.assign("./?page=del-panduan&id=" + id);
  }
}
</script>

<?php
$tcari = trim($_POST['tcari'] ?? '');
$filterkategori = trim($_POST['kategori'] ?? '');
?>
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-bold text-warning">
            <i class="nav-icon bi bi-journal-bookmark"></i> Panduan Berburu
          </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="./" class="text-decoration-none">Dashboard Guild</a></li>
              <li class="breadcrumb-item active" aria-current="page">Panduan Berburu</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <!--begin::Card-->
          <div class="card bg-dark text-white border-secondary shadow-sm" style="border-top: 3px solid #c59b27 !important;">
            <div class="card-header border-secondary d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0 text-light">
                <i class="fas fa-compass me-2 text-warning"></i>Daftar Panduan Berburu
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
                  <a href="./?page=form-panduan" class="btn btn-warning btn-sm fw-semibold text-dark">
                    <i class="fas fa-plus me-1"></i>Tambah Panduan
                  </a>
                </div>

                <!-- Filter Kategori -->
                <div class="col-sm-3 col-md-2">
                  <select
                    name="kategori"
                    class="form-select form-select-sm bg-dark text-white border-secondary"
                    onchange="this.form.submit()"
                  >
                    <option value="">-- Semua Kategori --</option>
                    <option value="Monster Hunt" <?= ($filterkategori === 'Monster Hunt') ? 'selected' : '' ?>>Monster Hunt</option>
                    <option value="Mekanik Dasar" <?= ($filterkategori === 'Mekanik Dasar') ? 'selected' : '' ?>>Mekanik Dasar</option>
                    <option value="Tips Pemula" <?= ($filterkategori === 'Tips Pemula') ? 'selected' : '' ?>>Tips Pemula</option>
                  </select>
                </div>

                <div class="col-sm-4 col-md-3">
                  <input
                    type="text"
                    name="tcari"
                    class="form-control form-control-sm bg-dark text-white border-secondary"
                    placeholder="Cari Judul atau Monster..."
                    value="<?= htmlspecialchars($tcari) ?>"
                  >
                </div>

                <div class="col-auto">
                  <button type="submit" name="ccari" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-filter me-1"></i>Filter / Cari
                  </button>
                  <?php if ($tcari !== '' || $filterkategori !== ''): ?>
                    <a href="./?page=panduan-berburu" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
                  <?php endif; ?>
                </div>
              </form>

              <div class="table-responsive">
                <table class="table table-dark table-striped table-hover align-middle mb-0 border-secondary">
                  <thead>
                    <tr class="text-warning">
                      <th style="width: 60px;">No</th>
                      <th style="width: 150px;">Kategori</th>
                      <th>Judul Panduan</th>
                      <th style="width: 180px;">Target Monster</th>
                      <th style="width: 245px;" class="text-center">Opsi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if ($tcari === '' && $filterkategori === '') {
                      $data = $db->show("panduan_berburu");
                    } else {
                      $conditions = [];
                      if ($tcari !== '') {
                        $safeCari = addslashes($tcari);
                        $conditions[] = "(judul LIKE '%$safeCari%' OR nama_monster LIKE '%$safeCari%')";
                      }
                      if ($filterkategori !== '') {
                        $safeKat = addslashes($filterkategori);
                        $conditions[] = "LOWER(TRIM(kategori)) = LOWER(TRIM('$safeKat'))";
                      }
                      $whereClause = implode(" AND ", $conditions);
                      $data = $db->sql("SELECT * FROM panduan_berburu WHERE $whereClause");
                    }

                    $n = 0;
                    foreach ($data as $d) {
                      $n++;
                      $id = (int) $d['id'];
                      $judul = htmlspecialchars($d['judul'] ?? '');
                      $katRow = htmlspecialchars($d['kategori'] ?? 'Umum');
                      $monster = !empty($d['nama_monster']) ? htmlspecialchars($d['nama_monster']) : '<span class="text-white-50">-</span>';

                      $badgeClass = 'bg-secondary';
                      if (strcasecmp($katRow, 'Monster Hunt') === 0) $badgeClass = 'bg-danger';
                      elseif (strcasecmp($katRow, 'Mekanik Dasar') === 0) $badgeClass = 'bg-primary';
                      elseif (strcasecmp($katRow, 'Tips Pemula') === 0) $badgeClass = 'bg-success';

                      echo "<tr>
                        <td>{$n}</td>
                        <td><span class='badge {$badgeClass}'>{$katRow}</span></td>
                        <td class='fw-medium text-light'>{$judul}</td>
                        <td class='text-warning small fw-semibold'>{$monster}</td>
                        <td class='text-center'>
                          <a href='./?page=detail-panduan&id={$id}' class='btn btn-sm btn-info text-white me-1' title='Lihat Detail'>
                            <i class='fas fa-eye'></i> Detail
                          </a>
                          <a href='./?page=edit-panduan&id={$id}' class='btn btn-sm btn-warning text-dark me-1'>
                            <i class='fas fa-edit'></i> Edit
                          </a>
                          <a href='javascript:konfirmasi({$id})' class='btn btn-sm btn-danger'>
                            <i class='fas fa-trash'></i> Hapus
                          </a>
                        </td>
                      </tr>";
                    }

                    if ($n == 0) {
                      echo "<tr>
                        <td colspan='5' class='text-center py-3 text-light'>
                          Tidak ditemukan data panduan yang sesuai dengan filter/kata kunci.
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
              if ($n > 0 && ($tcari !== '' || $filterkategori !== '')) {
                echo "Ditemukan <span class='text-success fw-bold'>{$n}</span> data panduan sesuai filter.";
              } elseif ($n > 0) {
                echo "Ditampilkan <span class='text-success fw-bold'>{$n}</span> data panduan berburu.";
              } else {
                echo "Menampilkan <span class='text-warning fw-bold'>0</span> data.";
              }
              ?>
            </div>
            <!-- /.card-footer -->
          </div>
          <!--end::Card-->
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content-->
</main>