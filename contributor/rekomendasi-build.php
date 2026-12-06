<script>
function konfirmasiBuild(id) {
  if (confirm("Apakah data rekomendasi build akan dihapus?") == true) {
    window.location.assign("./?page=del-build&id=" + id);
  }
}
</script>

<?php
$tcari = trim($_POST['tcari'] ?? '');
$filterKategori = trim($_POST['kategori'] ?? '');
?>
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3 fw-bold text-warning">
            <i class="fas fa-shield-alt me-2"></i>Rekomendasi Build
          </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="./" class="text-decoration-none">Dashboard Guild</a></li>
              <li class="breadcrumb-item active" aria-current="page">Rekomendasi Build</li>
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
                <i class="fas fa-tools me-2 text-warning"></i>Daftar Rekomendasi Build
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
                  <a href="./?page=form-build" class="btn btn-warning btn-sm fw-semibold text-dark">
                    <i class="fas fa-plus me-1"></i>Tambah Build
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
                    <option value="Meta DPS" <?= ($filterKategori === 'Meta DPS') ? 'selected' : '' ?>>Meta DPS</option>
                    <option value="Comfort Build" <?= ($filterKategori === 'Comfort Build') ? 'selected' : '' ?>>Comfort Build</option>
                    <option value="Progression" <?= ($filterKategori === 'Progression') ? 'selected' : '' ?>>Progression</option>
                    <option value="Support" <?= ($filterKategori === 'Support') ? 'selected' : '' ?>>Support</option>
                  </select>
                </div>

                <div class="col-sm-4 col-md-3">
                  <input
                    type="text"
                    name="tcari"
                    class="form-control form-control-sm bg-dark text-white border-secondary"
                    placeholder="Cari Judul atau Senjata..."
                    value="<?= htmlspecialchars($tcari) ?>"
                  >
                </div>

                <div class="col-auto">
                  <button type="submit" name="ccari" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-filter me-1"></i>Filter / Cari
                  </button>
                  <?php if ($tcari !== '' || $filterKategori !== ''): ?>
                    <a href="./?page=rekomendasi-build" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
                  <?php endif; ?>
                </div>
              </form>

              <div class="table-responsive">
                <table class="table table-dark table-striped table-hover align-middle mb-0 border-secondary">
                  <thead>
                    <tr class="text-warning">
                      <th style="width: 60px;">No</th>
                      <th style="width: 145px;">Kategori</th>
                      <th>Judul Build</th>
                      <th style="width: 200px;">Senjata</th>
                      <th style="width: 130px;">Penulis</th>
                      <th style="width: 245px;" class="text-center">Opsi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if ($tcari === '' && $filterKategori === '') {
                      $data = $db->show("rekomendasi_build");
                    } else {
                      $conditions = [];
                      if ($tcari !== '') {
                        $safeCari = addslashes($tcari);
                        $conditions[] = "(judul_build LIKE '%$safeCari%' OR senjata LIKE '%$safeCari%')";
                      }
                      if ($filterKategori !== '') {
                        $safeKat = addslashes($filterKategori);
                        $conditions[] = "LOWER(TRIM(kategori)) = LOWER(TRIM('$safeKat'))";
                      }
                      $whereClause = implode(" AND ", $conditions);
                      $data = $db->sql("SELECT * FROM rekomendasi_build WHERE $whereClause");
                    }

                    $n = 0;
                    foreach ($data as $d) {
                      $n++;
                      $id = (int) $d['id'];
                      $judulBuild = htmlspecialchars($d['judul_build'] ?? '');
                      $katRow = htmlspecialchars($d['kategori'] ?? 'Meta DPS');
                      $senjata = !empty($d['senjata']) ? htmlspecialchars($d['senjata']) : '<span class="text-white-50">-</span>';
                      $penulisRow = !empty($d['penulis']) ? htmlspecialchars($d['penulis']) : '<span class="text-white-50">-</span>';

                      $badgeClass = 'bg-secondary';
                      if (strcasecmp($katRow, 'Meta DPS') === 0) $badgeClass = 'bg-danger';
                      elseif (strcasecmp($katRow, 'Comfort Build') === 0) $badgeClass = 'bg-success';
                      elseif (strcasecmp($katRow, 'Progression') === 0) $badgeClass = 'bg-primary';
                      elseif (strcasecmp($katRow, 'Support') === 0) $badgeClass = 'bg-info text-dark';

                      echo "<tr>
                        <td>{$n}</td>
                        <td><span class='badge {$badgeClass}'>{$katRow}</span></td>
                        <td class='fw-medium text-light'>{$judulBuild}</td>
                        <td class='text-warning small fw-semibold'>{$senjata}</td>
                        <td class='text-light small'>{$penulisRow}</td>
                        <td class='text-center'>
                          <a href='./?page=detail-build&id={$id}' class='btn btn-sm btn-info text-white me-1' title='Lihat Detail'>
                            <i class='fas fa-eye'></i> Detail
                          </a>
                          <a href='./?page=edit-build&id={$id}' class='btn btn-sm btn-warning text-dark me-1'>
                            <i class='fas fa-edit'></i> Edit
                          </a>
                          <a href='javascript:konfirmasiBuild({$id})' class='btn btn-sm btn-danger'>
                            <i class='fas fa-trash'></i> Hapus
                          </a>
                        </td>
                      </tr>";
                    }

                    if ($n == 0) {
                      echo "<tr>
                        <td colspan='6' class='text-center py-3 text-light'>
                          Tidak ditemukan data build yang sesuai dengan filter/kata kunci.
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
              if ($n > 0 && ($tcari !== '' || $filterKategori !== '')) {
                echo "Ditemukan <span class='text-success fw-bold'>{$n}</span> data rekomendasi build sesuai filter.";
              } elseif ($n > 0) {
                echo "Ditampilkan <span class='text-success fw-bold'>{$n}</span> data rekomendasi build.";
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