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
                            <a href="<?= base_url('bisnis/tambahpakanharian') ?>" class="btn btn-primary">Tambah Pakan Harian</a>
                        </div>
                    </div>

                    <!-- Content Row -->

                    <div class="row mt-3">

                        <!-- Area Chart -->
                        <div class="col">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">pakan harian</h6>
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <!-- Chat GPT -->
                                    <table class="table table-striped text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th class="text-left" scope="col">Nama</th>
                                            <?php
                                            // Gather all unique 'id_pakan' for the header
                                            $unique_pakan_ids = [];

                                            foreach ($pakanharian as $rows5) {
                                                $this->db->select('*');
                                                $this->db->from('item_pakanharian');
                                                $this->db->where('id_pakanharian', $rows5['id_pakanharian']);
                                                $query2 = $this->db->get()->result_array();

                                                foreach ($query2 as $rows2) {
                                                    $unique_pakan_ids[$rows2['id_pakan']] = true; // Using an associative array to keep unique IDs
                                                }
                                            }

                                            // Generate header columns based on unique pakan IDs
                                            foreach (array_keys($unique_pakan_ids) as $id_pakan) {
                                                $namapakan = $this->db->get_where('tb_pakan', ['id_pakan' => $id_pakan])->row_array();
                                                echo '<th scope="col">' . $namapakan['nama_pakan'] . '</th>';
                                            }
                                            ?>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $count = 0;  
                                        // Initialize an array to store total usage for each pakan
                                        $total_per_item = array_fill_keys(array_keys($unique_pakan_ids), 0);
                                        
                                        foreach ($pakanharian as $rows) { 
                                            $count++;
                                            ?>
                                            <tr>
                                                <td><?= $count; ?></td>
                                                <td class="text-left"><?= $rows['nama_pakanharian']; ?></td>

                                                <?php
                                                // Initialize an array to store jml_harian for each unique id_pakan
                                                $jml_harian = [];

                                                $this->db->select('*');
                                                $this->db->from('item_pakanharian');
                                                $this->db->where('id_pakanharian', $rows['id_pakanharian']);
                                                $query2 = $this->db->get()->result_array();

                                                foreach ($query2 as $rows3) {
                                                    $usage = $rows3['jml_harian'];
                                                    $jml_harian[$rows3['id_pakan']] = $usage;
                                                    $total_per_item[$rows3['id_pakan']] += $usage; // Accumulate total usage per item
                                                }

                                                // Output jml_harian based on the unique pakan IDs
                                                foreach (array_keys($unique_pakan_ids) as $id_pakan) {
                                                    echo '<td>' . ($jml_harian[$id_pakan] ?? 0) . ' Kg</td>'; // Default to 0 if no usage
                                                }
                                                ?>
                                                <td><?php  echo anchor('bisnis/detailpakanharian/' .$rows['id_pakanharian'],'<button class="btn btn-success"><i class="fa fa-info-circle"></i></button>')?>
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

