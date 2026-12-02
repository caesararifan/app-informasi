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

                                <a href="<?= base_url('bisnis/tambah_recording') ?>" class="btn btn-primary">Tambah Recording</a>
                                
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Kode Unik</th>
                                                <th>Judul</th>
                                                <th>Tanggal</th>
                                                <th>Kategori</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                        <?php    
                                            $count = 0;  
                                            foreach($recording as $rows){ 
                                            $count++;
                                            ?>
                                

                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->kode_recording ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->kode_unik ?>
                                                    </td>
                                                   
                                                    <td>
                                                        <?= $rows->judul ?>
                                                    </td>
                                                    <td>
                                                        <?= date('d F Y', strtotime($rows->tgl_recording));?>
                                                    </td>
                                                    <td>

                                                        <?php if ($rows->kategorihs == 1) {
                                                            Echo "<button class='btn btn-info'><i class='fas fa-virus'></i> Ringan</button>";
                                                        } elseif ($rows->kategorihs == 2) {
                                                            Echo "<button class='btn btn-warning'><i class='fas fa-virus'></i> Sedang</button>";
                                                        } else if ($rows->kategorihs == 3) {
                                                            Echo "<button class='btn btn-danger'><i class='fas fa-virus'></i> Berat</button>";
                                                        } else if ($rows->kategorihs == 4) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-medkit'></i> Penanganan</button>";
                                                        } else if ($rows->kategorihs == 5) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-heartbeat'></i> Sembuh</button>";
                                                        }  else if ($rows->kategorihs == 6) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-syringe'></i> Vaksin</button>";
                                                        } else if ($rows->kategorihs == 7) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-notes-medical'></i> Lainnya</button>";
                                                        }; ?>
                                                        
                                                    </td>
                                                   
                                                    
                                                    <td>

                                                        <a href="<?php echo site_url('bisnis/detail_recording/'.$rows->kode_recording); ?>"
                                                        class="btn btn-small btn-danger"><i class="fas fa-info-circle"></i> Detail</a>
                                                        
                                                        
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

                    <!-- Content Row -->
                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

           