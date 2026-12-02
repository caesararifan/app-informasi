
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createalamat');?>" enctype="multipart/form-data" />
            
<!-- Content Row -->

<div class="row mt-4 mb-5">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Detail Alamat</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">


        <div class="row">
            <div class="col">
            <div class="row">
                <div class="col-lg">
                    
                <label for="cstm">Data Customer</label>
                
                <table  class="table table-bordered">

                        <thead>
                            <tr>
                                <th>
                                    Nama Customer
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

                                        <input type="hidden" name="id_customer" onfocus="load()" id="id_customer" class="form-control" readonly />

                                        <input type="text" class="form-control" placeholder="Search"  name="nama_customer" onfocus="load()" id="nama_customer" readonly />

                                    </div>

                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="text" name="no_customer" onfocus="load()" id="no_customer" class="form-control" readonly />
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

        <div class="row">

              <div class="col-lg-6">

                 <div class="form-group">
                      <label for="comment">Alamat:</label>
                      <textarea class="form-control" name="alamat_lengkap" rows="4" id="comment"></textarea>
                  </div>

                 <!-- PROVINSI -->
                    <div class="row">
                    <div class="col form-group">
                        <span class="text-xs">Provinsi</span>
                        <select name="provinsi" class="form-control" id="provinsi">
                        <option value="">Pilih Provinsi</option>
                        <?php foreach($provinsi as $prov): ?>
                            <option value="<?= $prov->id ?>"><?= $prov->nama ?></option>
                        <?php endforeach; ?>
                        </select>
                    </div>
                    </div>

                    <!-- KABUPATEN -->
                    <div class="row">
                    <div class="col form-group">
                        <span class="text-xs">Kabupaten</span>
                        <select name="kabupaten" class="form-control" id="kabupaten">
                        <option value="">Pilih Kabupaten</option>
                        </select>
                    </div>
                    </div>

                    <!-- KECAMATAN -->
                    <div class="row">
                    <div class="col form-group">
                        <span class="text-xs">Kecamatan</span>
                        <select name="kecamatan" class="form-control" id="kecamatan">
                        <option value="">Pilih Kecamatan</option>
                        </select>
                    </div>
                    </div>

                    <!-- KELURAHAN -->
                    <div class="row">
                    <div class="col form-group">
                        <span class="text-xs">Kelurahan</span>
                        <select name="kelurahan" class="form-control" id="kelurahan">
                        <option value="">Pilih Kelurahan</option>
                        </select>
                    </div>
                    </div>


                  <div class="form-group">
                  <label for="srt">Kode Pos</label>
                      <input type="text" name="kode_pos" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Link Gmaps</label>
                      <input type="text" name="gmap" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                    <label for="srt">Hari Kirim</label>
                    <select class="form-control" id="sel1" name="tanggal_kirim">

                            <option value="0">Pilih</option>
                            <option value="1">H-7</option>
                            <option value="2">H-6</option>
                            <option value="3">H-5</option>
                            <option value="4">H-4</option>
                            <option value="5">H-3</option>
                            <option value="6">H-2</option>
                            <option value="7">H-1</option>
                            <option value="8">H</option>
                            <option value="9">H+1</option>
                            <option value="10">H+2</option>
                            <option value="11">H+3</option>
                            
                    </select>
                    </div>

                    <div class="form-group">
                    <label for="srt">Sesi Kirim</label>
                    <select class="form-control" id="sel1" name="sesi_kirim">

                            <option value="0">Pilih</option>
                            <option value="1">Sesi 1 (Jam 12 Malam - Jam 12 Siang)</option>
                            <option value="2">Sesi 2 (Jam 12 Siang - Jam 12 Malam)</option>
                            
                    </select>
                    </div>

            

              </div>

              <div class="col-lg-6">

                  <div class="form-group">
                  <label for="srt">Nama Penerima</label>
                      <input type="text" name="nama_penerima" class="form-control" id="srt">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Hp Penerima</label>
                      <input type="text" name="no_penerima" class="form-control" id="srt">
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Penerima 2</label>
                      <input type="text" name="nama_penerima2" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Hp Penerima 2</label>
                      <input type="text" name="no_penerima2" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Penerima 3</label>
                      <input type="text" name="nama_penerima3" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Hp Penerima 3</label>
                      <input type="text" name="no_penerima3" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Sertifikat</label>
                      <input type="text" name="sertifikat" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Keadaan</label>
                  <select class="form-control" id="sel1" name="keadaan">
                    
                        <option>Pilih Kategori</option>
                        <option value="Masuk Truk">Bisa Masuk Truk</option>
                        <option value="Hanya Pickup">Hanya Pickup</option>
                       
                        
                   </select>
                  </div>

                  <div class="form-group">
                      <label for="comment">Catatan:</label>
                      <textarea class="form-control" name="catatan" rows="4" id="comment"></textarea>
                  </div>
                
                 
              </div>

              
              
          </div>

                                
        </div>

        <div class="card-footer text-right">

       
        <button type="reset" class="btn btn-default">Batal</button>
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
                            <h5 class="modal-title">Pilih Customer</h5>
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
                                       
                                            $query = $this->db->query("SELECT * FROM customer ORDER BY id_customer ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->id_customer ?></td>
                                                    <td><?= $data->nama_customer ?></td>
                                                    <td><?= $data->no_customer ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_customer('<?= $data->id_customer ?>', '<?= $data->nama_customer ?>', '<?= $data->no_customer ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                       

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
               

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <script>
                $('#provinsi').change(function() {
                    var id = $(this).val();
                    $.ajax({
                    url: "<?= base_url('admin/get_kabupaten') ?>",
                    method: "POST",
                    data: { id: id },
                    success: function(data) {
                        $('#kabupaten').html(data);
                        $('#kecamatan').html('<option value="">Pilih Kecamatan</option>');
                        $('#kelurahan').html('<option value="">Pilih Kelurahan</option>');
                    }
                    });
                });

                $('#kabupaten').change(function() {
                    var id = $(this).val();
                    $.ajax({
                    url: "<?= base_url('admin/get_kecamatan') ?>",
                    method: "POST",
                    data: { id: id },
                    success: function(data) {
                        $('#kecamatan').html(data);
                        $('#kelurahan').html('<option value="">Pilih Kelurahan</option>');
                    }
                    });
                });

                $('#kecamatan').change(function() {
                    var id = $(this).val();
                    $.ajax({
                    url: "<?= base_url('admin/get_kelurahan') ?>",
                    method: "POST",
                    data: { id: id },
                    success: function(data) {
                        $('#kelurahan').html(data);
                    }
                    });
                });
                </script>
