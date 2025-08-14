<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Daftar Batch</h1>
                </div>
                <div class="card-body">
                    kamu bisa mengelola data batch disini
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
                                <th width="30">no.</th>
                                <th></th>
                                <th width="100">kode batch</th>
                                <th>nama</th>
                                <th>keterangan</th>
                                <th>kuota</th>
                                <th>status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($batch as $u) {
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td width="50">
                                        <a href="delete-batch/<?= $u->kode_batch ?>" class="btn-hapus">
                                            <i class="fas fa-fw fa-trash"></i>
                                        </a>
                                        <a href="hasil-batch/<?= $u->kode_batch ?>">
                                            <i class="fas fa-fw fa-file"></i>
                                        </a>
                                    </td>
                                    <td><?php echo $u->kode_batch ?></td>
                                    <td><?php echo $u->nama ?></td>
                                    <td><?php echo $u->keterangan ?></td>
                                    <td>
                                        <form class="form-horizontal" method="post" action="<?= base_url('set-kuota/'); ?><?= $u->kode_batch ?>">
                                            <div class="row">
                                                <input type="text" name="kuota" value="<?= $u->kuota ?>" class="form-control" style="width: 50px; margin-right: 5px;" required>
                                                <button type="submit" class="btn btn-primary">
                                                    set
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="set-batch/<?= $u->kode_batch ?>" class="btn-<?php echo $status = ($u->status == 1) ? 'off' : 'konfirm'; ?>"><i class="fas fa-fw fa-toggle-<?php echo $result = ($u->status == 1) ? 'on' : 'off'; ?>" style="color: <?= $color = ($u->status == 1) ? 'blue' : 'grey'; ?>;"></i></a>&nbsp; <?php echo $result2 = ($u->status == 1) ? "active" : "off"; ?>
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
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-users"></i>&nbsp;&nbsp;Masukkan Data Batch Baru
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="post" action="<?= base_url('add-batch'); ?>">
                    <label>Nama Batch : </label>
                    <div class="form-group">
                        <input type="text" name="nama" value="Batch #<?= $count + 1; ?>" class="form-control" style="pointer-events: none;" required>
                    </div>
                    <label>Keterangan : </label>
                    <div class="form-group">
                        <input type="text" name="keterangan" class="form-control" required>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-fw fa-save"></i>
                </button>
            </div>
            </form>
        </div>
    </div>
</div>