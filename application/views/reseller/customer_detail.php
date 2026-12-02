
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
 <div class="container-fluid" style="max-width:600px;margin-bottom:80px;">

 <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-2 shadow py-3 ">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabungan.png'); ?>"><span><b>Tabungan Terkumpul</b></span>
                        <div style="background:white;text-decoration:none;line-height:10px;" class=" px-2">
                        <div class="row">
                            <div class="col">
                                <h4 class="text-dark">
                                    <?php  echo "Rp " . number_format($jumlah_bayar2, 0, ",", ".");   ?>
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
                            <?php  echo "Rp " . number_format($ttltb, 0, ",", ".");   ?>
                        </span>
                    </div>
                    <div class="col">
                        <span><b>Sisa Tabungan</b></span> <br>
                        <span class="text-dark">
                        <?php 
                            $sisa = $ttltb-$jumlah_bayar2;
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
                            $akhir = date_create('2025-06-06'); // waktu sekarang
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

                                 if ($jumlah_bayar2 == 0) {
                                    $persen = 0;
                                 } else {
                                    $persen=$jumlah_bayar2/$ttltb*100;    
                                 }
                                 
                                 
                                 echo "<div class='progress' style='height:25px;'>
                                 <div class='progress-bar' style='width:". round($persen)."%;height:25px;background:#C15C30;'>". round($persen)."%</div></div>";   
                                     
                                 ?>
                             </div>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>

     <div class="row d-none mt-3">
         <!-- Earnings (Monthly) Card Example -->
         <div class="col-xl-12 col-md-12 mb-4">
             <div style="background:white;border-radius:15px;" class="card shadow">
                 <div class="card-body">
                     <div class="row">
                         <div class="col-lg-3">
                             <div style="color:#FBB600;" class=" font-weight-bold">
                              Jumlah Tabungan Terkumpul  
                             </div>
                             <div class=" mb-0 font-weight-bold text-gray-800 mt-1">
                                 <?php  echo "Rp " . number_format($jumlah_bayar, 0, ",", ".");   ?>
                                 
                             </div>
                         </div>
                         <div style="color:#FBB600;" class="col-lg-3 mt-3">
                             <div class=" font-weight-bold">
                              Total Target Tabungan 
                             </div>
                             <div  style="color:#FBB600;" class=" mb-0 font-weight-bold text-gray-800 mt-1">
                                 <?php  echo "Rp " . number_format($ttltb, 0, ",", ".");   ?>
                                 
                             </div>
                         </div>
                         <div  style="color:#FBB600;" class="col-lg-3 mt-3">
                             <div class=" font-weight-bold">
                               Total Sisa Tabungan 
                             </div>
                             <div class=" mb-0 font-weight-bold text-gray-800 mt-1">
                                 <?php 
                                      $sisa = $ttltb-$jumlah_bayar;
                                 
                                 echo "Rp " . number_format($sisa, 0, ",", ".");   ?>
                                 
                             </div>
                         </div>
                         <div  style="color:#FBB600;" class="col-lg-3 mt-3">
                             <div class=" font-weight-bold">
                                Waktu Tersisa
                             </div>
                             <div class=" mb-0 font-weight-bold text-gray-800 mt-1">
                             <?php
                                 $awal  = date_create();
                                 $akhir = date_create('2024-06-17'); // waktu sekarang
                                 $diff  = date_diff( $awal, $akhir );
                                 echo $diff->m . ' bulan, ';
                                 echo $diff->d . ' hari ';
                                 echo ' lagi Menuju Idul Adha';
                                 ?>
                                 
                             </div>
                         </div>
                     </div>
                     <div  style="color:#FBB600;" class="row mt-3">
                         <div class="col">
                             <div class=" font-weight-bold">
                                 Progres Tabungan Qurban
                             </div>
                             <div class="mt-1" >
                                 <?php 

                                 if ($jumlah_bayar == 0) {
                                    $persen = 0;
                                 } else {
                                    $persen=$jumlah_bayar/$ttltb*100;    
                                 }
                                 
                                 echo "<div class='progress' style='height:25px;'>
                                 <div class='progress-bar' style='width:". round($persen)."%;height:25px;background:#FBB600;'>". round($persen)."%</div></div>";   
                                     
                                 ?>
                             </div>
                         </div>
                     
                     </div>
                 </div>
             </div>
         </div>
     </div>

    <div class="row mt-3" style="margin-bottom:100px;">
    <div class="col">
    <div  style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Detail Customer
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">
                            Nama
                        </div>
                        <div class="col-8">
                            <?= $customer->nama_customer ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                            Nomor
                        </div>
                        <div class="col-8">
                             <?= $customer->no_customer ?>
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
 