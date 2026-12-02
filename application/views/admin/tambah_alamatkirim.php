
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createalamatkirim');?>" enctype="multipart/form-data" />
            
<!-- Content Row -->

<div class="row mt-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Penentuan Alamat Kirim Hewan</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">

              <div class="col">

              <div class="form-group">
  <label for="srt">Pilih Customer</label>
  <select class="form-control select2" id="customer" name="id_customer">
        <option value="">Pilih Customer</option>
        <?php foreach($customers as $c): ?>
            <?php
                $hasil = $this->db->get_where('customer', ['id_customer' => $c->id_customer])->row_array();
            ?>
            <option value="<?= $c->id_customer ?>"><?= $hasil['nama_customer'] ?></option>
        <?php endforeach; ?>
  </select>
</div>


                  <div class="form-group">
                  <label for="srt">Pilih Alamat</label>
                  <select id="alamat" name="id_alamat" class="form-control">
                        <option value="">Pilih Alamat</option>
                    </select>
                  </div>

                  <div class="form-group">
                        <label for="srt">Pilih Produk</label>
                        <select id="produk" name="id_product[]" class="form-control" multiple>
                            <option value="">Pilih Produk</option>
                        </select>
                    </div>


                  <!-- view_form.php -->

                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    <script>
                    $(document).ready(function() {
                        $('#customer').select2({
                            placeholder: "Pilih Customer",
                            allowClear: true,
                            width: '100%' // supaya penuh seperti class form-control
                        });

                       
                                    $('#produk').select2({
                    placeholder: "Pilih Produk",
                    allowClear: true,
                    width: '100%'
                });

                  

                        // AJAX: Load Alamat & Produk saat customer berubah
                        $('#customer').change(function(){
                            var id_customer = $(this).val();

                            // Ambil alamat
                            $.ajax({
                                url: '<?= base_url("form/getAlamat") ?>',
                                type: 'POST',
                                data: {id_customer: id_customer},
                                success: function(data){
                                    $('#alamat').html(data);
                                }
                            });

                            // Ambil produk
                            $.ajax({
                                url: '<?= base_url("form/getProduk") ?>',
                                type: 'POST',
                                data: {id_customer: id_customer},
                                success: function(data){
                                    $('#produk').html(data);
                                }
                            });
                        });
                    });
                </script>


                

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

                                <script>
                                    $('#produk').select2({
                    placeholder: "Pilih Produk",
                    allowClear: true,
                    width: '100%'
                });

                    </script>