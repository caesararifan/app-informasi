    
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
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row py-3">
                    <div class="col text-center">
                    <h3>Total Pembangunan</h3>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <h3 class="text-dark"><b>
                                
                                    <?php echo "Rp " . number_format($ttlkeluar, 0, ",", "."); ?>

                                </b></h3>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>

    
 
     <!-- Content Row -->
     <div class="row mt-5" style="margin-bottom:100px;">

        <div class="col">

        <div class="table-responsive text-nowrap">
            
                     <table id="table1" class="table table-sm table-bordered table-striped " style="width:100%;">
                         <thead>
                         <tr>
                             <th>No</th>
                             <th>Keterangan</th>
                             <!-- <th>Peruntukan</th> -->
                             <th>Jenis</th>
                             <th>Jumlah</th>
                             <th>Tanggal</th>
                             <th>Foto Bukti</th>
                                                
                         </thead>
                         <tbody>
 <?php    
                                            $count = 0;  
                                            foreach($uangkeluar as $rows){ 
                                            $count++;
                                            ?>
                                

                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->keterangan ?>
                                                    </td>
                                                    <!-- <td>
                                                        <?= $rows->peruntukan ?>
                                                    </td> -->
                                                    <td>
                                                        <?= $rows->jenis_pengeluaran ?>
                                                    </td>
                                                   
                                                    <td>
                                                       
                                                        <?php
                                                            echo "Rp " . number_format($rows->jumlah_pengeluaran, 0, ",", ".");
                                                         ?>
                                                    </td>
                                                    <td>
                                                        <?= date('d F Y', strtotime($rows->tgl_pengeluaran));?>
                                                    </td>
                                                    <td>

                                                    <p>
  
                                                        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample<?php echo $rows->id_uangkeluar; ?>" aria-expanded="false" aria-controls="collapseExample">
                                                        <i class="fas fa-image"></i>  Foto Bukti
                                                        </button>
                                                        </p>
                                                        <div class="collapse" id="collapseExample<?php echo $rows->id_uangkeluar; ?>">
                                                            
                                                                <img class="card-img-top" src="<?= base_url('assets/img/buktitransfer/' . $rows->img_pengeluaran ); ?>" alt='Card image cap'>
                                                            
                                                        </div>
                                                        
                                                    </td>
                                                    
                                                    
                                                   
                                                </tr>

                                            <?php } ?>
                         </tbody>
                         
                     </table>
                </div>
        </div>
    </div>
    
     </div>
     
 </div>
 <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

