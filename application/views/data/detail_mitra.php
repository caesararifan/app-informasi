<div style="max-width:600px; margin-bottom:100px;" class="container">

    <div class="row mt-4">
        <div class="col text-center">
            <a style="text-decoration:none;" href="<?= base_url('data'); ?>">
                <button class="btn btn-block btn-success"> <i class="fas fa-arrow-left "></i>  Beranda</button>
            </a>
            <h3 class="mt-4"><b>Stok <?= $mitra->nama_mitra; ?></b></h3>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">
                <div class="row py-3">
                    <div class="col text-center">
                    <h3 style="color:orange;">Total Stok</h3>
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                            <div class="row">
                                <div class="col">
                                    <h3 class="text-dark"><b><?= $jmlstok ?> Ekor</b></h3>
                                </div>
                            </div>            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col px-2">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">
                <div class="row py-3">
                    <div class="col text-center">
                    <span>Premium</span>
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                            <div class="row">
                                <div class="col">
                                    <span class="text-dark small"><b><?= $stokpremium ?></b></span>
                                </div>
                            </div>            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col px-2">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">
                <div class="row py-3">
                    <div class="col text-center">
                    <span>Medium</span>
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                            <div class="row">
                                <div class="col">
                                    <span class="text-dark small"><b><?= $stokmedium ?></b></span>
                                </div>
                            </div>            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col px-2">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">
                <div class="row py-3">
                    <div class="col text-center">
                    <span>Ekonomis</span>
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                            <div class="row">
                                <div class="col">
                                    <span class="text-dark small"><b><?= $stokekonomis ?></b></span>
                                </div>
                            </div>            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col">
            <div style="background:white;border-radius:10px;" class="card o-hidden px-3 py-3 shadow mt-4">
                <div class="card-body p-0">
                    <div class="table-responsive text-nowrap">
                    <table id="table1" class="table table-sm table-bordered table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Kode Unik</th>
                                <th>Jenis</th>
                                <th>Bobot</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>No Kandang</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($products as $key => $rows){ ?>
                            <tr>
                                <td><?= $rows['kode_unik'] ?></td>
                                <td><?= $rows['jenis_produk'] ?></td>
                                <td><?= $rows['bobot']." Kg" ?></td>
                                <td>
                                <?php 
                                    if ($rows['kategori'] == 1) { echo "Premium"; } 
                                    elseif ($rows['kategori'] == 2) { echo "Medium"; } 
                                    elseif ($rows['kategori'] == 3) { echo "Ekonomis"; } 
                                    elseif ($rows['kategori'] == 4) { echo "Kambing/Domba"; } 
                                    else { echo "Belum"; } 
                                ?>
                                </td>
                                <td><?= "Rp " . number_format($rows['harga_jual'] ?? 0, 0, ",", "."); ?></td>
                                <td class="text-center">KB<?= $rows['no_kandang'] ?></td>
                                <td>
                                <button data-toggle="modal" data-target="#modalShow<?= $rows['id_product'] ?>" class="btn btn-sm btn-success mr-2">
                                    <span class="fas fa-eye"></span> Detail
                                </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
 </div>

    <div class="row mt-3">
        <div class="col">
            <button class="btn btn-success btn-block" id="button2">Download Stok</button>
        </div>
    </div>

    <div class="row mt-4 mb-4">
        <div class="col-6">
            <a style="text-decoration:none;color:gray;" href="https://wa.me/6281545842432">
                <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">
                    <div class="row align-items-center">
                        <div class="col-4 text-center ">
                            <i style="font-size:40px;" class="fab fa-whatsapp text-success"></i>
                        </div>
                        <div style="line-height:17px;" class="col-8">
                            <span class="small">Whatsapp nusaQu</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6">
            <a style="text-decoration:none;color:gray;" href="https://nusasentosafarm.com/">
                <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">
                    <div class="row align-items-center">
                        <div class="col-4 text-center ">
                            <i style="font-size:40px;" class="fas fa-pager text-info"></i>
                        </div>
                        <div style="line-height:17px;" class="col-8">
                            <span class="small">nusaqu.id</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<?php foreach($products as $key => $rows) { ?>
<div id="modalShow<?= $rows['id_product'] ?>" class="modal fade"  role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Hewan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mb-3">

                <div class="row">
                    <div class="col">
                        <div style="border-radius:15px;" class="card shadow">
                            <div id="carouselExampleControls_<?= $rows['id_product'] ?>" class="carousel slide" data-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . (empty($rows['foto1']) ? 'default.png' : $rows['foto1']))?>" alt="Foto 1">
                                    </div>
                                    <?php if(!empty($rows['foto2'])): ?>
                                    <div class="carousel-item">
                                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto2'])?>" alt="Foto 2">
                                    </div>
                                    <?php endif; ?>
                                    <?php if(!empty($rows['foto3'])): ?>
                                    <div class="carousel-item">
                                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows['foto3'])?>" alt="Foto 3">
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <a class="carousel-control-prev" href="#carouselExampleControls_<?= $rows['id_product'] ?>" role="button" data-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleControls_<?= $rows['id_product'] ?>" role="button" data-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div  class="col-lg mt-3">
                        <div style="border-radius:15px;"  class="card shadow">
                            <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                                <b>Link Video</b>
                            </div>
                            <div class="card-body">
                            <?php 
                                if (empty($rows['link_video'])) {
                                    echo "Belum Ada Video";
                                } else {
                                    echo "<span><a href='".$rows['link_video']."' target='_blank'>Tonton Video</a></span>";
                                } 
                            ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col">
                        <div style="border-radius:15px;"  class="card shadow">
                            <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                                <b>Data Lengkap</b>
                             </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">Kode Unik</div>
                                    <div class="col"><b><?= $rows['kode_unik'] ?></b></div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">Nama</div>
                                    <div class="col"><?= empty($rows['nama_produk']) ? "Belum Ada" : $rows['nama_produk']; ?></div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">Jenis Produk</div>
                                    <div class="col"><?= $rows['jenis_produk'] ?></div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">Kategori</div>
                                    <div class="col">
                                    <?php 
                                        if ($rows['kategori'] == 1) { echo "Premium"; } 
                                        elseif ($rows['kategori'] == 2) { echo "Medium"; } 
                                        elseif ($rows['kategori'] == 3) { echo "Ekonomis"; } 
                                        elseif ($rows['kategori'] == 4) { echo "Kambing/Domba"; } 
                                        else { echo "Belum"; } 
                                    ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">Bobot</div>
                                    <div class="col"><?= $rows['bobot']." Kg"; ?></div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">Harga</div>
                                    <div class="col"><?= "Rp " . number_format($rows['harga_jual'] ?? 0, 0, ",", "."); ?></div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col">Status</div>
                                    <div class="col">
                                    <?php 
                                        if ($rows['status_produk'] == 1) {
                                            echo "<span class='badge badge-danger'>Sold</span>";
                                        } elseif ($rows['status_produk'] == 2) {
                                            echo "<span class='badge badge-success'>Ready</span>";
                                        } else {
                                            echo "Tidak Ada";
                                        } 
                                    ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div style="border-radius:15px;"  class="card shadow mt-3">
                            <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                                <b>Deskripsi</b>
                             </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <?= empty($rows['deskripsi_produk']) ? "Tidak ada deskripsi." : $rows['deskripsi_produk']; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php } ?>

