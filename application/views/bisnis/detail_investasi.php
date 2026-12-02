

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

                                        <?php  echo anchor('admin/hapusproduct/' .$investasi->id_investasi,'<button class="btn btn-danger"> Hapus Produk</button>')?>

                                        <?php  echo anchor('admin/editproduct/' .$investasi->id_investasi,'<button class="btn btn-primary"> Edit Produk</button>')?>

                                        <button class="btn btn-success" id="button3">Cetak Kuitansi</button>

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
                    <?php      
                    foreach($produkinves as $rows){ 
                    ?>
                        <div class="col-12 col-md-4 mb-4">
                        <div class="card shadow">
                            <img class="card-img-top img-fluid" src="<?= base_url('assets/img/profile/default2.png')?>" alt="Card image">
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
                                <!-- <div class="row">
                                    <div class="col-6 col-md-6">
                                        Target Bobot
                                    </div>
                                    <div class="col-6 col-md-6 text-right">
                                    <?php echo $rows->target_bobot ?>
                                    </div>
                                </div> -->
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
                                    <?php  echo "Rp " . number_format($rows->harga_jualinves, 0, ",", "."); ?>
                                    
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-6 col-md-6">
                                        Untung
                                    </div>
                                    <div class=" col-6 col-md-6 text-right">
                                    <?php  
                                    
                                    $harga_beli = $rows->harga_inves;
                                    $harga_jual = $rows->harga_jualinves;
                                    $margin = $harga_jual-$harga_beli;
                                    $untung = $margin * 30 / 100;
                                    
                                    echo "Rp " . number_format($untung, 0, ",", "."); ?>
                                    
                                    </div>
                                </div>
                               
                            </div>
                            <?php

                               if ($rows->status == 2) {
                                    echo "<button type='button' class='btn btn-warning btn-block'>Belum Terjual</button>";
                                } else {
                                    echo "<button type='button' class='btn btn-success btn-block'>Sudah Terjual</button>";
                            }
                                            
                                            ?>
                        </div>
                        </div>
                    <?php } ?>
                    </div>

                    <div class="row mb-4">
                        <div class="col">
                         <h1 class="h3 mb-0 text-gray-800">Data Timbangan</h1>
                        </div>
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
                   <span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 1541, Tanggerang Selatan,  Banten 15418</span><br>
                   <span class="text-xs">Farm : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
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


