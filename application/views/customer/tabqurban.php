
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

            <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabungan.png'); ?>"><span><b>Jumlah Tabungan</b></span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <h4 class="text-dark">
                                    <?= $jmltb ?> Ekor
                                </h4>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabungan.png'); ?>"><span><b>Total Tabungan</b></span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col-9">
                                <h4 class="text-dark">
                                    <?php  echo "Rp " . number_format($ttltb, 0, ",", "."); ?>
                                </h4>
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
            <span style="font-size:15px;" class="text-black-50">Data Tabungan</span>
        </div>
     </div>
 
     <!-- Content Row -->
     <div class="row mt-3" style="margin-bottom:80px;">

     <?php      
     if ($tabqurban == null) {

        echo "<div class='col text-center mt-2'><h5 class='text-black-50'>Anda Belum Mengikuti Program Tabungan Qurban</h5><span class='text-black-50 small'>Info Mengenai Tabungan Qurban Bisa Dilihat Disini </span><br><br>
        <button style='color:white;background:orange;' class='btn btn-sm'>Info Tabungan Qurban</button></div>";
 
    } else {
     foreach($tabqurban as $rows){ 
     ?>
         <div class="col-12 mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col-6 ">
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
                     </div>
                     <div class="col-6">
                             <h5 class="card-title"><?php echo $rows->kode_unik ?></h5>
                             <span class="card-text"><?php echo $rows->jenis_produk ?> </span><br>
                             <span class="small text-black-50"><?php echo $rows->target_bobot, " Kg" ?></span><br>
                             <span class="card-text"><?php  echo "Rp " . number_format($rows->harga_jual, 0, ",", "."); ?></span>
                             <br>
                             <span class="card-text"><small class="text-muted"><?php echo date('d F Y', strtotime($rows->tanggal_pesan)) ?></small></span>
                         </div>
                     </div>
                 </div>
                 <div class="row">
                     <div class="col">
                     <?php  echo anchor('customer/detailtabq/' .$rows->id_product,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block"><i class="fa fa-info-circle"></i> Detail Sapi</button>')?>
                     </div>
                 </div>
             </div>
         </div>
         
         <?php } } ?>
         
     </div>
     
 </div>
 <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

