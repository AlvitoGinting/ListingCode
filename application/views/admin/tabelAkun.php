<div class="flash-data" data-flashdata="<?= $this->session->flashdata('message') ?>"></div>
<!-- Container Fluid-->
<div class="container-fluid" id="container-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                    <h1 class="h6 mb-0 text-white font-weight-bold">Daftar Akun</h1>
                </div>
                <div class="card-body">
                    kamu bisa melihat dan menghapus data akun pada tabel di bawah ini
                </div>
            </div>
        </div>
    </div>


    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="table-responsive p-3">
                    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th width="30">no.</th>
                                <th></th>
                                <th>username</th>
                                <th>nama</th>
                                <th>level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($user as $u) {
                            ?>
                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td width="100">
                                        <a href="delete-users/<?= $u->id ?>">
                                            <i class="fas fa-fw fa-trash"></i>
                                        </a>
                                    </td>
                                    <td><?php echo $u->username ?></td>
                                    <td><?php echo $u->nama ?></td>
                                    <td><?php echo $u->level ?></td>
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