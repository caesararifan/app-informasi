
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('admin/createdetinvestasi') ?>" method="post" id="SimpanData">
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                <h5 style="color:white;">Detail Investasi</h5>
                    
                </div>
                <!-- Card Body -->
                <div class="card-body">


            
            <div class="row">
                <div class="col-lg">
                
                <table  class="table">
                        <thead>
                            <tr>
                                <th>
                                    Kode Investasi
                                </th>
                                <th>
                                    Nama Customer
                                </th>
                                <th>Jumlah Investasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="input-group mb-3">

                                        <input type="hidden" name="id_investasi" onfocus="load()" id="id_investasi" class="form-control" readonly />

                                        <input type="text" class="form-control" placeholder="Search"  name="kode_investasi" onfocus="load()" id="kode_investasi" readonly  />
                                        
                                    <div class="input-group-append">
                                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-item" type="button"><i class="fa fa-search"></i></button>
                                    </div>

                                    </div>

                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="text" name="nama_customer" onfocus="load()" id="nama_customer" class="form-control" readonly />
                                    </div>
                                </td> 
                                <td>
                                <div class="form-group">
                                        <input type="text" name="jumlah_investasi" onfocus="load()" id="jumlah_investasi" class="form-control" readonly />
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                
                </div>
            </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row mt-4">
        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow ">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                    <h5 style="color:white;">Detail Produk Investasi</h5> 
                </div>
                <!-- Card Body -->
                <div class="card-body">

                <div class="row">
                <div class="col-lg">
                    
                <table class="table table-bordered" id="tableLoop2">
                <thead>
                    <tr>
                        <th class="text-center">
                        <button class="btn btn-sm btn-success"  id="BarisBaru2"><i class="fa fa-plus"></i></button></th>
                        <th>Produk</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Target Bobot</th>
                        <th>Kategori</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                </tbody>
                
                </table>
                                                        
            </div>
        </div>
    </div>

    <div class="card-footer">

        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
        <a href="<?= base_url('admin/investasi') ?>" class="btn btn-default">
                    <i class="fa fa-times"></i> Batal
        </a>
    </div>  

</div>
</form>
<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->


                <div class="modal fade" id="modal-item">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title">Pilih Investasi</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body table-responsive">
                                <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <td>Kode Investasi</td>
                                            <td>Nama Customer</td>
                                            <td>Jumlah Investasi</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM investasi JOIN customer ON customer.id_customer = investasi.id_customer ORDER BY id_investasi ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->kode_investasi ?></td>
                                                    <td><?= $data->nama_customer ?></td>
                                                    <td><?php
                                                            echo "Rp " . number_format($data->jumlah_investasi, 0, ",", ".");
                                                         ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" 
                                                            onclick="pilih_investasi('<?= $data->id_investasi ?>', '<?= $data->kode_investasi ?>', '<?= addslashes($data->nama_customer) ?>', '<?= 'Rp '.number_format($data->jumlah_investasi, 0, ',', '.') ?>')" 
                                                            data-dismiss="modal">
                                                            <i class="fa fa-check"></i> PILIH 
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                       

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="insert" class="modal fade">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header">

                    <h4 class="modal-title">Pilih Produk</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                    </div>
                    <div class="modal-body">
                        <select class="js-get-product form-control" id="prdk" name="">
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-primary" id="selected">Add</button>
                        <button type="button" data-dismiss="modal" class="btn">Cancel</button>
                    </div>
                    </div>
                </div>
                </div>