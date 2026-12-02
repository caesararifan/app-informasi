
    <!-- Begin Page Content -->
<div class="container-fluid">
        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-5">
        <h1 class="h3 mb-0 text-gray-800">Data <?= $title; ?></h1>
            <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
        </div>

        <div class="row text-center">
            <div class="col">
                <h3>Total Asuransi</h1>
                <h3><?php echo "Rp " . number_format($ttlasuransi, 0, ",", "."); ?></h3>
            </div>
            <div class="col">
                <h3>Total Insiden</h1>
                <h3><?php echo "Rp " . number_format($ttlinsiden, 0, ",", "."); ?></h3>
            </div>
            <div class="col">
                <h3>Sisa Asuransi</h1>
                <?php $total = $ttlasuransi - $ttlinsiden; ?>
                <h3><?php echo "Rp " . number_format($total, 0, ",", "."); ?></h3>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col">
                <h3>Asuransi</h3>
            </div>
        </div>
        <!-- Content Row -->
        <div class="row mt-2">
            
            <!-- Area Chart -->
            <div class="col-xl col-lg">
                <div class="card shadow mb-4">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <a href="<?= base_url('admin/asuransi_add') ?>" class="btn btn-primary">Tambah Asuransi</a>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                    <div class="table-responsive">
                        <table id="table1" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Asuransi</th>
                                    <th>Nama Customer</th>
                                    <th>Tanggal Asuransi</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $no = 0;
                            foreach($asuransi as $rows){ 
                                $no++
                            ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <?= $rows->kode_asuransi ?>
                                    </td>
                                    <td>
                                        <?= $rows->nama_customer ?>
                                    </td>
                                    <td>
                                        <?= $rows->tgl_asuransi ?>
                                    </td>
                                    <td>
                                    <?php  echo anchor('asuransi/invoice/' .$rows->kode_asuransi,'<button class="btn btn-success"><i class="fa fa-print"></i> Detail Asuransi</button>')?>
                                    <a href="<?php echo site_url('admin/products/edit/'.$rows->id_asuransi) ?>"
								    class="btn btn-small btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                    <a onclick="deleteConfirm('<?php echo site_url('admin/products/delete/'.$rows->id_asuransi) ?>')"
                                    href="#!" class="btn btn-small btn-danger"><i class="fas fa-trash"></i> Hapus</a>
                                    </td>
                                </tr>
                            <?php }?>
                            </tbody>
                            
                        </table>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <h3>Insiden</h3>
            </div>
        </div>
        <!-- Content Row -->
        <div class="row mt-2">
            
            <!-- Area Chart -->
            <div class="col-xl col-lg">
                <div class="card shadow mb-4">
                    <!-- Card Header - Dropdown -->
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <a href="<?= base_url('admin/insiden_add') ?>" class="btn btn-primary">Tambah Insiden</a>
                    </div>
                    <!-- Card Body -->
                    <div class="card-body">
                    <div class="table-responsive">
                        <table id="mytable" class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Insiden</th>
                                    <th>Kode unik</th>
                                    <th>Tanggal Insiden</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            $no = 0;
                            foreach($insiden as $rows){ 
                                $no++
                            ?>
                                <tr>
                                    <td><?= $no ?></td>
                                    <td>
                                        <?= $rows->kode_insiden ?>
                                    </td>
                                    <td>
                                        <?= $rows->kode_unik ?>
                                    </td>
                                    <td>
                                        <?= $rows->tgl_insiden ?>
                                    </td>
                                    <td>
                                    <?php  echo anchor('asuransi/invoice/' .$rows->id_insiden,'<button class="btn btn-success"><i class="fa fa-print"></i> Detail Insiden</button>')?>
                                    <a href="<?php echo site_url('admin/products/edit/'.$rows->id_insiden) ?>"
								    class="btn btn-small btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                    <a onclick="deleteConfirm('<?php echo site_url('admin/products/delete/'.$rows->id_insiden) ?>')"
                                    href="#!" class="btn btn-small btn-danger"><i class="fas fa-trash"></i> Hapus</a>
                                    </td>
                                </tr>
                            <?php }?>
                            </tbody>
                            
                        </table>
                    </div>
                    </div>
                </div>
            </div>
        </div>
       
    </div>
    <!-- /.container-fluid -->
</div>
<!-- End of Main Content -->