<?php

$id=$_GET['id'] ?? '';
$data = [];
if(!empty($id)){
  $data=$db->get("guild_bulletin",['id'=>$id]) ?? [];
}

if($_POST['csimpan']){
  $tjudul=$_POST['tjudul'];
  $tisi=$_POST['tisi'];
  $tfile=$_FILES['tfile'];
  $namafile=$tfile['name'];
  $ukuran=number_format($tfile['size']/1024);
  $tipefile=$tfile['type'];

  if($tfile['name']!=""){
  $namaFile=basename($tfile['name']);
  move_uploaded_file($tfile['tmp_name'], "../assets/img2/". $namafile );
  }
  // echo "$namafile | $ukuran Kb | $tipefile";

  // if($tipefile!="image/jpeg" && $tipefile!="image/jpg" && $tipefile!="image/png"){

  // }

  //exit;

  $waktu=date("Y-m-d H:i:s");
  
  if(empty($id)){
    $db->insert("guild_bulletin",[
    'judul'=>$tjudul,
    'isi'=>$tisi,
    'gambar'=>$namafile,
    'tanggal'=>$waktu
    ]);
  }else{

    $d1=$db->get("guild_bulletin",['id'=>$id]);
    $namafilelama=$d1['gambar'];
    unlink("../assets/img2/$namafilelama");

    $db->save("guild_bulletin",[
    'judul'=>$tjudul,
    'isi'=>$tisi,
    'gambar'=>$namafile,
    'tanggal'=>$waktu
    ],['id'=>$id]);
  }
  

  echo "<script>window.location.assign('./?page=guild-bulletin');</script>";
}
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
            <i class="fas fa-scroll me-2"></i>Form Guild Bulletin
          </h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end mb-0">
              <li class="breadcrumb-item"><a href="./" class="text-decoration-none">Research Base</a></li>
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
                <i class="fas fa-bullhorn me-2 text-warning"></i>Form Guild Bulletin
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

            <form method="post" action="#" enctype="multipart/form-data">
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label text-warning fw-semibold">Judul Pengumuman</label>
                  <input type="text" name="tjudul" class="form-control bg-dark text-white border-secondary" required value="<?=$data['judul']?>">
                </div>

                <div class="mb-3">
                  <label class="form-label text-warning fw-semibold">Isi Pengumuman</label>
                  <textarea rows="5" class="form-control bg-dark text-white border-secondary" name="tisi" required><?=$data['isi'];?></textarea>
                </div>

                <div class="mb-2">
                  <label class="form-label text-warning fw-semibold">Lampiran</label>
                  <input type="file" name="tfile" class="form-control bg-dark text-white border-secondary">
                </div>
              </div>
              <!-- /.card-body -->

              <div class="card-footer border-secondary d-flex justify-content-end gap-2">
                <a href="./?page=guild-bulletin" class="btn btn-outline-light btn-sm">Kembali</a>
                <input type="submit" name="csimpan" value="Simpan" class="btn btn-warning btn-sm fw-semibold text-dark">
              </div>
              <!-- /.card-footer -->
            </form>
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