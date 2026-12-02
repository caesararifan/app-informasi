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

                                    <a href="<?= base_url('admin/tambah_driver') ?>" class="btn btn-primary">Tambah Driver</a>

                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table table-striped table-bordered">

                                      
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Driver</th>
                                                <th>Nama</th>
                                                <th>No Driver</th>
                                                <th>Plat Nomor</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                            $count = 0;  
                                            foreach($driver as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows['kode_driver'] ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows['nama_driver'] ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows['no_driver'] ?>
                                                    </td>
                                                   
                                                    <td>
                                                    <?= $rows['plat_nomor'] ?>
                                                    </td>
                                                   
                                                    <td>
                                                        <a href="<?= base_url('admin/detaildriver/' . $rows['id_driver']) ?>" class="btn btn-small btn-success mb-1"><i class="fa fa-info-circle"></i> Detail</a>
                                                        <a href="<?= base_url('admin/edit_driver/' . $rows['id_driver']) ?>" class="btn btn-small btn-warning mb-1"><i class="fa fa-edit"></i> Edit</a>
                                                        <a href="<?= base_url('admin/hapus_driver/' . $rows['id_driver']) ?>" class="btn btn-small btn-danger mb-1 btn-hapus"><i class="fa fa-trash"></i> Hapus</a>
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