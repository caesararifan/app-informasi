
<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;">
    <div class="row">
        <div class="col-3">
            <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
        </div>
        <div class="col-9 text-left align-items-center d-flex">

            <span class="text-xs d-inline text-black-50">
            <b style="color:#C15C30;" class="h4"><?php echo $pemesanan->invoice ?></b></span>

        </div>
    </div>
</div>

<div class="container-fluid mt-3" style="max-width:600px;margin-bottom:100px;">

<div class="row d-none">

         <div class="col-12 col-md-4 mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
                <div id="makepdf" class="card-body">
                    <!-- <div style="background:orange;height:40px;" class="row">

                    </div> -->
                    <div class="row text-center mt-3">
                        <div class="col-3 d-flex align-items-center  justify-content-end">
                            <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                        </div>
                        <div class="col-6">
                            <h3 style="color:orange;">nusaQu Indonesia</h3>
                            <span class="text-xs">Office : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
                        </div>
                        <div class="col-3">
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
                            <span class="small">Invoice Untuk </span>
                            <h5><?= $pemesanan->nama_customer ?></h5>
                            <span class="small"><?= $pemesanan->alamat ?></span>
                            
                        </div>
                        <div class="col text-right">
                            <h3>INVOICE</h3>
                            <span class="small">No Invoice : <?php echo $pemesanan->invoice ?> </span>
                            
                            <h5> <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?></h5>
                        </div>
                    </div>

                    <div class="row mt-5 mx-4">
                        <div  class="col text-center">
                            <div style="background:orange;color:white;" class="py-2">
                            <h5>PRODUCT</h5>
                            </div>
                            
                        </div>
                    </div>

                    <div class="row mx-4">
                        <div class="col">
                        <table class="table text-center">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode unik</th>
                                <th>Jenis Produk</th>
                                <th>Target Bobot</th>
                                <th>Harga</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                             $count = 0;      
                                foreach($produk as $rows){ 
                                    $count ++;
                            ?>

                            <tr>
                            <td><?= $count;?></td>
                            <td><?= $rows->kode_unik; ?></td>
                            <td><?= $rows->jenis_produk; ?></td>
                            <td><?= $rows->target_bobot. " Kg"; ?></td>
                            <td><?php echo "Rp " . number_format($rows->harga_jual, 0, ",", "."); ?></td>
                            </tr>

                            <?php } ?>
                            <tr style="background:orange;color:white;">
                                <td colspan="4">
                                    <b>Total Tagihan</b>
                                </td>
                                <td>
                                    <b><?php  echo "Rp " . number_format($ttltbinv, 0, ",", "."); ?></b>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        </div>
                    </div>

                    <div class="row mx-4 mt-3">
                        <div class="col">
                            <h6>Catatan</h6>
                            <span>Invoice ini bukan merupakan bukti pembelian dan pembayaran yang sah</span>
                        </div>
                    </div>
                    <div class="row mx-4 mt-3">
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
                            
                            
                        </div>
                    </div>

                    <div class="row mx-4">
                        <div class="col text-right">
                            <h6>Bogor,  <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?></h6>
                            <img style="width:25%;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>"><br>
                            <span class="mt-2">( Nanang Sugiarto )</span>
                        </div>
                    </div>


                </div>
             </div>
         </div>
         
</div>

<div class="row">
    <div class="col">
    <div  style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Detail Mitra
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            Nama
                        </div>
                        <div class="col-8">
                            <?= $pemesanan->nama_customer ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                            Alamat
                        </div>
                        <div class="col-8">
                             <?= $pemesanan->alamat ?>
                        </div>
                    </div>
                    

                </div>
                </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col">
    <div  style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Detail Invoice
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            Invoice
                        </div>
                        <div class="col-8">
                            <?= $pemesanan->invoice ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                            Tgl Pesan
                        </div>
                        <div class="col-8">
                        <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row mt-3">
                        <div class="col text-center">
                            <h6>Detail Produk</h6>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col">
                        <div class="table-responsive text-nowrap">
                        <table class="table table-sm text-center">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode unik</th>
                                <th>Jenis Produk</th>
                                <th>Target Bobot</th>
                                <th>Harga</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                             $count = 0;      
                                foreach($produk as $rows){ 
                                    $count ++;
                            ?>

                            <tr>
                            <td><?= $count;?></td>
                            <td><?= $rows->kode_unik; ?></td>
                            <td><?= $rows->jenis_produk; ?></td>
                            <td><?= $rows->target_bobot. " Kg"; ?></td>
                            <td><?php echo "Rp " . number_format($rows->harga_jual, 0, ",", "."); ?></td>
                            </tr>

                            <?php } ?>
                            <tr style="background:orange;color:white;">
                                <td colspan="4">
                                    <b>Total Tagihan</b>
                                </td>
                                <td>
                                    <b><?php  echo "Rp " . number_format($ttltbinv, 0, ",", "."); ?></b>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        </div>
                        </div>
                    </div>
                    

                </div>
                </div>

    </div>
</div>

<!-- <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-2 shadow py-3 ">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabungan.png'); ?>"><span><b>Tabungan Terkumpul</b></span>
                        <div style="background:white;text-decoration:none;line-height:10px;" class=" px-2">
                        <div class="row">
                            <div class="col">
                                <h4 class="text-dark">
                                    <?php  echo "Rp " . number_format($jumlah_bayar, 0, ",", ".");   ?>
                                </h4>
                            </div>
                        </div>           
                        </div>
                    </div>
                    
                </div>
                <div class="row mt-2 px-2">
                    <div class="col">
                        <span><b>Total Tabungan</b></span><br>
                        <span class="text-dark">
                            <?php  echo "Rp " . number_format($ttltbinv, 0, ",", "."); ?>
                        </span>
                    </div>
                    <div class="col">
                        <span><b>Sisa Tabungan</b></span> <br>
                        <span class="text-dark">
                        <?php 
                            $sisa = $ttltbinv-$jumlah_bayar;
                            echo "Rp " . number_format($sisa, 0, ",", ".");   ?>
                        </span>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-3">

                <div class="row">
                    <div class="col">
                    <span><b>Waktu Tersisa</b></span>
                    <h6 class="text-dark mt-1">
                        <?php
                            $awal  = date_create();
                            $akhir = date_create('2024-06-17'); // waktu sekarang
                            $diff  = date_diff( $awal, $akhir );
                            echo $diff->m . ' bulan, ';
                            echo $diff->d . ' hari ';
                            echo ' lagi Menuju Idul Adha';
                            ?>
                    </h6>
                    </div>
                    
                </div>

                <div class="row mt-2">
                    <div class="col">
                    <span><b>Progres Tabungan</b></span>
                    <div class="mt-2" >
                                 <?php 

                                 if ($jumlah_bayar == 0) {
                                    $persen = 0;
                                 } else {
                                    $persen=$jumlah_bayar/$ttltbinv*100;    
                                 }
                                 
                                 
                                 echo "<div class='progress' style='height:25px;'>
                                 <div class='progress-bar' style='width:". round($persen)."%;height:25px;background:#C15C30;'>". round($persen)."%</div></div>";   
                                     
                                 ?>
                             </div>
                    </div>
                    
                </div>
                
            </div>
        </div>
        -->
</div>

    

    
    
