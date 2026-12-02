                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->

                    <div class="row">
                        <div class="col">
                        <?= $this->session->flashdata('message'); ?>
                        </div>
                    </div>

                    <div class="row">
                    

                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                
                               

                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table">

                                        <thead>

                                            <tr>
                                                <th>No</th>
                                               
                                                <th>Nama</th>
                                                <th>Tagihan</th>
                                                <th>Uang Masuk</th>
                                                <th>Kekurangan</th>
                                                <th>Aksi</th>
                                            </tr>

                                        </thead>
                                        
                                        <tbody>

                                        <?php    
                                            $count = 0;  
                                            foreach($mitra as $rows){ 
                                            $count++;

                                            $mitra = $this->db->get_where('pemesanan', ['id_customer' => $rows->id_customer])->row_array();

                                            if ($mitra > 1) { ?>
                                            
                                                <tr>
                                                    <td><?= $count; ?></td>
                                                    
                                                    <td><?= $rows->nama_customer ?></td>
                                                    <td>
                                                        <?php 

                                                            $this->db->select_sum('harga_jual');
                                                            $this->db->from('item_product');
                                                            $this->db->join('product','item_product.id_product = product.id_product');
                                                            $this->db->where('item_product.id_customer', $rows->id_customer);
                                                            $query = $this->db->get()->row()->harga_jual;

                                                            echo "Rp " . number_format($query, 0, ",", ".");
                                                            
                                                        
                                                        ?>
                                                    </td>
                                                    <td><?php 

                                                           
                                                                $this->db->select_sum('jumlah');
                                                                $this->db->from('pembayaran');
                                                                $this->db->where('pembayaran.id_customer', $rows->id_customer);
                                                                $this->db->where('pembayaran.status', 1);
                                                                $query2 = $this->db->get()->row()->jumlah;

                                                                echo "Rp " . number_format($query2, 0, ",", ".");
                                                        
                                                        ?></td>

                                                         <td><?php 

                                                           
                                                                $tagihan = $query;
                                                                $pembayaran = $query2;

                                                                $totalsemua = $query - $query2;

                                                                if ($totalsemua == 0) {
                                                                    echo "<span class='p-1' style='background-color:green;color:white;'>LUNAS</span>";

                                                                }else {


                                                                echo "Rp " . number_format($totalsemua, 0, ",", ".");
                                                                }

                                                        
                                                        ?></td>
                                                  
                                                    <td>
                                                        <?php  echo anchor('admin/detail_pembayaran/' .$rows->id_customer,'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                                        <!-- <a href="<?php echo site_url('admin/products/edit/'.$rows->id_customer) ?>"
                                                        class="btn btn-small btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                                        <a onclick="deleteConfirm('<?php echo site_url('admin/products/delete/'.$rows->id_customer) ?>')"
                                                        href="#!" class="btn btn-small btn-danger"><i class="fas fa-trash"></i> Hapus</a> -->
                                                    </td>
                                                </tr>

                                            <?php }} ?>

                                            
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
            <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Mitra</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>

                    <form method="post" action="<?php echo base_url('admin/createmitra');?>">
                    <div class="modal-body">

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Kode Mitra :</label>
                                        <input type="text" name="kode_mitra" class="form-control kode" readonly value="<?= $kode_mitra; ?>">

                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Nama :</label>
                                        <input type="text" name="nama_customer" id="nama" class="form-control nama">

                                    </div> 
                                
                                </div>
                            </div>
                            

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">No HP / WA :</label>
                                        <input type="text" name="no_customer" class="form-control no">
                                        
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Email :</label>
                                        <input type="email" name="email_customer" class="form-control no">
                                        
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Alamat Mitra :</label>
                                        <textarea class="form-control alamat" name="alamat" rows="5" id="alamat"></textarea>
                                        <input type="hidden" name="password" class="form-control password" value="<?= $password; ?>">

                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                <button type="button" class="btn btn-block btn-secondary" id="copy">Copy</button>
                                
                                <textarea id="copytext" style="width:100%;height:320px;" readonly />
                               
Selamat Datang Di nusaQu

Terima Kasih Sudah Menjadi Mitra Kami
Silahkan Login Ke Website Member Area Anda

Link Login : https://app.nusaqu.id/

Untuk Login :
No HP / Email Yang Di Daftarkan
Password : <?= $password; ?> 

Terima Kasih              
                                </textarea>
                                </div>
                            </div>


                    </div>
            
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-mitra">Save</button>
                    </div>

                    </form>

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

               