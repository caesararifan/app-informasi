<?php
if ($product == null) {
    echo "<div class='text-center'>Tidak Ada Data</div>";
} else {
    foreach ($product as $index => $rows) {
        $kandang = $this->db->get_where('mitra_bisnis', ['id_mitra' => $rows['posisi_kandang']])->row_array();
?>
        <div class="carousel-item <?= ($index == 0 ? 'active' : '') ?>">
            <div class="product-fill">

                <!-- FOTO BESAR MEMENUHI KOTAK -->
                <img class="product-foto"
                     src="<?= base_url('assets/img/fotoproduct/' . $rows['foto1']) ?>"
                     alt="Foto Produk">

                <!-- TULISAN DI ATAS FOTO -->
                <div class="product-overlay">
                    <div class="product-top">
                        <div class="product-nama">
                            <?= ($rows['kategori'] == 4 ? '' : 'Sapi ') . $rows['jenis_produk'] . ' ' . $rows['kode_unik'] ?>
                        </div>
                        <div class="product-bobot">Bobot <?= $rows['bobot'] ?>Kg</div>
                        <div class="product-harga">Rp <?= number_format($rows['harga_jual'], 0, ',', '.') ?></div>
                    </div>

                    <div class="product-bottom">
                        <div class="thumb-group">
                            <img src="<?= base_url('assets/img/fotoproduct/' . $rows['foto2']) ?>" alt="">
                            <img src="<?= base_url('assets/img/fotoproduct/' . $rows['foto3']) ?>" alt="">
                        </div>
                        <?php if ($kandang) : ?>
                            <a class="mitra-badge" href="<?= site_url('katalog/' . url_title($kandang['nama_mitra'])) ?>">
                                <img src="<?= base_url('assets/img/profile/' . $kandang['logo_mitra']) ?>" alt="">
                                <span><?= $kandang['nama_mitra'] . ' ' . $kandang['domisili_mitra'] ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
<?php
    }
}
?>