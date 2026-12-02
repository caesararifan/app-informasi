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

    <form class="user" method="post" action="<?= base_url('nusafarm/createevaluasi'); ?>" enctype="multipart/form-data" />

        <div class="row">
         <div class="col-12  mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data Treatment</b>
                </div>
                <div class="card-body"> 

              
                    <div class="row">
                        <div class="col-4">
                            Kode Treatment
                        </div>
                        <div class="col-8">
                            <?php echo $evaluasi->kode_penanganan ?>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            Judul
                        </div>
                        <div class="col-8">
                            <?php echo $evaluasi->penanganan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                        keterangan
                        </div>
                        <div class="col-8">
                            <?php echo $evaluasi->detail_penanganan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                        Tanggal
                        </div>
                        <div class="col-8">
                        <?php echo date('d F Y', strtotime($evaluasi->tgl_penanganan)); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    
                   
                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Foto Treatment</b></span>
                        </div>
                    </div>
                    <div class="row mt-2 mb-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $evaluasi->img_penanganan)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $evaluasi->img_penanganan2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $evaluasi->img_penanganan3)?>" alt="Card image cap">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Obat Treatment</b></span>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <table class="table table-sm table-bordered">
                                <thead class=" thead-dark">
                                    <tr>
                                    
                                    <th scope="col">Merk</th>
                                    <th scope="col">Dosis</th>
                                    
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                                                    
                                    $this->db->select('*');
                                    $this->db->from('item_penanganan');
                                    $this->db->join('tb_obat','tb_obat.id_obat = item_penanganan.id_obat');
                                    $this->db->where('item_penanganan.kode_penanganan', $evaluasi->kode_penanganan);
                                    $query2 = $this->db->get();

                                    foreach ($query2->result() as $data) { ?>
                                        
                                            <?php if ($data != NULL) { ?>
                                                <tr>

                                                <td><?= $data->merk ?></td>
                                                <td><?= $data->dosis ?></td>
                                            </tr>

                                           <?php } else { ?>

                                            <tr>
                                           
                                                <td><?php echo "Belum ada Data Obat"; ?></td>
                                                <td><?= "Belum ada Data Obat" ?></td>
                                           </tr>
                                        
                                    <?php }} ?>
                                
                                </tbody>
                                </table>
                        </div>
                    </div>





                </div>
            </div>



            <div class="row mt-4">
             <div class="col-12  mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Evaluasi Treatment</b>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-lg">
                            <div>
                                 <div class="form-group">
                                    <label for="usr">Evaluasi</label>
                                    <input type="text" name="judul_evaluasi" class="form-control" id="usr">
                                    <input type="hidden" name="kode_penanganan" value="<?php echo $evaluasi->kode_penanganan ?>" class="form-control" id="usr">
                                </div>

                                <div class="form-group">
                                    <label for="comment">Keterangan</label>
                                    <textarea class="form-control" name="keterangan_evaluasi" rows="4" id="comment"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="srt">Tanggal Evaluasi</label>
                                    <input type="date" name="tgl_evaluasi" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="srt" />
                                </div>
                                    
                                
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
         </div>

         </div>


         

         <div class="row mt-3">
         <div class="col-12  mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Foto Evaluasi</b>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-lg">
                            <div>
                                    
                                    <span class="small">Image 1</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="fotoeval1">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>

                                    <span class="small">Image 2</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="fotoeval2">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>

                                    <span class="small">Image 3</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="fotoeval3">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>


                                    <button style="border-radius:15px;" type="submit" class="btn btn-success btn-block mt-3">
                                        Tambah Evaluasi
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


           