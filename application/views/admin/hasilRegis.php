<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Data Hasil Seleksi Pendaftaran <?= $nama_batch ?></h1>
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
                    <!--
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">no.</th>
                                <th>nama</th>
                                <th>C1</th>
                                <th>C2</th>
                                <th>C3</th>
                                <th>C4</th>
                                <th>Score</th>
                                <th>Ranking</th>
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
                                    <td><?= $s->nama ?></td>
                                    <td><?= $s->nilai ?></td>
                                    <td><?= $s->pengalaman ?></td>
                                    <td><?= $s->prestasi ?></td>
                                    <td><?= $s->turnament ?></td>
                                    <td><?= round($s->result, 3); ?></td>
                                    <td>#<?php echo $rank++ ?></td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                            -->
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">no.</th>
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