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
                                <a href="<?= base_url('bisnis/tambahuangkeluar') ?>" class="btn btn-primary">Tambah Uang Keluar</a>
                                
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Keterangan</th>
                                                <!-- <th>Peruntukan</th> -->
                                                <th>Jenis Pengeluaran</th>
                                                <th>Jumlah</th>
                                                <th>Tanggal</th>
                                                <th>Foto Bukti</th>
                                                
                                            </tr>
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

                    <!-- Content Row -->
                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            