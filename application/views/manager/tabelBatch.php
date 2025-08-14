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
                                        <a href="hasil-batch-m/<?= $u->kode_batch ?>">
                                            <i class="fas fa-fw fa-file"></i>
                                        </a>
                                    </td>
                                    <td><?php echo $u->kode_batch ?></td>
                                    <td><?php echo $u->nama ?></td>
                                    <td><?php echo $u->keterangan ?></td>
                                    <td>
                                        <i class="fas fa-fw fa-toggle-<?php echo $result = ($u->status == 1) ? 'on' : 'off'; ?>" style="color: <?= $color = ($u->status == 1) ? 'blue' : 'grey'; ?>;"></i>&nbsp; <?php echo $result2 = ($u->status == 1) ? "on" : "off"; ?>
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