                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                    
                    </div>

                    <div class="row">

                  

                        
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3 d-flex flex-row">
                                    
                                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalSubMenu">Tambah Sub Menu</button> 
                                
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                <?php if (validation_errors()) : ?>
                                    <div class="alert alert-danger" role="alert"> 
                                        <?= validation_errors(); ?>    
                                    </div>
                                <?php endif; ?>
                                <?= form_error('menu', '<div class="alert alert-danger" role="alert">', '</div>'); ?>
                                <div class="table-responsive">
                                    <table id="table1" class="table">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Sub Menu</th>
                                                <th>Menu</th>
                                                <th>Url</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                        <?php    
                                            $count = 0;  
                                            foreach($subMenu as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->title ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->menu ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->url ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($rows->is_active == 1) {
                                                            echo "<button class='btn btn-sm btn-success'>Aktif</button>";
                                                        } else {
                                                           echo "Tidak Aktif";
                                                        }  ?>
                                                    </td>
                                                    
                                                    <td>

                                                        <a href="<?php echo site_url('admin/edit_timbangan/'.$rows->id) ?>"
                                                        class="btn btn-small btn-primary"><i class="fas fa-edit"></i> Edit</a>

                                                        <?php  echo anchor('admin/hapustimbangan/' .$rows->id,'<button class="btn btn-small btn-danger"><i class="fa fa-info-circle"></i> Hapus</button>')?>
                                                        
                                                        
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
            <div class="modal fade" id="ModalSubMenu" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Menu</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>
                    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/submenu');?>" enctype="multipart/form-data" />

                    <div class="modal-body">


                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Nama Sub Menu :</label>
                                        <input type="text" name="title" class="form-control">
                                    </div> 
                                
                                </div>
                            </div>


                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Master Menu :</label>
                                        <select name="menu_id" id="menu_id" class="form-control">
                                        
                                                <option value=""> Pilih </option>

                                                <?php foreach($menu as $rows) : ?>
                                                <option value="<?= $rows->id; ?>"> <?= $rows->menu; ?> </option>
                                                <?php endforeach; ?>

                                        </select>

                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Url Sub Menu :</label>
                                        <input type="text" name="url" class="form-control">

                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="is_active" id="is_active" checked>
                                            <label class="form-check-label" for="is_active">
                                                Sub Menu Aktif ?
                                            </label>
                                        </div>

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