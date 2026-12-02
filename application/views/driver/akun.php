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
                                <?php if ($akundriver->foto_driver == null) {
                                    echo base_url('assets/img/fotoproduct/default.jpg');
                                } else {
                                    echo base_url('assets/img/fotoproduct/'.$akundriver->foto_driver);
                                } ?>
                                " alt="Card image cap">
                               
                           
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
                                        Nama
                                    </div>
                                    <div class="col-8">
                                        <?php echo $akundriver->nama_driver ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                        No
                                    </div>
                                    <div class="col-8">
                                        <?php echo $akundriver->no_driver ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                        Plat Nomor
                                    </div>
                                    <div class="col-8">
                                        <?php echo $akundriver->plat_nomor ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">
                                        Foto KTP
                                    </div>
                                   
                                </div>
                                <div class="row">
                                    <div class="col">
                                    <img style="border-radius:15px;" class="card-img-top mt-3" src=" 
                                        <?php if ($akundriver->foto_driver == null) {

                                            echo base_url('assets/img/fotoproduct/default.jpg');

                                        } else {

                                            echo base_url('assets/img/fotoproduct/'.$akundriver->foto_ktp);

                                        } ?>
                                        " alt="Card image cap">
                                    </div>
                                   
                                </div>
                               
                            </div>
                            
                            </div>

                        </div>

                        
                        
                    </div>

                  


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

