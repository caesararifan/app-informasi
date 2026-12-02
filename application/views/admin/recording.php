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

                                <a href="<?= base_url('admin/tambah_recording') ?>" class="btn btn-primary">Tambah Recording</a>
                                
                                <button class="btn btn-success" id="button10">Cetak Kuitansi</button>
                                
                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table table-bordered">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Kode Unik</th>
                                                <th>Judul</th>
                                                <th>Tanggal</th>
                                                <th>Kategori</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                        <?php    
                                            $count = 0;  
                                            foreach($recording as $rows){ 
                                            $count++;
                                            ?>
                                

                                                    <td>
                                                        <?= $count; ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->kode_recording ?>
                                                    </td>
                                                    <td>
                                                        <?= $rows->kode_unik ?>
                                                    </td>
                                                   
                                                    <td>
                                                        <?= $rows->judul ?>
                                                    </td>
                                                    <td>
                                                        <?= date('d F Y', strtotime($rows->tgl_recording));?>
                                                    </td>
                                                    <td>

                                                        <?php if ($rows->kategorihs == 1) {
                                                            Echo "<button class='btn btn-info'><i class='fas fa-virus'></i> Ringan</button>";
                                                        } elseif ($rows->kategorihs == 2) {
                                                            Echo "<button class='btn btn-warning'><i class='fas fa-virus'></i> Sedang</button>";
                                                        } else if ($rows->kategorihs == 3) {
                                                            Echo "<button class='btn btn-danger'><i class='fas fa-virus'></i> Berat</button>";
                                                        } else if ($rows->kategorihs == 4) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-medkit'></i> Penanganan</button>";
                                                        } else if ($rows->kategorihs == 5) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-heartbeat'></i> Sembuh</button>";
                                                        }  else if ($rows->kategorihs == 6) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-syringe'></i> Vaksin</button>";
                                                        } else if ($rows->kategorihs == 7) { 
                                                            Echo "<button class='btn btn-success'><i class='fas fa-notes-medical'></i> Lainnya</button>";
                                                        }; ?>
                                                        
                                                    </td>
                                                   
                                                    
                                                    <td>

                                                        <a href="<?php echo site_url('admin/detail_recording/'.$rows->kode_recording); ?>"
                                                        class="btn btn-small btn-danger"><i class="fas fa-info-circle"></i> Detail</a>
                                                        
                                                        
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

            <div class="row">

<div class="col-12 col-lg mb-3">
    <div style="background:white;border-radius:15px;" class="card shadow">
       <div id="makepdf10" class="card-body">
           <!-- <div style="background:orange;height:40px;" class="row">

           </div> -->
           <div class="row text-center mt-3">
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

           <div class="row mt-3 mx-4">
               <div class="col">
                   <hr style="border:2px solid orange;">
               </div>
           </div>

           <div class="row mt-3 mx-4">

               <div class="col">
                   <span class="small">Tanggal Cetak </span>
                   <h3><?= date('d F Y');?></h3>
               </div>

               <div class="col text-right">
               <span class="small">Perihal </span>
                   <h3><?= $sktrecording ?> Laporan Recording</h3>
                  
               </div>

           </div>

           <div class="row mt-2 mx-4">
               <div  class="col text-center">
                   <div style="background:orange;color:white;" class="py-1">
                   <span style="font-size:25px;">Data Recording</span>
                   </div>
               </div>
           </div>
            
            <?php    
             $count = 0;  
             foreach($recordinglprn as $rows){ 
             $count++;
            ?>
        <div class="row mx-4 mt-3">
            <div class="col">
                <h3>Detail Laporan</h3>
            </div>
        </div>

        <div class="row mt-2  mx-4">
          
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


           <div class="row  mx-4">
          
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

           <div class="row  mx-4">
          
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

           <div class="row  mt-3 mx-4 " >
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

           


           <div class="row  mx-4">
          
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

           <div class="row  mx-4">
          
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

           <div class="row mx-4 mt-3">
            <div class="col">
            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs1)?>" alt="Card image cap">
            </div>
            <div class="col">
            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs2)?>" alt="Card image cap">
            </div>
            <div class="col">
            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->fotohs3)?>" alt="Card image cap">
            </div>
           </div>

           <div class="row mx-4 mt-4">
            <div class="col">
                <h3>Detail Penanganan</h3>
            </div>
           </div>

           <div class="row  mx-4 mt-2">
            <div class="col">

            <?php 

                $kode_recording = $rows->kode_recording;
                $querypenanganan = "SELECT * FROM `penanganan` WHERE `kode_recording` = '$kode_recording'";
                $penanganan = $this->db->query($querypenanganan)->result_array();
                       
            ?> 

            <?php if ($penanganan != null) { ?>
                <table class="table table-bordered">
                    <thead style="background-color:orange;color:white;">
                        <th style="width:10%;">Penanganan</th>
                        <th style="width:20%;">Judul</th>
                        <th style="width:30%;">Detail</th>
                        <th style="width:15%;">Tanggal</th>
                        <th style="width:25%;">Foto </th>
                    </thead>
                    <tbody>
                    <?php   $count = 0; foreach($penanganan as $sm) : $count++; ?>  
                        <tr>
                            <td >Ke <?= $count ?></td>
                            <td><?= $sm['penanganan']; ?></td>
                            <td><?= $sm['detail_penanganan']; ?></td>
                            <td><?= date('d F Y', strtotime($sm['tgl_penanganan']));?></td>
                            <td><img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $sm['img_penanganan'])?>" alt="Card image cap"></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php } else { ?>
               
                <h5 class="text-center">Belum Ada Penanganan</h5>

            <?php }?>
            </div>
           </div>
           <div class="row mx-4">
            <div class="col">
                <hr style="border:1px solid orange;">
            </div>
           </div>

           <?php } ?>

           

           <div class="row mx-4 mt-4">
               <div class="col">
                   <h6>Catatan :</h6>
                   <span>Laporan Ini Bersifat Harian Akan Berubah Sewaktu Waktu</span>
               </div>
           </div>
          



       </div>
    </div>
</div>

</div>
