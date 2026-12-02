

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <!-- Content Row -->
                    <div class="row mb-4">
                    
                    <div class="col-lg-4">
                            <div class="card shadow">
                            <div class="card-header">
                                Bukti Pembayaran
                            </div>
                            <div class="card-body">
                                <img class="card-img-top" src="<?= base_url('assets/img/buktitransfer/' . $investasi->bukti_investasi )?>" alt="Card image cap">
                            </div>                         
                            </div>
                        </div>

                        <div class="col-lg">
                            <div class="card shadow" >
                            <div class="card-header">
                                Data
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        Kode Investasi
                                    </div>
                                    <div class="col">
                                        <?php echo $investasi->kode_investasi ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Kode Investasi
                                    </div>
                                    <div class="col">
                                        <?php echo $investasi->nama_customer ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Banyaknya Uang
                                    </div>
                                    <div class="col">
                                    <?php echo $investasi->banyakuang_investasi ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Jumlah Investasi
                                    </div>
                                    <div class="col">
                                        <?php  echo "Rp " . number_format($investasi->jumlah_investasi, 0, ",", "."); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Metode Pembayaran
                                    </div>
                                    <div class="col">
                                        <?php echo $investasi->metode ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Tanggal Investasi
                                    </div>
                                    <div class="col">
                                        <?php echo date('d F Y', strtotime($investasi->tgl_investasi)); ?>
                                    </div>
                                </div>
    
                            </div>
                            </div>

                            <div class="card shadow mt-4" >
                                    <div class="card-header">
                                        Deskripsi
                                    </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">
                                        <?php echo $investasi->keterangan ?>
                                        </div>
                                    </div>
    
                                </div>
                            </div>
                            <div class="card shadow mt-4" >
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">

                                        <?php  echo anchor('admin/hapusinvestasi/' .$investasi->id_investasi,'<button class="btn btn-danger"> Hapus Investasi</button>')?>

                                         <?php  echo anchor('admin/edit_investasi/' .$investasi->id_investasi,'<button class="btn btn-primary"> Edit Investasi</button>')?>

                                         <button class="btn btn-success" id="button300" data-nama-pdf="<?= $investasi->nama_customer; ?>"  data-tgl-pdf="<?php echo $investasi->tgl_investasi; ?>" >Cetak Kuitansi</button>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col">
                         <h1 class="h3 mb-0 text-gray-800">Data Sapi</h1>
                        </div>
                    </div>

                    <div class="row">
            <div class="col-6"  style="border-radius:15px;">
                <div class="card shadow"  style="border-radius:15px;border-left:4px solid #FBB600;">
                
                    <div class="card-body">
                    <h5>Jumlah Sapi</h5>
                        <?= $sapiinves; ?> Ekor
                    </div>
                </div>
            </div>
            <div class="col-6"  style="border-radius:15px;">
                <div class="card shadow"  style="border-radius:15px;border-left:4px solid #FBB600;">
                
                    <div class="card-body">
                    <h5>Sapi Terjual</h5>
                    <?= $sapiinvessold; ?> Ekor
                    </div>
                </div>
            </div>
            
        </div>

        <div class="row mt-4">
        <div class="col"  style="border-radius:15px;">
                <div class="card shadow"  style="border-radius:15px;border-left:4px solid #FBB600;">
                
                    <div class="card-body">
                    <h5>Proyeksi Keuntungan</h5>

                        <?php   

                        $sum = 0;

                            foreach($produkinves as $rows){
                                
                              
                                        
                               

                                if ($rows->status == 1) {
                                    
                                    if ( $rows->kategoriinv <= 0) {

                                        $kategori22 = $rows->kategori;

                                    } else {
    
                                        $kategori22 = $rows->kategoriinv;
    
                                    }

                                    if ($kategori22 == 1) {

                                        $feemarketing = 1500000;
                                        
        
                                    } elseif ($kategori22 == 2) {

                                        $feemarketing = 750000;
                                        
                                    } elseif ($kategori22 == 3) {

                                        $feemarketing = 500000;
                                        
                                    } elseif ($kategori22 == 4) {

                                        $feemarketing = 150000;
                                        
                                    } else {

                                        $feemarketing = 0;
                                        
                                    }

                                    $sum+= $feemarketing;

                                } else {

                                    $sum = $sum;

                                }

                                
                            } 
                       

                        $harga_beli = $proyeksiuntungbeli;
                        
                        $harga_jual = $proyeksiuntungjual;
                        $margin = $harga_jual-$harga_beli-$sum;
                        $untung = $margin * 30 / 100;
                        
                     
                        echo "Rp " . number_format($untung, 0, ",", ".");
                        
                        
                        ?>
                    </div>
                </div>
            </div>
        </div>

                    <div class="row mt-4">
                    <?php      
                    foreach($produkinves as $rows){ 
                    ?>
                        <div class="col-12 col-md-4 mb-4">
                        <div class="card shadow">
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
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h5><?php echo $rows->jenis_produk ?></h5>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <p class="text-xs"><?php echo $rows->kode_unik ?> / <?php echo date('d F Y', strtotime($investasi->tgl_investasi)); ?> </p>
                                    </div>
                                    
                                </div>

                                <div class="row mt-2">
                                    <div class="col-6 col-lg-6">
                                        Jenis Produk
                                    </div>
                                        <div class="col-6 col-lg-6 text-right">
                                         <?php echo $rows->jenis_produk ?>
                                    </div>
                                </div>
                                
                                 <div class="row">
                                    <div class="col-6 col-lg-6">
                                        Nama
                                    </div>
                                        <div class="col-6 col-lg-6 text-right">
                                         <?php 
                                         
                                         if ($rows->namainv == NULL) {

                                            echo "Belum Ada";

                                         } else {

                                            echo $rows->namainv;
                                            
                                         }  ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 col-lg-6">
                                        Target Bobot
                                    </div>
                                        <div class="col-6 col-lg-6 text-right">
                                         <?php 
                                        
                                        if ($rows->bobotinv <= 0) {
                                            
                                             echo $rows->bobot ." Kg";

                                        } else {
                                            
                                              echo $rows->bobotinv ." Kg";
                                        }

                                       ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 col-lg-6">
                                        Kategori
                                    </div>
                                        <div class="col-6 col-lg-6 text-right">
                                         <?php 
                                        
                                        if ( $rows->kategoriinv <= 0) {

                                            $kategori = $rows->kategori;

                                        } else {

                                             $kategori = $rows->kategoriinv;

                                        }

                                        
                                        if ( $kategori == 1) {
                                                    echo  "Premium";
                                                } elseif ($kategori == 2) {
                                                    echo "Medium";
                                                } elseif ($kategori == 3) {
                                                    echo "Ekonomis";
                                                } elseif ($kategori == 4) {
                                                    echo "Kambing/Domba";
                                                } else {
                                                    echo "Belum";
                                        } ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 col-md-6">
                                        harga beli
                                    </div>
                                    <div class="col-6 col-md-6 text-right">
                                    <?php  echo "Rp " . number_format($rows->harga_inves, 0, ",", "."); ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6 col-md-6">
                                        harga jual
                                    </div>
                                    <div class="col-6 col-md-6 text-right">
                                    <?php 
                        
                                    if ($rows->status == 2) {

                                        echo "Belum Terjual";

                                    } else {
                                        
                                        echo "Rp " . number_format($rows->harga_jualinves, 0, ",", ".");

                                    } 
                                    
                                    ?>
                                    
                                    </div>
                                </div>

                                <div class="row">

                                    <div class="col-6 col-md-6">
                                        Fee Marketing
                                    </div>

                                    <div class=" col-6 col-md-6 text-right">
                                    <?php  
                                    
                                    if ($rows->status == 2) {

                                        echo "Belum Terjual";
                                        
                                    } else {
                                        
                                          
                                        if ( $rows->kategoriinv <= 0) {
    
                                            $kategori223 = $rows->kategori;
    
                                        } else {
        
                                            $kategori223 = $rows->kategoriinv;
        
                                        }
                                        
                                        
                                        if ($kategori223 == 1) {
                                            echo "Rp " . number_format(1500000, 0, ",", ".");
                                        } elseif ($kategori223 == 2) {
                                            echo "Rp " . number_format(750000, 0, ",", ".");
                                        } elseif ($kategori223 == 3) {
                                            echo "Rp " . number_format(500000, 0, ",", ".");
                                        } elseif ($kategori223 == 4) {
                                            echo "Rp " . number_format(150000, 0, ",", ".");
                                        } else {
                                            echo "Rp " . number_format(500000, 0, ",", ".");
                                        }

                                    }
                                    
                                    ?>
                                    
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6 col-md-6">
                                        Profit Bersama
                                    </div>
                                    <div class=" col-6 col-md-6 text-right">
                                    <?php  
                                    
                                    if ($rows->status == 2) {

                                        echo "Belum Terjual";
                                        
                                    } else {

                                        if ($kategori223 == 1) {

                                        $feemarketing = 1500000;
                                        
                                        } elseif ($kategori223 == 2) {

                                        $feemarketing = 750000;
                                        
                                        } elseif ($kategori223 == 3) {

                                            $feemarketing = 500000;
                                            
                                        } elseif ($kategori223 == 4) {

                                            $feemarketing = 150000;
                                            
                                        } else {

                                        $feemarketing = 0;
                                        
                                        }

                                        $harga_beli = $rows->harga_inves;
                                        $harga_jual = $rows->harga_jualinves;
                                        $margin = $harga_jual-$harga_beli-$feemarketing;
                                        
                                        echo "Rp " . number_format($margin, 0, ",", ".");

                                    }
                                    
                                    ?>
                                    
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6 col-md-6">
                                        Profit 30%
                                    </div>
                                    <div class=" col-6 col-md-6 text-right">
                                    <?php  
                                    
                                    if ($rows->status == 2) {

                                        echo "Belum Terjual";
                                        
                                    } else {

                                        if ($kategori223 == 1) {

                                        $feemarketing = 1500000;
                                        
                                        } elseif ($kategori223 == 2) {
                                            
                                        $feemarketing = 750000;
                                        
                                        } elseif ($kategori223 == 3) {
                                            
                                            $feemarketing = 500000;
                                            
                                        } elseif ($kategori223 == 4) {
                                            
                                            $feemarketing = 150000;
                                            
                                        } else {
                                        $feemarketing = 0;
                                        
                                        }

                                        $harga_beli = $rows->harga_inves;
                                        $harga_jualinves = $rows->harga_jualinves;
                                       
                                        $margin = $harga_jualinves-$harga_beli-$feemarketing;
                                        $untung = $margin * 30 / 100;
                                        
                                        echo "Rp " . number_format($untung, 0, ",", ".");

                                    }
                                    
                                    ?>

                                    
                                    </div>
                                    
                                </div>

                                <div class="row mt-3">
                                <div class="col text-right">
                                
                                <?php echo anchor('admin/edit_iteminvestasi/' . $rows->id_product . '/' . $rows->id_investasi, '<button style="border-radius:15px;" class="btn btn-primary mr-1"> Edit</button>'); ?>


                                  <?php  
echo anchor(
    'admin/hapus_iteminvestasi/' . $rows->id_product . '/' . $rows->id_investasi,
    '<button style="border-radius:15px;" class="btn btn-danger mr-1">Hapus</button>',
    'onclick="return confirm(\'Apakah Anda yakin ingin menghapus item ini?\')"'
);
?>
                           
                                </div>

                                
                            </div>
                               
                            </div>
                            <div class="row">
                                <div class="col">
                                    <?php
                                if ($rows->status == 2) {
                                    echo "<button type='button'  style='border-radius:15px;' class='btn btn-warning btn-block'>Belum Terjual</button>";
                                } else {
                                    echo "<button type='button' style='border-radius:15px;' class='btn btn-success btn-block'>Sudah Terjual</button>";
                                }
                                        
                                        ?>
                                </div>
                            </div>

                            

                        </div>
                        </div>
                    <?php } ?>
                    </div>

                  


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
<div class="row d-none">

