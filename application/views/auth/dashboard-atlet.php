        <div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                  <h1 class="h6 mb-0 text-white font-weight-bold">Welcome Greet!</h1>
                </div>
                <div class="card-body">
                  <?= $keterangan ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container-fluid" id="container-wrapper">
          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                  <h1 class="h6 mb-0 text-white font-weight-bold">Information</h1>
                </div>
                <div class="card-body text-center">
                  <img src="<?= base_url('information.jpeg') ?>" alt="" width="500">
                </div>
              </div>
            </div>
          </div>
        </div>
        <!---Container Fluid-->
        </div>