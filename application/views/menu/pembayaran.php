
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
                            <?php  echo "Rp " . number_format($ttltb, 0, ",", ".");   ?>
                        </span>
                    </div>
                    <div class="col">
                        <span><b>Sisa Tabungan</b></span> <br>
                        <span class="text-dark">
                        <?php 
                            $sisa = $ttltb-$jumlah_bayar;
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
                            $akhir = date_create('2025-06-7'); // waktu sekarang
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
                                    $persen=$jumlah_bayar/$ttltb*100;    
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

     <div class="row mt-4">
        <div class="col">
            <span style="font-size:15px;" class="text-black-50">Data Pembayaran</span>
        </div>
     </div>

     <!-- <div class="row mb-3 mt-3">
         <div class="col">
             <h4>
                 <button style="background:#C15C30;color:white;border-radius:15px;" type="button" class="btn" data-toggle="modal" data-target="#ModalPen"><i class="fas fa-plus"></i> Tambah Pembayaran</button>
             </h4>
         </div>
     </div> -->

     <!-- Content Row -->
     <div class="row">
     <?php
      if ($pembayaran == null) {

        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data Pembayaran</h5><span class='text-black-50 small'>Info Mengenai Cara Bayar Via Aplikasi Disini</span><br><br>
        <button style='color:white;background:orange;' class='btn btn-sm'>Info Pembayaran</button></div>";
 
    } else {      
     foreach($pembayaran as $rows){ 
     ?>
         <div class="col-12 mb-4">
             <div style="background:white;border-radius:15px;" class="card  shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col-7 ">
                         <h5 style="color:#FBB600;" class="card-title"><?php echo $rows->no_pembayaran ?></h5>
                     </div>
                     <div class="col-5  text-center">
                             
                                 <?php if ($rows->status == 1) {
                                     echo "<p class='bg-success text-light'>Diterima</p>";
                                 } elseif ($rows->status == 2) {
                                     echo "<p class='bg-warning text-dark'>Pending</p>";
                                 } else {
                                     echo "<p class='bg-danger text-light'>Ditolak</p>";
                                 }
                                 ?>
                             
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-7 ">
                         <p><?php echo date('d F Y', strtotime($rows->tgl_pembayaran)); ?></p>
                     </div>
                     <div class="col-5  text-right">
                         <p class=""><?php  echo "Rp " . number_format($rows->jumlah, 0, ",", "."); ?></p>
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-8 ">
                         <p><?php if ( $rows->rekening == "Cash") {
                            echo $rows->rekening;
                         } else {
                            echo "Ke Rekening ".$rows->rekening;
                         }  ?></p>
                     </div>
                     <div class="col-4  text-right">
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col">
                     <?php  echo anchor('customer/detail_pembayaran/' .$rows->id_pembayaran,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block"><i class="fa fa-info-circle"></i> Detail Pembayaran</button>')?>
                     </div>
                 </div>
             </div>
         </div>
     </div>
         
         <?php }} ?>
         
     </div>
     
 </div>
 <!-- /.container-fluid -->
 </div>
 <!-- End of Main Content -->
  <!-- Modal Add New Product -->
 <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
         <div class="modal-header">
             <h5 class="modal-title" id="exampleModalLabel">Tambah Pembayaran</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">&times;</span>
             </button>
             
         </div>
         <form class="form-horizontal" method="post" action="<?php echo base_url('customer/createpembayaran');?>" enctype="multipart/form-data" />
         <div class="modal-body">
             <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm"> No Pembayaran :</label>
                             <?php
                             echo "<input type='text' name='no_pembayaran' class='form-control' value='".$nopembayaran ."' readonly />";
                             ?>
                         </div> 
                     
                     </div>
             </div>
             <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                         <label for="cstm"> Sisa Tabungan :</label>
                          <?php 
                             $sisa = $ttltb-$jumlah_bayar;
                             $total =  number_format($sisa, 0, ",", ".");
                             echo "<input type='text' name='' class='form-control' value='Rp ".$total ."' readonly />";
                          ?>
                     
                     </div></div>
             </div>
             <div class="row">
                     <div class="col-lg">
                         <div class="form-group">
                             <label for="usr">Rekening :</label>
                             <select class="form-control rekening" name="rekening">
                                 <option value=""> Pilih </option>
                                 <option value="BCA">BCA : 6750408956 An Nanang Sugiarto</option>
                                 <option value="BRI">BRI : 117301000283563 An Nanang Sugiarto</option>
                                 <option value="BNI">BNI : 1639712904 An Nanang Sugiarto</option>
                             </select>
                         </div>
                         <?php
                          echo "<input type='hidden' name='id_customer' class='form-control' value='".$customer['id_customer'] ."'>";
                         ?>
                         
                     </div>
             </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Jumlah Bayar :</label>
                             <input type="text" name="jumlah" class="form-control">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Tanggal Bayar :</label>
                             <input type="date" name="tgl_pembayaran" class="form-control" id="tgl">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Keterangan :</label>
                             <textarea class="form-control" name="keterangan" rows="5" id="keterangan"></textarea>
                             <input type="hidden" name="status" value="2" class="form-control status">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                              <div class="form-group">
                                 <label for="comment">Bukti Pembayaran :</label>
                                 <input type="file" name="bukti_pembayaran" class="form-control jumlah" size="20">
                             </div>
                         </div> 
                     
                     </div>
                 </div>
                 <!-- <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Bukti Transfer :</label>
                             <input type="File" name="bukti_transfer" class="form-control bukti">
                             <input type="hidden" name="status" value="1" class="form-control status">
                         </div> 
                     
                     </div>
                 </div> -->
         </div>
         
         <div class="modal-footer">
             <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
             <button type="submit" class="btn btn-primary btn-pembayaran">Save</button>
         </div>
         </form>
         </div>
     </div>
     </div>