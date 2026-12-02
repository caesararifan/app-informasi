    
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
        <div class="col-4 text-center">

            <?php echo " <a style='text-decoration:none;' href='".site_url('nusafarm/sakit')."'> "; ?>

            <div class="p-1 shadow" style="background-color:#FBB600;border-radius:10px;">
               
            <b style="text-decoration:none;color:white;" class="small"><i class='fas fa-medkit'></i> Sakit</b>
            </div>

            <?php echo"</a>"; ?>
        
        </div>

        <div class="col-4 text-center">

            <?php echo " <a style='text-decoration:none;' href='".site_url('nusafarm/sembuh')."'> "; ?>

            <div class="p-1 shadow" style="background-color:#FBB600;border-radius:10px;">
                
            <b style="text-decoration:none;color:white;" class="small"><i class='fas fa-heartbeat'></i> Sembuh</b>
            </div>

            <?php echo"</a>"; ?>
        
        </div>

        <div class="col-4 text-center">

            <?php echo " <a style='text-decoration:none;' href='".site_url('nusafarm/vaksin')."'> "; ?>

            <div class="p-1 shadow" style="background-color:#FBB600;border-radius:10px;">
                
            <b style="text-decoration:none;color:white;" class="small"><i class='fas fa-syringe'></i> Vaksin</b>
            </div>

            <?php echo"</a>"; ?>
        
        </div>
    </div>

    <div class="row mt-4">
    
        <div class="col">
             <div style="background:white;border-radius:15px;" class="shadow">

                <div class="row py-3">
                    <div class="col text-center">
                    <span>Jumlah Recording</span>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="mt-1">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark"><b>
                                
                                <?= $jmlrecording ?> Ekor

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
            <a href="<?= base_url('nusafarm/scandetail') ?>" style="border-radius:15px;background:red;color:white;" class="btn" ><i class="fas fa-qrcode"></i> Scan QR</a>
            <br>
            <button class="btn btn-success mt-2" style="border-radius:15px;" id="button100"><i class="fas fa-print"></i> Cetak Laporan</button>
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


