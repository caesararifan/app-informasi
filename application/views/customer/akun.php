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
                <div class="container-fluid mt-3" style="max-width:600px;margin-bottom:100px;">

                    <!-- Content Row -->
                    <!-- Content Row -->
                    <div class="row">
                    <div class="col-lg">
                            <div style="border-radius:15px;" class="card shadow">
                            
                            <img style="border-radius:15px;" class="card-img-top" src=" 
                                <?php if ($akun->img == null) {
                                    echo base_url('assets/img/profile/default.jpg');
                                } else {
                                    echo base_url('assets/img/profile/'.$akun->img);
                                } ?>
                                " alt="Card image cap">
                               
                            <div class="card-footer text-right">
                            <a href="<?= base_url('customer/foto_profile'); ?>"><button type="button" class="btn btn-sm btn-primary">Ubah Foto Profil</button></a>
                            </div>
                            
                            </div>
                            
                        </div>
                    </div>
                    <div class="row">
                    
                        

                        <div class="col-lg mt-3">
                            <div style="border-radius:15px;" class="card shadow" >
                            <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                                Data Diri 
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-4">
                                        Kode Unik
                                    </div>
                                    <div class="col-8">
                                        <?php echo $akun->kode_mitra?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                        Nama
                                    </div>
                                    <div class="col-8">
                                        <?php echo $akun->nama_customer ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                        No
                                    </div>
                                    <div class="col-8">
                                        <?php echo $akun->no_customer ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                        Email
                                    </div>
                                    <div class="col-8">
                                        <?php echo $akun->email_customer ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                        Alamat
                                    </div>
                                    <div class="col-8">
                                        <?php echo  $akun->alamat ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                               <a href="<?= base_url('customer/edit_akun'); ?>"><button type="button" class="btn btn-sm btn-primary">Ubah Data</button></a>
                            </div>
                            </div>

                        </div>

                        
                        
                    </div>

                    <div class="row mt-3 mb-3">
                        <div class="col">
                        <a href="<?= base_url('customer/edit_password'); ?>"> <button style="border-radius:15px;" class="btn btn-danger btn-block" > Ubah Password</button></a>
                        </div>
                    </div>


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