<div class="row mt-5 d-none">
    <div class="col-12 col-lg mb-5">
        <div style="background:white;border-radius:15px;" class="card shadow">
           <div id="makepdf2" class="card-body">
               <div class="row text-center mt-3">
                   <div class="col-3 d-flex align-items-center justify-content-end">
                       <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                   </div>
                   <div class="col-6">
                       <h2 style="color:orange;">nusaQu Indonesia</h2>
                       <span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 15418</span><br>
                       <span class="text-xs">Farm : <?= $mitra->domisili_mitra ?? 'Alamat Kandang'; ?></span>
                   </div>
                   <div class="col-3 d-flex align-items-center justify-content-start">
                       <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
                   </div>
               </div>

               <div class="row mt-3 mx-4">
                   <div class="col">
                       <hr style="border:2px solid orange;">
                   </div>
               </div>

               <div class="row mt-4 mx-4">
                   <div  class="col">
                       <div class="table-responsive text-nowrap">
                             <table id="table_pdf" class="table">
                                 <thead style="background-color:orange;color:black;">
                                     <tr>
                                         <th>Kode Sapi</th>
                                         <th>Jenis</th>
                                         <th>Bobot</th>
                                         <th>Kategori</th>
                                         <th>Harga</th>
                                         <th>No Kandang</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                    <?php foreach($products as $rows){ ?>
                                        <?php 
                                            // Warna baris kuning jika terjual
                                            if ($rows['status_produk'] == 1) {
                                                echo "<tr style='background:#FFFACD;'>";
                                            } else {
                                                echo "<tr>";
                                            }
                                        ?>
                                         <td><?= $rows['kode_unik'] ?></td>
                                         <td><?= $rows['jenis_produk'] ?></td>
                                         <td><?= $rows['bobot'] ?> Kg</td>
                                         <td>
                                            <?php 
                                                if ($rows['kategori'] == 1) { echo "Premium"; } 
                                                elseif ($rows['kategori'] == 2) { echo "Medium"; } 
                                                elseif ($rows['kategori'] == 3) { echo "Ekonomis"; } 
                                                elseif ($rows['kategori'] == 4) { echo "Kambing/Domba"; } 
                                                else { echo "Belum"; } 
                                            ?>
                                         </td>
                                         <td><?= "Rp " . number_format($rows['harga_jual'] ?? 0, 0, ",", "."); ?></td>
                                         <td>KD<?= $rows['no_kandang'] ?></td>
                                     </tr>
                                     <?php } ?>
                                 </tbody>
                             </table>
                       </div>
                   </div>
               </div>

           </div>
        </div>
    </div>
