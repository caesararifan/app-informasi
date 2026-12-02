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
                                <a href="<?= base_url('admin/investasi_add') ?>" class="btn btn-primary">Tambah Investasi</a><a href="<?= base_url('admin/investasi_detail') ?>" class="btn btn-primary ml-2">Tambah Detail Investasi</a>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table table-striped table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode Investasi</th>
                                                <th>Customer</th>
                                                <th>Jumlah</th>
                                                
                                                <th>tanggal</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                            $count = 0;  
                                            foreach($investasi as $rows){ 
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
                                                        <?= $rows->nama_customer ?>
                                                    </td>
                                                   
                                                    <td>
                                                        <?php
                                                            echo "Rp " . number_format($rows->jumlah_investasi, 0, ",", ".");
                                                         ?>
                                                    </td>
                                                    
                                                    <td>
                                                        <?= date('d F Y', strtotime($rows->tgl_investasi));?>
                                                    </td>
                                                    <td>
                                                        <?php if ( $rows->status == 1) {

                                                            echo  "Diterima";
                                                            
                                                        } elseif ($rows->status == 2) {
                                                            echo "Pending";
                                                        } else {
                                                            echo "Ditolak";
                                                        } ?>
                                                    </td>
                                                    <td>
                                                        <?php  echo anchor('admin/detail_investasi/' .$rows->id_investasi,'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                                        <!-- <a href="<?php echo site_url('admin/products/edit/'.$rows->id_investasi) ?>"
                                                        class="btn btn-small btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                                        <a onclick="deleteConfirm('<?php echo site_url('admin/products/delete/'.$rows->id_investasi) ?>')"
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
                    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createinvestasi');?>" enctype="multipart/form-data" />
                    <div class="modal-body">

                        <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm"> Kode Investasi :</label>
                                        <?php

                                        echo "<input type='text' name='kode_investasi' class='form-control' value='".$noinvestasi ."' readonly />";

                                        ?>
                                    </div> 
                                
                                </div>
                        </div>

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
                                        <label for="usr">Metode Pembayaran :</label>
                                        <select class="form-control rekening" name="metode">
                                            <option value=""> Pilih </option>
                                            <option value="BCA">BCA : 6750408956 An Nanang Sugiarto</option>
                                            <option value="BRI">BRI : 117301000283563 An Nanang Sugiarto</option>
                                            <option value="BNI">BNI : 1639712904 An Nanang Sugiarto</option>
                                            <option value="Cash">Cash Datang Ke Kandang Nusaqu</option>
                                        </select>
                                    </div>
                                    
                                </div>
                        </div>


                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Jumlah Investasi :</label>
                                        <input type="text" name="jumlah_investasi" class="form-control">
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Tanggal Investasi :</label>
                                        <input type="date" name="tgl_investasi" class="form-control" id="tgl">
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Keterangan :</label>
                                        <textarea class="form-control" name="keterangan" rows="5" id="keterangan"></textarea>
                                        <input type="hidden" name="status" value="2" class="form-control status">

                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                         <div class="form-group">
                                            <label for="comment">Bukti Pembayaran :</label>
                                            <input type="file" name="bukti_investasi" class="form-control jumlah" size="20">
                                            <input type="hidden" name="status" value="1" class="form-control status">
                                        </div>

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
                    </form>
                    </div>
                </div>
                </div>

                