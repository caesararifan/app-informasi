    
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
        

        <div class="col px-2">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Sudah Laku</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                <?= $jml_smbsold ?> Ekor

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
                    <span>Total Proyeksi</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                               <?php 

                                               
                                            $sad = 0;
                                            foreach($proyeksi2 as $rowss){

                                                if ($rowss->sumber == 1) {

                                                    if ($rowss->kategori== 1) {

                                                        $feemarketing = 1500000;
                                                        $untung2 = $rowss->harga_jual - $rowss->harga_beli - $feemarketing;
                                                        $total2 = $untung2 * 10 / 100;
                                                        
                        
                                                    } elseif ($rowss->kategori== 2) {
    
                                                        $feemarketing = 750000;
                                                        $untung2 = $rowss->harga_jual - $rowss->harga_beli - $feemarketing;
                                                        $total2 = $untung2 * 10 / 100;
                                                        
                                                    } else {
    
                                                        $feemarketing = 500000;
                                                        $untung2 = $rowss->harga_jual - $rowss->harga_beli - $feemarketing;
                                                        $total2 = $untung2 * 10 / 100;
                                                        
                                                    }

                    
                                                } elseif ($rowss->sumber == 2) {

                                                    if ($rowss->kategori== 1) {

                                                        $feemarketing = 1500000;
                                                        $untung2 = $rowss->harga_jual - $rowss->harga_beli - $feemarketing;
                                                        $total2 = $untung2 * 40 / 100;
                                                        
                        
                                                    } elseif ($rowss->kategori== 2) {
    
                                                        $feemarketing = 750000;
                                                        $untung2 = $rowss->harga_jual - $rowss->harga_beli - $feemarketing;
                                                        $total2 = $untung2 * 40 / 100;
                                                        
                                                    } else {
    
                                                        $feemarketing = 500000;
                                                        $untung2 = $rowss->harga_jual - $rowss->harga_beli - $feemarketing;
                                                        $total2 = $untung2 * 40 / 100;
                                                        
                                                        
                                                    }
                                                    
                                                } else {

                                                    $untung2 = "Tidak Ada";
                                                    
                                                }

                                                $sad+= $total2;

                                                
                                            } 


                                      
                                        $margin = $sad;
                                        echo "Rp " . number_format($margin, 0, ",", ".");
                                        
                                        ?>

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
                                 <th>Kategori</th>
                                 <th>Sumber</th>
                                 <th>Harga Beli</th>
                                 <th>Harga Jual</th>
                                 <th>Marketing</th>
                                 <th>Untung</th>
                               
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($sapiproyeksi as $key => $rows){ 
                                $count++;
                            ?>
                             <tr>
                                 
                                 <td> <?= $rows['kode_unik'] ?> </td>
                                 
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

                                 <td> <?php if ( $rows['sumber'] == 1) {
                                         echo  "nusaQu";
                                     } elseif ($rows['sumber'] == 2) {
                                         echo "Mandiri";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?> </td>
                                 <td><?php  echo "Rp " . number_format($rows['harga_beli'], 0, ",", "."); ?></td>
                                 <td><?php  echo "Rp " . number_format($rows['harga_jual'], 0, ",", "."); ?></td>
                                 <td><?php if ( $rows['kategori'] == 1) {
                                         echo  "Rp " . number_format(1500000, 0, ",", ".");
                                     } elseif ($rows['kategori'] == 2) {
                                         echo "Rp " . number_format(750000, 0, ",", ".");
                                     } elseif ($rows['kategori'] == 3) {
                                        echo "Rp " . number_format(500000, 0, ",", ".");
                                     } else {
                                         echo "Belum";
                                     } ?></td>
                                     <td>
                                     <?php 
                                    
                                    if ($rows['sumber'] == 1) {


                                        if ($rows['kategori']== 1) {

                                            $feemarketing = 1500000;
                                            
            
                                        } elseif ($rows['kategori']== 2) {

                                            $feemarketing = 750000;
                                            
                                        } else {

                                            $feemarketing = 500000;
                                            
                                        }
                                        

                                        $untung2 = $rows['harga_jual'] - $rows['harga_beli'];
                                        $total2 = ($untung2 - $feemarketing) * 10 / 100 ;
        
                                    } elseif ($rows['sumber'] == 2) {


                                        if ($rows['kategori'] == 1) {

                                            $feemarketing = 1500000;
                                            
            
                                        } elseif ($rows['kategori'] == 2) {

                                            $feemarketing = 750000;
                                            
                                        } else {

                                            $feemarketing = 500000;
                                            
                                        }

                                        $untung2 = $rows['harga_jual'] - $rows['harga_beli'];
                                        $total2 = ($untung2 - $feemarketing) * 40 / 100 ;
                                        
                                    } else {

                                        $untung2 = 500000;
                                        
                                    }

                                    if ($rows['status_produk'] == 1) {
                                        echo "Rp " . number_format($total2, 0, ",", ".");
                                    } else {
                                        echo "Belum Laku";
                                    }

                                   

                                    ?>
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

