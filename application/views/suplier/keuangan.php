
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

                <div class="row px-2 text-center">
                    <div class="col">
                    <span><b>Belum Di Bayar</b></span>
                        
                        <h4 class="text-dark">
                            
                                <?php 

                                    $jmlh = $ttlbelanja + $ttltagihanlainnya;
                                    $tghn = $jmlh - $ttlbyrsuplier;

                                    echo "Rp " . number_format($tghn, 0, ",", "."); ?>
                                  
                                </h4>
                        
                        </div>
                    
                </div>
                <div class="row mt-1 px-2">
                    <div class="col text-center">
                        <span><b>Sudah DI Bayar</b></span><br>
                        <span class="text-dark">
                            <?php  echo "Rp " . number_format($ttlbyrsuplier, 0, ",", ".");   ?>
                        </span>
                    </div>
                    <div class="col text-center">
                        <span><b>Total Tagihan</b></span> <br>
                        <span class="text-dark">
                        <?php 
                            
                            $jmlh = $ttlbelanja + $ttltagihanlainnya;

                            echo "Rp " . number_format($jmlh, 0, ",", "."); 
                            
                            ?>
                        </span>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-2 shadow py-3 ">

                <div class="row px-2 text-center">
                    <div class="col">
                    <span><b>Total Tagihan</b></span>
                        
                        <h4 class="text-dark">
                            
                                <?php 
                                    
                                    $jmlh = $ttlbelanja + $ttltagihanlainnya;

                                    echo "Rp " . number_format($jmlh, 0, ",", "."); ?>
                                  
                                </h4>
                        
                        </div>
                    
                </div>
                <div class="row mt-1 px-2">
                    <div class="col text-center">
                        <span><b>Tagihan Sapi</b></span><br>
                        <span class="text-dark">
                        <?php 
                            
                            echo "Rp " . number_format($ttlbelanja, 0, ",", ".");   ?>
                        </span>
                    </div>
                    <div class="col text-center">
                        <span><b>Tagihan Lainnya</b></span> <br>
                        <span class="text-dark">
                        <?php 
                            
                            echo "Rp " . number_format($ttltagihanlainnya, 0, ",", ".");   ?>
                        </span>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-3">

                <div class="row mt-2">
                    <div class="col">
                    <span><b>Progres Tagihan</b></span>
                    <div class="mt-2" >
                                 <?php 

                                 if ($ttlbyrsuplier == 0) {
                                    $persen = 0;
                                 } else {
                                    $jmlh = $ttlbelanja + $ttltagihanlainnya;
                                    $persen=$ttlbyrsuplier/$jmlh*100;    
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

                                    
     <div class="row mt-4">
        <div class="col">
            <span style="font-size:15px;" class="text-black-50">Data Pembayaran</span>
        </div>
     </div>


     <!-- Content Row -->
     <div class="row mt-3">
     <?php
      if ($keuangan == null) {

        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data keuangan</h5></div>";
 
    } else {      
     foreach($keuangan as $rows){ 
     ?>
         <div class="col-12 mb-4">
             <div style="background:white;border-radius:15px;" class="card  shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col">
                         <h5 style="color:#FBB600;" class="card-title"><?php echo $rows->kode_spembayaran ?></h5>
                     </div>
                     <div class="col  text-right">
                     <span class=""><?php  echo "Rp " . number_format($rows->jumlah_uang, 0, ",", "."); ?></span>
                     </div>
                    
                 </div>

                 <div class="row">
                    <div class="col">
                    <span class=""><?= $rows->keterangan ?></span>
                    </div>
                 </div>

                 <div class="row">
                     <div class="col ">
                         <span class="text-black-50 text-xs"><?php echo date('d F Y', strtotime($rows->tgl_spembayaran)); ?></span>
                     </div>
                    
                 </div>
                 <div class="row">
                   
                 </div>

                 <div class="row mt-2">
                    <div class="col-lg" >
                        <div style="border-radius:15px;" class="card shadow">
                            <a class="btn btn-block" style="border-radius:15px;background:#FBB600;color:white;" data-toggle="collapse" href="#collapseExample<?php echo $rows->kode_spembayaran ?>" role="button" aria-expanded="false" aria-controls="collapseExample<?php echo $rows->kode_spembayaran ?>">
                                Lihat Bukti Transfer <i class="fas fa-caret-down"></i>
                            </a>
                            <div class="collapse" style="border-radius:15px;" id="collapseExample<?php echo $rows->kode_spembayaran ?>">
                                <div class="card card-body" style="border-radius:15px;">
                                <?php
                                        
                                        
                                            echo "<img style='border-radius:15px;' class='card-img-top' src='".base_url('assets/img/buktitransfer/' . $rows->bukti_stransfer)."' alt='Card image cap'>";
                                        

                                        ?>

                                </div>
                            </div>
                    
                        
                        </div>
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