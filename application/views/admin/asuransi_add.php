
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('admin/createasuransi') ?>" method="post" enctype="multipart/form-data" />
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                    <h5 style="color:white;">Detail Asuransi</h5>
                </div>

                <!-- Card Body -->
                <div class="card-body">

                <div class="row">

                    <div class="col">
                        <div class="form-group">
                            <label for="usr">Tanggal :</label>
                            <input type="date" name="tgl_asuransi" class="form-control" id="usr">
                        </div>
                    </div>

                </div>

            
                <div class="row">
                    <div class="col-lg">
                    <label for="cstm">Data Customer :</label>
                    
                    <table  class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>
                                        Nama Customer
                                    </th>
                                    <th>
                                        No Telfon
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="input-group mb-3">

                                            <input type="hidden" name="id_customer" onfocus="load()" id="id_customer" class="form-control" readonly />

                                            <input type="text" class="form-control" placeholder="Search"  name="nama_customer" onfocus="load()" id="nama_customer" readonly  />
                                            
                                        <div class="input-group-append">
                                            <button class="btn btn-success" data-toggle="modal" data-target="#modal-item" type="button"><i class="fa fa-search"></i></button>
                                        </div>

                                        </div>

                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <input type="text" name="no_customer" onfocus="load()" id="no_customer" class="form-control" readonly />
                                        </div>
                                    </td>     
                                </tr>
                            </tbody>
                        </table>
                        
                    
                    </div>
                </div>

                <div class="row">

                    <div class="col">
                        <div class="form-group">
                            <label for="comment">Jumlah Asuransi :</label>
                            <input type="text" name="jumlah_asuransi" class="form-control">
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col">
                        <div class="form-group">
                            <label for="comment">Bukti Asuransi :</label>
                            <input type="file" name="bukti_asuransi" class="form-control jumlah" size="20">
                        </div>
                    </div>

                </div>



                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->

    <div class="row mt-4 mb-5">

    <!-- Area Chart -->
    <div class="col-xl col-lg">
        <div class="card shadow ">
            <!-- Card Header - Dropdown -->
            <div class="card-header bg-gradient-primary">

                <h5 style="color:white;">Sapi Asuransi</h5>
                
            </div>
            <!-- Card Body -->
            <div class="card-body">

            <div class="row">
            <div class="col-lg">
                
            <table class="table table-bordered" id="tableLoop4">
            <thead>
                <tr>
                    <th class="text-center">
                        <button class="btn btn-sm btn-success"  id="BarisBaru4"><i class="fa fa-plus"></i></button></th>
                    <th>Produk</th>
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
            <button type="reset" class="btn btn-default">Batal</button>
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
                            <h5 class="modal-title">Pilih Customer</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body table-responsive">
                                <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <td>Nama Customer</td>
                                            <td>No Telfon</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM customer ORDER BY id_customer ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->nama_customer ?></td>
                                                    <td><?= $data->no_customer ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_akun('<?= $data->id_customer ?>', '<?= $data->nama_customer ?>', '<?= $data->no_customer ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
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