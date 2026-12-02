<div class="container mt-4" style="margin-bottom:50px;">
    <div class="row">
        <div class="col mt-2">
            <?php echo " <a style='text-decoration:none;' href='".site_url('katalog')."'> "; ?>
            <button class="btn btn-sm" style="background:orange;color:white;border-radius:10px;"><i
                    class="fas fa-angle-double-left"></i> Kembali</button>
            <?php echo "</a>"; ?>

            <span style="font-size:16px;margin-left:10px;"><b>
                    Menampilkan data dengan kata kunci: "<?= $keyword; ?>"
                    <?php if (!empty($kategori) && isset($kategori_values[$kategori])): ?>
                    | Kategori: <?= $kategori_values[$kategori]; ?>
                    <?php endif; ?>
                    <?php if (!empty($mitra)): ?>
                    <?php
        $mitra_data = $this->db->get_where('mitra_bisnis', ['id_mitra' => $mitra])->row_array();
        if ($mitra_data) {
            echo "| Kandang: " . $mitra_data['nama_mitra'];
        }
        ?>
                    <?php endif; ?>
                </b></span>
        </div>
    </div>

    <!-- Bagian hasil pencarian produk -->
    <div class="row mt-3 p-2">
        <?php if ($product == null): ?>
        <h3 class='text-black-50'>Data Dari Kategori Yang Anda Pilih Tidak Tersedia ..</h3>
        <?php else: ?>
        <?php foreach($product as $rows): ?>
        <!-- Tampilkan produk sesuai dengan hasil pencarian -->
        <div class="col-6 col-md-3 px-2 pb-3">
            <a style="text-decoration:none;" href="<?php echo site_url('katalog/katalogdetail/'.$rows['id_product'])?>">
                <div class="card">
                    <!-- Tampilkan gambar produk -->
                    <div id="carouselExampleControls<?= $rows['id_product'] ?>" class="carousel slide"
                        data-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img style="border-radius:15px;" class="card-img-top"
                                    src="<?= base_url('assets/img/fotoproduct/' . $rows['foto1'])?>"
                                    alt="Card image cap">
                            </div>
                            <div class="carousel-item">
                                <img style="border-radius:15px;" class="card-img-top"
                                    src="<?= base_url('assets/img/fotoproduct/' . $rows['foto2'])?>"
                                    alt="Card image cap">
                            </div>
                            <div class="carousel-item">
                                <img style="border-radius:15px;" class="card-img-top"
                                    src="<?= base_url('assets/img/fotoproduct/' . $rows['foto3'])?>"
                                    alt="Card image cap">
                            </div>
                        </div>
                    </div>
                    <!-- Tampilkan detail produk -->
                   <div class="card-body text-right p-2 mt-2">
                        <h6 class="card-title text-left" style="color:black;">
                            <?= ($rows['kategori'] == 4) ? "" : "Sapi" ?> <?= $rows['jenis_produk'];?>
                            <?= $rows['kode_unik'];?> Target Bobot <?= $rows['bobot']."Kg" ?>
                        </h6>
                        <h6 class="card-title text-left" style="color:red;">
                            <b><?php echo "Rp " . number_format($rows['harga_jual'], 0, ",", ".");?></b>
                        </h6>
                        <div
                            style="background-color:#FFFACD; padding: 8px; border-radius:10px; display: flex; align-items: center; justify-content: center;">
                            <?php
        $kandang = $this->db->get_where('mitra_bisnis', ['id_mitra' => $rows['posisi_kandang']])->row_array();
        if ($kandang) {
            echo "<a href='".site_url('katalog/'. url_title($kandang['nama_mitra']))."' style='display: flex; align-items: center; text-decoration: none; width: 100%;'>";
            echo "<img src='" . base_url('assets/img/profile/' . $kandang['logo_mitra']) . "' style='width:32px; height:32px; object-fit:cover; margin-right: 10px; border-radius: 50%;' alt='" . $kandang['nama_mitra'] . "'>";
            echo "<span style='color:black; font-weight: 500;' class='small'>" . $kandang['nama_mitra'] . " " . $kandang['domisili_mitra'] . "</span>";
            echo "</a>";
        } else {
            echo "<span class='text-center w-100'>Tidak Ada</span>";
        }
        ?>
                        </div>
                    </div>
                    <!-- Tombol Hubungi Kami -->
                    <?php if ($this->input->cookie('reseller',true) != null): ?>
                    <?php
                                $id_reseller = $this->input->cookie('reseller',true);
                                $detailreseller = $this->db->get_where('reseller', ['id_reseller' => $id_reseller])->row_array();
                                $nomorhp = $detailreseller['no_reseller'];
                                $nomorhp = trim($nomorhp);
                                $nomorhp = strip_tags($nomorhp);
                                $nomorhp = str_replace(" ","",$nomorhp);
                                $nomorhp = str_replace("(","",$nomorhp);
                                $nomorhp = str_replace(".","",$nomorhp);
                                if(!preg_match('/[^+0-9]/',trim($nomorhp))){
                                    if(substr(trim($nomorhp), 0, 3)=='+62'){
                                        $nomorhp = trim($nomorhp);
                                    } elseif(substr($nomorhp, 0, 1)=='0'){
                                        $nomorhp = '+62'.substr($nomorhp, 1);
                                    }
                                }
                                $userphonegsm = $nomorhp;
                                ?>
                    <a class='btn btn-block' style='background-color:#8B4513;color:white;'
                        href='https://api.whatsapp.com/send?phone=<?= $userphonegsm ?>&text=Hallo%20<?= $detailreseller['nama_reseller'] ?>%20..%0A%0AIngin%20Bertanya%20Tentang%20Hewan%20Qurban%20%3A%0AKode%20%3A%20<?= $rows['kode_unik'] ?>%0AJenis%20%3A%20<?= $rows['jenis_produk'] ?>%0ATarget%20%3A%20<?= $rows['bobot'] ?>%20Kg%0AHarga%20%3A%20<?= "Rp " . number_format($rows['harga_jual'], 0, ",", ".") ?>%0A%0ATerima%20Kasih'><b><i
                                class='fab fa-whatsapp'></i> Hubungi Kami</b></a>
                    <?php endif; ?>
                </div>
            </a>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
