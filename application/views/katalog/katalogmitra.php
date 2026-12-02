<div class="container" style="margin-top:20px;margin-bottom:50px;">
<div class="row">
    <div class="col mt-2">
        
        <?php echo " <a style='text-decoration:none;' href='".site_url('katalog')."'> "; ?>
        <button class="btn btn-sm" style="background:orange;color:white;border-radius:10px;"><i class="fas fa-angle-double-left"></i> Kembali</button>
        <?php echo "</a>"; ?>

        <span style="font-size:16px;margin-left:10px;"><b> Katalog <?= $detailmitra->nama_mitra ?></b></span>
    </div>
</div>

    <div class="row mt-4">
        <div class="col-lg-6 d-none d-lg-flex flex-column">
            <div id="carouselExampleControls<?= $detailmitra->id_mitra ?>" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img class="card-img-top" style="border-radius:15px; height:300px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_mitra) ?>" alt="Card image cap">
                    </div>
                    <div class="carousel-item">
                        <img class="card-img-top" style="border-radius:15px; height:300px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_mitra2) ?>" alt="Card image cap">
                    </div>
                    <div class="carousel-item">
                        <img class="card-img-top" style="border-radius:15px; height:300px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_mitra3) ?>" alt="Card image cap">
                    </div>
                </div>
                <a class="carousel-control-prev" href="#carouselExampleControls<?= $detailmitra->id_mitra ?>" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleControls<?= $detailmitra->id_mitra ?>" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>

        <div class="col-lg-6 d-none d-lg-flex">
            <img class="card-img-top" style="border-radius:15px; height:300px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_kolaborasi) ?>" alt="Card image cap">
        </div>

        <div class="col-6 d-lg-none">
            <div id="carouselExampleControls<?= $detailmitra->id_mitra ?>" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img class="card-img-top" style="border-radius:15px; height:100px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_mitra) ?>" alt="Card image cap">
                    </div>
                    <div class="carousel-item">
                        <img class="card-img-top" style="border-radius:15px; height:100px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_mitra2) ?>" alt="Card image cap">
                    </div>
                    <div class="carousel-item">
                        <img class="card-img-top" style="border-radius:15px; height:100px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_mitra3) ?>" alt="Card image cap">
                    </div>
                </div>
                <a class="carousel-control-prev" href="#carouselExampleControls<?= $detailmitra->id_mitra ?>" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleControls<?= $detailmitra->id_mitra ?>" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>

        <div class="col-6 d-lg-none">
            <img class="card-img-top" style="border-radius:15px; height:100px; width:100%;" src="<?= base_url('assets/img/profile/' . $detailmitra->foto_kolaborasi) ?>" alt="Card image cap">
        </div>
    </div>

    <div class="row mt-4 align-items-center d-none d-lg-flex">
        <div class="col-2">
        <div style="background-color:#ffdead; border-radius:60px;">
                <img class="card-img-top" style="border-radius:15px;" src="<?= base_url('assets/img/profile/' . $detailmitra->logo_mitra) ?>" alt="Card image cap">
            </div>
        </div>
        <div class="col-10">
            <h2><?= $detailmitra->nama_mitra; ?></h2>
            <h5><?= $detailmitra->kode_mitra; ?></h5>
            <h4><?= $detailmitra->domisili_mitra; ?></h4>
        </div>
    </div>


    <div class="row mt-4 align-items-center d-lg-none">
        <div class="col-md-2 col-4" >

            <div style="background-color:#ffdead; border-radius:60px;">
                <img class="card-img-top" style="border-radius:15px;" src="<?= base_url('assets/img/profile/' . $detailmitra->logo_mitra) ?>" alt="Card image cap">
            </div>
            
        </div>
        <div class="col-md-10 col-8">
            <h6><b><?= $detailmitra->nama_mitra; ?></b></h6>
            <h6><?= $detailmitra->kode_mitra; ?></h6>
            <h6><?= $detailmitra->domisili_mitra; ?></h6>
        </div>
    </div>
    
    
    
     <!-- Form Pencarian -->
<?php
// Ambil nilai pencarian dari GET request
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Filter data berdasarkan pencarian jika ada input
$filtered_products = [];
if (!empty($search)) {
    foreach ($product as $key => $rows) {
        if (
            stripos($rows['jenis_produk'], $search) !== false ||
            stripos($rows['kode_unik'], $search) !== false ||
            stripos((string) $rows['bobot'], $search) !== false
        ) {
            $filtered_products[] = $rows;
        }
    }
} else {
    $filtered_products = $product;
}
?>

<div class="row mt-3">
    <div class="col">
        <form action="<?= site_url('katalog/katalogmitra/' . url_title($detailmitra->nama_mitra)) ?>" method="GET">
            <div class="input-group">
                <input type="text" class="form-control" name="search" placeholder="Cari produk berdasarkan nama, kode unik, atau bobot..." 
                    value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </div>
            </div>
        </form>
    </div>
</div>


  <div class="row p-2 mt-4">
    <?php if (empty($filtered_products)) { ?>
        <div class="col-12">
            <p class="text-center">Tidak Ada Data</p>
        </div>
    <?php } else {
        foreach ($filtered_products as $rows) { ?>
            <div class="col-6 col-md-3 px-2 pb-3">
                <a style="text-decoration:none;" href="<?php echo site_url('katalog/katalogdetail/' . $rows['id_product']) ?>">
                    <div class="card">
                        <div id="carouselExampleControls<?= $rows['id_product'] ?>" class="carousel slide" data-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img class="card-img-top" style="border-radius:15px;" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto1']) ?>" alt="Card image cap">
                                </div>
                                <div class="carousel-item">
                                    <img class="card-img-top" style="border-radius:15px;" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto2']) ?>" alt="Card image cap">
                                </div>
                                <div class="carousel-item">
                                    <img class="card-img-top" style="border-radius:15px;" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto3']) ?>" alt="Card image cap">
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-2 mt-2">
                            <h6 class="card-title text-left" style="color:black;">
                                <?php echo ($rows['kategori'] == 4) ? "" : "Sapi"; ?> <?= $rows['jenis_produk']; ?> <?= $rows['kode_unik']; ?> Bobot <?= $rows['bobot'] . "Kg" ?>
                            </h6>
                            <h6 class="card-title text-left" style="color:red;"><b><?php echo "Rp " . number_format($rows['harga_jual'], 0, ",", "."); ?></b></h6>
                        </div>
                       <?php if ($this->input->cookie('reseller',true) != null) {

                    $id_reseller = $this->input->cookie('reseller',true);

                    $detailreseller = $this->db->get_where('reseller', ['id_reseller' => $id_reseller])->row_array();

                    $nomorhp = $detailreseller['no_reseller'];
                
                    $nomorhp = trim($nomorhp);
                    $nomorhp = strip_tags($nomorhp);     
                    $nomorhp= str_replace(" ","",$nomorhp);
                    $nomorhp= str_replace("(","",$nomorhp);
                    $nomorhp= str_replace(".","",$nomorhp); 
               
                    if(!preg_match('/[^+0-9]/',trim($nomorhp))){
                        if(substr(trim($nomorhp), 0, 3)=='+62'){
                            $nomorhp= trim($nomorhp);
                        }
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
               
                    
               }  ?>                    </div>
                </a>
            </div>
        <?php }
    } ?>
</div>


    <div class="row mt-3">
        <div class="col">
            <?= $this->pagination->create_links(); ?>
        </div>
    </div>
</div>
