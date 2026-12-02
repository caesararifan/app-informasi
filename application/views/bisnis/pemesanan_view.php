
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        
                    </div>

                    <!-- Content Row -->

                    <div class="row">
                        
                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <a href="<?= base_url('bisnis/pemesanan_add') ?>" class="btn btn-primary">Tambah Pesanan</a>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table">

                                        <thead>
                                            <tr>
                                                <th>Invoice</th>
                                                <th>Nama Customer</th>
                                                <th>Tanggal Pesan</th>
                                                <th>Nama Reseller</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                        <?php      
                                        foreach($pemesanan as $rows){ 
                                        ?>
                                            <tr>
                                                <td>
                                                    <?= $rows->invoice ?>
                                                </td>
                                                <td>
                                                    <?= $rows->nama_customer ?>
                                                </td>

                                               

                                                <td>
                                                <?= date('d F Y', strtotime($rows->tanggal_pesan));?>
                                                </td>

                                               

                                               
                                                <td>

                                                 <?php

                                                $idres = $rows->id_reseller;
                                                $query = $this->db->get_where('reseller', ['id_reseller' => $idres ])->result(); ?>


                                                <?php foreach($query as $sm) : ?>
                                                <?php if ($sm != null) {
                                                    
                                                    echo $sm->nama_reseller;
                                                
                                                } 

                                                    ?>
                                                    
                    
                                                <?php endforeach; ?>

                                                </td>

                                                <td>
                                                <?php  echo anchor('bisnis/invoice/' .$rows->invoice,'<button class="btn btn-success"><i class="fa fa-print"></i> Invoice</button>')?>

                                                <a href="<?php echo site_url('admin/products/edit/'.$rows->id_pemesanan) ?>"
											    class="btn btn-small btn-primary"><i class="fas fa-info-circle"></i> Detail</a>
                                                
                                                </td>
                                            </tr>

                                        <?php }?>

                                        </tbody>
                                        
                                    </table>

                                </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Modal Add New Product -->
            <div class="modal fade" id="ModalAdd" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Pesanan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>
                    <div class="modal-body">

                        <div class="card">
                            <div class="card-header">Detail</div>
                            <div class="card-body">

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="usr">Invoice :</label>
                                        <input type="text" name="invoice" readonly class="form-control inv" id="usr" value="<?= $invoice; ?>" />
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                <div class="form-group">
                                        <label for="usr">Tanggal :</label>
                                        <input type="date" class="form-control" id="usr">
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
                        </div>
                    </div>

                        <div class="card mt-3">
                            <div class="card-header">Pengiriman</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">

                                        <div class="form-group">
                                            <label for="usr">Nama Penerima</label>
                                            <input type="text" class="form-control" id="usr">
                                        </div>

                                        <div class="form-group">
                                        <label for="srt">No Penerima</label>
                                            <input type="text" class="form-control" id="srt">
                                        </div>

                                        <div class="form-group">
                                        <label for="srt">Tanggal Kirim</label>
                                            <input type="date" class="form-control" id="usr">
                                        </div>

                                    </div>

                                    <div class="col-lg-6">

                                        <div class="form-group">
                                            <label for="comment">Alamat Pengiriman:</label>
                                            <textarea class="form-control" rows="4" id="comment"></textarea>
                                        </div>

                                        <div class="form-group">
                                        <label for="srt">Nama Sertifikat</label>
                                            <input type="text" class="form-control" id="srt">
                                        </div>

                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        

                        <div class="card mt-3">
                            <div class="card-header">Detail Produk</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg">
                                        
                                    <table class="table table-bordered" id="tableLoop">
                                      <thead>
                                          <tr>
                                              <th class="text-center">
                                                <button class="btn btn-sm btn-success"  id="BarisBaru"><i class="fa fa-plus"></i></button></th>
                                              <th>Produk</th>
                                              <th>Harga</th>
                                          </tr>
                                      </thead>

                                      <tbody>

                                      </tbody>
                                      
                                    </table>

                                    <!-- <table  class="table table-bordered table-hover table-striped" id="product_table">
                                        <thead>
                                            <tr>
                                                <th width="5%">
                                                    <a href="#" class="btn btn-success btn-sm btn-block btn-xs add-row" title="Tambah Baris"><span class="fa fa-plus" aria-hidden="true"></span></a>
                                                </th>
                                                <th width="80%">
                                                    Produk
                                                </th>
                                                <th>
                                                    Harga
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <a href="#" class="btn btn-danger btn-sm btn-block btn-xs delete-row" title="Hapus Baris"><span class="fa fa-times" aria-hidden="true"></span></a>
                                                </td>
                                                <td>
                                                    <div class="input-group">
                                                            <input type="text" class="form-control form-group item-input id_product" name="id_product[]" readonly />
                                                            <input type="text" class="form-control form-group item-input nama_produk" name="product" readonly />
                                                        <div class="input-group-append">
                                                            <button class="btn btn-success item-select" type="button"><i class="fa fa-search"></i></button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <input type="text" name="harga_item[]" class="form-control harga">
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>

                                    </table> -->
                                    </div>
                                    
                                </div>
                            </div>
                        </div>                     
                    </div>

                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-pemesanan">Save</button>
                    </div>

                    </div>
                </div>
                </div>

                <!-- Modal Edit Product -->
                <div class="modal fade" id="ModalEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Product</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <div class="form-group">
                            <label for="input1">Kode Unik Produk</label>
                            <input type="text" name="kode_unik" class="form-control kode_edit" id="input1" placeholder="Kode Unik">
                        </div>
                        <div class="form-group">
                            <label for="input2">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control nama_edit" id="input2" placeholder="Nama Produk">
                        </div>
                        <div class="form-group">
                            <label for="input3">Jenis Produk</label>
                            <input type="text" name="jenis_produk" class="form-control jenis_edit" id="input3" placeholder="Jenis Produk">
                        </div>
                        <div class="form-group">
                            <label for="input7">Status Produk</label>
                            <input type="text" name="status_produk" class="form-control status_edit" id="input7" placeholder="status Produk">
                        </div>
                        <div class="form-group">
                            <label for="input4">Target Bobot</label>
                            <input type="text" name="target_bobot" class="form-control bobot_edit" id="input4" placeholder="Target Bobot">
                        </div>
                        <div class="form-group">
                            <label for="input5">Harga Beli</label>
                            <input type="text" name="harga_beli" class="form-control beli_edit" id="input5" placeholder="Harga Beli">
                        </div>
                        <div class="form-group">
                            <label for="input6">Harga Jual</label>
                            <input type="text" name="harga_jual" class="form-control jual_edit" id="input6" placeholder="Harga Jual">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id_product" class="id_edit">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-edit">Edit</button>
                    </div>
                    </div>
                </div>
                </div>

                <!-- Modal Delete Product -->
                <div class="modal fade" id="ModalDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Delete Product</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Anda yakin mau menghapus data ini?
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id_product" class="id_product">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                        <button type="button" class="btn btn-primary btn-delete">Yes</button>
                    </div>
                    </div>
                </div>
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