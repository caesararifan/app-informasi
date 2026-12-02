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
      if ($order == null) {

        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data Transaksi</h5><span class='text-black-50 small'>Jika Ada Kendala Mengenai Transaksi Harap Langsung Hubungi Customer Service </span></div>";
 
    } else {          
     foreach($order as $rows){ 
     ?>
         <div class="col-12  mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col  text-center">
                        <span class="text-xs text-black-50">Kode Invoice</span><br>
                         <h4 style="color:#FBB600;" class="card-title"><?php echo $rows->invoice ?></h4>
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-6 ">
                     <span class="text-xs text-black-50">Nama Customer</span><br>
                        <?php echo $rows->nama_customer ?>
                     </div>
                     <div class="col-6  text-right">
                     <span class="text-xs text-black-50">Tanggal Pesan</span><br>
                        <?php echo date('d F Y', strtotime($rows->tanggal_pesan)); ?>
                     </div>
                 </div>
                 <div class="row mt-2">
                     <div class="col">
                     <?php  echo anchor('customer/invoice/' .$rows->invoice,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block" id="button"><i class="fas fa-print"></i> Invoice</button>')?>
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
