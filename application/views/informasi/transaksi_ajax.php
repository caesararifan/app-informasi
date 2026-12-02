 <?php 
      if ($transaksi == null) {

        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data Transaksi</h5></div>";
 
    } else {         
         
     foreach($transaksi as $rows){ 
     ?>
         <div class="col-12 mb-1">
             <div style="border-radius:15px;s" class="card p-3 shadow bg-success text-light">
             <div>
                 <div class="row">
                     <div class="col text-center">
                       
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-6">
                        <span class="text-xs text-white-60" style="font-size:12px;">Nama Customer</span><br>
                        <span><?php 
                        echo strlen($rows->nama_customer) > 15
                            ? substr($rows->nama_customer, 0, 15) . '...' 
                            : $rows->nama_customer;
                        ?></span>

                     </div>
                  
                     <div class="col-6  text-right">
                        <span class="text-xs text-white-60" style="font-size:12px;">Tanggal Pesan</span><br>
                       <span> <?php echo date('d F Y', strtotime($rows->tanggal_pesan)); ?>
                     </div></span>
                 </div>
                 
             </div>
         </div>
     </div>
         
         <?php }} ?>