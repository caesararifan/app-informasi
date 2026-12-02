
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('bisnis/create') ?>" method="post" id="SimpanData">
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div style="background:orange;" class="card-header">
                <span style="color:white;font-size:20px;">Detail Pemesanan</span>
                    
                </div>
                <!-- Card Body -->
                <div class="card-body">

                <div class="row">
                    <!-- <div class="col-lg-6">
                        <div class="form-group">
                            <label for="usr">Invoice :</label>
                            <input type="text" name="invoice" readonly class="form-control inv" id="usr" value="<?= $invoice; ?>" />
                        </div>
                    </div> -->

                    <div class="col-lg">
                    <div class="form-group">
                            <label for="usr">Tanggal :</label>
                            <input type="date" name="tgl_inv" class="form-control" id="usr">
                        </div>
                    </div>

                </div>

            
                <div class="row">
                <div class="col-lg">
                <label for="cstm">Data Customer :</label>
                
                <table  class="table table-bordered">
                        <thead>
                            <tr class="text-black-50">
                                <td >
                                    Kode Customer
                                </td>
                                <td>
                                    Nama Customer
                                </td>
                                <td class="text-center">
                                    Cari
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="input-group mb-3">

                                        <input type="hidden" name="id_customer" onfocus="load()" id="id_customer" class="form-control" readonly />

                                        <input type="text" class="form-control" placeholder="Search"  name="kode_mitra" onfocus="load()" id="kode_mitra" readonly  />
                                        
                                    <!-- <div class="input-group-append">
                                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-item" type="button"><i class="fa fa-search"></i></button>
                                    </div> -->

                                    </div>

                                </td>
                                <td>
                                    <div class="form-group">

                                        <input type="text" name="nama_customer" onfocus="load()" id="nama_customer" class="form-control" readonly />

                                    </div>
                                </td>
                                <td class="text-center">
                                <button class="btn btn-success" data-toggle="modal" data-target="#modal-item" type="button"><i class="fa fa-search"></i></button>
                                </td>     
                            </tr>
                        </tbody>
                    </table>
                    
                
                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                <label for="cstm">Data Rerseller :</label>
                
                <table  class="table table-bordered">
                        <thead>
                            <tr>
                                <th>
                                    Nama Rerseller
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

                                        <input type="hidden" name="id_reseller" onfocus="load()" id="id_reseller" class="form-control" readonly />

                                        <input type="text" class="form-control" placeholder="Search"  name="nama_reseller" onfocus="load()" id="nama_reseller" readonly  />
                                        
                                    <div class="input-group-append">
                                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-itemreseller" type="button"><i class="fa fa-search"></i></button>
                                    </div>

                                    </div>

                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="text" name="no_reseller" onfocus="load()" id="no_reseller" class="form-control" readonly />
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


<!-- <div class="row mt-4">


<div class="col-xl col-lg">
    <div class="card shadow ">
       
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Detail Pengiriman</h5>
            
        </div>
       
        <div class="card-body">

        <div class="row">

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="usr">Nama Penerima</label>
                      <input type="text" name="nama_penerima" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                  <label for="srt">No Penerima</label>
                      <input type="text" name="kontak_penerima" class="form-control" id="srt">
                  </div>

                  <div class="form-group">
                  <label for="srt">Tanggal Kirim</label>
                      <input type="date" name="tanggal_kirim" class="form-control" id="usr">
                  </div>

              </div>

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="comment">Alamat Pengiriman:</label>
                      <textarea class="form-control" name="alamat" rows="4" id="comment"></textarea>
                  </div>

                  <div class="form-group">
                  <label for="srt">Nama Sertifikat</label>
                      <input type="text" name="nama_sertifikat" class="form-control" id="srt">
                  </div>

              </div>
              
          </div>
                                
        </div>
    </div> -->

    <div class="row mt-4 mb-5">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div style="background:orange;" class="card-header">
        <h5 style="color:white;font-size:20px;">Detail produk</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">
        <div class="col-lg">
            
        <table class="table table-bordered" id="tableLoop">
          <thead>
              <tr>
                  <th class="text-center">
                    <button class="btn btn-sm btn-success"  id="BarisBaru"><i class="fa fa-plus"></i></button></th>
                  <th>Produk</th>
                  <th>Target Bobot</th>
                  <th>Harga</th>
              </tr>
          </thead>

          <tbody>

          </tbody>
          
        </table>
                                                
        </div>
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
                                            <td>Kode Customer</td>
                                            <td>Nama Customer</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM customer ORDER BY id_customer ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->kode_mitra ?></td>
                                                    <td><?= $data->nama_customer ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_akun('<?= $data->id_customer ?>', '<?= $data->kode_mitra ?>', '<?= $data->nama_customer ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                       

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal fade" id="modal-itemreseller">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title">Pilih Reseller</h5>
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
                                       
                                            $query = $this->db->query("SELECT * FROM reseller ORDER BY id_reseller ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->nama_reseller ?></td>
                                                    <td><?= $data->no_reseller ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_reseller('<?= $data->id_reseller ?>', '<?= $data->nama_reseller ?>', '<?= $data->no_reseller ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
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