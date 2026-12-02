<div class="container" style="margin-top:30px;margin-bottom:50px;">
    <div class="row">
        <div class="col-12 col-md-6">
            <div id="carouselExampleControls<?= $detail->id_product ?>" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detail->foto1)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detail->foto2)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detail->foto3)?>" alt="Card image cap">
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleControls<?= $detail->id_product ?>" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleControls<?= $detail->id_product ?>" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                    </div>
        </div>

        <div class="col-12 col-md-6">
            <h2 class="card-title d-none d-lg-block text-left mt-4"><?php if ($detail->kategori == 4) {
                        echo "";
                    } else {
                        echo "Sapi";
                    } ?> <?= $detail->jenis_produk ?> <?= $detail->kode_unik?> Bobot  <?= $detail->bobot." Kg" ?> </h2>

            <h4 class="card-title d-lg-none text-left mt-4">Sapi <?= $detail->jenis_produk ?> <?= $detail->kode_unik?> Target Bobot  <?= $detail->bobot." Kg" ?> </h4>

            <h3 style="color:red;"><b><?php echo "Rp " . number_format($detail->harga_jual, 0, ",", ".");?></b></h3>

            <p class="mt-4"><b>Detail Informasi :</b></p>
            <ul>
                <li><b>Kode Unik : </b><?= $detail->kode_unik?></li>
                <li><b>Kategori : </b>
                    <?php if ($detail->kategori ==  1) {
                            Echo "Premium";

                        } else if ($detail->kategori == 2) {
                            Echo "Medium";

                        } else if ($detail->kategori == 3) {
                            Echo "Ekonomis";
                            
                        } else if ($detail->kategori == 4) {
                            Echo "Kambing Domba";
                            
                        }?> 
                        
                </li>
                <li><b>Jenis : </b><?= $detail->jenis_produk ?> </li>
                <li><b>Bobot : </b><?= $detail->bobot."Kg" ?></li>
                <li><b>Posisi : </b> 
            
                <?php if ($detail->posisi_kandang ==  2) {
                            Echo "Nusa Farm Tajurhalang";

                        } else if ($detail->posisi_kandang == 5) {
                            Echo "Wahyu Farm Ciawi";

                        } else if ($detail->posisi_kandang == 6) {
                            Echo "Mumbul Sari Jember";

                        } else if ($detail->posisi_kandang == 7) {
                            Echo "Nusa Farm Ciseeng";

                        } else if ($detail->posisi_kandang == 8) {
                            Echo "Nusa Farm Sasak Panjang";
                        } else if ($detail->posisi_kandang == 9) {
                            Echo "Nusa Farm Bandung";
                        } else if ($detail->posisi_kandang == 10) {
                            Echo "Nusa Farm Bekasi";
                        } else if ($detail->posisi_kandang == 11) {
                            Echo "Nusa Farm Klaten";
                        } else if ($detail->posisi_kandang == 12) {
                            Echo "Nusa Farm Jampang";
                        } ?> 

                </li>
            </ul>
             <p class="mt-4"><b>Lihat Video Hewan Qurban Via Telegram</b></p>
             <ul>
                <li>Video Sapi : <a href="https://t.me/solusiqurban">t.me/solusiqurban</a></li>
                <li>Video Kambing & Domba : <a href="https://t.me/solusiqurbannusaqu">t.me/solusiqurbannusaqu</a></li>
            </ul>
            <p class="mt-4"><b>Mengapa berqurban bersama Nusa Sentosa Farm melalui program Solusi Qurban?</b></p>
            <ul>
                <li>Garansi jika sakit/mati/cacat</li>
                <li>Harga pasti lebih murah</li>
                <li>Free ongkir Jabodetabek, Bandung, dan Klaten</li>
                <li>Free biaya perawatan dan sertifikat</li>
                <li>Berhadiah Umroh</li>
                <!--<li>Garansi bobot timbang real</li>-->
                <li>Hewan Qurban rawatan lebih berkualitas, layak dan sehat</li>
            </ul>
            <p>Terima Kasih !!</p>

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

echo "<a class='btn btn-block' style='background-color:#8B4513;color:white;' href='https://api.whatsapp.com/send?phone=".$userphonegsm."&text=Hallo%20".$detailreseller['nama_reseller']."%20..%0A%0AIngin%20Bertanya%20Tentang%20Hewan%20Qurban%20%3A%0AKode%20%3A%20".$detail->kode_unik."%0AJenis%20%3A%20".$detail->jenis_produk."%0ATarget%20%3A%20".$detail->bobot."%20Kg%0AHarga%20%3A%20"."Rp " . number_format($detail->harga_jual, 0, ",", ".")."%0A%0ATerima%20Kasih' target='_blank'><b><i class='fab fa-whatsapp'></i> Hubungi Kami</b></a>";


} else {

    echo "<a class='btn btn-block' style='background-color:#8B4513;color:white;' href='https://api.whatsapp.com/send?phone=6285810295575&text=Hallo%20Admin nusaQu%20..%0A%0AIngin%20Bertanya%20Tentang%20Hewan%20Qurban%20%3A%0AKode%20%3A%20".$detail->kode_unik."%0AJenis%20%3A%20".$detail->jenis_produk."%0ATarget%20%3A%20".$detail->bobot."%20Kg%0AHarga%20%3A%20"."Rp " . number_format($detail->harga_jual, 0, ",", ".")."%0A%0ATerima%20Kasih' target='_blank'><b><i class='fab fa-whatsapp'></i> Hubungi Kami</b></a>";


 }  ?>

        </div>
    </div>
</div>