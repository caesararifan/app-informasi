                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <img src="<?= base_url('assets/img/faspay.png'); ?>" alt="Faspay Logo" style="height:32px;">
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Summary -->
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <div class="row w-100">
                                        <div class="col-md-4 mb-2 mb-md-0">
                                            <div class="card border-left-primary shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Estimasi Saldo Faspay</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                        <?php
                                                        $dana_total = 0;
                                                        foreach($pembayaran as $rows){
                                                            $dana_total += $rows->jumlah;
                                                        }
                                                        echo "Rp " . number_format($dana_total, 0, ",", ".");
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-2 mb-md-0">
                                            <div class="card border-left-success shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Dana Diterima</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                        <?php
                                                        echo "Rp " . number_format($total_dana_diterima, 0, ",", ".");
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card border-left-warning shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Dana Pending</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                        <?php
                                                        echo "Rp " . number_format($total_dana_pending, 0, ",", ".");
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table table-striped table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Customer</th>
                                                <th>Jumlah</th>
                                                <th>Keterangan</th>
                                                <th>tanggal</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                            $count = 0;  
                                            foreach($pembayaran as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->nama_customer ?>
                                                    </td>
                                                   
                                                    <td>
                                                        <?php
                                                            echo "Rp " . number_format($rows->jumlah, 0, ",", ".");
                                                         ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->keterangan ?>
                                                    </td>
                                                    <td>
                                                        <?php echo date('d F Y', strtotime($rows->tgl_pembayaran)); ?>
                                                        
                                                    </td>
                                                    <td>
                                                        <?php if ( $rows->status == 1) {

                                                            echo  "Diterima";
                                                            
                                                        } elseif ($rows->status == 4) {
                                                            echo "Pending";
                                                        } else {
                                                            echo "Ditolak";
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php  echo anchor('admin/detail_pembayaran_faspay/' .$rows->id_pembayaran,'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                                        <!-- <a href="<?php echo site_url('admin/products/edit/'.$rows->id_pembayaran) ?>"
                                                        class="btn btn-small btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                                        <a onclick="deleteConfirm('<?php echo site_url('admin/products/delete/'.$rows->id_pembayaran) ?>')"
                                                        href="#!" class="btn btn-small btn-danger"><i class="fas fa-trash"></i> Hapus</a> -->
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

            <!-- Modal Add New Product -->
            <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-dialog-scrollable modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Pembayaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>
                    <div class="modal-body">

                    <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Data Customer :</label>
                                        <select class="js-get-cs form-control id" id="cstm" name="id_customer">
                                    
                                        </select>

                                    </div> 
                                
                                </div>
                            </div>

                        <div class="row">
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label for="usr">Rekening :</label>
                                        <select class="form-control rekening" name="rekening">
                                            <option value=""> Pilih </option>
                                            <option value="BCA">BCA : 6750408956 An Nanang Sugiarto</option>
                                            <option value="BRI">BRI : 117301000283563 An Nanang Sugiarto</option>
                                            <option value="BNI">BNI : 1639712904 An Nanang Sugiarto</option>
                                        </select>
                                    </div>
                                </div>
                        </div>


                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Jumlah Bayar :</label>
                                        <input type="text" name="jumlah" class="form-control jumlah">
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Keterangan :</label>
                                        <input type="text" name="keterangan" class="form-control ket">

                                    </div> 
                                
                                </div>
                            </div>

                            <!-- <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Bukti Transfer :</label>
                                        <input type="File" name="bukti_transfer" class="form-control bukti">
                                        <input type="hidden" name="status" value="1" class="form-control status">

                                    </div> 
                                
                                </div>
                            </div> -->

                    </div>

                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-pembayaran">Save</button>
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

                