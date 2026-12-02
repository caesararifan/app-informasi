    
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
                    <h3>Total Stok Sapi</h3>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <h3 class="text-dark"><b>
                                
                                    <?= $jmlstok ?> Ekor

                                </b></h3>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col px-2">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Premium</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                    <?= $stokpremium ?> Ekor

                                </b></span>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>

        <div class="col px-2">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Medium</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                    <?= $stokmedium ?> Ekor

                                </b></span>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>

        <div class="col px-2">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Ekonomis</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                    <?= $stokekonomis ?> Ekor

                                </b></span>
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
                                
                                 <th>Kode Unik</th>
                                 
                                 <th>Jenis</th>
                                 <th>Bobot</th>
                                 <th>Kategori</th>
                                 <th>Harga</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($stok as $key => $rows){ 
                                $count++;
                            ?>
                             <tr>
                                 
                                 <td> <?= $rows['kode_unik'] ?> </td>
                                
                                 <td> <?= $rows['jenis_produk'] ?> </td>
                                 <td>

                                 <?= $rows['bobot']." Kg" ?>

                                 </td>
                                 <td>
                                 <?php if ( $rows['kategori'] == 1) {
                                         echo  "Premium";
                                     } elseif ($rows['kategori'] == 2) {
                                         echo "Medium";
                                     } elseif ($rows['kategori'] == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                                 </td>
                                 

                                 <td><?php  echo "Rp " . number_format($rows['harga_jual'], 0, ",", "."); ?></td>
                                
                                 <td>

                                 <?php  echo anchor('reseller/detailstok/' .$rows['id_product'],'<button class="btn btn-success btn-sm"><i class="fa fa-info-circle"></i> Detail Sapi</button>')?>
                                    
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

