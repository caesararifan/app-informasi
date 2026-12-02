                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <!-- Content Row -->
                    <div class="row mb-4">
                    
                   
                        <div class="col-lg">
                            <div class="card shadow" >
                            <div class="card-header">
                                Data
                            </div>
                            <div class="card-body">
                            <div class="row">
                                    <div class="col">
                                        <b>Produk</b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Kode Unik
                                    </div>
                                    <div class="col">
                                        <?php echo $product->kode_unik ?>
                                    </div>
                                </div>
                               
                               
                                
                                <div class="row">
                                    <div class="col">
                                        Kategori
                                    </div>
                                    <div class="col">
                                    <?php if ( $product->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($product->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($product->kategori == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Kategori Pakan
                                    </div>
                                    <div class="col">

                                   <?php 

                                    // Rumus Biaya Pakan Bulanan

                                     $kategori_pakan = array(
                                            1 => 'Premium A',
                                            2 => 'Premium B',
                                            3 => 'Medium A Lokal',
                                            4 => 'Medium A Silang',
                                            5 => 'Medium B Lokal',
                                            6 => 'Medium B Silang',
                                            7 => 'Ekonomis A Lokal',
                                            8 => 'Ekonomis A Silang',
                                            9 => 'Ekonomis B Lokal',
                                            10 => 'Ekonomis B Silang',
                                            11 => 'Pedet Lokal',
                                            12 => 'Pedet Silang',
                                           
                                        );

                                        $kategori_pakan = isset($kategori_pakan[$product->kategori_pakan]) ? $kategori_pakan[$product->kategori_pakan] : 0;
                                        echo $kategori_pakan;

                                        ?>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Lama Rawatan
                                    </div>
                                    <div class="col">
                                        <?php echo $product->lama_rawatan; ?> Bulan
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Harga Beli
                                    </div>
                                    <div class="col">
                                     <?php echo "Rp " . number_format($product->harga_beli, 0, ",", ".");?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Harga Jual
                                    </div>
                                    <div class="col">
                                     <?php echo "Rp " . number_format($product->harga_jual, 0, ",", ".");?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Fee Marketing
                                    </div>
                                    <div class="col">

                                     <?php  
                                     
                                        $category_values = array(

                                            1 => 1500000,
                                            2 => 750000,
                                            // Tambahkan kategori lain jika diperlukan
                                        );

                                        // Menetapkan nilai default jika kategori tidak ditemukan
                                        $feemarketing = isset($category_values[$product->kategori]) ? $category_values[$product->kategori] : 500000;

                                        echo "Rp " . number_format($feemarketing, 0, ",", "."); 
                                    ?>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Margin
                                    </div>
                                    <div class="col">
                                    <?php 
                                     
                                        $hargajual = $product->harga_jual;
                                        $hargabeli = $product->harga_beli;
                                        $hasil = ($hargajual - $hargabeli) - $feemarketing;
                                        
                                        echo "Rp " . number_format($hasil, 0, ",", ".");
                                    
                                    ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        30%
                                    </div>
                                    <div class="col">
                                    <?php 
                                     
                                     $hasil30 = $hasil*30/100;

                                     echo "Rp " . number_format($hasil30, 0, ",", ".");
                                    
                                    ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        70%
                                    </div>
                                    <div class="col">
                                    <?php 
                                     
                                     $hasil70 = $hasil*70/100;

                                     echo "Rp " . number_format($hasil70, 0, ",", ".");
                                    
                                    ?>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col">
                                        <b>HPP</b>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Biaya Pakan
                                    </div>
                                    <div class="col">
                                     <?php 
                                     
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

                                        $biayapakan = isset($kategori_pakan[$product->kategori_pakan]) ? $kategori_pakan[$product->kategori_pakan] : 0;

                                        $lamarawatan = $product->lama_rawatan;
                                        $pakansetahun = $biayapakan * $lamarawatan;
                                        
                                        echo "Rp " . number_format($pakansetahun, 0, ",", ".");
                                     
                                     ?>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Biaya Kirim
                                    </div>
                                    <div class="col">

                                     <?php 
                                     
                                     $kategori_pengiriman = array(
                                        1 => 450000,
                                        2 => 300000,
                                        3 => 150000,
                                        
                                    );

                                    $biayakirim = isset($kategori_pengiriman[$product->kategori]) ? $kategori_pengiriman[$product->kategori] : 0;
                                        
                                    echo "Rp " . number_format($biayakirim, 0, ",", ".");
                                     
                                    ?>
                                     
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Biaya Pegawai
                                    </div>
                                    <div class="col">
                                     <?php 
                                     
                                        $kategori_pegawai = array(

                                                1 => 200000,
                                                2 => 150000,
                                                3 => 100000,
                                            
                                        );

                                        $biayapegawai = isset($kategori_pegawai[$product->kategori]) ? $kategori_pegawai[$product->kategori] : 0;

                                        $biayapegawaisetahun = $biayapegawai * $lamarawatan;
                                        
                                        echo "Rp " . number_format($biayapegawaisetahun, 0, ",", ".");
                                     
                                     ?>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Biaya Lainnya
                                    </div>
                                    <div class="col">
                                     <?php 
                                     
                                        $kategori_lainnya = array(
                                            1 => 250000,
                                            2 => 200000,
                                            3 => 150000,
                                            
                                        );

                                        $biayalainnya = isset($kategori_lainnya[$product->kategori]) ? $kategori_lainnya[$product->kategori] : 0;

                                        $biayalainnyasetahun = $biayalainnya * $lamarawatan;
                                        
                                        echo "Rp " . number_format($biayalainnyasetahun, 0, ",", ".");
                                     
                                     ?>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Total Hpp
                                    </div>
                                    <div class="col">
                                    <?php 

                                    $totalhpp = $pakansetahun + $biayakirim + $biayapegawaisetahun + $biayalainnyasetahun;

                                    echo "Rp " . number_format($totalhpp, 0, ",", ".");
                                    
                                    ?>
                                    </div>
                                </div>

                                

                                <div class="row mt-4">
                                    <div class="col">
                                        <b>Margin Bersih</b>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Untung
                                    </div>
                                    <div class="col">
                                    <?php 

                                     $totalhpp = $pakansetahun + $biayakirim + $biayapegawaisetahun + $biayalainnyasetahun;

                                    $totalmarginbersih = $hasil70 - $totalhpp;

                                    echo "Rp " . number_format($totalmarginbersih, 0, ",", ".");
                                    
                                    ?>
                                    </div>
                                </div>

    
                            </div>
                            </div>

                            

                            
                            
                            </div>
                            
                        </div>
                        
                    </div>

                


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

