<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Data Hasil Seleksi Atlet <?= $nama_batch ?></h1>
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
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                </div>
                <div class="table-responsive p-3">
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">no.</th>
                                <th>nama</th>
                                <th><?= $c1['nama_kriteria']; ?></th>
                                <th><?= $c2['nama_kriteria']; ?></th>
                                <th><?= $c3['nama_kriteria']; ?></th>
                                <th><?= $c4['nama_kriteria']; ?></th>
                                <th><?= $c5['nama_kriteria']; ?></th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($seleksi as $s) {
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td><?= $s->nama ?></td>
                                    <td><?= $s->c1 ?></td>
                                    <td><?= $s->c2 ?></td>
                                    <td><?= $s->c3 ?></td>
                                    <td><?= $s->c4 ?></td>
                                    <td><?= $s->c5 ?></td>
                                    <td><?= round($s->result2, 3); ?></td>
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