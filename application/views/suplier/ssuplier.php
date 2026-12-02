    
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
 <div class="container-fluid" style="max-width:600px;">

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="shadow">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Jumlah Sapi</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="mt-1">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                <?= $jmlssuplier ?> Ekor


                                </b></span>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>

    
        <div class="col">
             <div style="background:white;border-radius:15px;" class="shadow">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Total Harga</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="mt-1">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                <?php  echo "Rp " . number_format($ttlssuplier, 0, ",", "."); ?>

                                </b></span>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>

    </div>

    <div class="row mt-4">
        <div class="col">
            <a href="<?= base_url('suplier/tambahssapi') ?>" style="border-radius:15px;background:#FBB600;color:white;" class="btn" ><i class="fas fa-plus-circle"></i> Tambah Sapi</a>
        </div>
    </div>
 
    

      <div class="row mt-3" style="margin-bottom:80px;">

     <?php      
     if ($ssuplier == null) {

        echo "<div class='col text-center mt-2'>Belum Ada Data Sapi Yang Di Supply</div>";
 
    } else {
     foreach($ssuplier as $rows){ 
     ?>
         <div class="col-12 mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col-6">
                   
                     <div id="carouselExampleControls<?php echo $rows->id_ssuplier ?>" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->img_ssuplier)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->img_ssuplier2)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->img_ssuplier3)?>" alt="Card image cap">
                        </div>
                    </div>

                    <a class="carousel-control-prev" href="#carouselExampleControls<?php echo $rows->id_ssuplier ?>" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls<?php echo $rows->id_ssuplier ?>" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                    
                    </div>

                     </div>
                     <div class="col-6">
                        <!-- <div class="row">
                            <div class="col">
                                <h5 class="card-title"><?php echo $rows->kode_ssuplier ?></h5>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <?php echo $rows->jenis_ssuplier ?>
                            </div>
                            <div class="col">
                               
                                <?php  echo "Rp " . number_format($rows->harga_ssuplier, 0, ",", "."); ?>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col">
                                 <?php echo $rows->bobot_ssuplier, " Kg" ?>
                            </div>
                            <div class="col">
                                <?php echo date('d F Y', strtotime($rows->tgl_ssuplier)) ?>
                            </div>
                        </div> -->
                             
                        <h5 class="card-title"><?php echo $rows->kode_ssuplier ?></h5>
                             <span class="card-text"><?php echo $rows->jenis_ssuplier ?> </span><br>
                             <span class="small text-black-50"><?php echo $rows->bobot_ssuplier, " Kg" ?></span><br>
                             <span class="card-text"><?php  echo "Rp " . number_format($rows->harga_ssuplier, 0, ",", "."); ?></span>
                             <br>
                             <span class="card-text"><small class="text-muted"><?php echo date('d F Y', strtotime($rows->tgl_ssuplier)) ?></small></span><br>
                             <span class="card-text"><?php
                             
                             if ($rows->kategori_ssuplier == 1) {
                                echo "Menunggu";
                             } else {
                                echo "Selesai";
                             }

                             $rows->jenis_ssuplier ?> </span><br>
                            
                         </div>
                         
                     </div>
                    
                 </div>
                 <div class="card-footer text-right" id="<?php echo $rows->id_ssuplier; ?>">
                     <a href="<?php echo site_url('suplier/edit_ssuplier/'.$rows->id_ssuplier) ?>" class="btn  btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                     <!-- <a href="<?php echo site_url('suplier/hapus_ssuplier/'.$rows->id_ssuplier) ?>" class="btn  btn-danger btn-sm"><i class="fas fa-edit"></i> Hapus</a> -->
                     </div>
                     
                
             </div>
         </div>
         
         <?php } } ?>
         
     </div>
 </div>
 <!-- /.container-fluid -->

</div>


<!-- End of Main Content -->

