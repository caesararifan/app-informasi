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
                                <div class="card-header">
                                <a href="<?= base_url('admin/tambah_suratjalan') ?>" class="btn btn-primary">Tambah Surat Jalan</a><a href="<?= base_url('admin/detail_suratjalan') ?>" class="btn btn-primary ml-2">Tambah Detail Surat Jalan</a>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                 <ul class="nav nav-tabs">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#home">Kandang Bogor</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#menu1">Kandang Depok</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#menu2">Kambing/Domba</a>
                                </li>
                            </ul>

                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div id="home" class="container tab-pane active"><br>
                                <div class="table-responsive">
                                    <table id="table1" class="table table-striped table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Kirim</th>
                                                <th>Sesi</th>
                                                <th>Keterangan</th>
                                                <th>Status</th>
                                                <th>No Urut</th>
                                                <th>Posisi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                            $count = 0;  
                                            foreach($suratjalan1 as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows['kode_suratjalan'] ?>
                                                    </td>
                                                    <td>
                                                        <?PHP if ($rows['srtgl_kirim'] == null) {

                                                            echo "Belum Ada";

                                                        } else {

                                                            if ( $rows['srtgl_kirim'] == 1) {

                                                                echo "H-7";

                                                            } elseif ( $rows['srtgl_kirim'] == 2) {

                                                                echo "H-6";

                                                            } elseif ( $rows['srtgl_kirim'] == 3) {

                                                                echo "H-5";

                                                            } elseif ( $rows['srtgl_kirim'] == 4) {

                                                                echo "H-4";

                                                            } elseif ( $rows['srtgl_kirim'] == 5) {

                                                                echo "H-3";

                                                            } elseif ( $rows['srtgl_kirim'] == 6) {

                                                                echo "H-2";

                                                            } elseif ( $rows['srtgl_kirim'] == 7) {

                                                                echo "H-1";

                                                            } elseif ( $rows['srtgl_kirim'] == 8) {

                                                                echo "H";

                                                            } elseif ( $rows['srtgl_kirim'] == 9) {

                                                                echo "H+1";

                                                            } elseif ( $rows['srtgl_kirim'] == 10) {

                                                                echo "H+2";

                                                            } elseif ( $rows['srtgl_kirim'] == 11) {

                                                                echo "H+3";

                                                            } else {
                                                                echo "Pilih Hari";
                                                            }
                                                        

                                                        } ?>
                                                    </td>
                                                   
                                                    <td>
                                                         <?PHP if ($rows['srsesi_kirim'] == null) {

                                                                echo "Belum Ada";

                                                            } else {

                                                                if ( $rows['srsesi_kirim'] == 1) {

                                                                    echo "Sesi 1";

                                                                } elseif ( $rows['srsesi_kirim'] == 2) {

                                                                    echo "Sesi 2";

                                                                } else {

                                                                    echo "Pilih Sesi";

                                                                }
                                                            
                                                        } ?>

                                                    </td>

                                                    <td><?= $rows['keterangansj'] ?></td>
                                                    
                                                    <td class="text-center">
                                                    <?php if ($rows['statussj'] == 1) {
                                    
                                                            echo "<p class='bg-primary text-light'> Persiapan Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 2) {
                                
                                                            echo "<p class='bg-info text-light'> Sudah Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 3) {
                                
                                                            echo "<p class='bg-success text-light'> Terkirim </p>";
                                
                                                        } else {
                                                            
                                                            echo "<p class='bg-danger text-light'>Belum Dikirim </p>";
                                                        } ?>
                                                    </td>
                                                    <td><?php echo $rows['no_urut']; ?></td>
                                                    <td><?PHP if ($rows['posisi_suratjalan'] == null) {

                                                            echo "Belum Ada";

                                                        } else {

                                                            if ( $rows['posisi_suratjalan'] == 1) {

                                                                echo "nusaQu Bogor";

                                                            } elseif ( $rows['posisi_suratjalan'] == 2) {

                                                                echo "nusaQu Depok";

                                                            } elseif ( $rows['posisi_suratjalan'] == 3) {

                                                                echo "Kambing/Domba";

                                                            } else {
                                                                echo "Pilih Posisi";
                                                            }
                                                        

                                                        } ?></td>
                                                   
                                                    <td>
                                                        <?php  echo anchor('admin/detailsj/' .$rows['kode_suratjalan'],'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                                       
                                                    </td>
                                                </tr>

                                            <?php } ?>

                                        </tbody>
                                        
                                    </table>

                                </div>
                                </div>
                                <div id="menu1" class="container tab-pane fade"><br>
                                <div class="table-responsive">
                                    <table id="table2" class="table table-striped table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Kirim</th>
                                                <th>Sesi</th>
                                                <th>Keterangan</th>
                                                <th>Status</th>
                                                <th>No Urut</th>
                                                <th>Posisi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                            $count = 0;  
                                            foreach($suratjalan2 as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows['kode_suratjalan'] ?>
                                                    </td>
                                                    <td>
                                                        <?PHP if ($rows['srtgl_kirim'] == null) {

                                                            echo "Belum Ada";

                                                        } else {

                                                            if ( $rows['srtgl_kirim'] == 1) {

                                                                echo "H-7";

                                                            } elseif ( $rows['srtgl_kirim'] == 2) {

                                                                echo "H-6";

                                                            } elseif ( $rows['srtgl_kirim'] == 3) {

                                                                echo "H-5";

                                                            } elseif ( $rows['srtgl_kirim'] == 4) {

                                                                echo "H-4";

                                                            } elseif ( $rows['srtgl_kirim'] == 5) {

                                                                echo "H-3";

                                                            } elseif ( $rows['srtgl_kirim'] == 6) {

                                                                echo "H-2";

                                                            } elseif ( $rows['srtgl_kirim'] == 7) {

                                                                echo "H-1";

                                                            } elseif ( $rows['srtgl_kirim'] == 8) {

                                                                echo "H";

                                                            } elseif ( $rows['srtgl_kirim'] == 9) {

                                                                echo "H+1";

                                                            } elseif ( $rows['srtgl_kirim'] == 10) {

                                                                echo "H+2";

                                                            } elseif ( $rows['srtgl_kirim'] == 11) {

                                                                echo "H+3";

                                                            } else {
                                                                echo "Pilih Hari";
                                                            }
                                                        

                                                        } ?>
                                                    </td>
                                                   
                                                    <td>
                                                         <?PHP if ($rows['srsesi_kirim'] == null) {

                                                                echo "Belum Ada";

                                                            } else {

                                                                if ( $rows['srsesi_kirim'] == 1) {

                                                                    echo "Sesi 1";

                                                                } elseif ( $rows['srsesi_kirim'] == 2) {

                                                                    echo "Sesi 2";

                                                                } else {

                                                                    echo "Pilih Sesi";

                                                                }
                                                            
                                                        } ?>

                                                    </td>

                                                    <td><?= $rows['keterangansj'] ?></td>
                                                    
                                                    <td class="text-center">
                                                    <?php if ($rows['statussj'] == 1) {
                                    
                                                            echo "<p class='bg-primary text-light'> Persiapan Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 2) {
                                
                                                            echo "<p class='bg-info text-light'> Sudah Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 3) {
                                
                                                            echo "<p class='bg-success text-light'> Terkirim </p>";
                                
                                                        } else {
                                                            
                                                            echo "<p class='bg-danger text-light'>Belum Dikirim </p>";
                                                        } ?>
                                                    </td>
                                                    <td><?php echo $rows['no_urut']; ?></td>
                                                    <td><?PHP if ($rows['posisi_suratjalan'] == null) {

                                                            echo "Belum Ada";

                                                        } else {

                                                            if ( $rows['posisi_suratjalan'] == 1) {

                                                                echo "nusaQu Bogor";

                                                            } elseif ( $rows['posisi_suratjalan'] == 2) {

                                                                echo "nusaQu Depok";

                                                            } elseif ( $rows['posisi_suratjalan'] == 3) {

                                                                echo "Kambing/Domba";

                                                            } else {
                                                                echo "Pilih Posisi";
                                                            }
                                                        

                                                        } ?></td>
                                                   
                                                    <td>
                                                        <?php  echo anchor('admin/detailsj/' .$rows['kode_suratjalan'],'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                                       
                                                    </td>
                                                </tr>

                                            <?php } ?>

                                        </tbody>
                                        
                                    </table>

                                </div>
                                </div>
                                <div id="menu2" class="container tab-pane fade"><br>
                                <div class="table-responsive">
                                    <table id="table3" class="table table-striped table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Kirim</th>
                                                <th>Sesi</th>
                                                <th>Keterangan</th>
                                                <th>Status</th>
                                                <th>No Urut</th>
                                                <th>Posisi</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                            $count = 0;  
                                            foreach($suratjalan3 as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows['kode_suratjalan'] ?>
                                                    </td>
                                                    <td>
                                                        <?PHP if ($rows['srtgl_kirim'] == null) {

                                                            echo "Belum Ada";

                                                        } else {

                                                            if ( $rows['srtgl_kirim'] == 1) {

                                                                echo "H-7";

                                                            } elseif ( $rows['srtgl_kirim'] == 2) {

                                                                echo "H-6";

                                                            } elseif ( $rows['srtgl_kirim'] == 3) {

                                                                echo "H-5";

                                                            } elseif ( $rows['srtgl_kirim'] == 4) {

                                                                echo "H-4";

                                                            } elseif ( $rows['srtgl_kirim'] == 5) {

                                                                echo "H-3";

                                                            } elseif ( $rows['srtgl_kirim'] == 6) {

                                                                echo "H-2";

                                                            } elseif ( $rows['srtgl_kirim'] == 7) {

                                                                echo "H-1";

                                                            } elseif ( $rows['srtgl_kirim'] == 8) {

                                                                echo "H";

                                                            } elseif ( $rows['srtgl_kirim'] == 9) {

                                                                echo "H+1";

                                                            } elseif ( $rows['srtgl_kirim'] == 10) {

                                                                echo "H+2";

                                                            } elseif ( $rows['srtgl_kirim'] == 11) {

                                                                echo "H+3";

                                                            } else {
                                                                echo "Pilih Hari";
                                                            }
                                                        

                                                        } ?>
                                                    </td>
                                                   
                                                    <td>
                                                         <?PHP if ($rows['srsesi_kirim'] == null) {

                                                                echo "Belum Ada";

                                                            } else {

                                                                if ( $rows['srsesi_kirim'] == 1) {

                                                                    echo "Sesi 1";

                                                                } elseif ( $rows['srsesi_kirim'] == 2) {

                                                                    echo "Sesi 2";

                                                                } else {

                                                                    echo "Pilih Sesi";

                                                                }
                                                            
                                                        } ?>

                                                    </td>

                                                    <td><?= $rows['keterangansj'] ?></td>
                                                    
                                                    <td class="text-center">
                                                    <?php if ($rows['statussj'] == 1) {
                                    
                                                            echo "<p class='bg-primary text-light'> Persiapan Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 2) {
                                
                                                            echo "<p class='bg-info text-light'> Sudah Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 3) {
                                
                                                            echo "<p class='bg-success text-light'> Terkirim </p>";
                                
                                                        } else {
                                                            
                                                            echo "<p class='bg-danger text-light'>Belum Dikirim </p>";
                                                        } ?>
                                                    </td>
                                                    <td><?php echo $rows['no_urut']; ?></td>
                                                    <td><?PHP if ($rows['posisi_suratjalan'] == null) {

                                                            echo "Belum Ada";

                                                        } else {

                                                            if ( $rows['posisi_suratjalan'] == 1) {

                                                                echo "nusaQu Bogor";

                                                            } elseif ( $rows['posisi_suratjalan'] == 2) {

                                                                echo "nusaQu Depok";

                                                            } elseif ( $rows['posisi_suratjalan'] == 3) {

                                                                echo "Kambing/Domba";

                                                            } else {
                                                                echo "Pilih Posisi";
                                                            }
                                                        

                                                        } ?></td>
                                                   
                                                    <td>
                                                        <?php  echo anchor('admin/detailsj/' .$rows['kode_suratjalan'],'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                                       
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
                    </div>

                    <!-- Content Row -->
                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            
             

                