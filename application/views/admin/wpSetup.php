        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                  <h1 class="h6 mb-0 text-white font-weight-bold">Pengaturan Kriteria untuk Seleksi Teknis</h1>
                </div>
                <div class="card-body">
                  kamu bisa mengatur perhitungan Metode Weight Product (WP) yang akan berpengaruh dalam penilaian seleksi teknis atlet disini
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-8">
              <div class="card mb-4">
                <div class="card-body">
                  <form class="form-horizontal" method="post" action="<?= base_url('update-wp'); ?>">
                    <div class="row">
                      <div class="col-1">
                        <label>Kriteria </label>
                        <input type="text" class="form-control" value=" #1 :" disabled>
                      </div>
                      <div class="col-5">
                        <label>Nama Kriteria </label>
                        <div class="form-group">
                          <input type="text" name="nama_kriteria_1" value="<?= $c1['nama_kriteria']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <label>Bobot</label>
                        <div class="form-group">
                          <input type="number" name="bobot_1" value="<?= $c1['bobot']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <label>Weight</label>
                        <div class="form-group">
                          <input type="text" style="pointer-events: none;" value="<?= $c1['weight']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <label>PG</label>
                        <div class="form-group">
                          <input type="number" name="pg_1" value="<?= $c1['pg']; ?>" class="form-control">
                        </div>
                      </div>
                    </div>


                    <div class="row">
                      <div class="col-1">
                        <input type="text" class="form-control" value="#2 :" disabled>
                      </div>
                      <div class="col-5">
                        <div class="form-group">
                          <input type="text" name="nama_kriteria_2" value="<?= $c2['nama_kriteria']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="bobot_2" value="<?= $c2['bobot']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="text" style="pointer-events: none;" value="<?= $c2['weight']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="pg_2" value="<?= $c2['pg']; ?>" class="form-control">
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-1">
                        <input type="text" class="form-control" value="#3 :" disabled>
                      </div>
                      <div class="col-5">
                        <div class="form-group">
                          <input type="text" name="nama_kriteria_3" value="<?= $c3['nama_kriteria']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="bobot_3" value="<?= $c3['bobot']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="text" style="pointer-events: none;" value="<?= $c3['weight']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="pg_3" value="<?= $c3['pg']; ?>" class="form-control">
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-1">
                        <input type="text" class="form-control" value="#4 :" disabled>
                      </div>
                      <div class="col-5">
                        <div class="form-group">
                          <input type="text" name="nama_kriteria_4" value="<?= $c4['nama_kriteria']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="bobot_4" value="<?= $c4['bobot']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="text" style="pointer-events: none;" value="<?= $c4['weight']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="pg_4" value="<?= $c4['pg']; ?>" class="form-control">
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-1">
                        <input type="text" class="form-control" value="#5 :" disabled>
                      </div>
                      <div class="col-5">
                        <div class="form-group">
                          <input type="text" name="nama_kriteria_5" value="<?= $c5['nama_kriteria']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="bobot_5" value="<?= $c5['bobot']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="text" style="pointer-events: none;" value="<?= $c5['weight']; ?>" class="form-control">
                        </div>
                      </div>
                      <div class="col-2">
                        <div class="form-group">
                          <input type="number" name="pg_5" value="<?= $c5['pg']; ?>" class="form-control">
                        </div>
                      </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="float: right;">
                      <i class="fas fa-fw fa-save"></i>&nbsp;set data
                    </button>
                  </form>
                </div>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="card mb-4">
                <div class="card-body">
                  - Isi bobot sesuai tingkat pentingnya tiap kriteria <br>
                  - Bobot bisa bernilai bebas <br>
                  - Semakin besar bobot, semakin besar pengaruhnya <br>
                  - Weight akan dinormalisasi otomatis <br>
                  - PG merupakan Passing Grade
                </div>
              </div>
            </div>
          </div>
        </div>
        <!---Container Fluid-->
        </div>