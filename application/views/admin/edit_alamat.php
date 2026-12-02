
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/update_alamat');?>" enctype="multipart/form-data" />
            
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
                  <div class="form-group">
                  <label for="srt">Customer</label>

                      <input type="hidden" name="id_customer" value="<?= $alamat->id_customer; ?>" class="form-control" id="usr">
                      <input type="hidden" name="id_alamat" value="<?= $alamat->id_alamat; ?>" class="form-control" id="usr">


                      <input type="text" name="customer" class="form-control" Value="<?php $idcs = $alamat->id_customer;
                      $customer = $this->db->get_where('customer', ['id_customer' => $idcs])->row();echo $customer->nama_customer ?>
                      " id="usr" readonly/>
                  </div>

            </div>
          </div>

        <div class="row">

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="comment">Alamat:</label>
                      <textarea class="form-control" name="alamat" rows="4" id="comment"><?= $alamat->alamat_lengkap; ?></textarea>
                  </div>

                 <!-- PROVINSI -->
                    <div class="row">
                    <div class="col form-group">
                        <span class="text-xs">Provinsi</span>
                    
                         <select name="provinsi" class="form-control" id="provinsi">

                                <?php $query2 = $this->db->get_where('wilayah_provinsi', ['id' => $alamat->provinsi])->row_array(); ?>
                                
                                <option value="<?php if ($query2 == null) {
                                    echo "";
                                } else {

                                    echo $query2['id'];

                                }; ?>"><?php if ($query2 == null) {
                                    echo "Pilih Provinsi";
                                } else {

                                    echo $query2['nama'];

                                }; ?></option>
                            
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
                        <select name="kota" class="form-control" id="kabupaten">
                            <?php $query3 = $this->db->get_where('wilayah_kabupaten', ['id' => $alamat->kota])->row_array(); ?>
                                
                                <option value="<?php if ($query3 == null) {
                                    echo "";
                                } else {

                                    echo $query3['id'];

                                }; ?>"><?php if ($query3 == null) {
                                    echo " Pilih Kabupaten";
                                } else {

                                    echo $query3['nama'];

                                }; ?></option>
                              
                            </select>
                        </select>
                    </div>
                    </div>

                    <!-- KECAMATAN -->
                    <div class="row">
                    <div class="col form-group">
                        <span class="text-xs">Kecamatan</span>

                         <select name="kecamatan" class="form-control" id="kecamatan">

                            <?php $query4 = $this->db->get_where('wilayah_kecamatan', ['id' => $alamat->kecamatan])->row_array(); ?>
                                
                                <option value="<?php if ($query4 == null) {
                                    echo "";
                                } else {

                                    echo $query4['id'];

                                }; ?>"><?php if ($query4 == null) {
                                    echo " Pilih Kecamatan";
                                } else {

                                    echo $query4['nama'];

                                }; ?></option>
                    
                            </select>

                        </select>
                    </div>
                    </div>

                    <!-- KELURAHAN -->
                    <div class="row">
                    <div class="col form-group">
                        <span class="text-xs">Kelurahan</span>
                        <select name="kelurahan" class="form-control" id="kelurahan">
                            <?php $query5 = $this->db->get_where('wilayah_desa', ['id' => $alamat->kelurahan])->row_array(); ?>
                                
                                <option value="<?php if ($query5 == null) {
                                    echo "";
                                } else {

                                    echo $query5['id'];

                                }; ?>"><?php if ($query5 == null) {
                                    echo " Pilih Kelurahan";
                                } else {

                                    echo $query5['nama'];

                                }; ?></option>
    
                            </select>
                    </div>
                    </div>


                  <div class="form-group">
                  <label for="srt">Kode Pos</label>
                      <input type="text" name="kode_pos" value="<?= $alamat->kode_pos; ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Link Gmaps</label>
                      <input type="text" name="gmap" value="<?= $alamat->gmap; ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                    <label for="srt">Hari Kirim</label>
                    <select class="form-control" id="sel1" name="tanggal_kirim">

                    <option value="<?php if ($alamat == null) {
                                echo "";
                            } else {
                                echo $alamat->tanggal_kirim;
                            }; ?>">
                            
                            <?php 

                            if ( $alamat == null ) {
                                echo "Pilih Hari";
                            } else if ($alamat->tanggal_kirim == null) {
                                echo "Pilih Hari";
                            } else {
                                if ( $alamat->tanggal_kirim == 1) {

                                    echo "H-7";
    
                                 } elseif ( $alamat->tanggal_kirim == 2) {
    
                                    echo "H-6";
    
                                 } elseif ( $alamat->tanggal_kirim == 3) {
    
                                    echo "H-5";
    
                                 } elseif ( $alamat->tanggal_kirim == 4) {
    
                                    echo "H-4";
    
                                 } elseif ( $alamat->tanggal_kirim == 5) {
    
                                    echo "H-3";
    
                                 } elseif ( $alamat->tanggal_kirim == 6) {
    
                                    echo "H-2";
    
                                 } elseif ( $alamat->tanggal_kirim == 7) {
    
                                    echo "H-1";
    
                                 } elseif ( $alamat->tanggal_kirim == 8) {
    
                                    echo "H";
    
                                 } elseif ( $alamat->tanggal_kirim == 9) {
    
                                    echo "H+1";
    
                                 } elseif ( $alamat->tanggal_kirim == 10) {
    
                                    echo "H+2";
    
                                 } elseif ( $alamat->tanggal_kirim == 11) {
    
                                    echo "H+3";

                                 } else {
    
                                    echo "Pilih Hari";
    
                                 }
                            }

                              ?></option>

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

                            <option value="<?php if ($alamat == null) {
                                echo "";
                            } else {
                                echo $alamat->sesi_kirim;
                            }; ?>">

                                                        
                            <?php 

                            if ($alamat == null) {
                                echo "Pilih Sesi";
                            } elseif ($alamat->sesi_kirim == null) {
                                echo "Pilih Hari";
                            } else {
                                
                                if ( $alamat->sesi_kirim == 1) {

                                    echo "Sesi 1 (Jam 12 Malam - Jam 12 Siang)";
    
                                 } elseif ( $alamat->sesi_kirim == 2) {
    
                                    echo "Sesi 2 (Jam 12 Siang - Jam 12 Malam)";
    
                                 } else {
    
                                    echo "Pilih Sesi";
    
                                 }
                            }

                              ?></option>

                            <option value="0">Pilih</option>
                            <option value="1">Sesi 1 (Jam 12 Malam - Jam 12 Siang)</option>
                            <option value="2">Sesi 2 (Jam 12 Siang - Jam 12 Malam)</option>
                            
                    </select>
                    </div>

            

              </div>

              <div class="col-lg-6">

                  <div class="form-group">
                  <label for="srt">Nama Penerima</label>
                      <input type="text" name="nama_penerima" value="<?= $alamat->nama_penerima; ?>" class="form-control" id="srt">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Hp Penerima</label>
                      <input type="text" name="no_penerima" value="<?= $alamat->no_penerima; ?>" class="form-control" id="srt">
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Penerima 2</label>
                      <input type="text" name="nama_penerima2" value="<?= $alamat->nama_penerima2; ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Hp Penerima 2</label>
                      <input type="text" name="no_penerima2"  value="<?= $alamat->no_penerima2; ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Penerima 3</label>
                      <input type="text" name="nama_penerima3" value="<?= $alamat->nama_penerima3; ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Hp Penerima 3</label>
                      <input type="text" name="no_penerima3"  value="<?= $alamat->no_penerima3; ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Sertifikat</label>
                      <input type="text" name="sertifikat"  value="<?= $alamat->sertifikat; ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">Keadaan</label>
                  <select class="form-control" id="sel1" name="keadaan">

                        <option value="<?php if ($alamat == null) {
                                echo "";
                            } else {
                                echo $alamat->keadaan;
                            }; ?>">

                                                        
                            <?php 

                            if ($alamat == null) {
                                echo "Pilih ";
                            } elseif ($alamat->keadaan == null) {
                                echo "Pilih";
                            } else {
                                
                                echo $alamat->keadaan;
                            }

                              ?></option>
                    
                        <option>Pilih Kategori</option>
                        <option value="Masuk Truk">Bisa Masuk Truk</option>
                        <option value="Masuk Pickup">Bisa Masuk Pickup</option>
                       
                        
                   </select>
                  </div>

                  <div class="form-group">
                      <label for="comment">Catatan:</label>
                      <textarea class="form-control" name="catatan" rows="4" id="comment"><?= $alamat->catatan; ?></textarea>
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
