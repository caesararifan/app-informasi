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
                 <a href="<?= base_url('bisnis/product_add') ?>" class="btn btn-primary">Kalkulator HPP</a>
                 </div>
                 <!-- Card Body -->
                 <div class="card-body">
                 <div class="table-responsive text-nowrap">
                     <table id="table1" class="table">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Kode Unik</th>
                                 <th>Harga Beli</th>
                                 <th>Harga Jual</th>
                                 <th>Marketing</th>
                                 <th>Margin</th>
                                 <th>30%</th>
                                 <th>70%</th>
                                 <th>Margin Bersih</th>
                                 <th>Aksi</th>
                                 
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
                                
                                 
                                 <td> <?php echo "Rp " . number_format($rows['harga_beli'], 0, ",", ".");?> </td>
                                 <td> <?php echo "Rp " . number_format($rows['harga_jual'], 0, ",", ".");?> </td>
                                 <td> <?php 

                                        $category_values = array(
                                            1 => 1500000,
                                            2 => 750000,
                                            // Tambahkan kategori lain jika diperlukan
                                        );

                                        // Menetapkan nilai default jika kategori tidak ditemukan
                                        $feemarketing = isset($category_values[$rows['kategori']]) ? $category_values[$rows['kategori']] : 500000;

                                        echo "Rp " . number_format($feemarketing, 0, ",", ".");
        
                                     ?> 

                                 </td>
                                
                                
                                 <td>
                                    <?php

                                    $hargajual = $rows['harga_jual'];
                                    $hargabeli = $rows['harga_beli'];
                                    $hasil = ($hargajual - $hargabeli) - $feemarketing;
                                    
                                    echo "Rp " . number_format($hasil, 0, ",", ".");

                                    ?>
                                 </td>
                                 <td>
                                    <?php 
                                    
                                    $hasil30 = $hasil*30/100;

                                    echo "Rp " . number_format($hasil30, 0, ",", ".");

                                    ?>
                                 </td>
                                 <td>
                                    <?php 
                                    
                                    $hasil70 = $hasil*70/100;

                                    echo "Rp " . number_format($hasil70, 0, ",", ".");

                                    ?>
                                 </td>
                                 <td>
                                    <?php 

                                    // Rumus Biaya Pakan Bulanan

                                     $kategori_pakan = array(

                                            1 => 1782000,
                                            2 => 2106000,
                                            3 => 1030200,
                                            4 => 1030200,
                                            5 => 1212000,
                                            6 => 1212000,
                                            7 => 566055,
                                            8 => 566055,
                                            9 => 754740,
                                            10 => 754740,
                                            11 => 350415,
                                            12 => 350415,
                                           
                                        );

                                        $biayapakan = isset($kategori_pakan[$rows['kategori_pakan']]) ? $kategori_pakan[$rows['kategori_pakan']] : 0;

                                        $lamarawatan = $rows['lama_rawatan'];
                                        $pakansetahun = $biayapakan * $lamarawatan;

                                        // Rumus Biaya Pengiriman

                                        $kategori_pengiriman = array(
                                            1 => 450000,
                                            2 => 300000,
                                            3 => 150000,
                                            
                                        );

                                        $biayakirim = isset($kategori_pengiriman[$rows['kategori']]) ? $kategori_pengiriman[$rows['kategori']] : 0;


                                        // Rumus Biaya Pegawai

                                        $kategori_pegawai = array(
                                            1 => 200000,
                                            2 => 150000,
                                            3 => 100000,
                                            
                                        );

                                        $biayapegawai = isset($kategori_pegawai[$rows['kategori']]) ? $kategori_pegawai[$rows['kategori']] : 0;

                                        $biayapegawaisetahun = $biayapegawai * $lamarawatan;


                                        // Rumus Biaya Lainnya

                                        $kategori_lainnya = array(
                                            1 => 250000,
                                            2 => 200000,
                                            3 => 150000,
                                            
                                        );

                                        $biayalainnya = isset($kategori_lainnya[$rows['kategori']]) ? $kategori_lainnya[$rows['kategori']] : 0;

                                        $biayalainnyasetahun = $biayalainnya * $lamarawatan;

                                        // Total Hpp

                                        $totalhpp = $pakansetahun + $biayakirim + $biayapegawaisetahun + $biayalainnyasetahun;

                                        $totalmarginbersih = $hasil70 - $totalhpp;

                                       


                                    if ($rows['status_produk'] == 1) {
                                        echo "Rp " . number_format($totalmarginbersih, 0, ",", ".");
                                    } else {
                                        echo "Belum Laku";
                                    }

                                   

                                    ?>
                                 </td>
                                 <td><?php  echo anchor('bisnis/detail_hpp/' .$rows['id_product'],'<button class="btn btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?></td> 
                                
                                 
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


