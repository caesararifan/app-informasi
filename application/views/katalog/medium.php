<div class="container mt-4" style="margin-bottom:50px;">

    <!-- Search Form -->
    <div class="row mb-3">
        <div class="col">
            <form action="<?php echo site_url('katalog/k/medium'); ?>" method="get">
                <div class="input-group">
                    <input type="text" class="form-control" name="keyword" placeholder="Cari produk..." value="<?php echo $this->input->get('keyword'); ?>">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit">Cari</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col mt-2">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog')."'> "; ?>
            <button class="btn btn-sm" style="background:orange;color:white;border-radius:10px;"><i class="fas fa-angle-double-left"></i> Kembali</button>
            <?php echo "</a>"; ?>

            <span style="font-size:16px;margin-left:10px;"><b> Kategori Medium</b></span>
        </div>
    </div>

    <div class="row mt-3 p-2">
        <?php
            if ($product == null) {
                echo "<h3 class='text-black-50'>Data Dari Kategori Yang Anda Pilih Tidak Tersedia ..</h3>";
            } else {
                foreach($product as $key => $rows){ 
        ?>
        <div class="col-6 col-md-3 p-2">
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
                        <h6 class="card-title text-left" style="color:black;"> 
                            <?php if ($rows['kategori'] == 4) {
                                echo "";
                            } else {
                                echo "Sapi";
                            } ?> 
                            <?= $rows['jenis_produk'];?> <?= $rows['kode_unik'];?> Target Bobot  <?= $rows['bobot']."Kg" ?> 
                        </h6>
                        <h6 class="card-title text-left" style="color:red;"><b> <?php echo "Rp " . number_format($rows['harga_jual'], 0, ",", ".");?>  </b></h6>
                         <div style="background-color:#FFFACD; padding: 2px;border-radius:10px;">

                    <?php
                    $kandang = $this->db->get_where('mitra_bisnis', ['id_mitra' => $rows['posisi_kandang']])->row_array();
                    
                    if ($kandang) {
                        echo "<a href='".site_url('katalog/'. url_title($kandang['nama_mitra']))."'>";
                        echo "<img src='" . base_url('assets/img/profile/' . $kandang['logo_mitra']) . "' style='width:10%;' alt=''>";
                        echo "<span style='text-decoration:none;color:black;' class='small'>" . $kandang['nama_mitra'] . " " . $kandang['domisili_mitra'] . "</span>";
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
                
                echo "<a class='btn btn-block' style='background-color:#8B4513;color:white;' href='https://api.whatsapp.com/send?phone=".$userphonegsm."&text=Hallo%20".$detailreseller['nama_reseller']."%20..%0A%0AIngin%20Bertanya%20Tentang%20Hewan%20Qurban%20%3A%0AKode%20%3A%20".$rows['kode_unik']."%0AJenis%20%3A%20".$rows['jenis_produk']."%0ATarget%20%3A%20".$rows['bobot']."%20Kg%0AHarga%20%3A%20"."Rp " . number_format($rows['harga_jual'], 0, ",", ".")."%0A%0ATerima%20Kasih'><b><i class='fab fa-whatsapp'></i> Hubungi Kami</b></a>";

                // echo " <a href='".site_url('katalog/katalogdetail/'.$rows['id_product'])."' class='btn btn-block  btn-success'><i class='fas fa-info-circle'></i> Detail</a>
                // ";


                } else {

                    echo "<a class='btn btn-block' style='background-color:#8B4513;color:white;' href='https://api.whatsapp.com/send?phone=6285810295575&text=Hallo%20Admin nusaQu%20..%0A%0AIngin%20Bertanya%20Tentang%20Hewan%20Qurban%20%3A%0AKode%20%3A%20".$rows['kode_unik']."%0AJenis%20%3A%20".$rows['jenis_produk']."%0ATarget%20%3A%20".$rows['bobot']."%20Kg%0AHarga%20%3A%20"."Rp " . number_format($rows['harga_jual'], 0, ",", ".")."%0A%0ATerima%20Kasih'><b><i class='fab fa-whatsapp'></i> Hubungi Kami</b></a>";
               
                    
               }  ?>
                </div>
            </a>
        </div>
        <?php }} ?>
    </div>

    <div class="row mt-3">
        <div class="col">
            <?= $this->pagination->create_links(); ?>
        </div>
    </div>
</div>