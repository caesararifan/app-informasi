<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;">
    <div class="row">
        <div class="col-3">
            <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
        </div>
        <div class="col-9 text-left align-items-center d-flex">

            <span class="text-xs d-inline text-black-50">
            <b style="color:#C15C30;" class="h4"><?= $title; ?></b></span>

        </div>
    </div>
</div>

    <!-- Begin Page Content -->
    <div class="container-fluid mt-3 mb-4" style="max-width:600px;">
        <!-- Content Row -->
        <div class="row">
        <div class="col-lg">
            <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Password 
                </div>
                <form action="<?php echo base_url('customer/edit_password') ?>" method="post">
                <div class="card-body">

                <div class="row">
                    <div class="col">
                    <?= $this->session->flashdata('message'); ?>
                    </div>
                </div>

                    <div class="row">
                        <div class="col form-group">
                        <input type="hidden" class="form-control" name="kode_mitra" value="<?php echo $akun->kode_mitra?>" readonly />
                            <span class="text-xs">Password Lama</span>
                            <input type="password" class="form-control" name="password_lama" >
                            <?= form_error('password_lama', '<small class="text-danger">', '</small>'); ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Password Baru</span>
                            <input type="password" class="form-control" name="password_baru" >
                            <?= form_error('password_baru', '<small class="text-danger">', '</small>'); ?>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Konfirmasi Password</span>
                            <input type="password" class="form-control" name="password_baru2" >
                            <?= form_error('password_baru2', '<small class="text-danger">', '</small>'); ?>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer text-right">
                <a href="<?= base_url('customer/akun'); ?>"><button type="button" class="btn btn-sm btn-primary">Kembali</button></a>
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Data</button>
                </div>
                </form>
            </div>
        </div>
            
            
        </div>
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

