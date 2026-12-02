
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createproduct');?>" enctype="multipart/form-data" />
            
<!-- Content Row -->

<div class="row mt-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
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
                    <label for="srt">Posisi Kandang</label>

                    <select class="form-control" id="sel1" name="posisi_kandang">
                            <option value="">Pilih</option>
                            <?php foreach ($mitrabisnis as $item): ?>
                                    <option value="<?= $item->id_mitra; ?>"><?= $item->nama_mitra; ?></option>
                            <?php endforeach; ?>
                    </select>
                    </div>

            
              </div>

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="comment">Deskripsi Produk:</label>
                      <textarea class="form-control" name="deskripsi_produk" rows="4" id="comment"></textarea>
                  </div>

                  <div class="form-group">
                  <label for="srt">Tanggal Masuk</label>
                      <input type="date" name="tgl_masuk" class="form-control" id="srt">
                  </div>

                  <div class="form-group">
                  <label for="srt">Bobot</label>
                      <input type="text" name="bobot" class="form-control" id="usr">
                  </div>
                  
                    <div class="form-group">
                        <label for="srt">Status</label>
                            <select class="form-control" id="sel1" name="status_produk">
                                    <option value="2">ready</option>
                                    <option value="1">sold</option>
        
                            </select>
                    </div>

                  <div class="form-group">
                  <label for="srt">Kategori</label>
                  <select class="form-control" id="sel1" name="kategori">
                    
                        <option>Pilih Kategori</option>
                        <option value="1">Premium</option>
                        <option value="2">Medium</option>
                        <option value="3">Ekonomis</option>
                        <option value="5">Bali</option>
                        <option value="4">Kambing/Domba</option>
                        
                   </select>
                  </div>

                  <div class="form-group">
                  <label for="srt">Sumber</label>
                  <select class="form-control" id="sel1" name="sumber">
                        <option>Pilih Sumber</option>
                        <option value="1">nusaQu</option>
                        <option value="2">Mandiri</option>
                   </select>
                  </div>

                  <div class="form-group">
                  <label for="srt">Nomor Kandang</label>
                      <input type="text" name="no_kandang" class="form-control" id="usr">
                  </div>
                 
              </div>

              
              
          </div>

          <div class="row">
            <div class="col">
            <div class="row">
                <div class="col-lg">
                    
                <label for="cstm">Data Mitra Bisnis :</label>
                
                <table  class="table table-bordered">

                        <thead>
                            <tr>
                                <th>
                                    Nama Mitra Bisnis
                                </th>
                                <th>
                                    No Telfon
                                </th>
                                <th>
                                    Cari
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="input-group mb-3">

                                        <input type="text" name="kode_mitra" onfocus="load()" id="kode_mitra" class="form-control" readonly />

                                        <input type="text" class="form-control" placeholder="Search"  name="nama_mitra" onfocus="load()" id="nama_mitra" readonly  />
                                        
                                   

                                    </div>

                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="text" name="no_mitra" onfocus="load()" id="no_mitra" class="form-control" readonly />
                                    </div>
                                </td>   
                                <td> <button class="btn btn-success" data-toggle="modal" data-target="#modal-item" type="button"><i class="fa fa-search"></i></button></td>  
                            </tr>
                        </tbody>
                    </table>
                    
                
                </div>
            </div>
            </div>
          </div>
                                
        </div>
    </div>

    <div class="row mt-4">


<div class="col-xl col-lg">
    <div class="card shadow ">
       
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Detail Pengiriman</h5>
            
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