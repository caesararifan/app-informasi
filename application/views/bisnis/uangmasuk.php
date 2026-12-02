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
                                <a href="<?= base_url('bisnis/tambahuangmasuk') ?>" class="btn btn-primary">Tambah Uang Masuk</a>
                                
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Keterangan</th>
                                                <th>Jenis Pemasukan</th>
                                                <th>Jumlah</th>
                                                <th>Tanggal</th>
                                                <th>Foto Bukti</th>
                                                
                                            </tr>
                                        </thead>

                                        <tbody>
                                        <?php    
                                            $count = 0;  
                                            foreach($uangmasuk as $rows){ 
                                            $count++;
                                            ?>
                                

                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->keterangan ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->jenis_pemasukan ?>
                                                    </td>
                                                   
                                                    <td>
                                                       
                                                        <?php
                                                            echo "Rp " . number_format($rows->jumlah_pemasukan, 0, ",", ".");
                                                         ?>
                                                    </td>
                                                    <td>
                                                        <?= date('d F Y', strtotime($rows->tgl_pemasukan));?>
                                                    </td>
                                                    <td>

                                                    <p>
  
                                                        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample<?php echo $rows->id_uangmasuk; ?>" aria-expanded="false" aria-controls="collapseExample">
                                                        <i class="fas fa-image"></i>  Foto Bukti
                                                        </button>
                                                        </p>
                                                        <div class="collapse" id="collapseExample<?php echo $rows->id_uangmasuk; ?>">
                                                            
                                                                <img class="card-img-top" src="<?= base_url('assets/img/buktitransfer/' . $rows->img_pemasukan ); ?>" alt='Card image cap'>
                                                            
                                                        </div>
                                                        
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

                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Data Penimbangan</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>
                    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createtimbangan');?>" enctype="multipart/form-data" />

                    <div class="modal-body">


                    <div class="row">
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label for="usr">Bulan :</label>
                                        <select class="form-control bulan" id="sel1" name="bulan">
                                            <option>Pilih</option>
                                            <option>Januari</option>
                                            <option>Februari</option>
                                            <option>Maret</option>
                                            <option>April</option>
                                            <option>Mei</option>
                                            <option>Juni</option>
                                            <option>Juli</option>
                                            <option>Agustus</option>
                                            <option>September</option>
                                            <option>Oktober</option>
                                            <option>November</option>
                                            <option>Desember</option>
                                        </select>
                                    </div>
                                </div>
                        </div>

                        
                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Data Produk :</label>
                                        <select class="js-get-product form-control id" id="cstm" name="id_product">
                                    
                                        </select>

                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Bobot Timbangan :</label>
                                        <input type="text" name="bobot_timbangan" class="form-control bobot">
                                    </div> 
                                
                                </div>
                            </div>
                    </div>

                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Tambah </button>
                    </div>
                    </form>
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