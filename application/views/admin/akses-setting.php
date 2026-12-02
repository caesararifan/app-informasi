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
                                <!-- <div class="card-header py-3 d-flex flex-row">
                                </div> -->
                                <!-- Card Body -->
                                <div class="card-body">
                               <?= $this->session->flashdata('message'); ?>
                                <div class="table-responsive">

                                <h5>Akses : <?= $akses['role'] ?></h5>
                                    <table  class="table">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Menu</th>
                                                <th>Akses</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                        <?php    
                                            $count = 0;  
                                            foreach($menu as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->menu ?>
                                                    </td>
                                                    
                                                    <td>
                                                        
                                                        <div class="form-check">

                                                        <input class="form-check-input" type="checkbox" <?= check_akses($akses['id'], $rows->id); ?> data-akses="<?= $akses['id']; ?>" data-menu="<?= $rows->id; ?>" >
            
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

            