</div>

</div>
</div>

<div class="row mt-5 d-none">
    <div class="col-12 col-lg mb-5">
        <div style="background:white;border-radius:15px;" class="card shadow">
           <div id="makepdf2" class="card-body">
               <div class="row text-center mt-3">
                   <div class="col-3 d-flex align-items-center justify-content-end">
                       <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                   </div>
                   <div class="col-6">
                       <h2 style="color:orange;">nusaQu Indonesia</h2>
                       <span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 15418</span><br>
                       <span class="text-xs">Farm : <?= $mitra->domisili_mitra ?? 'Alamat Kandang'; ?></span>
                   </div>
                   <div class="col-3 d-flex align-items-center justify-content-start">
                       <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
                   </div>
               </div>

               <div class="row mt-3 mx-4">
                   <div class="col">
                       <hr style="border:2px solid orange;">
                   </div>
               </div>

               <div class="row mt-4 mx-4">
                   <div  class="col">
                       <div class="table-responsive text-nowrap">
                             <table id="table_pdf" class="table">
                                 <thead style="background-color:orange;color:black;">
                                     <tr>
                                         <th>Kode Sapi</th>
                                         <th>Jenis</th>
                                         <th>Bobot</th>
                                         <th>Kategori</th>
                                         <th>Harga</th>
                                         <th>No Kandang</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                    <?php foreach($products as $rows){ ?>
                                        <?php 
                                            // Warna baris kuning jika terjual
                                            if ($rows['status_produk'] == 1) {
                                                echo "<tr style='background:#FFFACD;'>";
                                            } else {
                                                echo "<tr>";
                                            }
                                        ?>
                                         <td><?= $rows['kode_unik'] ?></td>
                                         <td><?= $rows['jenis_produk'] ?></td>
                                         <td><?= $rows['bobot'] ?> Kg</td>
                                         <td>
                                            <?php 
                                                if ($rows['kategori'] == 1) { echo "Premium"; } 
                                                elseif ($rows['kategori'] == 2) { echo "Medium"; } 
                                                elseif ($rows['kategori'] == 3) { echo "Ekonomis"; } 
                                                elseif ($rows['kategori'] == 4) { echo "Kambing/Domba"; } 
                                                else { echo "Belum"; } 
                                            ?>
                                         </td>
                                         <td><?= "Rp " . number_format($rows['harga_jual'] ?? 0, 0, ",", "."); ?></td>
                                         <td>KD<?= $rows['no_kandang'] ?></td>
                                     </tr>
                                     <?php } ?>
                                 </tbody>
                             </table>
                       </div>
                   </div>
               </div>

           </div>
        </div>
    </div>
</div>