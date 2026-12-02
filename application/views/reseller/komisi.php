    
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
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row py-3">
                    <div class="col text-center">
                    <h3>Total Komisi</h3>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <h3 class="text-dark"><b>
                                    <?php 

                                 $sum=0;

                                  foreach($jmlkomisi as $rowss){

                                if ($rowss->kategori== 1) {
                                    $feemarketing = 1500000;
                                 } elseif ($rowss->kategori== 2) {
                                    $feemarketing = 750000;
                                 } elseif ($rowss->kategori== 3) {
                                    $feemarketing = 500000;
                                 } elseif ($rowss->kategori== 4) {
                                    $feemarketing = 150000;
                                 } else if ($rowss->kategori== 5){
                                    $feemarketing = 500000;    
                                 } else {
                                    $feemarketing = 0;
                                 }

                                $sum+= $feemarketing;
                                
                            } 
                            
                        echo "Rp " . number_format($sum, 0, ",", ".");
                        ?>
                                </b></h3>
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
            <span style="font-size:15px;" class="text-black-50">Data Sapi</span>
        </div>
     </div>
 
     <!-- Content Row -->
     <div class="row mt-3" style="margin-bottom:80px;">

     <?php      
     if ($jmlkomisi == null) {

        echo "<div class='col text-center mt-2'><h5 class='text-black-50'>Anda Belum Menghasilkan Komisi</h5><span class='text-black-50 small'>Info Mengenai Tabungan Qurban Bisa Dilihat Disini </span><br><br>
        ";
 
    } else {
     foreach($jmlkomisi as $rows){ 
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
                             <span class="card-text"><small class="text-muted"><?php echo date('d F Y', strtotime($rows->tanggal_pesan)) ?></small></span> <br>
                             <span class="card-text"><?php
                             
                             if ($rows->kategori == 1) {

                                echo "Premium";

                             } elseif ($rows->kategori == 2) {

                                echo "Medium";

                             } elseif ($rows->kategori == 3) {

                                echo "Ekonomis";

                             } elseif ($rows->kategori == 4) {

                                echo "Kambing/Domba";
                             } else if ($rows->kategori== 5){
                                    echo "Sapi Bali";

                             } else {

                                echo "Ekonomis" ;  

                            };
                             
                             ?> </span>
                         </div>
                     </div>
                 </div>
                 <div class="row">
                     <div class="col text-center">
                        <div class="card" style="border-radius:15px;background:#FBB600;color:white;">
                            <div class="card-body py-1 " style="border-radius:15px;background:#FBB600;color:white;">

                            <?php 
                            
                                if ($rows->kategori == 1) {

                                    $feemarketing = 1500000;
                                    
                                } elseif ($rows->kategori == 2) {

                                    $feemarketing = 750000;
                                    
                                } elseif ($rows->kategori == 3) {

                                    $feemarketing = 500000;
                                    
                                } elseif ($rows->kategori == 4) {

                                    $feemarketing = 150000;
                                } elseif ($rows->kategori == 5) {

                                    $feemarketing = 500000;
                                    
                                } else {

                                    $feemarketing = 0;

                                }

                            ?>

                            <span style="font-size:20px;">Komisi : <b><?php  echo "Rp " . number_format($feemarketing, 0, ",", "."); ?></b></span>

                            </div>
                        </div>
                           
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