<div class="col-12 col-lg mb-3">
    <div style="background:white;border-radius:15px;" class="card shadow">
       <div id="makepdf3" class="card-body">
           <!-- <div style="background:orange;height:40px;" class="row">

           </div> -->
           <div class="row text-center mt-3">
               <div class="col-3 d-flex align-items-center justify-content-end">
                   <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
               </div>
               <div class="col-6">
                   <h2 style="color:orange;">nusaQu Indonesia</h2>
                   <span class="text-xs">Office : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span><br>
               </div>
               <div class="col-3 d-flex align-items-center justify-content-">
                   <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
               </div>
           </div>

           <div class="row mt-3 mx-4">
               <div class="col">
                   <hr style="border:2px solid orange;">
               </div>
           </div>

           <div class="row mt-3 mx-4">

               <div class="col">
                   <span class="small">Sudah Diterima Dari </span>
                   <h3><?= $investasi->nama_customer ?></h3>
               </div>

               <div class="col text-right">
                   <h3>KUITANSI</h3>
                   <span class="small">No Kuitansi : <?php echo $investasi->kode_investasi ?> </span>
                   <h5> <?php echo date('d F Y', strtotime($investasi->tgl_investasi)); ?></h5>
               </div>

           </div>

           <div class="row mt-4 mx-4">
               <div  class="col text-center">
                   <div style="background:orange;color:white;" class="">
                   <h4>Detail Kuitansi</h4>
                   </div>
                   
               </div>
           </div>

           <div class="row mt-4 mx-4">
               <div  class="col-md-3">
                  <h6>Banyaknya Uang</h6> 
               </div>
               <div class="col-md-1"> <h6>:</h6> </div>
               <div  class="col-md-8">
                  <h6><?= $investasi->banyakuang_investasi ?></h6> 
               </div>
           </div>

           <hr class="" style="border: 1px solid lightgray; width:90%;" >

           <div class="row mt-4 mx-4">
               <div  class="col-md-3">
                  <h6>Untuk Pembayaran</h6> 
               </div>
               <div class="col-md-1"> <h6>:</h6> </div>
               <div  class="col-md-8">
                  <h6><?= $investasi->keterangan ?></h6> 
               </div>
           </div>

           <hr class="" style="border: 1px solid lightgray; width:90%;" >

           <div class="row mt-4 mx-4">
               <div  class="col-md-3">
                  <h6>Jumlah</h6> 
               </div>
               <div class="col-md-1"> <h6>:</h6> </div>
               <div  class="col-md-8">
                  <h6> <?php echo " Rp " . number_format($investasi->jumlah_investasi, 0, ",", "."); ?></h6> 
               </div>
           </div>

           <hr class="" style="border: 1px solid lightgray; width:90%;" >

           <div class="row mx-4 mt-4">
               <div class="col">
                   <h6>Catatan :</h6>
                   <span>Kuitansi ini merupakan bukti pembelian dan pembayaran yang sah</span>
               </div>
           </div>

           <div class="row mx-4 mt-4">
               <div class="col text-right">
                   <h6>Bogor,  <?php echo date('d F Y', strtotime($investasi->tgl_investasi)); ?></h6>
                   <img style="width:25%;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>"><br>
                   <span class="mt-2">( Nanang Sugiarto )</span>
               </div>
           </div>


       </div>
    </div>
</div>

</div>


