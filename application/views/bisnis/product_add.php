
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/createproduct');?>" enctype="multipart/form-data" />
            
<!-- Content Row -->

<div class="row mt-4 mb-5">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div style="background:orange;" class="card-header">
        <h5 style="color:white;">Detail Produk</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="usr">Kode Unik</label>
                      <input type="text" name="kode_unik" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Produk</label>
                      <input type="text" name="nama_produk" class="form-control" id="srt">
                      <input type="hidden" name="kode_mitra" value="<?php echo $auth_mitrabisnis['kode_mitra']; ?>" class="form-control" id="srt">
                  </div>

                  <div class="form-group">
                  <label for="srt">Jenis Produk</label>
                      <input type="text" name="jenis_produk" class="form-control" id="usr">
                      <input type="hidden" readonly name="status_produk" class="form-control" value="2" id="usr" />
                  </div>

                  <div class="form-group">
                  <label for="srt">Harga Beli</label>
                      <input type="text" name="harga_beli" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Harga Jual</label>
                      <input type="text" name="harga_jual" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Link Video</label>
                      <input type="text" name="link_video" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Tanggal Masuk</label>
                      <input type="date" name="tgl_masuk" class="form-control" id="srt">
                  </div>

                  <!-- <div class="form-group">
                  <label for="srt">Lama Rawatan</label>
                  <select class="form-control" id="sel1" name="lama_rawatan">
                        <option>Pilih Lama Rawatan</option>
                        <option value="1">1 Bulan</option>
                        <option value="2">2 Bulan</option>
                        <option value="3">3 Bulan</option>
                        <option value="4">4 Bulan</option>
                        <option value="5">5 Bulan</option>
                        <option value="6">6 Bulan</option>
                        <option value="7">7 Bulan</option>
                        <option value="8">8 Bulan</option>
                        <option value="9">9 Bulan</option>
                        <option value="10">10 Bulan</option>
                        <option value="11">11 Bulan</option>
                        <option value="12">12 Bulan</option>
                        
                   </select>
                  </div> -->

              </div>

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="comment">Deskripsi Produk:</label>
                      <textarea class="form-control" name="deskripsi_produk" rows="4" id="comment"></textarea>
                  </div>

                 

                  <div class="form-group">
                  <label for="srt">Bobot</label>
                      <input type="text" name="bobot" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Kategori</label>
                  <select class="form-control" id="sel1" name="kategori">
                        <option>Pilih Kategori</option>
                        <option value="1">Premium</option>
                        <option value="2">Medium</option>
                        <option value="3">Ekonomis</option>
                   </select>
                  </div>

                  <!-- <div class="form-group">
                  <label for="srt">Kategori Pakan</label>
                  <select class="form-control" id="sel1" name="kategori_pakan">
                        <option>Pilih Kategori</option>
                        <option value="1">Premium A</option>
                        <option value="2">Premium B</option>
                        <option value="3">Medium A Lokal</option>
                        <option value="4">Medium A Silang</option>
                        <option value="5">Medium B Lokal</option>
                        <option value="6">Medium B Silang</option>
                        <option value="7">Ekonomis A Lokal</option>
                        <option value="8">Ekonomis A Silang</option>
                        <option value="9">Ekonomis B Lokal</option>
                        <option value="10">Ekonomis B Silang</option>
                        <option value="11">Pedet Lokal</option>
                        <option value="12">Pedet Silang</option>
                        
                   </select>
                  </div> -->

                  <div class="form-group">
                  <label for="srt">Sumber</label>
                  <select class="form-control" id="sel1" name="sumber">
                        <option>Pilih Sumber</option>
                        <option value="1">nusaQu</option>
                        <option value="2">Mandiri</option>
                   </select>
                  </div>

                 

              </div>
              
          </div>
                                
        </div>
    </div>

    <div class="row mt-4">


<div class="col-xl col-lg">
    <div class="card shadow ">
       
        <div style="background:orange;" class="card-header">
        <h5 style="color:white;">Foto Produk</h5>
            
        </div>
       
        <div class="card-body">

        <span class="small">Image 1</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto1">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        <span class="small">Image 2</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto2">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        <span class="small">Image 3</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto3">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>
        
    
        </div>

<div class="card-footer text-right">

        
        <button type="reset" class="btn btn-default">Batal</button>
        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Simpan</button>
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