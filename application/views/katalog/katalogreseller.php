

<div class="container" style="margin-top:80px;">
    <div class="row p-2">

    <?php 

if ($this->input->cookie('reseller',true) != null) {
    redirect('katalog');
} else {
    echo "null";
}

?>

        <?php
            
            foreach($product as $key => $rows){ 
         
        ?>
        
        <div class="col-6 col-md-3 p-2">

            <div class="card">
            <div id="carouselExampleControls<?= $rows['id_product'] ?>" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto1'])?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto2'])?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto3'])?>" alt="Card image cap">
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleControls<?= $rows['id_product'] ?>" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls<?= $rows['id_product'] ?>" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                    </div>
                <div class="card-body text-right p-2 mt-2">
                    <h6 class="card-title text-left">Sapi <?= $rows['jenis_produk'];?> <?= $rows['kode_unik'];?> Bobot  <?= $rows['bobot']." Kg" ?> </h6>

                    <h6 class="card-title text-left"> <?php echo "Rp " . number_format($rows['harga_jual'], 0, ",", ".");?>  </h6>
                    
                    
                </div>

                <?php

                $nomorhp = $detailreseller->no_reseller;
                
                    //Terlebih dahulu kita trim dl
                    $nomorhp = trim($nomorhp);
                   //bersihkan dari karakter yang tidak perlu
                    $nomorhp = strip_tags($nomorhp);     
                   // Berishkan dari spasi
                   $nomorhp= str_replace(" ","",$nomorhp);
                   // bersihkan dari bentuk seperti  (022) 66677788
                    $nomorhp= str_replace("(","",$nomorhp);
                   // bersihkan dari format yang ada titik seperti 0811.222.333.4
                    $nomorhp= str_replace(".","",$nomorhp); 
               
                    //cek apakah mengandung karakter + dan 0-9
                    if(!preg_match('/[^+0-9]/',trim($nomorhp))){
                        // cek apakah no hp karakter 1-3 adalah +62
                        if(substr(trim($nomorhp), 0, 3)=='+62'){
                            $nomorhp= trim($nomorhp);
                        }
                        // cek apakah no hp karakter 1 adalah 0
                       elseif(substr($nomorhp, 0, 1)=='0'){
                            $nomorhp= '+62'.substr($nomorhp, 1);
                        }
                    }
                   

                $userphonegsm = $nomorhp;

                // echo "<a class='btn btn-block  btn-success' href='https://api.whatsapp.com/send?phone=".$userphonegsm."&text=Hallo%20".$detailreseller->nama_reseller."%20..%20".$rows['jenis_produk']."'>Whatsapp Kesini</a>"; 
                
                echo "<a class='btn btn-block  btn-success' href='https://api.whatsapp.com/send?phone=".$userphonegsm."&text=Hallo%20".$detailreseller->nama_reseller."%20..%0A%0AIngin%20Bertanya%20Tentang%20Sapi%20%3A%0AKode%20%3A%20".$rows['kode_unik']."%0AJenis%20%3A%20".$rows['jenis_produk']."%0ATarget%20%3A%20".$rows['bobot']."%20Kg%0AHarga%20%3A%20"."Rp " . number_format($rows['harga_jual'], 0, ",", ".")."%0A%0ATerima%20Kasih'>Whatsapp Kesini</a>";
                
                ?>

                
                        
                <!-- <a href="<?php echo site_url('katalog/katalogdetail/'.$rows['id_product']) ?>" class="btn btn-block  btn-success"><i class="fas fa-info-circle"></i> Detail</a> -->
            </div>

        </div>

        <?php } ?>

       

    </div>

   
</div>