<div class="row d-none">

            <div class="col-12 col-lg mb-3">
                <div style="background:white;border-radius:15px;" class="card shadow">
                <div id="makepdf100" class="card-body">
                    <!-- <div style="background:orange;height:40px;" class="row">

                    </div> -->
                    <div class="row text-center">
                        <div class="col-3 d-flex align-items-center justify-content-end">
                            <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                        </div>
                        <div class="col-6">
                            <h2 style="color:orange;">nusaQu Indonesia</h2>
                            <span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 1541, Tanggerang Selatan,  Banten 15418</span><br>
                            <span class="text-xs">Farm : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
                        </div>
                        <div class="col-3 d-flex align-items-center justify-content-">
                            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
                        </div>
                    </div>

                    <div class="row mt-3 mx-1">
                        <div class="col">
                            <hr style="border:2px solid orange;">
                        </div>
                    </div>

                    <div class="row mx-1">

                        <div class="col">
                            <span class="small">Tanggal Cetak </span> <br>
                            <span><?= date('d F Y');?></span>
                        </div>

                        <div class="col text-right">
                        <span class="small">Perihal </span> <br>
                            <span><?= $jmlrecording ?> Laporan Recording</span>
                            
                        </div>

                    </div>

                    <div class="row mt-3 mx-1">
                        <div class="col">
                            <span style="" ><b>Hewan Sakit</b></span>  <span style="font-size:20px;" > <?= $jmlrecordingsakit ?> Ekor </span>
                        </div>
                      
                        
                    
                    </div>
                    <div class="row mx-1">
                       
                        <div class="col">
                            <span style="" > <b>Hewan Sembuh </b></span>  <span style="font-size:20px;" > <?= $jmlrecordingsembuh ?> Ekor </span>
                        </div>
                       
                        
                    
                    </div>
                    <div class="row mx-1">
                        
                        <div class="col">
                            <span style="" ><b> Hewan Vaksin </b></span>  <span style="font-size:20px;" > <?= $jmlrecordingvaksin ?> Ekor </span>
                        </div>
                        
                    
                    </div>

                    <div class="row mt-3 mx-1">
                        <div  class="col text-center">
                            <div style="background:orange;color:white;" class="py-1">
                            <span><b>Data Recording Sakit</b></span>
                            </div>
                        </div>
                    </div>
                        
                        <?php    
                        $count2 = 0;  
                        foreach($recordinglprn as $rows){ 
                        $count2++;
                        ?>
                    <div class="row mx-1 mt-3">
                        <div class="col">
                            <span style="font-size:18px;color:red;"><b>Laporan Ke <?= $count2 ?></b></span>
                           
                        </div>
                    </div>

                    <div class="row mt-2  mx-1">
                    
                        <div class="col-md-3">
                            
                            <div >
                                <b>Kode Laporan</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-1">
                            
                            <div class="text-center" >
                                <b>:</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-8">
                        

                            <div >
                                
                            <?= $rows->kode_recording ?>
                                
                            </div>

                        </div>
                    </div>


                    <div class="row  mx-1">
                    
                        <div class="col-md-3">
                            
                            <div>
                                <b>Kode Sapi </b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-1">
                            
                            <div class="text-center">
                                <b>:</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-8">
                        

                            <div>
                                <?= $rows->kode_unik ?>
                            
                            </div>

                        </div>
                    </div>

                    <div class="row  mx-1">
                    
                        <div class="col-md-3">
                            
                            <div>
                                <b>Tanggal Laporan</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-1">
                            
                            <div class="text-center">
                                <b>:</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-8">
                        

                            <div>
                            
                            <?= date('d F Y', strtotime($rows->tgl_recording));?>
                                
                            </div>

                        </div>
                    </div>

                    <div class="row  mt-3 mx-1 " >
                    <div class="col-md-3">
                            
                            <div>
                                <b>Judul Laporan</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-1">
                            
                            <div class="text-center">
                                <b>:</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-8">
                        

                            <div >
                                
                            <?= $rows->judul ?>
                                
                            </div>


                        </div>
                    </div>

                    


                    <div class="row  mx-1">
                    
                        <div class="col-md-3">
                            
                            <div>
                                <b>Deskripsi Laporan</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-1">
                            
                            <div class="text-center" >
                                <b>:</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-8">
                        

                            <div>
                                <?= $rows->keterangan ?>
                                
                            </div>

                        </div>
                    </div>

                    <div class="row  mx-1">
                    
                        <div class="col-md-3">
                            
                            <div>

                                <b>Kategori Laporan</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-1">
                            
                            <div class="text-center" >
                                <b>:</b>
                                
                            </div>
                        
                        </div>
                        <div class="col-md-8">
                        

                            <div>
                            
                            
                                <?php if ($rows->kategorihs == 1) {
                                                Echo "Ringan";
                                            } elseif ($rows->kategorihs == 2) {
                                                Echo "Sedang";
                                            } else if ($rows->kategorihs == 3) {
                                                Echo "Berat";
                                            } else if ($rows->kategorihs == 4) { 
                                                Echo "Penanganan";
                                            } else if ($rows->kategorihs == 5) { 
                                                Echo "Sembuh";
                                            }  else if ($rows->kategorihs == 6) { 
                                                Echo "Vaksin";
                                            } else if ($rows->kategorihs == 7) { 
                                                Echo "Lainnya";
                                    }; ?>
                            </div>

                        </div>
                    </div>

                    <!-- <div class="row mx-1 mt-3">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs1)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs3)?>" alt="Card image cap">
                        </div>
                    </div> -->

                    

                    <?php

                    $this->db->select('*');
                    $this->db->from('penanganan');
                    $this->db->where('kode_recording', $rows->kode_recording);
                    $this->db->order_by("id_penanganan", "ASC");   

                    $penanganan = $this->db->get()->result();

                    $count = 0;
                    foreach($penanganan as $rows){ 
                    $count++ ?>

                    <div class="row mt-3 mx-1">
                        <div class="col">
                           

                                <div class="row">
                                    <div class="col">
                                        <span style="font-size:18px;color:green;"><b> Treatment Ke <?= $count ?></b></span>
                                    </div>
                                </div>

                                <div class="row mt-1">
                                    <div class="col">
                                        <table class="table table-sm table-bordered">
                                        <thead style="background-color:orange;color:white;">
                                            <tr>
                                            
                                            <th scope="col">Kode Treatment</th>
                                            <th scope="col">Judul</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Tanggal</th>
                                            
                                            
                                            </tr>
                                        </thead>
                                         <tbody>
                            
                                            <tr>

                                                <td> <?php echo $rows->kode_penanganan ?></td>
                                                <td> <?php echo $rows->penanganan ?></td>
                                                <td> <?php echo $rows->detail_penanganan ?></td>
                                                <td>  <?php echo date('d F Y', strtotime($rows->tgl_penanganan)); ?></td>
                                                
                                            </tr>

                                        </tbody>
                                        </table>

                                    </div>
                                </div>
                    </div>
                    </div>

                               
<!-- 
                                <div class="row">
                                    <div class="col">
                                    <span style="font-size:18px;"><b> Treatment Ke <?= $count ?></b></span>
                                    </div>
                                
                                </div>
                                <div class="row mt-3">
                                    <div class="col-4">
                                        Kode treatment
                                    </div>
                                    <div class="col-8">
                                        <?php echo $rows->kode_penanganan ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                        Judul
                                    </div>
                                    <div class="col-8">
                                        <?php echo $rows->penanganan ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                    keterangan
                                    </div>
                                    <div class="col-8">
                                        <?php echo $rows->detail_penanganan ?>
                                    </div>
                                </div>
                                <hr class="my-1">
                                <div class="row">
                                    <div class="col-4">
                                    Tanggal
                                    </div>
                                    <div class="col-8">
                                    <?php echo date('d F Y', strtotime($rows->tgl_penanganan)); ?>
                                    </div>
                                </div>
                                <hr class="my-1"> -->
                                
                            
                                
                    <div class="row mx-1">
                        <div class="col">

                            <div class="row">
                                <div class="col">
                                    <span style="font-size:18px;color:green;"><b>Obat Treatment Ke <?= $count ?></b></span>
                                </div>
                            </div>

                            <div class="row mt-1">
                                <div class="col">
                                    <table class="table table-sm table-bordered">
                                        <thead style="background-color:orange;color:white;">
                                            <tr>
                                            
                                            <th scope="col">Merk</th>
                                            <th scope="col">Kandungan</th>
                                            <th scope="col">Dosis</th>
                                            
                                            
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php 
                                                                            
                                            $this->db->select('*');
                                            $this->db->from('item_penanganan');
                                            $this->db->join('tb_obat','tb_obat.id_obat = item_penanganan.id_obat');
                                            $this->db->where('item_penanganan.kode_penanganan', $rows->kode_penanganan);
                                            $query2 = $this->db->get();

                                            foreach ($query2->result() as $data) { ?>
                                                
                                                    <?php if ($data != NULL) { ?>
                                                        <tr>

                                                        <td><?= $data->merk ?></td>
                                                        <td><?= $data->kandungan ?></td>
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

                                
    <?php 
            $eval = $this->db->get_where('evaluasi_penanganan', ['kode_penanganan' => $rows->kode_penanganan])->row_array();

            if ($eval) { ?>

                        <div class="row mx-1">
                        <div class="col">
                           

                                <div class="row">
                                    <div class="col">
                                        <span style="font-size:18px;color:green;"><b> Evaluasi Treatment Ke <?= $count ?></b></span>
                                    </div>
                                </div>

                                <div class="row mt-1">
                                    <div class="col">
                                        <table class="table table-sm table-bordered">
                                        <thead style="background-color:orange;color:white;">
                                            <tr>
                                            
                                            <th scope="col">Judul</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Tanggal</th>
                                            
                                            
                                            </tr>
                                        </thead>
                                         <tbody>
                            
                                            <tr>

                                                <td>  <?php echo $eval['judul_evaluasi'] ?></td>
                                                <td> <?php echo $eval['keterangan_evaluasi'] ?></td>
                                                <td>  <?php echo date('d F Y', strtotime($eval['tgl_evaluasi'])); ?></td>
                                                
                                            </tr>

                                        </tbody>
                                        </table>

                                    </div>
                                </div>
                    </div>
                    </div>

            

<!-- <div class="row mt-3 mx-1">
                        <div class="col">

<div class="row mt-2">
    <div class="col">
    <span style="font-size:18px;"><b> Evaluasi Treatment</b></span>
    </div>
</div>

    <div class="row mt-3">
        <div class="col-4">
            Judul
        </div>
        <div class="col-8">
            <?php echo $eval['judul_evaluasi'] ?>
        </div>
    </div>
    <hr class="my-1">
    <div class="row">
        <div class="col-4">
        keterangan
        </div>
        <div class="col-8">
            <?php echo $eval['keterangan_evaluasi'] ?>
        </div>
    </div>
    <hr class="my-1">
    <div class="row">
        <div class="col-4">
        Tanggal
        </div>
        <div class="col-8">
        <?php echo date('d F Y', strtotime($eval['tgl_evaluasi'])); ?>
        </div>
    </div>
    <hr class="my-1">
    
            </div>
            </div> -->
    
   
   

    <?php } else { ?>



<?php }

 ?>


                             
                    

                   

<?php } ?>

<div class="row mx-1">
                        <div class="col">
                            <hr style="border:1px solid orange;">
                        </div>
                    </div>

    <?php } ?>




   

                    

                    <div class="row mx-1 mt-4">
                        <div class="col">
                            <h6>Catatan :</h6>
                            <span>Laporan Ini Bersifat Harian Akan Berubah Sewaktu Waktu</span>
                        </div>
                    </div>
                    



                </div>
                </div>
            </div>

            </div>
