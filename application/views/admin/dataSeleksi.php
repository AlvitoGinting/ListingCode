<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Data Seleksi Atlet <?= $nama_batch ?></h1>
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
                    <button class="btn btn-outline-primary" type="button" href="#" data-toggle="modal" data-target="#add">
                        <i class="fas fa-fw fa-plus"></i>&nbsp; Masukkan Nilai
                    </button>
                    <a class="btn btn-danger" href="<?= base_url('print-teknis/'); ?><?= $kode_batch ?>" style="float: right;">
                        <i class="fas fa-fw fa-file-excel"></i>&nbsp; Export
                    </a>
                    <a class="btn btn-outline-danger" href="<?= base_url('proses-wp/'); ?><?= $kode_batch ?>" style="float: right;">
                        <i class="fas fa-fw fa-retweet"></i>&nbsp; Proses Perhitungan
                    </a>
                </div>
                <div class="table-responsive p-3">
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">no.</th>
                                <th></th>
                                <th>nama</th>
                                <th><?= $c1['nama_kriteria']; ?></th>
                                <th><?= $c2['nama_kriteria']; ?></th>
                                <th><?= $c3['nama_kriteria']; ?></th>
                                <th><?= $c4['nama_kriteria']; ?></th>
                                <th><?= $c5['nama_kriteria']; ?></th>
                                <th>score</th>
                                <th>status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($seleksi as $s) {
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td width="50">
                                        <a href="delete-data/<?= $s->id ?>" class="btn-hapus">
                                            <i class="fas fa-fw fa-trash"></i>
                                        </a>
                                    </td>
                                    <td><?= $s->nama ?></td>
                                    <td style="color: <?= $status = ($s->c1 < $c1['pg']) ? 'red' : ''; ?>;"><?= $s->c1 ?></td>
                                    <td style="color: <?= $status = ($s->c2 < $c2['pg']) ? 'red' : ''; ?>;"><?= $s->c2 ?></td>
                                    <td style="color: <?= $status = ($s->c3 < $c3['pg']) ? 'red' : ''; ?>;"><?= $s->c3 ?></td>
                                    <td style="color: <?= $status = ($s->c4 < $c4['pg']) ? 'red' : ''; ?>;"><?= $s->c4 ?></td>
                                    <td style="color: <?= $status = ($s->c5 < $c5['pg']) ? 'red' : ''; ?>;"><?= $s->c5 ?></td>
                                    <td><?= round($s->result2, 3); ?></td>
                                    <td align="center"><span class="badge badge-<?= $status = ($s->pg == 1) ? "success" : "danger"; ?>"><?= $status = ($s->pg == 1) ? "L" : "TL"; ?></span></td>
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
    <div class="modal-dialog modal-dialog-centered modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle"><i class="fas fa-fw fa-users"></i>&nbsp;&nbsp;Masukkan Data Hasil Seleksi
                </h5>
                <button type="button" class="close" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form-horizontal" method="post" action="<?= base_url('add-nilai'); ?>">
                    <input type="hidden" name="kode_batch" value="<?= $kode_batch ?>" class="form-control">
                    <label>Pilih Atlet : </label>
                    <div class="form-group">
                        <select class="select2-single form-control" name="atlet" required>
                            <option value=""></option>
                            <?php
                            foreach ($atlet as $a) {
                            ?>
                                <option value="<?= $a->id ?>"><?= $a->kelas ?> - <?= $a->nama ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <label> Kriteria </label>
                            <div class="form-group">
                                <input type="text" name="c1" value="<?= $c1['nama_kriteria']; ?>" class="form-control" style="pointer-events: none;" disabled>
                            </div>
                        </div>
                        <div class="col-8">
                            <label>Nilai</label>
                            <div class="form-group">
                                <input type="number" name="nilai_1" min=0 max=100 value="0" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <input type="text" name="c2" value="<?= $c2['nama_kriteria']; ?>" class="form-control" style="pointer-events: none;" disabled>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="form-group">
                                <input type="number" name="nilai_2" min=0 max=100 value="0" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <input type="text" name="c3" value="<?= $c3['nama_kriteria']; ?>" class="form-control" style="pointer-events: none;" disabled>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="form-group">
                                <input type="number" name="nilai_3" min=0 max=100 value="0" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <input type="text" name="c4" value="<?= $c4['nama_kriteria']; ?>" class="form-control" style="pointer-events: none;" disabled>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="form-group">
                                <input type="number" name="nilai_4" min=0 max=100 value="0" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="form-group">
                                <input type="text" name="c5" value="<?= $c5['nama_kriteria']; ?>" class="form-control" style="pointer-events: none;" disabled>
                            </div>
                        </div>
                        <div class="col-8">
                            <div class="form-group">
                                <input type="number" name="nilai_5" min=0 max=100 value="0" class="form-control" required>
                            </div>
                        </div>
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