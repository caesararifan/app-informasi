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

                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalPen">Tambah Investasi</button>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="mytable" class="table table-striped table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Investasi</th>
                                                <th>Nama Mitra</th>
                                                <th>Keterangan</th>
                                                <th>Jumlah</th>
                                                <th>Tanggal</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                            $count = 0;  
                                            foreach($pemasukaninves as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                   
                                                    <td>
                                                        <?= $rows->kode_investasi ?>
                                                    </td>
                                                    <td>
                                                        <?php 

                                                        $idcs = $rows->id_customer;
                                                        
                                                        $user = $this->db->get_where('customer', ['id_customer' => $idcs])->row_array(); 

                                                         echo $user['nama_customer']; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->keterangan_pemasukan ?>
                                                    </td>
                                                    <td>
                                                        <?php  echo "Rp " . number_format($rows->jumlah_pemasukan, 0, ",", "."); ?>
                                                    </td>
                                                    <td>
                                                        <?= date('d F Y', strtotime($rows->tgl_pemasukan));?>
                                                    </td>
                                                    <td>
                                                        <a onclick="deleteConfirm('<?php echo site_url('admin/products/delete/'.$rows->id_pemasukan) ?>')"
                                                        href="#!" class="btn btn-small btn-danger"><i class="fas fa-trash"></i> Hapus</a>
                                                    </td>
                                                </tr>

                                            <?php } ?>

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

                <!-- Modal Add New Investasi -->
                <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Pembayaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>
                    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createpemasukaninves');?>" enctype="multipart/form-data" />
                    <div class="modal-body">

                            <div class="row">
                                <div class="col">
                                <table  class="table">
                        <thead>
                            <tr>
                                <th>
                                    Kode Investasi
                                </th>
                                <th>
                                    Nama Customer
                                </th>
                                <th>Jumlah Investasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="input-group mb-3">

                                        <input type="hidden" name="id_investasi" onfocus="load()" id="id_investasi" class="form-control" readonly />

                                        <input type="text" class="form-control" placeholder="Search"  name="kode_investasi" onfocus="load()" id="kode_investasi" readonly  />
                                        
                                    <div class="input-group-append">
                                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-item" type="button"><i class="fa fa-search"></i></button>
                                    </div>

                                    </div>

                                </td>
                                <td>
                                    <div class="form-group">
                                        <input type="text" name="nama_customer" onfocus="load()" id="nama_customer" class="form-control" readonly />
                                    </div>
                                </td> 
                                <td>
                                <div class="form-group">
                                        <input type="text" name="jumlah_investasi" onfocus="load()" id="jumlah_investasi" class="form-control" readonly />
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Keterangan :</label>
                                        <input type="text" name="keterangan_pemasukan" class="form-control">
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Jumlah Pemasukan :</label>
                                        <input type="text" name="jumlah_pemasukan" class="form-control">
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Tanggal Pemasukan :</label>
                                        <input type="date" name="tgl_pemasukan" class="form-control" id="tgl">
                                    </div> 
                                
                                </div>
                            </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-pembayaran">Save</button>
                    </div>
                    </form>
                    </div>
                </div>
                </div>


                <div class="modal fade" id="modal-item">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title">Pilih Investasi</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body table-responsive">
                                <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <td>Kode Investasi</td>
                                            <td>Nama Customer</td>
                                            <td>Jumlah Investasi</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM investasi JOIN customer ON customer.id_customer = investasi.id_customer ORDER BY id_investasi ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->kode_investasi ?></td>
                                                    <td><?= $data->nama_customer ?></td>
                                                    <td><?php
                                                            echo "Rp " . number_format($data->jumlah_investasi, 0, ",", ".");
                                                         ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_investasi('<?= $data->id_investasi ?>', '<?= $data->kode_investasi ?>', '<?= $data->nama_customer ?>', '<?= 'Rp '.number_format($data->jumlah_investasi, 0, ',', '.') ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                