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
                        <div class="col">
                        <?= $this->session->flashdata('message'); ?>
                        </div>
                    </div>

                    <div class="row">
                    

                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                               

                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table">

                                        <thead>

                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Total Tagihan</th>
                                                <th>Total Pembayaran</th>
                                                <th>Sisa</th>
                                                <!-- <th>Aksi</th> -->
                                            </tr>

                                        </thead>
                                        
                                        <tbody>

                                        <?php    
                                            $count = 0;  
                                            $grand_total_sisa = 0; 
                                            foreach($mitrabb as $m){ 
                                            $count++;

                                            $sisa = $m->total_tagihan - $m->total_pembayaran;
                                            $grand_total_sisa += $sisa;

                                            ?>
                                                <tr>
                                                    <td><?= $count; ?></td>
                                                    <td><?= $m->nama_customer ?></td>
                                                    <td><?= number_format($m->total_tagihan) ?></td>
                                                    <td><?= number_format($m->total_pembayaran) ?></td>
                                                    <td><?= number_format($m->total_tagihan - $m->total_pembayaran) ?></td>
                                                    <!-- <td>
                                                        <?php  echo anchor('admin/detail_mitra/' .$m->id_customer,'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                                        <button data-toggle="modal" data-target="#modalShow<?= $m->id_customer; ?>" class="btn btn-danger mr-2">
                                                            <span class="fas fa-eye"></span> Reset
                                                        </button>
                                                    </td> -->
                                                </tr>

                                            <?php } ?>

                                            
                                        </tbody>

                                        <tfoot>
        <tr style="font-weight:bold;">
            <td colspan="3" align="right">Total Sisa Tagihan</td>
            <td><?= number_format($grand_total_sisa) ?></td>
        </tr>
    </tfoot>
                                        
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

           