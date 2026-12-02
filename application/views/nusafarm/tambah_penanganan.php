<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;">
        <div class="row">

            <div class="col-3">

                <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
                
            </div>

            <div class="col-9 text-left align-items-center d-flex">

                <span class="text-xs d-inline text-black-50">
                <b style="color:#C15C30;" class="h4"><?= $title; ?></b></span>

            </div>
        </div>
    </div>
                <!-- Begin Page Content -->
    <div class="container-fluid mt-3"  style="max-width:600px;margin-bottom:100px;" >

    <form class="user" method="post" action="<?= base_url('nusafarm/createpenanganan'); ?>" enctype="multipart/form-data" />

        <div class="row">
         <div class="col-12  mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data Treatment</b>
                </div>
                <div class="card-body"> 

                <div class="row">
                    <div class="col">
                        <h5>Data Recording</h5>
                    </div>
                </div>
                <div class="row mt-2">
                        <div class="col-4 small">
                            <b>Kode</b>
                        </div>
                        <div class="col-8 small">
                            <?php echo $recording->kode_recording ?>
                            <input type="hidden" name="kode_recording" value="<?php echo $recording->kode_recording ?>">
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4 small">
                            <b>Judul</b>
                        </div>
                        <div class="col-8 small">
                            <?php echo $recording->judul ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4 small">
                        <b>keterangan</b>
                        </div>
                        <div class="col-8 small">
                            <?php echo $recording->keterangan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4 small">
                        <b>Tanggal</b>
                        </div>
                        <div class="col-8 small">
                        <?php echo date('d F Y', strtotime($recording->tgl_recording)); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4 small">
                        <b>Kategori</b>
                        </div>
                        <div class="col-8 small">
                        <?php if ($recording->kategorihs == 1) {
                                   
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-info text-light'> <i class='fas fa-virus'></i> Ringan</span>";

                               } elseif ($recording->kategorihs == 2) {

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-warning text-light'> <i class='fas fa-virus'></i> Sedang</span>";

                               } else if ($recording->kategorihs == 3) {
                                 
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-danger text-light'> <i class='fas fa-virus'></i> Berat</span>";

                               } else if ($recording->kategorihs == 4) { 
                                 
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-medkit'></i> Treatment</span>";

                               } else if ($recording->kategorihs == 5) { 

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-heartbeat'></i> Sembuh</span>";

                               }  else if ($recording->kategorihs == 6) { 

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-syringe'></i> Vaksin</span>";

                               } else if ($recording->kategorihs == 7) { 

                                   echo "<p class='bg-success text-light'> <i class='fas fa-notes-medical'></i> Lainnya</p>";

                               }; ?>
                        </div>
                    </div>
                    <hr class="my-1">

                    <div class="row mt-4">
                        <div class="col">
                            <h5>Data hewan</h5>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-4 small">
                            <b>Kode Unik</b>
                        </div>
                        <div class="col-8 small">
                            <?php echo $recording->kode_unik ?>
                        </div>
                    </div>
                    <hr class="my-1">
                   
                    <div class="row">
                        <div class="col-4 small">
                            <b>Jenis</b>
                        </div>
                        <div class="col-8 small">
                            <?php echo $recording->jenis_produk ?>
                        </div>
                    </div>
                    
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4 small">
                            <b>Target</b>
                        </div>
                        <div class="col-8 small">
                            <?php echo $recording->bobot." Kg"; ?>
                        </div>
                    </div>
                    <hr class="my-1">



                </div>
            </div>



            <div class="row mt-4">
             <div class="col-12  mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Tambah Treatment</b>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-lg">
                            <div>
                                 <div class="form-group">
                                    <label for="usr">Treatment</label>
                                    <input type="text" name="penanganan" class="form-control" id="usr">
                                    <input type="hidden" name="kode_recording" value="<?php echo $recording->kode_recording ?>" class="form-control" id="usr">
                                </div>

                                <div class="form-group">
                                    <label for="comment">Keterangan</label>
                                    <textarea class="form-control" name="detail_penanganan" rows="4" id="comment"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="srt">Tanggal Treatment</label>
                                    <input type="date" name="tgl_penanganan" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="srt" />
                                </div>
                                    
                                
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
         </div>

         </div>


         <div class="row mt-3">
             <div class="col-12 mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Penggunaan Obat</b>
                </div>
                <div class="card-body">

                    
                <table class="table table-bordered" id="tableLoop25">
                    <thead>
                        <tr>
                            <th class="text-center">
                                <button class="btn btn-sm btn-success"  id="BarisBaru25"><i class="fa fa-plus"></i></button></th>
                            <th>Obat</th>
                            <th>Dosis</th>
                        </tr>
                    </thead>

                    <tbody>

                    </tbody>
                
                </table>
                                                

                </div>
            </div>
         </div>

         </div>


         

         <div class="row mt-3">
         <div class="col-12  mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Foto Recording</b>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-lg">
                            <div>
                                    
                                    <span class="small">Image 1</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="imgpenanganan">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>

                                    <span class="small">Image 2</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="imgpenanganan2">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>

                                    <span class="small">Image 3</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="imgpenanganan3">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>


                                    <button style="border-radius:15px;" type="submit" class="btn btn-success btn-block mt-3">
                                        Tambah Recording
                                    </button>
                                    

                             
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
         </div>

         </div>

         
        </div>
        </form>
                                
       
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->


            <div class="modal fade" id="modal-item">
                    <div class="modal-dialog modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title">Pilih Hewan Sakit</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body table-responsive">
                                <table class="table table-bordered table-striped table-sm" id="table1" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <td>Kode Unik</td>
                                            <td>Jenis</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM product ORDER BY kode_unik ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->kode_unik ?></td>
                                                    <td><?= $data->jenis_produk ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_hewan('<?= $data->id_product ?>', '<?= $data->kode_unik ?>', '<?= $data->jenis_produk ?>', '<?= $data->bobot ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                       

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <div id="insert2" class="modal fade">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header">

                    <h4 class="modal-title">Pilih Obat</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                    </div>
                    <div class="modal-body">

                        <select class="js-get-obat-ready form-control" id="obt" name="">

                        </select>

                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-primary" id="selected2">Add</button>
                        <button type="button" data-dismiss="modal" class="btn">Cancel</button>
                    </div>
                    </div>
                </div>
                </div>

               