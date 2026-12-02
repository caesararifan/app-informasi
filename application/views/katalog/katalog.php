<div class="container mt-4" style="margin-bottom:50px;">


    <div class="row">
        <div class="col">
            <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/HeaderKatalog13.png')?>" alt="Card image cap">
                    </div>
                    <div class="carousel-item">
                    <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/HeaderKatalog14.png')?>" alt="Card image cap">  
                    </div>
                
                </div>
                <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
                </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col text-black-50 small" >
            Kategori
        </div>
    </div>

    <div class="row mt-3">
        <!-- Desktop view (all 5 categories side by side with equal width) -->
        <div class="col d-none d-lg-block text-center px-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/ekonomis')."'> "; ?>
            <div class="p-2" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;">Ekonomis</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col d-none d-lg-block text-center px-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/medium')."'> "; ?>
            <div class="p-2" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;">Medium</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col d-none d-lg-block text-center px-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/premium')."'> "; ?>
            <div class="p-2" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;">Premium</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col d-none d-lg-block text-center px-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/kambingdomba')."'> "; ?>
            <div class="p-2" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/goat.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;white-space:nowrap;">Kambing Domba</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col d-none d-lg-block text-center px-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/ksapibali')."'> "; ?>
            <div class="p-2" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;">Sapi Bali</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <!-- Mobile view -->
        <div class="col-6 d-lg-none text-center my-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/ekonomis')."'> "; ?>
            <div class="p-1" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;" class="small">Ekonomis</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col-6 d-lg-none text-center my-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/medium')."'> "; ?>
            <div class="p-1" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;" class="small">Medium</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col-4 d-lg-none text-center my-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/premium')."'> "; ?>
            <div class="p-1" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;" class="small">Premium</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col-4 d-lg-none text-center my-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/kambingdomba')."'> "; ?>
            <div class="p-1" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/goat.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;" class="small">Kambing</b>
            </div>
            <?php echo"</a>"; ?>
        </div>

        <div class="col-4 d-lg-none text-center my-1">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/k/ksapibali')."'> "; ?>
            <div class="p-1" style="background-color:#FFDEAD;border-radius:10px;">
                <img src="<?= base_url('assets/img/cow.png')?>" style="width:10%;" alt="">
                <b style="text-decoration:none;color:black;" class="small">Sapi Bali</b>
            </div>
            <?php echo"</a>"; ?>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col text-black-50 small">
            Kandang Kolaborasi Mitra Bisnis nusaQu
        </div>
    </div>

    <div class="row">
    <?php foreach($mitrabisnis as $key => $rows){  ?>

        <div class="col-md-4 d-none d-lg-block text-center mt-3">

        <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/'. url_title($rows->nama_mitra))."'> "; ?>

        <div class="p-1" style="background-color:#FFDEAD; border-radius:10px; display: flex; align-items: center; justify-content: center;">
            <img src="<?= base_url('assets/img/profile/' . $rows->logo_mitra) ?>" style="width:20%;margin-right:5px;" alt="">
            <b style="color:black;"><?= $rows->nama_mitra ?></b>
        </div>

        <?php echo"</a>"; ?>
           
        </div>

        <div class="col-6 d-lg-none text-center mt-3">

         <?php echo " <a style='text-decoration:none;' href='".site_url('katalog/'. url_title($rows->nama_mitra))."'> "; ?>

            <div class="p-1" style="background-color:#FFDEAD;border-radius:10px;isplay: flex; align-items: center; justify-content: center;">
                <img src="<?= base_url('assets/img/profile/' . $rows->logo_mitra)?>" style="width:10%;" alt="">
            <b style="text-decoration:none;color:black;" class="small"><?= $rows->nama_mitra ?></b>
            </div>

        <?php echo"</a>"; ?>
           
    </div>

    <?php } ?>
    
    </div>

    <!-- Kotak -->
    <div class="row mt-3">
        <div class="col" >
            <div class="alert alert-warning small " role="alert" style="border-rad ius:15px;">
            Setiap kandang mitra bisnis di management oleh nusaQu
            </div>
        </div>
    </div>


    


    <div class="row px-2 pb-2">



        <?php

        if ($product == null) {

            Echo "Tidak Ada Data";

        } else {

            foreach($product as $key => $rows){ 
               
        ?>

        
        <div class="col-6 col-md-3 px-2 pb-3">
            <a style="text-decoration:none;" href="<?php echo site_url('katalog/katalogdetail/'.$rows['id_product'])?>">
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
                </div>

                <div class="card-body p-2 mt-2"> 
                    
                    <h6 class="card-title text-left" style="color:black;"> <?php if ($rows['kategori'] == 4) {
                        echo "";
                    } else {
                        echo "Sapi";
                    } ?> <?= $rows['jenis_produk'];?> <?= $rows['kode_unik'];?> Bobot  <?= $rows['bobot']."Kg" ?> </h6>

                    <h6 class="card-title text-left" style="color:red;"><b> <?php echo "Rp " . number_format($rows['harga_jual'], 0, ",", ".");?>  </b></h6>

               <div style="background-color:#FFFACD; padding: 2px;border-radius:10px;">

                    <?php
                    $kandang = $this->db->get_where('mitra_bisnis', ['id_mitra' => $rows['posisi_kandang']])->row_array();
                    
                    if ($kandang) {
                        echo "<a href='".site_url('katalog/'. url_title($kandang['nama_mitra']))."'>";
                        echo "<img src='" . base_url('assets/img/profile/' . $kandang['logo_mitra']) . "' style='width:10%;' alt=''>";
                        echo "<span style='text-decoration:none;color:black;' class='small'>" . $kandang['nama_mitra'] . "</span>";
                        echo "</a>";
                    } else {
                        echo "Tidak Ada";
                    }
                    ?>
                    
                </div>
                </div>

                <?php if ($this->input->cookie('reseller',true) != null) {

                    $id_reseller = $this->input->cookie('reseller',true);

                    $detailreseller = $this->db->get_where('reseller', ['id_reseller' => $id_reseller])->row_array();

                    $nomorhp = $detailreseller['no_reseller'];
                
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
                
                echo "<a class='btn btn-block' style='background-color:#8B4513;color:white;' href='https://api.whatsapp.com/send?phone=".$userphonegsm."&text=Hallo%20".$detailreseller['nama_reseller']."%20..%0A%0AIngin%20Bertanya%20Tentang%20Hewan%20Qurban%20%3A%0AKode%20%3A%20".$rows['kode_unik']."%0AJenis%20%3A%20".$rows['jenis_produk']."%0ATarget%20%3A%20".$rows['bobot']."%20Kg%0AHarga%20%3A%20"."Rp " . number_format($rows['harga_jual'], 0, ",", ".")."%0A%0ATerima%20Kasih' target='_blank'><b><i class='fab fa-whatsapp'></i> Hubungi Kami</b></a>";

                // echo " <a href='".site_url('katalog/katalogdetail/'.$rows['id_product'])."' class='btn btn-block  btn-success'><i class='fas fa-info-circle'></i> Detail</a>
                // ";


                } else {

                    echo "<a class='btn btn-block'  style='background-color:#8B4513;color:white;' href='https://api.whatsapp.com/send?phone=6285810295575&text=Hallo%20Admin nusaQu%20..%0A%0AIngin%20Bertanya%20Tentang%20Hewan%20Qurban%20%3A%0AKode%20%3A%20".$rows['kode_unik']."%0AJenis%20%3A%20".$rows['jenis_produk']."%0ATarget%20%3A%20".$rows['bobot']."%20Kg%0AHarga%20%3A%20"."Rp " . number_format($rows['harga_jual'], 0, ",", ".")."%0A%0ATerima%20Kasih' target='_blank'><b><i class='fab fa-whatsapp'></i> Hubungi Kami</b></a>";
               
                    
               }  ?>
              

            </div>
                </a>

        </div>

        <?php } } ?>

    </div>

    <div class="row mt-3">
        <div class="col">
        <?= $this->pagination->create_links(); ?>
        </div>
    </div>
    
</div>