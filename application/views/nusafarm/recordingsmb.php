    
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
 <div class="container-fluid" style="max-width:600px;">

 <div class="row mt-3">
    <div class="col">
    <form style="width:100%;" action="<?php echo base_url('nusafarm/search') ?>" method="get">

        <div class="input-group">

        <input type="text" class="form-control" name="keyword" style="border-radius:10px;" placeholder="Cari Recording" aria-label="Cari Produk">
        <div class="input-group-append ">
            <button class="btn ml-2" type="submit" style="background-color:#FBB600;border-radius:10px;color:white;"><i class="fas fa-search"></i></button>
        </div>


        </div>
        </form>

    </div>
 </div>

 <div class="row mt-3">
        <div class="col">
        <?php echo " <a style='text-decoration:none;' href='".site_url('nusafarm/recording')."'> "; ?>
        <button class="btn btn-sm" style="background:orange;color:white;border-radius:10px;"><i class="fas fa-angle-double-left"></i> Kembali</button>
        <?php echo "</a>"; ?>
        <span style="font-size:16px;margin-left:10px;"><b>  Menampilkan Kategori : Sembuh</b></span>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="shadow">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Jumlah Sakit</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="mt-1">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                <?= $jmlrecordingsakit ?> Ekor


                                </b></span>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>

    
        <div class="col">
             <div style="background:white;border-radius:15px;" class="shadow">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Sembuh</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="mt-1">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                <?= $jmlrecordingsembuh ?> Ekor

                                </b></span>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>

    </div>

    <div class="row mt-4">
        <div class="col">
            <a href="<?= base_url('nusafarm/tambah_recording') ?>" style="border-radius:15px;background:#FBB600;color:white;" class="btn" ><i class="fas fa-plus-circle"></i> Tambah Recording</a>
        </div>
    </div>
 
    

      <div class="row mt-3">

     <?php      
     if ($recording == null) {

        echo "<div class='col text-center mt-2'>Belum Ada Data Recording</div>";
 
    } else {
        
     foreach($recording as $rows){ 
     ?>
         <div class="col-12 mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
           
             <div class="card-body">

             <div class="row">
                     <div class="col-7">
                         <span style="color:#FBB600;font-size:20px;" class="card-title"><?php echo $rows->kode_recording ?></span>
                     </div>
                     <div class="col-5 text-center">
                     <?php if ($rows->kategorihs == 1) {
                                   
                                   echo "<button style='border-radius:15px;' class='btn btn-block btn-sm bg-info text-light'> <i class='fas fa-virus'></i> Ringan</button>";

                               } elseif ($rows->kategorihs == 2) {

                                   echo "<button style='border-radius:15px;' class='btn btn-block btn-sm bg-warning text-light'> <i class='fas fa-virus'></i> Sedang</button>";

                               } else if ($rows->kategorihs == 3) {
                                 
                                   echo "<button style='border-radius:15px;' class='btn btn-block btn-sm bg-danger text-light'> <i class='fas fa-virus'></i> Berat</button>";

                               } else if ($rows->kategorihs == 4) { 
                                 
                                   echo "<button style='border-radius:15px;' class='btn btn-block btn-sm bg-success text-light'> <i class='fas fa-medkit'></i> Treatment</button>";

                               } else if ($rows->kategorihs == 5) { 

                                   echo "<button style='border-radius:15px;' class='btn btn-block btn-sm bg-success text-light'> <i class='fas fa-heartbeat'></i> Sembuh</button>";

                               }  else if ($rows->kategorihs == 6) { 

                                   echo "<button style='border-radius:15px;' class='btn btn-block btn-sm bg-success text-light'> <i class='fas fa-syringe'></i> Vaksin</button>";

                               } else if ($rows->kategorihs == 7) { 

                                   echo "<p class='bg-success text-light'> <i class='fas fa-notes-medical'></i> Lainnya</p>";

                               }; ?>
                     </div>
                    
                 </div>

                 <div class="row mt-1">
                    <div class="col">
                    <span class=""> 
                        
                    <b><?= $rows->kode_unik ?> </b>
                    
                    <?= $rows->judul ?></span>

                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                    <span class=""><?= $rows->keterangan ?></span>
                    </div>
                 </div>

                 <div class="row mt-2">
                     <div class="col ">
                         <span class="text-black-50 text-xs"><?php echo date('d F Y', strtotime($rows->tgl_recording)); ?></span>
                     </div>
                    
                 </div>
                 <div class="row">
                   
                 </div>

                 <div class="row mt-2">
                    <div class="col-lg" >
                        <div style="border-radius:15px;" class="card">
                            <a class="btn btn-block" style="border-radius:15px;border:1px solid #FBB600;color:#FBB600;" data-toggle="collapse" href="#collapseExample<?php echo $rows->id_recording ?>" role="button" aria-expanded="false" aria-controls="collapseExample<?php echo $rows->id_recording ?>">
                                Lihat Foto <i class="fas fa-caret-down"></i>
                            </a>
                            <div class="collapse" style="border-radius:15px;" id="collapseExample<?php echo $rows->id_recording ?>">
                                <div class="card card-body" style="border-radius:15px;">
                                <div id="carouselExampleControls<?php echo $rows->id_recording ?>" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        <div class="carousel-item active">
                                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs1)?>" alt="Card image cap">
                                        </div>
                                        <div class="carousel-item">
                                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs2)?>" alt="Card image cap">
                                        </div>
                                        <div class="carousel-item">
                                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs3)?>" alt="Card image cap">
                                        </div>
                                    </div>

                                    <a class="carousel-control-prev" href="#carouselExampleControls<?php echo $rows->id_recording ?>" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a class="carousel-control-next" href="#carouselExampleControls<?php echo $rows->id_recording ?>" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                    
                                    </div>

                                </div>
                            </div>
                    
                        
                        </div>
                    </div>
                </div>
<!--  -->

                <div class="row mt-2">
                     <div class="col">
                     <?php  echo anchor('nusafarm/detail_recording/' .$rows->kode_recording,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block"><i class="fa fa-info-circle"></i> Detail Recording</button>')?>
                     </div>
                 </div>

                 

            
                     </div>
                     
                
             </div>
         </div>
         
         <?php } } ?>
      
         
     </div>
     <div class="row mt-3" style="margin-bottom:80px;">
            <div class="col">
                <?= $this->pagination->create_links(); ?>
            </div>
        </div>

 </div>
 <!-- /.container-fluid -->

</div>


<!-- End of Main Content -->

