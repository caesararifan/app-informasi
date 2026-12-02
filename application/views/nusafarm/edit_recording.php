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

        <div class="row">
         <div class="col-12  mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
                <div class="card-body"> 

                <form action="<?= base_url('nusafarm/updaterecording/'.$recording->kode_recording) ?>" method="post" enctype="multipart/form-data">

                <h3>Data Hewan</h3>
                <?= $this->session->flashdata('message'); ?>

               <?php 
                                                                    
                                    $this->db->select('*');
                                    $this->db->from('product');
                                    $this->db->join('recording','recording.id_product = product.id_product');
                                    $this->db->where('recording.kode_recording', $recording->kode_recording);
                                    $query2 = $this->db->get()->row_array();
                                    
                                    ?>

                <div class="row mt-3">
                    <div class="col">

                    <div class="card shadow" style="background:white;border-radius:15px;">

                    <div class="card-body">

                    <div class="row">

                   
                        <div class="col-7">

                    

                        <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                            <img style="border-radius:15px;" width="100%"  src="<?= base_url('assets/img/fotoproduct/' . $query2['foto1'] )?>" alt="Card image cap">
                            </div>
                            <div class="carousel-item">
                            <img style="border-radius:15px;" width="100%" src="<?= base_url('assets/img/fotoproduct/' . $query2['foto2'])?>" alt="Card image cap">
                            </div>
                            <div class="carousel-item">
                            <img style="border-radius:15px;" width="100%" src="<?= base_url('assets/img/fotoproduct/' . $query2['foto3'])?>" alt="Card image cap">
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                        
                        </div>
                       
                        </div>
                        <div class="col-5">
                                <span class="small text-black-50">Kode Unik</span><br>
                                <span style="font-size:20px;" onfocus="load()" id="kode_unik"><b><?= $query2['kode_unik']?></b></span> <br>
                                
                                <!-- <hr class="my-2" style="border:1px solid orange;"> -->
                                <span class="small text-black-50">Jenis</span><br>
                                
                                <span><?= $query2['jenis_produk']?></span> <br>

                                <span class="small text-black-50">Target</span><br>
                                
                                <span><?= $query2['bobot']?> Kg</span> <br>
            
                            </div>
                

                    </div>

                    </div>
                    

                    </div>

             

                    </div>

                    


                    </div>

                </div>
            </div>



            <div class="row mt-4">
         <div class="col-12  mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
                <div class="card-body">
                <div class="row">
                        <div class="col-lg">
                            <div>

                                <h3>Detail Recording</h3>
                                <div class="form-group">
                                        <label for="usr">Judul</label>
                                        <input type="text" name="judul" value="<?= $recording->judul ?>" class="form-control" id="usr">
                                    </div>

                                    <div class="form-group">
                                        <label for="comment">Keterangan</label>
                                        <textarea class="form-control" name="keterangan" rows="4" id="comment"><?= $recording->keterangan ?></textarea>
                                    </div>

                                    <div class="form-group">
                                    <label for="srt">Tanggal Recording</label>
                                        <input type="date" name="tgl_recording" value="<?= $recording->tgl_recording ?>" class="form-control" id="srt" />
                                    </div>

                                    <div class="form-group">
                                    <label for="srt">Kategori Recording</label>
                                    <select class="form-control" id="sel1" name="kategorihs">

                                            <option value="<?= $recording->kategorihs ?>"><?php
                                            
                                            if ($recording->kategorihs == 1) {

                                                echo "Sakit Ringan";

                                            } else if ($recording->kategorihs == 2) {

                                                echo "Sakit Sedang";

                                            } else if ($recording->kategorihs == 3) {

                                                echo "Sakit Berat";

                                            } else if ($recording->kategorihs == 4) {

                                                echo "Penanganan";

                                            } else if ($recording->kategorihs == 3) {

                                                echo "Sakit Berat";

                                            } else if ($recording->kategorihs == 6) {

                                                echo "Vaksin";

                                            }  else if ($recording->kategorihs == 7) {

                                                echo "Lainnya";
                                            }

                                            $recording->kategorihs ?></option>

                                            <option value="1">Sakit Ringan</option>
                                            <option value="2">Sakit Sedang</option>
                                            <option value="3">Sakit Berat</option>
                                            <option value="6">Vaksin</option>
                                            <option value="7">Lainnya</option>

                                    </select>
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
             <div class="card-header">
                Foto Recording
             </div>
                <div class="card-body">
                    
                <div class="row">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs1)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs3)?>" alt="Card image cap">
                        </div>
                    </div>
                
                <div class="row mt-3">
                        <div class="col-lg">
                            <div>
                                    
                                    <span class="small">Image 1</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="foto1">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>

                                    <span class="small">Image 2</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="foto2">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>

                                    <span class="small">Image 3</span>

                                    <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="foto3">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                    </div>


                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block mt-3">
                                        Tambah Recording
                                    </button>
                                    

                                </form>
                                
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
         </div>

         </div>

         
        </div>

       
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