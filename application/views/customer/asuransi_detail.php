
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
    <div class="container-fluid mt-4" style="max-width:600px;margin-bottom:100px;">
        <!-- Content Row -->
        <!-- Content Row -->

        <div class="row">
            <div class="col-6"  style="border-radius:15px;">
                <div class="card shadow"  style="border-radius:15px;border-left:4px solid #FBB600;">
                
                    <div class="card-body">
                    <h5>Jumlah Sapi</h5>
                        <?= $sapiasuransi; ?> Ekor
                    </div>
                </div>
            </div>
            <div class="col-6"  style="border-radius:15px;">
                <div class="card shadow"  style="border-radius:15px;border-left:4px solid #FBB600;">
                
                    <div class="card-body">
                    <h5>Biaya Asuransi</h5>
                    <?php  echo "Rp " . number_format($asuransi_detail->jumlah_asuransi, 0, ",", "."); ?>
                    </div>
                </div>
            </div>
            
        </div>

        
        <div class="row mt-4">
            <div class="col-lg" >
                <div style="border-radius:15px;" class="card shadow">
                    <a class="btn btn-block" style="border-radius:15px;background:#FBB600;color:white;" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                        Lihat Bukti Transfer <i class="fas fa-caret-down"></i>
                    </a>
                    <div class="collapse" style="border-radius:15px;" id="collapseExample">
                        <div class="card card-body" style="border-radius:15px;">
                        <?php
                                
                             
                                    echo "<img style='border-radius:15px;' class='card-img-top' src='".base_url('assets/img/buktitransfer/' . $asuransi_detail->bukti_asuransi )."' alt='Card image cap'>";
                                

                                ?>

                        </div>
                    </div>
               
                
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
        
            
            <div class="col-lg mt-4">
                <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Data
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Asuransi
                        </div>
                        <div class="col">
                            <?php echo $asuransi_detail->kode_asuransi ?>
                        </div>
                    </div>
                    

                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Tanggal Asuransi
                        </div>
                        <div class="col">
                            <?php echo date('d F Y', strtotime($asuransi_detail->tgl_asuransi)); ?>
                        </div>
                    </div>

                </div>
                </div>
                
            </div>
        </div>
        <div class="row mt-4 mb-4" >
        <div class="col">
            <span class="h5 text-black-50">Data Sapi Asuransi</span>
        </div>
        </div>

        <?php      
        foreach($listsapiasuransi as $rows){ 
        ?>
        <div class="row mb-4">
        
            <div class="col ">
            <div style="border-radius:15px;" class="card shadow">
            <div id="carouselExampleControls<?php echo $rows->id_product ?>" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->foto1)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->foto2)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->foto3)?>" alt="Card image cap">
                        </div>
                    </div>

                    <a class="carousel-control-prev" href="#carouselExampleControls<?php echo $rows->id_product ?>" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls<?php echo $rows->id_product ?>" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                    
                    </div>
                    
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <h5><?php echo $rows->jenis_produk ?></h5>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <p class="text-xs"><?php echo $rows->kode_unik ?> / <?php echo date('d F Y', strtotime($asuransi_detail->tgl_asuransi)); ?> </p>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-6 col-lg-6">
                            Jenis Produk
                        </div>
                            <div class="col-6 col-lg-6 text-right">
                             <?php echo $rows->jenis_produk ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 col-lg-6">
                            Kategori
                        </div>
                            <div class="col-6 col-lg-6 text-right">
                            <?php if ( $rows->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($rows->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($rows->kategori == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                        </div>
                    </div>
                    
                   
                </div>
               
                              
            </div>
            </div>
        
        </div>
        <?php } ?>

        
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

