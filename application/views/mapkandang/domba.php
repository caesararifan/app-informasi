<div style="max-width:600px;" class="container">

    <div class="row mt-4">
        <div class="col">
            
            <a style="text-decoration:none;" href="<?= base_url('mapkandang'); ?>">
                <button class="btn btn-block btn-success"> <i class="fas fa-arrow-left "></i>  Beranda</button>
            </a>
            
        </div>
    </div>

    <div class="row mt-2">
        <div class="col">

            <div style="background:white;border-radius:10px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row">
                    <div class="col text-center">

                        <img style="width:100%;" class="img-fluid mt-2 mb-2" src="<?= base_url('assets/img/mapkandangdomba.png'); ?>">
                    </div>
                    
                </div>

                
            </div>
        </div>
        
    </div>

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col">

            <div style="background:white;border-radius:10px;" class="card o-hidden px-3 py-3 shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="table-responsive text-nowrap">
                     <table id="table1" class="table table-sm table-bordered table-striped " style="width:100%;">
                         <thead>
                             <tr>
                                 <th class="text-center">No</th>
                                 <th class="text-center">Kode Unik</th>
                                
                                 <th class="text-center">Posisi</th>
                                 <th class="text-center">Status</th>
                                 <th class="text-center">Action</th>
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($domba as $key => $rows){ 
                                $count++;
                            ?>
                             <tr>
                                 <td class="text-center"><?php echo $count; ?></td>
                                 <td class="text-center"><?= $rows['kode_unik'] ?> </td>
                                
                                
                                 <td class="text-center">
                                    <?php 
                                    
                                        if ($rows['no_kandang'] == 1) {
                                            echo "Kandang1";
                                        } else if ($rows['no_kandang'] == 2) {
                                            echo "Kandang2";
                                        } else if ($rows['no_kandang'] == 3) {
                                            echo "Kandang3";
                                        } else if ($rows['no_kandang'] == 4) {
                                            echo "Kandang4";
                                        } else if ($rows['no_kandang'] == 5) {
                                            echo "Kandang5";
                                        } else if ($rows['no_kandang'] == 6) {
                                            echo "Kandang6";
                                        } else if ($rows['no_kandang'] == 7) {
                                            echo "Kandang7";
                                        } else if ($rows['no_kandang'] == 8) {
                                            echo "Kandang8";
                                        } else if ($rows['no_kandang'] == 9) {
                                            echo "Kandang9";
                                        } else if ($rows['no_kandang'] == 10) {
                                            echo "Kandang10";
                                        }
                                        
                                    ?>
                                 </td>

                                 <td>
                                 <?php 
                                    
                                    if ($rows['status_produk'] == 1) {
                                        echo "Sold";
                                    } else if ($rows['status_produk'] == 2) {
                                        echo "Ready";
                                    }
                                ?>

                                 </td>
                                
                                 <td class="text-center">

                                    <?php
                            
                                        if ($mapkandang == null) {
                                        echo "";
                                        
                                        } else {

                                            echo "<a href='".site_url('mapkandang/edit/'.$rows['kode_unik'])."' class='btn btn-sm btn-primary'><i class='fas fa-edit'></i> Edit</a>";

                                        }

                                    ?>
                                    <button data-toggle="modal" data-target="#modalShow<?= $rows['id_product'];?>" class="btn btn-sm btn-success mr-2">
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
</a>
                
            </div>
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
        </div>
                                    </a>
    </div>


</div>

<?php foreach($domba as $key => $rows) { ?>
<div id="modalShow<?= $rows['id_product'] ?>" class="modal fade"  role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Detail Sapi</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mb-3">

            <div class="row">
            <div class="col">
                <div style="border-radius:15px;" class="card shadow">

                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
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
                   
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col">
                <div style="border-radius:15px;"  class="card shadow">
                    <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data</b>
                     </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Unik
                        </div>
                        <div class="col">
                            <?php echo $rows['kode_unik'] ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama
                        </div>
                        <div class="col">
                        <?php if ($rows['nama_produk'] == Null) {

                            echo "Belum Ada";

                            } else {

                            echo $rows['nama_produk'];

                            } 
                            ?> 
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Jenis Produk
                        </div>
                        <div class="col">
                            <?php echo $rows['jenis_produk'] ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Kategori
                        </div>
                        <div class="col">
                        <?php if ( $rows['kategori'] == 1) {
                                         echo  "Premium";
                                     } elseif ($rows['kategori'] == 2) {
                                         echo "Medium";
                                     } elseif ($rows['kategori'] == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                        </div>
                    </div>

                    
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Bobot
                        </div>
                        <div class="col">
                            <?php echo $rows['bobot']." Kg"; ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Harga
                        </div>
                        <div class="col">
                            <?php  echo "Rp " . number_format($rows['harga_jual'], 0, ",", "."); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Status
                        </div>
                        <div class="col">
                        <?php if ( $rows['status_produk'] == 1) {
                                         echo  "Sold";
                                     } elseif ($rows['status_produk'] == 2) {
                                         echo "Ready";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>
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
                            <?php echo $rows['deskripsi_produk'] ?>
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
</div>
<?php } ?>

<div class="modal fade" id="logoutModalmk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Keluar Aplikasi ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik Logout Untuk Keluar Aplikasi</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a style="background:orange;color:white;" class="btn btn-primary" href="<?= base_url('auth/logoutmapkandang');?>">Logout</a>
                </div>
            </div>
        </div>
    </div>