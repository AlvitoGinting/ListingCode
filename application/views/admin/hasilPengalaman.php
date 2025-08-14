<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Data Hasil Seleksi Pengalaman <?= $nama_batch ?></h1>
                </div>
                <div class="card-body">
                    <?= $keterangan ?>
                </div>
            </div>
        </div>
    </div>


    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3">
                    <a class="btn btn-danger" <?= $href ?>="<?= base_url('print-pengalaman/'); ?><?= $kode_batch ?>" style="float: right;">
                        <i class="fas fa-fw fa-file-excel"></i>&nbsp; Export
                    </a>
                    <a class="btn btn-outline-danger" <?= $href ?>="<?= base_url('set-regis/'); ?><?= $kode_batch ?>" style="float: right;">
                        <i class="fas fa-fw fa-retweet"></i>&nbsp; Proses Data Pengalaman
                    </a>
                </div>
                <div class="table-responsive p-3">
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">no.</th>
                                <th width="100"></th>
                                <th>nama</th>
                                <th><?= $c1['nama_kriteria']; ?></th>
                                <th><?= $c2['nama_kriteria']; ?></th>
                                <th><?= $c3['nama_kriteria']; ?></th>
                                <th><?= $c4['nama_kriteria']; ?></th>
                                <th>Ranking/Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $rank = 1;
                            foreach ($seleksi as $s) {
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td>
                                        <a href="<?= base_url('assets/uploads/'); ?><?= $s->file; ?>" target="_blank"><i class="fas fa-fw fa-file"></i></a>
                                        &nbsp;
                                        <a href="<?= base_url('acc-berkas'); ?>/<?= $s->id; ?>">
                                            <span class="badge badge-<?= $color = ($s->berkas == 0) ? "danger" : "primary"; ?>"><?= $stts = ($s->berkas == 0) ? "non-valid" : "valid"; ?></span>
                                        </a>
                                    </td>
                                    <td><?= $s->nama ?></td>
                                    <td><?= $s->nilai ?></td>
                                    <td><?= $s->pengalaman ?>x</td>
                                    <td><?= $s->prestasi ?></td>
                                    <td><?= $s->turnament ?></td>
                                    <td>#<?php echo $rank++ ?> / <?= round($s->result, 3); ?></td>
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