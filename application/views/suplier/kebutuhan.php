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
    <div class="container-fluid mt-3"  style="max-width:600px;margin-bottom:100px;" >

        <div class="row">
     <?php 
      if ($kebutuhan == null) {

        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data kebutuhan</h5></div>";
 
    } else {         
         
     foreach($kebutuhan as $rows){ 
     ?>
         <div class="col-12  mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col  text-center">
                       
                         <h4 style="color:#FBB600;" class="card-title"><?php echo $rows->judul_kebutuhan ?></h4>
                     </div>
                 </div>
                 <div class="row mt-1">
                     <div class="col-6 ">
                     <span class="text-xs text-black-50">Kode Kebutuhan</span><br>
                        <?php echo $rows->kode_kebutuhan; ?>
                     </div>
                     <div class="col-6  text-right">
                     <span class="text-xs text-black-50">Tanggal kebutuhan</span><br>
                        <?php echo date('d F Y', strtotime($rows->tgl_kebutuhan)); ?>
                     </div>
                 </div>
                 <div class="row mt-1">

                     <div class="col">
                     <span class="text-xs text-black-50">Range Harga</span><br>
                        <?php echo "Rp " . number_format($rows->harga_minimum, 0, ",", ".") . " - Rp " . number_format($rows->harga_maksimum, 0, ",", "."); ?>
                     </div>
                     <div class="col text-right">
                     <span class="text-xs text-black-50">Jumlah</span><br>
                     <?php echo $rows->jumlah_kebutuhan; ?> Ekor
                     </div>
                 </div>
                 <div class="row mt-3">
                    <div class="col">
                        <?php if ($rows->status = 1) {
                            echo "<button class='btn btn-block btn-success'>Masih Dibuka</button>";
                        } else{
                            echo "<button class='btn btn-block btn-danger'>Ditutup</button>";
                        } ?>
                    </div>
                 </div>
                 <!-- <div class="row mt-3">
                     <div class="col">
                     <?php  echo anchor('suplier/kebutuhan_detail/' .$rows->kode_kebutuhan,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block" id="button"><i class="fas fa-info-circle"></i> Detail</button>')?>
                     </div>
                 </div> -->
             </div>
         </div>
     </div>
         
         <?php }} ?>
         
     </div>

       
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->
