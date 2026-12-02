    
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

  
 
     <!-- Content Row -->
     <div class="row mt-5" style="margin-bottom:100px;">

        <div class="col">

        <div class="table-responsive text-nowrap">
                     <table id="table1" class="table table-sm table-bordered table-striped " style="width:100%;">
                         <thead>
                             <tr>
                                 <th>Peringkat</th>
                                 <th>Kode Reseller</th>
                                 <th>Nama Reseller</th>
                                 <th>Sapi Terjual</th>

                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($leaderboard as $key => $rows){ 
                                $count++;
                            ?>
                             <tr>
                                 <td class="text-center"> <?= $count; ?></td>

                                 <td> <?= $rows['kode_reseller'] ?> </td>
                                
                                 <td> <?= $rows['nama_reseller'] ?> </td>

                                 <td class="text-center"> <?= $rows['reseller_jml'] ?> Ekor </td>
                                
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

