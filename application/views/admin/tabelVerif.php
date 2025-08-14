<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Daftar Akun Registrasi</h1>
                </div>
                <div class="card-body">
                    kamu bisa mem-verifikasi data registrasi akun pada tabel di bawah ini
                </div>
            </div>
        </div>
    </div>


    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3">
                    <!--
                    <a class="btn btn-outline-danger" href="<?= base_url('set-regis/'); ?><?= $kode_batch ?>" style="float: right;">
                        <i class="fas fa-fw fa-retweet"></i>&nbsp; Proses Data Registrasi
                    </a>
                    -->
                    <a class="btn btn-outline-primary" href="<?= base_url('hasil-regis/'); ?><?= $kode_batch ?>" style="float: right;">
                        <i class="fas fa-fw fa-file"></i>&nbsp; Hasil Seleksi Pendaftaran Awal
                    </a>
                </div>
                <div class="table-responsive p-3">
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">no.</th>
                                <th></th>
                                <th>nama</th>
                                <th>ttl</th>
                                <th>usia</th>
                                <th>jk</th>
                                <th>kelas</th>
                                <th>no telp</th>
                                <th>status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($user as $u) {
                                $today = new DateTime();
                                $lahir = new DateTime($u->tgl_lahir);
                                $umur = $today->diff($lahir)->y;
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td>
                                        <a href="<?= base_url('acc'); ?>/<?= $u->id; ?>">
                                            <i class="fas fa-fw fa-check"></i>
                                        </a>
                                        <a href="<?= base_url('dec'); ?>/<?= $u->id; ?>">
                                            <i class="fas fa-fw fa-times" style="color: red;"></i>
                                        </a>
                                    </td>
                                    <td><?php echo $u->nama ?></td>
                                    <td><?php echo $u->tpt_lahir ?>, <?php echo date('d/m/Y', strtotime($u->tgl_lahir)) ?></td>
                                    <td><?php echo $umur ?> tahun</td>
                                    <td><?php echo $u->jk ?></td>
                                    <td><?php echo $u->kelas ?></td>
                                    <td><?php echo $u->telp ?></td>
                                    <td><span class="badge badge-<?= $color = ($u->valid == 1) ? "primary" : "danger"; ?>"><?php echo $status = ($u->valid == 1) ? "valid" : "non-valid"; ?></span></td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--Row-->
</div>
<!---Container Fluid-->
</div>

<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="exampleModalLabel" style="color: white;">Perbarui Data</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="color: white;">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="post" action="<?= base_url('update-users'); ?>">
                    <input type="hidden" placeholder="Username" name="id" id="id-akun" class="form-control">
                    <label>Username : </label>
                    <div class="form-group">
                        <input type="text" placeholder="Username" name="username" class="form-control" id="username-akun" required>
                    </div>
                    <label>Nama lengkap : </label>
                    <div class="form-group">
                        <input type="text" placeholder="Nama Lengkap" name="nama" class="form-control" id="nama-akun" required>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-fw fa-check"></i>
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).on('click', '#btn-edit', function() {
        $('.modal-body #id-akun').val($(this).data('id'));
        $('.modal-body #username-akun').val($(this).data('username'));
        $('.modal-body #password-akun').val($(this).data('password'));
        $('.modal-body #nama-akun').val($(this).data('nama'));
    });
</script>