<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Daftar Atlet</h1>
                </div>
                <div class="card-body">
                    kamu bisa menambah, mengubah dan menghapus data atlet pada tabel di bawah ini
                </div>
            </div>
        </div>
    </div>


    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <button class="btn btn-outline-primary" type="button" href="#" data-toggle="modal" data-target="#add">
                        <i class="fas fa-fw fa-plus"></i>&nbsp; Tambah Data
                    </button>
                </div>
                <div class="table-responsive p-3">
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">NO.</th>
                                <th></th>
                                <th>kelas</th>
                                <th>jenis kelamin</th>
                                <th>nama</th>
                                <th>ttl</th>
                                <th>batch</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($user as $u) {
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td width="75">
                                        <a href="" data-toggle="modal" data-target="#edit" id="btn-edit" data-id="<?= $u->id; ?>" data-nik="<?= $u->nik; ?>" data-nama="<?= $u->nama; ?>" data-tpt_lahir="<?= $u->tpt_lahir; ?>" data-telp="<?= $u->telp; ?>" data-alamat="<?= $u->alamat; ?>" data-tgl_lahir="<?= $u->tgl_lahir; ?>" data-jk="<?= $u->jk; ?>" data-kelas="<?= $u->kelas; ?>">
                                            <i class="fas fa-fw fa-edit"></i>
                                        </a>
                                        <a href="delete-atlet/<?= $u->nik ?>" class="btn-hapus">
                                            <i class="fas fa-fw fa-trash"></i>
                                        </a>
                                    </td>
                                    <td width="75"><span class="badge badge-primary"><?php echo $u->kelas ?></span></td>
                                    <td><?php echo $u->jk ?></td>
                                    <td><?php echo $u->nama ?></td>
                                    <td><?php echo $u->tpt_lahir ?>, <?php echo date('d/m/Y', strtotime($u->tgl_lahir)) ?></td>
                                    <td>
                                        <span class="badge badge-secondary"><?php echo $u->kode_batch ?></span>
                                    </td>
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

<div class="modal fade" id="add" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-users"></i>&nbsp;&nbsp;Masukkan Data Atlet
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="post" action="<?= base_url('add-atlet'); ?>">

                    <div class="row">
                        <div class="col-6">
                            <label>NIK : </label>
                            <div class="form-group">
                                <input type="text" name="nik" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <label>Nama : </label>
                            <div class="form-group">
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <label>Tempat Lahir : </label>
                            <div class="form-group">
                                <input type="text" name="tpt_lahir" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <label>Tanggal Lahir : </label>
                            <div class="form-group">
                                <input type="date" name="tgl_lahir" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <label>Jenis Kelamin : </label>
                            <div class="form-group">
                                <select class="select2-single form-control" name="jk" required>
                                    <option>Laki-laki</option>
                                    <option>Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label>Telp / HP : </label>
                            <div class="form-group">
                                <input type="number" name="telp" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-6">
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
                    <label>Alamat : </label>
                    <div class="form-group">
                        <input type="text" name="alamat" class="form-control" required>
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

<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenter" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-users"></i>&nbsp;&nbsp;Data Atlet
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="post" action="<?= base_url('update-atlet'); ?>">
                    <input type="hidden" name="id" class="form-control" id="id" required>
                    <div class="row">
                        <div class="col-6">
                            <label>NIK : </label>
                            <div class="form-group">
                                <input type="text" name="nik" class="form-control" id="nik" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <label>Nama : </label>
                            <div class="form-group">
                                <input type="text" name="nama" class="form-control" id="nama" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <label>Tempat Lahir : </label>
                            <div class="form-group">
                                <input type="text" name="tpt_lahir" class="form-control" id="tpt_lahir" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <label>Tanggal Lahir : </label>
                            <div class="form-group">
                                <input type="date" name="tgl_lahir" class="form-control" id="tgl_lahir" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <label>Jenis Kelamin : </label>
                            <div class="form-group">
                                <select class="select2-single form-control" name="jk" id="jk" required>
                                    <option>Laki-laki</option>
                                    <option>Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label>Telp / HP : </label>
                            <div class="form-group">
                                <input type="number" name="telp" class="form-control" id="telp" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <label>Kelas : </label>
                            <div class="form-group">
                                <select class="select2-single form-control" name="kelas" id="kelas" required>
                                    <option>3x3 Putra</option>
                                    <option>3x3 Putri</option>
                                    <option>5x5 Putra</option>
                                    <option>5x5 Putri</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <label>Alamat : </label>
                    <div class="form-group">
                        <input type="text" name="alamat" class="form-control" id="alamat" required>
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
        $('.modal-body #id').val($(this).data('id'));
        $('.modal-body #nik').val($(this).data('nik'));
        $('.modal-body #nama').val($(this).data('nama'));
        $('.modal-body #tpt_lahir').val($(this).data('tpt_lahir'));
        $('.modal-body #tgl_lahir').val($(this).data('tgl_lahir'));
        $('.modal-body #telp').val($(this).data('telp'));
        $('.modal-body #alamat').val($(this).data('alamat'));
        $('.modal-body #jk').val($(this).data('jk'));
        $('.modal-body #kelas').val($(this).data('kelas'));
    });
</script>