<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/backend/') ?>koni.png">
  <title><?= $title ?></title>
  <link href="<?= base_url('assets/backend/') ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="<?= base_url('assets/backend/') ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="<?= base_url('assets/backend/') ?>css/ruang-admin.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/backend/') ?>vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/backend/') ?>sweetalert2/package/dist/sweetalert2.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="<?= base_url('assets/backend/'); ?>vendor/clock-picker/clockpicker.css" rel="stylesheet">

</head>
<?php $nama = $this->session->userdata('nama');
$user = $this->db->get_where('user', ['username' => $nama])->row_array();
$namanya = $user['nama'];
$level = $user['level'];
$id = $user['id'];
?>

<body id="page-top">
  <div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon">
          <i class="fas fa-fw fa-bars"></i>
          <!--<img src="<?= base_url('assets/backend/') ?>koni.png">-->
        </div>
        <div class="sidebar-brand-text mx-3">BasketPro</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item <?php if ($title == 'Dashboard') {
                            echo "active";
                          } else {
                            echo "";
                          }; ?>">
        <a class="nav-link" href="<?= base_url('dashboard-a') ?>">
          <i class="fas fa-fw fa-home"></i>
          <span>Halaman Awal</span></a>
      </li>
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        MAIN MENU
      </div>
      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('batch-a') ?>">
          <i class="fas fa-fw fa-list"></i>
          <span>Batch</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#register">
          <i class="fas fa-fw fa-file"></i>
          <span>Data Pengalaman</span></a>
      </li>
      <!--
      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('contact'); ?>/0" type="button">
          <i class="fas fa-fw fa-comments"></i>
          <span>Message</span>
        </a>
      </li>
      -->
    </ul>

    <div class="modal fade" id="register" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-file"></i>&nbsp;&nbsp;Data Pengalaman Atlet
            </h5>
            <button type="button" class="close" data-bs-dismiss="modal"
              aria-label="Close">
              <i data-feather="x"></i>
            </button>
          </div>
          <div class="modal-body">
            <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?= base_url('input-p'); ?>">
              <?php
              $username = $this->session->userdata('nama');
              $nilai = $this->db->query("SELECT * FROM tb_atlet WHERE nik = '$username'")->row_array();
              $c1 = $this->db->query('SELECT nama_kriteria FROM wp_regis LIMIT 1')->row()->nama_kriteria;
              $c2 = $this->db->query('SELECT nama_kriteria FROM wp_regis LIMIT 1 OFFSET 1')->row()->nama_kriteria;
              $c3 = $this->db->query('SELECT nama_kriteria FROM wp_regis LIMIT 1 OFFSET 2')->row()->nama_kriteria;
              $c4 = $this->db->query('SELECT nama_kriteria FROM wp_regis LIMIT 1 OFFSET 3')->row()->nama_kriteria;
              ?>

              <input type="hidden" name="id" value="<?= $nilai['id'] ?>">
              <div class="row">
                <div class="col-8">
                  <div class="form-group">
                    <input type="text" value="<?= $c1 ?> :" class="form-control" style="pointer-events: none; text-align: right;" disabled>
                  </div>
                </div>
                <div class="col-4">
                  <div class="form-group">
                    <input type="number" name="nilai" min=0 max=100 class="form-control" value="<?= $nilai['nilai'] ?>" required>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-8">
                  <div class="form-group">
                    <input type="text" value="<?= $c2 ?> :" class="form-control" style="pointer-events: none; text-align: right;" disabled>
                  </div>
                </div>
                <div class="col-4">
                  <div class="form-group">
                    <input type="number" name="pengalaman" min=0 max=10 class="form-control" value="<?= $nilai['pengalaman'] ?>" required>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-8">
                  <div class="form-group">
                    <input type="text" value="<?= $c3 ?> :" class="form-control" style="pointer-events: none; text-align: right;" disabled>
                  </div>
                </div>
                <div class="col-4">
                  <div class="form-group">
                    <input type="number" name="prestasi" min=0 max=100 class="form-control" value="<?= $nilai['prestasi'] ?>" required>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-8">
                  <div class="form-group">
                    <input type="text" value="<?= $c4 ?>" class="form-control" style="pointer-events: none; text-align: right;" disabled>
                  </div>
                </div>
                <div class="col-4">
                  <div class="form-group">
                    <input type="number" name="turnament" min=0 max=100 class="form-control" value="<?= $nilai['turnament'] ?>" required>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-8">
                  <div class="form-group">
                    <input type="text" value="Upload Bukti Dukung" class="form-control" style="pointer-events: none; text-align: right;" disabled>
                  </div>
                </div>
                <div class="col-4">
                  <div class="form-group">
                    <input type="file" name="file" class="form-control" required>
                  </div>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="col-12">
                  <div class="form-group" style="text-align: center;">
                    <iframe src="<?= base_url('/assets/uploads/'); ?><?= $nilai['file'] ?>" height="300px"></iframe>
                  </div>
                </div>
              </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">
              simpan
            </button>
          </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
        <nav class="navbar navbar-expand navbar-light bg-navbar topbar mb-4 static-top">
          <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
            <i class="fa fa-arrow-left"></i>
          </button>
          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown no-arrow">
            </li>
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" data-toggle="modal" data-target="#logout">
                <i class="fas fa-power-off fa-fw"></i>
              </a>
            </li>
            <div class="topbar-divider d-none d-sm-block"></div>
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-fw fa-user"></i>
                <!--<img class="img-profile rounded-circle" src="<?= base_url('assets/backend/') ?>koni.png" style="max-width: 60px">-->
                <span class="ml-2 d-none d-lg-inline text-white small">
                  <?= $namanya ?>
                </span>
              </a>
            </li>
          </ul>
        </nav>
        <!-- Topbar -->