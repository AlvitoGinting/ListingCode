<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/backend/') ?>koni.png">
  <title>login</title>
  <link href="<?= base_url('assets/backend/') ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="<?= base_url('assets/backend/') ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="<?= base_url('assets/backend/') ?>css/ruang-admin.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/backend/') ?>sweetalert2/package/dist/sweetalert2.min.css">


</head>
<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<div class="flash-success" data-flashdata="<?= $this->session->flashdata('success') ?>"></div>

<body class="bg-gradient-login bg-primary">
  <!-- Login Content -->
  <div class="container-login" style="position: Absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 75%">
    <div class="row justify-content-center">
      <div class="col-xl-4 col-lg-10 col-md-9">
        <div class="card shadow-sm my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-12">
                <div class="login-form">
                  <div class="text-center">
                    <img src="<?= base_url('assets/backend/') ?>koni.png" alt="" width="80"> <br><br>
                    <h1 class="h2 text-gray-900 mb-3 font-weight-bold">BasketPro</h1>
                  </div>
                  <br>
                  <div class="form-group">
                    <input type="button" href="#" data-toggle="modal" data-target="#login" class="btn btn-block btn-primary" value="log in">
                  </div>
                  <hr>
                  <div class="form-group">
                    <input type="button" href="#" data-toggle="modal" data-target="<?= $disabled = (!$batch) ? "" : "#register"; ?>" class="btn btn-block btn-<?= $color = (!$batch) ? "secondary" : "success"; ?>" value="register">
                  </div>
                  <hr>
                  <div class="form-group">
                    <input type="button" href="#" data-toggle="modal" data-target="#pengumuman" class="btn btn-block btn-warning" value="info pengumuman">
                  </div>
                  <br>
                  <div class="text-center font-weight-bold small text-secondary">
                    Sistem Pendukung Keputusan Hasil Seleksi Atlet Bola Bakset Kota Palembang<br> dibawah Binaan Komite Olahraga Nasional <br>&copy; 2025
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="login" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-user"></i>&nbsp;&nbsp;Login Form
          </h5>
          <button type="button" class="close" data-bs-dismiss="modal"
            aria-label="Close">
            <i data-feather="x"></i>
          </button>
        </div>
        <div class="modal-body">
          <form class="user" action="<?php echo base_url('verification'); ?>" method="post">
            <div class="form-group">
              <input type="text" class="form-control"
                placeholder="Username" name="username" required autofocus autocomplete="username">
            </div>
            <div class="form-group">
              <input type="password" class="form-control" placeholder="Password" name="password" autocomplete="current-password" required>
            </div>
            <hr>
            <div class="form-group">
              <input type="submit" class="btn btn-block btn-primary" value="log in">
            </div>
        </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="pengumuman" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-info"></i>&nbsp;&nbsp; #<?= $kode_batch ?> : <?= $keterangan ?>
          </h5>
          <button type="button" class="close" data-bs-dismiss="modal"
            aria-label="Close">
            <i data-feather="x"></i>
          </button>
        </div>
        <div class="modal-body">
          <?php
          if ($seleksi) {
          ?>
            <div class="table-responsive p-3">
              <p><i>*) berikut hasil seleksi pendaftaran awal, silahkan login dengan data username dan password menggunakan nik</i></p>
              <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                <thead class="thead-light">
                  <tr>
                    <th width="30">no.</th>
                    <th>kelas</th>
                    <th>jenis kelamin</th>
                    <th>nama</th>
                    <th>ttl</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  foreach ($seleksi as $s) {
                  ?>
                    <tr>
                      <td><?php echo $no++ ?></td>
                      <td width="75"><span class="badge badge-primary"><?php echo $s->kelas ?></span></td>
                      <td><?php echo $s->jk ?></td>
                      <td><?php echo $s->nama ?></td>
                      <td><?php echo $s->tpt_lahir ?>, <?php echo date('d/m/Y', strtotime($s->tgl_lahir)) ?></td>
                    </tr>
                  <?php } ?>

                </tbody>
              </table>
            </div>
          <?php
          } else {
            echo "Tidak ada informasi mengenai pembukaan seleksi pada saat ini.";
          }
          ?>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="register" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-user-plus"></i>&nbsp;&nbsp;Register Akun Atlet
          </h5>
          <button type="button" class="close" data-bs-dismiss="modal"
            aria-label="Close">
            <i data-feather="x"></i>
          </button>
        </div>
        <div class="modal-body">
          <form class="form-horizontal" method="post" action="<?= base_url('register'); ?>">

            <div class="row">
              <div class="col-4">
                <label>NIK : </label>
                <div class="form-group">
                  <input type="text" name="nik" class="form-control" required>
                </div>
              </div>
              <div class="col-4">
                <label>Nama : </label>
                <div class="form-group">
                  <input type="text" name="nama" class="form-control" required>
                </div>
              </div>
              <div class="col-4">
                <label>Telp / HP : </label>
                <div class="form-group">
                  <input type="number" name="telp" class="form-control" required>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-3">
                <label>Tempat Lahir : </label>
                <div class="form-group">
                  <input type="text" name="tpt_lahir" class="form-control" required>
                </div>
              </div>
              <div class="col-3">
                <label>Tanggal Lahir : </label>
                <div class="form-group">
                  <input type="date" name="tgl_lahir" class="form-control" required>
                </div>
              </div>
              <div class="col-3">
                <label>Jenis Kelamin : </label>
                <div class="form-group">
                  <select class="select2-single form-control" name="jk" required>
                    <option>Laki-laki</option>
                    <option>Perempuan</option>
                  </select>
                </div>
              </div>
              <div class="col-3">
                <label>Kelas : </label>
                <div class="form-group">
                  <select class="select2-single form-control" name="kelas" required>
                    <option>3x3 Putra</option>
                    <option>3x3 Putri</option>
                    <option>5x5 Putra</option>
                    <option>5x5 Putri</option>
                  </select>
                </div>
              </div>
            </div>
            <!--
            <hr>
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <input type="text" value="Nilai Olahraga" class="form-control" style="pointer-events: none;" disabled>
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <input type="number" name="nilai" min=0 max=100 value="0" class="form-control" required>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <p>* Nilai pada raport pendidikan terakhir</p>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <input type="text" value="Frekuensi Latihan (/minggu)" class="form-control" style="pointer-events: none;" disabled>
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <input type="number" name="pengalaman" min=0 max=10 value="0" class="form-control" required>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <p>* berapa banyak sesi latihan dalam 1 minggu</p>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <input type="text" value="Jumlah Prestasi" class="form-control" style="pointer-events: none;" disabled>
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <input type="number" name="prestasi" min=0 max=100 value="0" class="form-control" required>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <p>* Prestasi/penghargaan yang pernah didapatkan</p>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-3">
                <div class="form-group">
                  <input type="text" value="Jumlah Mengikuti Turnament" class="form-control" style="pointer-events: none;" disabled>
                </div>
              </div>
              <div class="col-3">
                <div class="form-group">
                  <input type="number" name="turnament" min=0 max=100 value="0" class="form-control" required>
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <p>* hanya turnament pada tingkat provinsi/nasional yang diakui</p>
                </div>
              </div>
            </div>
        -->
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">
            sign up
          </button>
        </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Login Content -->
  <script src="<?= base_url('assets/backend/') ?>vendor/jquery/jquery.min.js"></script>
  <script src="<?= base_url('assets/backend/') ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/backend/') ?>vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="<?= base_url('assets/backend/') ?>js/ruang-admin.min.js"></script>
  <script src="<?= base_url('assets/backend/'); ?>sweetalert2/package/dist/sweetalert2.all.js"></script>
  <script type="text/javascript">
    const dataflash = $('.flash-data').data('flashdata');
    if (dataflash) {
      Swal.fire({
        title: 'Error',
        text: dataflash,
        confirmButtonColor: '#311b92',
        icon: 'error'
      });
    }

    const successflash = $('.flash-success').data('flashdata');
    if (successflash) {
      Swal.fire({
        title: 'Berhasil!',
        text: successflash,
        confirmButtonColor: '#2e7d32',
        icon: 'success'
      });
    }
  </script>
</body>

</html>