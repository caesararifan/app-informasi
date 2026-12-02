
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('bisnis/createdokumen') ?>" method="post" id="SimpanData" enctype="multipart/form-data" />

    <!-- Content Row -->

<div class="row mt-4 mb-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Data Dokumen</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">
            <div class="col">

            <label for="cstm">Data Customer :</label>
                    <div class="form-group">

                        <select class="js-get-cs form-control id" id="cstm" name="id_customer">
                                        
                        </select>

                    </div> 

            </div>
        </div>

            <div class="row">

                <div class="col">

                
                    <div class="form-group">

                        <label for="cstm">Nama Dokumen :</label>
                            <input type="text" name="nama_dokumen" class="form-control jumlah">
                    </div>

                    <div class="form-group">
                        <label for="comment">Deskripsi :</label>
                        <textarea class="form-control" name="deskripsi" rows="5" id="keterangan"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="comment">File Dokumen :</label>
                        <input type="file" name="file_dokumen" class="form-control jumlah" size="20">
                    </div>

                    <div class="form-group">
                    <label for="usr">Kategori :</label>
                            <select class="form-control" name="kategori">
                                <option value=""> Pilih Kategori </option>
                                <option value="1">Tabungan Qurban</option>
                                <option value="2">Investasi</option>
                            </select>
                    </div>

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
</div>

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