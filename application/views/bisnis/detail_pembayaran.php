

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
                                <?php
                                
                                if ($pembayaran->rekening == "Cash") { 

                                    echo "Tidak Ada Bukti Pembayaran Dikarenakan Cash";

                                } else {
                                    echo "<img class='card-img-top' src='". base_url('assets/img/buktitransfer/' . $pembayaran->bukti_pembayaran )."' alt='Card image cap'>";
                                }

                                ?>

                                

                            </div>                         
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card shadow" >
                            <div class="card-header">
                                Data Pembayar
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        Kode Pembayaran
                                    </div>
                                    <div class="col">
                                       : <?php echo $pembayaran->no_pembayaran ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Nama Customer
                                    </div>
                                    <div class="col">
                                       : <?php echo $pembayaran->nama_customer ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Rekening Pembayaran
                                    </div>
                                    <div class="col">
                                       : <?php echo $pembayaran->rekening ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                       Banyaknya Uang
                                    </div>
                                    <div class="col">
                                       : <?php echo $pembayaran->banyakuang ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Jumlah Bayar
                                    </div>
                                    <div class="col">
                                    <?php
                                        echo ": Rp " . number_format($pembayaran->jumlah, 0, ",", ".");
                                    ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Tanggal Bayar
                                    </div>
                                    <div class="col">
                                       :  <?php echo date('d F Y', strtotime($pembayaran->tgl_pembayaran)); ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Status
                                    </div>
                                    <div class="col">
                                       : <?php if ($pembayaran->status == 1) {
                                         echo "Diterima" ;
                                       }?>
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
                                        <?php echo $pembayaran->keterangan ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card shadow mt-4" >
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">

                                        <?php  echo anchor('admin/hapuspembayaran/' .$pembayaran->id_pembayaran,'<button class="btn btn-danger"> Hapus Pembayaran</button>')?>

                                        <?php  echo anchor('admin/edit_pembayaran/' .$pembayaran->id_pembayaran,'<button class="btn btn-primary"> Edit Pembayaran</button>')?>

                                        <button class="btn btn-success" id="button2">Cetak Kuitansi</button>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        
                        
                    </div>

    

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->


    <div class="row d-none">

         <div class="col-12 col-lg mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
                <div id="makepdf2" class="card-body">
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
                            <h3><?= $pembayaran->nama_customer ?></h3>
                        </div>

                        <div class="col text-right">
                            <h3>KUITANSI</h3>
                            <span class="small">No Kuitansi : <?php echo $pembayaran->no_pembayaran ?> </span>
                            <h5> <?php echo date('d F Y', strtotime($pembayaran->tgl_pembayaran)); ?></h5>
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
                           <h6><?= $pembayaran->banyakuang ?></h6> 
                        </div>
                    </div>

                    <hr class="" style="border: 1px solid lightgray; width:90%;" >

                    <div class="row mt-4 mx-4">
                        <div  class="col-md-3">
                           <h6>Untuk Pembayaran</h6> 
                        </div>
                        <div class="col-md-1"> <h6>:</h6> </div>
                        <div  class="col-md-8">
                           <h6><?= $pembayaran->keterangan ?></h6> 
                        </div>
                    </div>

                    <hr class="" style="border: 1px solid lightgray; width:90%;" >

                    <div class="row mt-4 mx-4">
                        <div  class="col-md-3">
                           <h6>Jumlah</h6> 
                        </div>
                        <div class="col-md-1"> <h6>:</h6> </div>
                        <div  class="col-md-8">
                           <h6> <?php echo " Rp " . number_format($pembayaran->jumlah, 0, ",", "."); ?></h6> 
                        </div>
                    </div>

                    <hr class="" style="border: 1px solid lightgray; width:90%;" >

                    <div class="row mt-3 mx-5">
                        <div  class="col-md-4  py-4 text-center">
                           <h5>Uang Masuk</h5> 
                           <span><?php  echo "Rp " . number_format($jumlah_bayar, 0, ",", ".");   ?></span>
                        </div>
                        <div class="col-md-4 py-4 text-center">
                            <h5>Sisa Tabungan</h5>
                            <span><?php 
                            $sisa = $ttltb-$jumlah_bayar;
                            echo "Rp " . number_format($sisa, 0, ",", ".");   ?></span>
                        </div>
                        <div  class="col-md-4  py-4 text-center">
                           <h5> Total Tabungan</h5> 
                           <span><?php  echo "Rp " . number_format($ttltb, 0, ",", ".");   ?></span>
                        </div>
                    </div>

                    <div class="row mx-4 mt-4">
                        <div class="col">
                            <h6>Catatan :</h6>
                            <span>Kuitansi ini merupakan bukti pembelian dan pembayaran yang sah</span>
                        </div>
                    </div>
                    <!-- <div class="row mx-4 mt-3">
                        <div class="col">
                            <h6>Metode Pembayaran</h6>

                            <div class="row">
                                <div class="col">
                                    <span>Rekening BCA : 6750408956</span>
                                    
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col">
                                    <span>Rekening BRI: 117301000283563</span>
                                    
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col">
                                    <span>Rekening BNI: 1639712904</span>
                                    
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col">
                                    <h6>a.n Nanang Sugiarto</h6>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col">
                                    <h6>Cash Datang Ke Kandang</h6>
                                </div>
                            </div>
                        </div>
                    </div> -->

                    <div class="row mx-4 mt-4">
                        <div class="col text-right">
                            <h6>Bogor,  <?php echo date('d F Y', strtotime($pembayaran->tgl_pembayaran)); ?></h6>
                            <img style="width:25%;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>"><br>
                            <span class="mt-2">( Nanang Sugiarto )</span>
                        </div>
                    </div>


                </div>
             </div>
         </div>
         
    </div>

