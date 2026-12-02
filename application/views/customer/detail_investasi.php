
<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;">
    <div class="row">
        <div class="col-3">
            <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
        </div>
        <div class="col-9 text-left align-items-center d-flex">

            <span class="text-xs d-inline text-black-50">
            <b style="color:#C15C30;" class="h4"><?= $title; ?></b></span>

        </div>
    </div>
</div>
    <!-- Begin Page Content -->
    <div class="container-fluid mt-4" style="max-width:600px;">
        <!-- Content Row -->
        <!-- Content Row -->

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

                                            $kategori = $rows->kategori;

                                        } else {

                                             $kategori = $rows->kategoriinv;

                                    }

                                    if ($kategori == 1) {

                                        $feemarketing = 1500000;
                                        
        
                                    } elseif ($kategori== 2) {

                                        $feemarketing = 750000;
                                        
                                    } elseif ($kategori== 3) {

                                        $feemarketing = 500000;
                                        
                                    } elseif ($kategori== 4) {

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
            <div class="col-lg" >
                <div style="border-radius:15px;" class="card shadow">
                    <a class="btn btn-block" style="border-radius:15px;background:#FBB600;color:white;" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                        Lihat Bukti Transfer <i class="fas fa-caret-down"></i>
                    </a>
                    <div class="collapse" style="border-radius:15px;" id="collapseExample">
                        <div class="card card-body" style="border-radius:15px;">
                        <?php
                                
                                if ($detailinvestasi->metode == "Cash"  ) { 

                                    echo "Tidak Ada Bukti Pembayaran Dikarenakan Cash";

                                } elseif ($detailinvestasi->metode == "Lanjut") {
                                    
                                    echo "Tidak Ada Bukti Pembayaran";

                                } else {
                                    echo "<img style='border-radius:15px;' class='card-img-top' src='".base_url('assets/img/buktitransfer/' . $detailinvestasi->bukti_investasi )."' alt='Card image cap'>";
                                }

                                ?>

                        </div>
                    </div>
               
                
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
        
            
            <div class="col-lg mt-4">
                <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Data
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Investasi
                        </div>
                        <div class="col">
                            <?php echo $detailinvestasi->kode_investasi ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Jumlah Investasi
                        </div>
                        <div class="col">
                            <?php  echo "Rp " . number_format($detailinvestasi->jumlah_investasi, 0, ",", "."); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Ke Rekening
                        </div>
                        <div class="col">
                            <?php echo $detailinvestasi->metode ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Tanggal Investasi
                        </div>
                        <div class="col">
                            <?php echo date('d F Y', strtotime($detailinvestasi->tgl_investasi)); ?>
                        </div>
                    </div>

                </div>
                </div>
                <div style="border-radius:15px;" class="card shadow mt-4" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Deskripsi
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                        <?php echo $detailinvestasi->keterangan ?>
                        </div>
                    </div>

                </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
        <div class="col">
            <span class="h5 text-black-50">Data Sapi Investasi</span>
        </div>
        </div>

        <?php      
        foreach($produkinves as $rows){ 
        ?>
        <div class="row mt-4">
        
            <div class="col-12 ">
            <div style="border-radius:15px;" class="card shadow">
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
                            <p class="text-xs"><?php echo $rows->kode_unik ?> / <?php echo date('d F Y', strtotime($detailinvestasi->tgl_investasi)); ?> </p>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-6 col-lg-6">
                            Jenis Produk
                        </div>
                            <div class="col-6 col-lg-6 text-right">
                             <?php echo $rows->jenis_produk ?>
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
                             <?php    if ( $rows->kategoriinv <= 0) {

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

                                            $kategori = $rows->kategori;

                                        } else {

                                             $kategori = $rows->kategoriinv;

                            }
                            
                            if ($kategori == 1) {
                                echo "Rp " . number_format(1500000, 0, ",", ".");
                            } elseif ($kategori == 2) {
                                echo "Rp " . number_format(750000, 0, ",", ".");
                            } elseif ($kategori == 3) {
                                echo "Rp " . number_format(500000, 0, ",", ".");
                            } elseif ($kategori == 4) {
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
                            
                             if ( $rows->kategoriinv <= 0) {

                                            $kategori = $rows->kategori;

                                        } else {

                                             $kategori = $rows->kategoriinv;

                            }

                            if ($kategori== 1) {

                               $feemarketing = 1500000;
                               
                            } elseif ($kategori== 2) {

                               $feemarketing = 750000;
                               
                            } elseif ($kategori== 3) {

                                $feemarketing = 500000;
                                
                            } elseif ($kategori== 4) {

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
                            
                            if ( $rows->kategoriinv <= 0) {

                                            $kategori = $rows->kategori;

                                        } else {

                                             $kategori = $rows->kategoriinv;

                            }

                            if ($kategori== 1) {

                               $feemarketing = 1500000;
                               
                            } elseif ($kategori== 2) {
                                
                               $feemarketing = 750000;
                               
                            } elseif ($kategori== 3) {
                                
                                $feemarketing = 500000;
                                
                            } elseif ($kategori== 4) {
                                
                                $feemarketing = 150000;
                                
                             } else {
                               $feemarketing = 0;
                               
                            }

                            $harga_beli = $rows->harga_inves;
                            $harga_jual = $rows->harga_jualinves;
                            $margin = $harga_jual-$harga_beli-$feemarketing;
                            $untung = $margin * 30 / 100;
                            
                            echo "Rp " . number_format($untung, 0, ",", ".");

                        }
                        
                        ?>

                        
                        </div>
                    </div>
                    
                    <!-- <div class="row">
                        <div class="col-6 col-md-6">
                            Asuransi Gotong Royong
                        </div>
                        <div class=" col-6 col-md-6 text-right">
                        <?php  
                        
                        if ($rows->status == 2) {

                            echo "Belum Terjual";
                            
                        } else {
                            
                            if ($rows->kategori == 1) {
                                echo "Rp " . number_format(250000, 0, ",", ".");
                            } elseif ($rows->kategori == 2) {
                                echo "Rp " . number_format(200000, 0, ",", ".");
                            } else {
                                echo "Rp " . number_format(150000, 0, ",", ".");
                            }

                        }
                        
                        ?>
                        
                        </div>
                    </div> -->
                    <!-- <div class="row">
                        <div class="col-6 col-md-6">
                            Profit Bersih
                        </div>
                        <div class=" col-6 col-md-6 text-right">
                        <?php  
                        
                        if ($rows->status == 2) {

                            echo "Belum Terjual";
                            
                        } else {

                            if ($rows->kategori == 1) {

                               $feemarketing = 1500000;
                               $asuransi = 250000;

                            } elseif ($rows->kategori == 2) {
                               $feemarketing = 750000;
                               $asuransi = 200000;
                            } else {
                               $feemarketing = 500000;
                               $asuransi = 150000;
                            }

                            $harga_beli = $rows->harga_inves;
                            $harga_jual = $rows->harga_jual;
                            $margin = $harga_jual-$harga_beli-$feemarketing;
                            $untung = $margin * 30 / 100;
                            $total = $untung - $asuransi;
                            echo "Rp " . number_format($total, 0, ",", ".");

                        }
                        
                        ?>
                        
                        </div>
                    </div> -->
                    <div class="row mt-4">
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
               
                                 <?php  echo anchor('customer/detailtabq/' .$rows->id_product,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block"><i class="fa fa-info-circle"></i> Detail Sapi</button>')?>
            </div>
            </div>
        
        </div>
        <?php } ?>

        <div class="row mt-4">
            <div class="col">
                <span class="h5 text-black-50">Data Keuangan Investasi</span>
            </div>
        </div>

        <div class="row mt-4" style="margin-bottom:100px;">
        <div class="col">
            <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Pengeluaran
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-danger shadow">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Sapi</th>
                                <th>Jumlah</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $count = 0;  
                            foreach($produkinves as $rows){
                            $count++;       
                            ?>
                            <tr>
                                <td width="10%"><?= $count ?></td>
                                <td> <?php echo $rows->kode_unik ?></td>
                                <td> <?php  echo "Rp " . number_format($rows->harga_inves, 0, ",", "."); ?></td>
                            </tr>
                            <?php } ?>
                            <tr>
                                <td colspan="2">
                                    <b>Total Pengeluaran</b>
                                </td>
                                <td>
                                    <b><?php  echo "Rp " . number_format($pengeluaran, 0, ",", "."); ?></b>
                                </td>
                            </tr>
                            </tbody> 
                        </table>
                    </div>

                </div>
                </div>
           
            
            </div>
        </div>

        <!-- <div class="row" style="margin-bottom:100px;">
            
            <div class="col">
            <div style="border-radius:15px;" class="card shadow mt-4" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Pemasukan
                </div>

                <div class="card-body">

                <div class="table-responsive">
                <table class="table table-primary text-nowrap shadow">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $count = 0;  
                foreach($pemasukaninves as $peminv){
                $count++;       
                ?>
                <tr>
                    <td><?= $count; ?></td>
                    <td><?php echo $peminv->keterangan_pemasukan ?></td>
                    <td><?php echo date('d F Y', strtotime($peminv->tgl_pemasukan)); ?></td>
                    <td><?php  echo "Rp " . number_format($peminv->jumlah_pemasukan, 0, ",", "."); ?></td>
                </tr>
                <?php } ?>
                <tr>
                    <td colspan="3">
                        <b>Total Pemasukan</b>
                    </td>
                    <td>
                        <b><?php  echo "Rp " . number_format($pemasukan, 0, ",", "."); ?></b>
                    </td>
                </tr>
                </tbody>
            </table>
                </div>
            
            </div>
        </div>
    </div> -->
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

