
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createdriver');?>" enctype="multipart/form-data" />
            
<!-- Content Row -->

<div class="row mt-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Detail</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="usr">Nama</label>
                      <input type="text" name="nama_driver" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Hp</label>
                      <input type="text" name="no_driver" class="form-control" id="srt">
                  </div>

                 

                

              </div>
                <div class="col-lg-6">

                 

                  <div class="form-group">
                  <label for="srt">Plat Nomor</label>
                      <input type="text" name="plat_nomor" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Password</label>
                      <input type="text" name="password_driver" class="form-control" id="usr">
                  </div>

                

              </div>

        </div>

</div>
</div>

    <div class="row mt-4">


<div class="col-xl col-lg">
    <div class="card shadow ">
       
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Foto</h5>
            
        </div>
       
        <div class="card-body">

        <span class="small">Foto Driver</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto_driver">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        <span class="small">Foto KTP</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto_ktp">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        
        
    
        </div>

<div class="card-footer text-right">

        <button type="reset" class="btn btn-default"><a href="<?= base_url('admin/driver/')?>"></a> Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
        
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
                            <h5 class="modal-title">Pilih mitra</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body table-responsive">
                                <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <td>Kode Mitra</td>
                                            <td>Nama Mitra</td>
                                            <td>No Telfon</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM mitra_bisnis ORDER BY id_mitra ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->kode_mitra ?></td>
                                                    <td><?= $data->nama_mitra ?></td>
                                                    <td><?= $data->no_mitra ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_mbisnis('<?= $data->kode_mitra ?>', '<?= $data->nama_mitra ?>', '<?= $data->no_mitra ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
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