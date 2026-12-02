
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
 <div class="container-fluid" style="max-width:600px;">

 <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid" src="<?= base_url('assets/img/investasi.png'); ?>"><span><b>Jumlah Investasi</b></span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="">
                        <div class="row">
                            <div class="col">
                                <h4 class="text-dark mt-2">
                                    <?php  echo "Rp " . number_format($ttlinvs, 0, ",", "."); ?>
                                </h4>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col-4">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row">
                    <div class="col">
                    <img style="width:24%;" class="img-fluid" src="<?= base_url('assets/img/investasi.png'); ?>"><span style="font-size:18px;"><b>Total</b></span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col-9">
                                <h6 class="text-dark mt-2">
                                    <?= $jmlinvs ?>
                                </h6>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
        <div class="col-8">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid" src="<?= base_url('assets/img/investasi.png'); ?>"><span style="font-size:18px;"><b>Proyeksi Untung</b></span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col-9">
                                <h6 class="text-dark mt-2">

                                 <?php 

                                 $sum=0;

                                  foreach($proyeksi2 as $rowss){

                                   

                                        if ($rowss->kategori == 1) {
    
                                            $feemarketing = 1500000;
            
                                        } elseif ($rowss->kategori== 2) {
    
                                            $feemarketing = 750000;
                                            
                                        } elseif ($rowss->kategori== 3) {
    
                                            $feemarketing = 500000;
                                            
                                        } elseif ($rowss->kategori== 4) {
    
                                            $feemarketing = 150000;
                                            
                                        } else {
    
                                            $feemarketing = 0;
                                            
                                        }
    
                                        $sum+= $feemarketing;
    
                                    }
                            

                           
                        $harga_beli = $ttlinvsbeli;
                        $harga_jual = $ttlinvsjual;
                        $margin = $harga_jual-$harga_beli-$sum;
                        $untung = $margin * 30 / 100;
                            
                        echo "Rp " . number_format($untung, 0, ",", ".");
                        
                        ?>
                                </h6>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>

    
 <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid" src="<?= base_url('assets/img/investasi.png'); ?>"><span><b>Bonus</b></span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="">
                        <div class="row">
                            <div class="col">
                                <h4 class="text-dark mt-2">
                                    
                                    <?php

                                    if ($bonusinves) {

                                        if ($bonusinves->jumlahbonus != null) {

                                            echo "Rp " . number_format($bonusinves->jumlahbonus, 0, ",", ".");
    
                                        } else {
    
                                            echo "0";
                                            
                                        }
                                    } else {
                                        echo "Rp 0";
                                    }
                                    
                                   

                                    ?>
                                </h4>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>


    <div class="row mt-4">
        <div class="col">
            <span style="font-size:15px;" class="text-black-50">Data Investasi</span>
        </div>
     </div>
               
     <div class="row mb-3 mt-3">
         <div class="col">
             <h4>
                 <button style="background:#C15C30;color:white;border-radius:15px;" type="button" class="btn" data-toggle="modal" data-target="#ModalPen"><i class="fas fa-plus"></i> Tambah Investasi</button>
             </h4>
         </div>
     </div>

     <!-- Content Row -->
     <div class="row" style="margin-bottom:80px;">
     <?php
     if ($investasi == null) {

            echo "<div class='col text-center mt-2'><h5 class='text-black-50'>Anda Belum Mengikuti Investasi</h5><span class='text-black-50 small'>Info Mengenai Investasi Bisa Dilihat Disini </span><br><br>
            <button style='color:white;background:orange;' class='btn btn-sm'>Info Investasi</button></div>";
     
        } else {

        foreach($investasi as $rows){ 

     ?>
         <div class="col-12  mb-4">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col-7 ">
                         <h5 style="color:#FBB600;" class="card-title"><?php echo $rows->kode_investasi ?></h5>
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
                     <div class="col-6 ">
                         <p><?php echo date('d F Y', strtotime($rows->tgl_investasi)); ?></p>
                     </div>
                     <div class="col-6  text-right">
                         <p class="text-sm"><?php  echo "Rp " . number_format($rows->jumlah_investasi, 0, ",", "."); ?></p>
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-8 ">
                         <p><?php
                         if ($rows->metode == "Lanjut") {
                            
                            echo $rows->metode." Dari Tahun Kemarin";

                         } else {

                            echo "Ke Rekening ".$rows->metode;

                         }?></p>
                     </div>
                     <div class="col-4  text-right">
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col">
                     <?php  echo anchor('customer/detailinvestasi/' .$rows->id_investasi,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block"><i class="fa fa-info-circle"></i> Detail Investasi</button>')?>
                     </div>
                 </div>
             </div>
         </div>
     </div>
         
         <?php } } ?>
         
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
                    <form class="form-horizontal" method="post" action="<?php echo base_url('customer/createinvestasi');?>" enctype="multipart/form-data" />
                    <div class="modal-body">

                        <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm"> Kode Investasi :</label>
                                        <?php

                                        echo "<input type='text' name='kode_investasi' class='form-control' value='".$noinvestasi ."' readonly />";

                                        ?>
                                    </div> 
                                
                                </div>
                        </div>

                        <div class="row">
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label for="usr">Metode Pembayaran :</label>
                                        <select class="form-control rekening" name="metode">
                                            <option value=""> Pilih Metode </option>
                                            <option value="BCA">Transfer BCA : 6750408956 An Nanang Sugiarto</option>
                                            <option value="BRI">Transfer BRI : 117301000283563 An Nanang Sugiarto</option>
                                            <option value="BNI">Transfer BNI : 1639712904 An Nanang Sugiarto</option>
                                            <option value="BNI">Cash Datang Ke Kandnag Nusaqu</option>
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

                                        <label for="cstm">Jumlah Investasi :</label>
                                        <input type="text" name="jumlah_investasi" class="form-control">
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Tanggal Investasi :</label>
                                        <input type="date" name="tgl_investasi" class="form-control" id="tgl">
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
                                            <label for="comment">Bukti Investasi :</label>
                                            <input type="file" name="bukti_investasi" class="form-control jumlah" size="20">
                                            <input type="hidden" name="status" value="2" class="form-control status">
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