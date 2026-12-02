 <!-- Begin Page Content -->
 <div class="container-fluid">
     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
         <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
     </div>
     <!-- Content Row -->
     <div class="row">
         <!-- Area Chart -->
         <div class="col-xl col-lg">
             <div class="card shadow mb-4">
                 <!-- Card Header - Dropdown -->
                 <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                 <a href="<?= base_url('bisnis/product_add') ?>" class="btn btn-primary">Tambah Produk</a>
                 </div>
                 <!-- Card Body -->
                 <div class="card-body">
                 <div class="table-responsive">
                     <table id="table1" class="table">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Kode Unik</th>
                                 <!-- <th>Nama</th> -->
                                 <th>Jenis</th>
                                 <th>Status</th>
                                 <th>Bobot</th>
                                 <th>Sumber</th>
                                 <th>Harga Jual</th>
                                 <th>Untung</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($product as $rows){ 
                                $count++;
                            ?>
                             <tr>
                                 <td> <?= $count; ?> </td>
                                 <td> <?= $rows['kode_unik'] ?> </td>
                                 <!-- <td> <?php if ($rows['nama_produk'] == Null) {

                                    echo "Belum Ada";
                                    
                                 } else {

                                    echo $rows['nama_produk'];

                                 } 
                                 ?> 
                                 </td> -->
                                 <td> <?= $rows['jenis_produk'] ?> </td>
                                 <td>
                                     <?php if ( $rows['status_produk'] == 1) {
                                         echo  "Sold";
                                     } elseif ($rows['status_produk'] == 2) {
                                         echo "Ready";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>

                                 </td>
                                 <td><?= $rows['bobot']." Kg"; ?></td>
                                 <!-- <td>
                                     <?php if ( $rows['kategori'] == 1) {
                                         echo  "Premium";
                                     } elseif ($rows['kategori'] == 2) {
                                         echo "Medium";
                                     } elseif ($rows['kategori'] == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>

                                 </td> -->

                                 <td>
                                    <?php if ( $rows['sumber'] == 1) {
                                         echo  "nusaQu";
                                     } elseif ($rows['sumber'] == 2) {
                                         echo "Mandiri";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>
                                 </td>

                                 
                                 <td> <?php echo "Rp " . number_format($rows['harga_jual'], 0, ",", ".");?> </td>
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
                                 <td>   
                                    
                                    <?php  echo anchor('bisnis/product_detail/' .$rows['id_product'],'<button class="btn btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>

                                    <a href="<?php echo site_url('bisnis/edit_product/'.$rows['id_product']) ?>" class="btn  btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                        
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
                                    </div>
                                    
 <!-- /.container-fluid -->

<!-- End of Main Content -->


