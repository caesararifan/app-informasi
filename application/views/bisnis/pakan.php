                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Uang Masuk</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo "Rp " . number_format($ttlmasuk, 0, ",", "."); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Uang Keluar</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo "Rp " . number_format($ttlkeluar, 0, ",", "."); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Saldo Keuangan</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php
                                            $ttlsaldo = $ttlmasuk - $ttlkeluar;
                                            echo "Rp " . number_format($ttlsaldo, 0, ",", "."); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Langsung CEO</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php
                                           
                                            echo "Rp " . number_format($ttlceo, 0, ",", "."); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                       

                        <!-- Pending Requests Card Example -->

                    </div>

                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalPen"> Tambah Pakan</button>
                        </div>
                    </div>

                    <!-- Content Row -->

                    <div class="row mt-3">

                        <!-- Area Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Database Pakan</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Sisa Stok</th>
                                        <th scope="col">Prediksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php
                                        $count = 0;  
                                        foreach($datapakan as $key => $rows){ 
                                        $count++;
                                    ?>
                                    <tr>
                                        <td class="text-center"> <?= $count; ?></td>

                                        <td> <?= $rows['nama_pakan'] ?> </td>
                                        <td> Rp <?= $rows['harga_pakan'] ?> /kg</td>

                                        <td> 
                                        <?php
                                            // Mendapatkan jumlah pakan masuk
                                            $this->db->select_sum('jml_pakanmasuk');
                                            $this->db->from('tb_pakanmasuk');
                                            $this->db->where('kode_mitra', $mitra_bisnis['kode_mitra']);
                                            $this->db->where('id_pakan', $rows['id_pakan']);
                                            $query = $this->db->get();

                                            // Mengecek apakah ada hasil
                                            if($query->num_rows() > 0) {

                                                $total_pakanmasuk = $query->row()->jml_pakanmasuk;

                                            } else {

                                                $total_pakanmasuk = 0;

                                            }

                                            $this->db->select_sum('jml_pakankeluar');
                                            $this->db->from('tb_pakankeluar');
                                            $this->db->where('kode_mitra', $mitra_bisnis['kode_mitra']);
                                            $this->db->where('id_pakan', $rows['id_pakan']);
                                            $query = $this->db->get();

                                            // Mengecek apakah ada hasil
                                            if($query->num_rows() > 0) {

                                                $total_pakankeluar = $query->row()->jml_pakankeluar;

                                            } else {

                                                $total_pakankeluar = 0;
                                                
                                            }

                                            // Menampilkan jumlah pakan masuk
                                            $hasil123 = $total_pakanmasuk - $total_pakankeluar;
                                            echo $hasil123;
                                            
                                            ?> </td>
                                        <td>

                                        <?php 

                                        $penggunaan = $this->db->get_where('item_pakanharian', ['id_pakan' => $rows['id_pakan']])->row_array();

                                        if ($hasil123  == NULL) {

                                            echo "Belum Ada Stok";

                                        } elseif ($penggunaan == NULL) {
                                            echo "Belum ada Penggunaan";

                                        } else {

                                            $prediksi = $hasil123 / $penggunaan['jml_harian'];
                                            echo floor($prediksi)." Hari";

                                        }

                                      

                                        
                                        ?>
                                        </td>
                                        
                                    </tr>

                                <?php } ?>
                                        <!-- <tr>
                                            <th scope="row">1</th>
                                            <td>Transport</td>
                                            <td><?php echo "Rp " . number_format($ttltransport, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">2</th>
                                            <td>Konsumsi</td>
                                            <td><?php echo "Rp " . number_format($ttlkonsumsi, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">3</th>
                                            <td>Gaji</td>
                                            <td><?php echo "Rp " . number_format($ttlgaji, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">4</th>
                                            <td>Pakan Sapi</td>
                                            <td><?php echo "Rp " . number_format($ttlpakansapi, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">5</th>
                                            <td>Keperluan Sapi Lainnya</td>
                                            <td><?php echo "Rp " . number_format($ttlkeperluansapi, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr>
                                        
                                        <tr>
                                            <th scope="row">6</th>
                                            <td>Pembangunan</td>
                                            <td><?php echo "Rp " . number_format($ttlpembangunan, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">7</th>
                                            <td>Kantor</td>
                                            <td><?php echo "Rp " . number_format($ttlkantor, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr>
                                        <tr>
                                            <th scope="row">8</th>
                                            <td>Lainnya</td>
                                            <td><?php echo "Rp " . number_format($ttllainnya, 0, ",", "."); ?></td>
                                            <td><a href="" class="btn btn-success"> Detail</a></td>
                                        </tr> -->
                                        
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Revenue Sources</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Dropdown Header:</div>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="myPieChart"></canvas>
                                    </div>
                                    <div class="mt-4 text-center small">
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-primary"></i> Direct
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-success"></i> Social
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-info"></i> Referral
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                                    </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->


<div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Pakan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        
    </div>
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/createpakan');?>" enctype="multipart/form-data" />

    <div class="modal-body">

        <div class="row">
                <div class="col-lg">
                    <div class="form-group">

                        <label for="usr">Nama Pakan :</label>
                        <input type="text" name="nama_pakan" class="form-control">
                    </div>
                </div>
        </div>

        <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">Harga :</label>
                        <input type="text" name="harga_pakan" class="form-control">
                        <input type="hidden" name="kode_mitra" value="<?php echo $mitra_bisnis['kode_mitra'] ?>" >
                    </div> 
                
                </div>
            </div>

    </div>

    
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Tambah </button>
    </div>
    </form>
    </div>
</div>
</div>
