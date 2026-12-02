<div class="container-fluid mt-3 text-center " style="line-height:15px;max-width:600px;">
    <div class="row d-flex align-items-center">
        <div class="col-3">
            <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
        </div>
        <div class="col-9 text-left">

            <span class="text-xs d-inline text-black-50"> <b class="h6">Welcome back,</b> <br> 
            <b style="color:#C15C30;" class="h5">
            
            <?php 
            if ($this->session->userdata('no_reseller') == null) {
                
                Echo "<a href='". base_url('auth') ."' class='btn btn-block mt-2 btn-success'>Login</a>";

            } else {

                Echo $reseller['nama_reseller'];

            }  ?>
</b>

            <?php 
            if ($this->session->userdata('no_reseller') == null) {
                
                Echo "Login Untuk Membuka Semua Fitur";

            } else {

                echo "<br>".$reseller['kode_reseller'];

            }  ?>
            </span>

        </div>
    </div>
</div>

<div  class="container-fluid pt-3" style="max-width:600px;margin-bottom:100px;">
    <div class="row">
        <div class="col">
            <div style="border-radius:15px;" id="carouselExampleControls" class="carousel slide shadow " data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img  style="border-radius:15px;"  class="d-block w-100" src="<?= base_url('assets/img/artikel6.png'); ?>" alt="First slide">
                    </div>
                   
                    <div class="carousel-item">
                        <img  style="border-radius:15px;"  class="d-block w-100" src="<?= base_url('assets/img/artikel7.png'); ?>" alt="Third slide">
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
    </div>
    
    <?php 
    // CEK APAKAH RESELLER INI PUNYA BAWAHAN (REFERRAL)
    $id_reseller_login = $reseller['id_reseller'];
    $cek_referral = $this->db->get_where('reseller', ['reference_reseller' => $id_reseller_login])->num_rows();
    
    // JIKA PUNYA MINIMAL 1 REFERRAL, TAMPILKAN MENUNYA
    if ($cek_referral > 0) : 
    ?>
    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">
                <div class="row">
                    <div class="col">
                        <a style="text-decoration:none;" href="<?= base_url('reseller/daftar_reseller'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-9">
                                <h5 class="text-dark">Data Reseller Anda</h5>
                                <small class="text-muted">Ada <?= $cek_referral; ?> Reseller</small>
                            </div>
                            <div class="col-3 text-right">
                                <i style="color:#C15C30;font-size:30px;" class="fas fa-users"></i>
                            </div>
                        </div>            
                        </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row mt-3">
        <div class="col">
            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2 ">
                <div class="row">
                    <div class="col">
                    <span><b>Total Komisi</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('reseller/komisi'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">

                                <h5 class="text-dark">

                                <?php 

                                 $sum=0;

                                  foreach($jmlkomisi as $rowss){

                                if ($rowss->kategori== 1) {

                                    $feemarketing = 1500000;
                                    
     
                                 } elseif ($rowss->kategori== 2) {

                                    $feemarketing = 750000;
                                    
                                 } elseif ($rowss->kategori== 3) {

                                    $feemarketing = 500000;
                                    
                                 } elseif ($rowss->kategori== 4) {

                                    $feemarketing = 150000;
                                 } else if ($rowss->kategori== 5){
                                    $feemarketing = 500000;    
                                    
                                 } else {
                                    
                                    $feemarketing = 0;
                                    
                                 }

                                $sum+= $feemarketing;
                                
                            } 
                            
                        echo "Rp " . number_format($sum, 0, ",", ".");
                        
                        ?>

                                

                                </h5>
                           
                            </div>
                            <div class="col text-right">

                                <i style="color:#C15C30;font-size:30px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:30px;" class="fas fa-chevron-right"></i>
                                
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row">
                    <div class="col">
                    <span><b>Jumlah Sapi Terjual</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('reseller/transaksi'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-9">
                                <h5 class="text-dark">
                                    <?php  echo $jmlsapi." Ekor"; ?>
                                </h5>
                            </div>
                            <div class="col-3 text-right">
                                <i style="color:#C15C30;font-size:30px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:30px;" class="fas fa-chevron-right"></i>
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row">
                    <div class="col">
                    <span><b>Jumlah Customer</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('reseller/customer'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-9">
                                <h5 class="text-dark">
                                    <?php  echo $jmlcust." Orang"; ?>
                                </h5>
                            </div>
                            <div class="col-3 text-right">
                                <i style="color:#C15C30;font-size:30px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:30px;" class="fas fa-chevron-right"></i>
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">
            
                <div class="row">
                    <div class="col">
                    <span><b>Web Replika Tabungan Qurban</b></span>
                    
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                        <script type="text/javascript">
                            function showDiv(toggle2){
                                document.getElementById(toggle2).style.display = 'block';
                            }
                        </script>

                            <div class="col mt-2">
                                <?php 
                                    // Normalisasi Nomor HP: Ubah +62 atau 62 menjadi 0
                                    $no_hp = $reseller['no_reseller'];
                                    if (substr($no_hp, 0, 3) == '+62') {
                                        $no_hp = '0' . substr($no_hp, 3);
                                    } elseif (substr($no_hp, 0, 2) == '62') {
                                        $no_hp = '0' . substr($no_hp, 2);
                                    }
                                ?>
                                <input class="text-dark form-control" style="border:0px;" id="copytext2"  value="app.nusaqu.id/web/<?php echo $no_hp; ?>/<?php echo url_title(strtolower($reseller['nama_reseller'])); ?>" readonly />
                                <div id="toggle2" style="display:none" class="mt-2 text-xs text-black-50">Link Katalog Berhasil Di Copy</div>
                                   
                        </input>
                        </div>
                        </div>   
                        <div class="row">
                            <div class="col mt-3">
                                <button class="btn btn-block btn-sm btn-success" id="copy2" onclick="showDiv('toggle2')" style="border-radius:10px;">Copy</button>
                            </div>
                        </div>                 
                        </div>
                        
                    </div>
                    
                </div>
            
            </div>
        </div>
    </div>  
    
    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">
            
                <div class="row">
                    <div class="col">
                    <span><b>Web Replika Qurban</b></span>
                    
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                        <script type="text/javascript">
                            function showDiv3(toggle3){
                                document.getElementById(toggle3).style.display = 'block';
                            }
                        </script>

                            <div class="col mt-2">
                                <?php 
                                    // Normalisasi Nomor HP: Ubah +62 atau 62 menjadi 0 (sama seperti di atas)
                                    $no_hp = $reseller['no_reseller'];
                                    if (substr($no_hp, 0, 3) == '+62') {
                                        $no_hp = '0' . substr($no_hp, 3);
                                    } elseif (substr($no_hp, 0, 2) == '62') {
                                        $no_hp = '0' . substr($no_hp, 2);
                                    }
                                ?>
                                <input class="text-dark form-control" style="border:0px;" id="copytext3"  value="app.nusaqu.id/qurban/<?php echo $no_hp; ?>/<?php echo url_title(strtolower($reseller['nama_reseller'])); ?>" readonly />
                                <div id="toggle3" style="display:none" class="mt-2 text-xs text-black-50">Link Katalog Berhasil Di Copy</div>
                                   
                        </input>
                        </div>
                        </div>   
                        <div class="row">
                            <div class="col mt-3">
                                <button class="btn btn-block btn-sm btn-success" id="copy3" onclick="showDiv3('toggle3')" style="border-radius:10px;">Copy</button>
                            </div>
                        </div>                 
                        </div>
                        
                    </div>
                    
                </div>
            
            </div>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col">
            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">
                <div class="row">
                    <div class="col">
                        <span><b>Link Katalog Reseller</b></span>
                            <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                                <div class="row">
                                    <script type="text/javascript">
                                        function showDiv(toggle){
                                        document.getElementById(toggle).style.display = 'block';
                                        }
                                    </script>
                                    
                                        <div class="col mt-2">
                                            <input class="text-dark" style="border:0px;" id="copytext"  value="app.nusaqu.id/katalog/<?php  Echo $reseller['id_reseller']; ?>" readonly />
                                                <div id="toggle" style="display:none" class="mt-2 text-xs text-black-50">Link Katalog Berhasil Di Copy</div>
                                            </input>
                                        </div>
                                    </div> 
            
                                    <div class="row">
                                            <div class="col mt-3">
                                                <button class="btn btn-block btn-sm btn-success" id="copy" onclick="showDiv('toggle')" style="border-radius:10px;">Copy</button>
                                            </div>
                                        </div>                     
                                    </div>
                                </div>
                            </div>
                        </div>
        </div>
    </div>

    <div class="row mt-4 px-2">
                    
    <div class="col-3">
             <div class="row">
             <div class="col text-center">
                <a data-toggle="modal" data-target="#myModalstok">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/stok.png'); ?>">
                 <span class="text-center text-dark text text-xs">Stok</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                <a data-toggle="modal" data-target="#myModal3">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/marketingkit.png'); ?>">
                 <span class="text-center text-dark text text-xs">Marketing Kit</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                <a style="text-decoration:none;" href="https://drive.google.com/drive/folders/1cx7757ZeoeiA27IOcN33dyADUXeiDryH" target="_blank">
                <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/dokumen.png'); ?>">
                 <span class="text-center text-dark text text-xs">Ebook</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                <a data-toggle="modal" data-target="#myModal2">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/video.png'); ?>">
                 <span class="text-center text-dark text text-xs">Video</span></a>
                 </div>
             </div>
         </div>
     </div>

     <div style="margin-top:20px;" class="row px-2">
                    
        <div class="col-3">
             <div class="row">
                 <div class="col text-center">
                 <a style="text-decoration:none;" href="<?= base_url('reseller/leaderboard'); ?>">
                 <img style="width:80%;" src="<?= base_url('assets/img/leaderboard.png'); ?>">
                 <span class="text-center text-dark text text-xs">leaderboard</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                 <a style="text-decoration:none;" href="<?= base_url('reseller/faq'); ?>">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/faq.png'); ?>">
                 <span class="text-center text-dark text text-xs">FAQ</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                 <a style="text-decoration:none;" href="<?= base_url('reseller/datacustomer'); ?>">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/konsul.png'); ?>">
                 <span class="text-center text-dark text text-xs">Data Customer</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                 <a style="text-decoration:none;" href="<?= base_url('reseller/formsurvey'); ?>">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/formsurvey.png'); ?>">
                 <span class="text-center text-dark text text-xs">Form Survey</span></a>
                 </div>
             </div>
         </div>
         
     </div>
     

     
     <div style="margin-top:20px;" class="row px-2">

     <div class="col-3">
             <div class="row">
             <div class="col text-center">
                 <a data-toggle="modal" data-target="#myModal">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/produk.png'); ?>">
                 <span class="text-center text-dark text text-xs">Lainnya</span></a>
                 </div>
             </div>
        </div>
                    
      <div class="col-3">
           <div class="row">
               <div class="col text-center">
               <a style="text-decoration:none;" href="https://nusaqu.id/nusafarm">
               <img style="width:80%;" src="<?= base_url('assets/img/nusafarm2.png'); ?>">
               <span class="text-center text-dark text text-xs">Nusa Farm</span></a>
               </div>
           </div>
       </div>
       <!-- <div class="col-3">
           <div class="row">
           <div class="col text-center">
               <a style="text-decoration:none;" href="https://meat.nusaqu.id/">
               <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusameat.png'); ?>">
               <span class="text-center text-dark text text-xs">Nusa Meat</span></a>
               </div>
           </div>
       </div> -->
       <div class="col-3">
           <div class="row">
           <div class="col text-center">
               <a style="text-decoration:none;" href="https://shop.nusaqu.id/">
               <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusawaste.png'); ?>">
               <span class="text-center text-dark text text-xs">Nusa Waste</span></a>
               </div>
           </div>
       </div>
       <div class="col-3">
           <div class="row">
           <div class="col text-center">
               <a style="text-decoration:none;" href="https://shop.nusaqu.id/">
               <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusafeed.png'); ?>">
               <span class="text-center text-dark text text-xs">Nusa Feed</span></a>
               </div>
           </div>
       </div>
                     
    </div>
    
   
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->

<div class="modal fade" id="myModal">
    <div class="modal-dialog modal-dialog-centered">
      <div style="border:3px solid orange;border-radius:20px;" class="modal-content">
        
        <!-- Modal body -->
        <div  class="modal-body">

          
          <div class="row">

          <a style="text-decoration:none;color:black;" href="https://solusiqurban.com/">
            <div style="line-height:15px;" class="col-4 text-center">
                <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>"><br>
                <span class="text-center text-dark text text-xs">Solusi Qurban</span></a>
            </div>
        </a>
            <a style="text-decoration:none;color:black;" href="https://bunaaqiqah.com/">
            <div style="line-height:15px;" class="col-4 text-center">
                <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/aqiqah.png'); ?>"><br>
                <span class="text-center text-dark text text-xs">Buna Aqiqah</span></a>
            </div>
        </a>
            <a style="text-decoration:none;color:black;" href="https://bunahomecare.com/">
            <div style="line-height:15px;" class="col-4 text-center">
                <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/homecare.png'); ?>"><br>
                <span class="text-center text-dark text text-xs">Buna Home Care</span></a>
            </div>
        </a>
        
         <a style="text-decoration:none;color:black;" href="https://bunahomecare.com/">
            <div style="line-height:15px;" class="col-4 text-center">
                <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/konsul.png'); ?>"><br>
                <span class="text-center text-dark text text-xs">Konsultasi</span></a>
            </div>
        </a>

          </div>
          

        </div>
        
      </div>
    </div>
  </div>

  <div class="modal fade" id="myModal2">
    <div class="modal-dialog modal-dialog-centered">
      <div style="border:3px solid orange;border-radius:20px;" class="modal-content">
      
        <!-- Modal body -->
        <div  class="modal-body">
           <a style="text-decoration:none;" href="<?= base_url('reseller/video_pembelajaran'); ?>"  >

            <div class="row">

                <div class="col align-self-center text-dark">
                    Video Pembelajaran
                </div>
                
            </div>

          </a> 
          <hr>

          <a style="text-decoration:none;" href="<?= base_url('reseller/video_fbads'); ?>">

          <div class="row">
            
            <div class="col align-self-center text-dark">
                Tutorial FB Ads
            </div>
          
          </div>
          
        </a>

        <hr>

        <a style="text-decoration:none;" href="https://www.youtube.com/watch?v=TRyzPlJPsDM">

          <div class="row">
            
            <div class="col align-self-center text-dark">
                Video Zoom 16 Maret
            </div>
          
          </div>
          
        </a>

        <hr>

        <a style="text-decoration:none;" href="https://youtu.be/ypna_d8thjY">

          <div class="row">
            
            <div class="col align-self-center text-dark">
                Tutorial Member Area Reseller
            </div>
          
          </div>
          
        </a>
        
        <hr>
        <a style="text-decoration:none;" href="https://drive.google.com/file/d/1hBISHa8IGnr37QbwJZCq3BfS7dwvEG3E/view?usp=drivesdk"  >
            <div class="row">
                <div class="col align-self-center text-dark">
                    Webinar Pelatihan Digital Marketing
                </div>
            </div>
        </a> 
        
        <hr>
        <a style="text-decoration:none;" href="https://drive.google.com/file/d/16NLgDMK6RqXDc6wYo3ObH_RZYNZ7awNd/view?usp=sharing"  >
            <div class="row">
                <div class="col align-self-center text-dark">
                    Penjelasan Qurban 2026: Perbedaan Periode 1, 2 & 3 
                </div>
            </div>
        </a> 
        
        <hr>
        <a style="text-decoration:none;" href="https://drive.google.com/file/d/1SSFVtWUL_6wr5EjIvpzCGSLoR77nXFpl/view?usp=sharing"  >
            <div class="row">
                <div class="col align-self-center text-dark">
                    Webinar Product Knowledge NusaQu 
                </div>
            </div>
        </a>
        
        <hr>
        <a style="text-decoration:none;" href="https://drive.google.com/file/d/1wyl-3JMv9gt4cUcD9pRt18QEwnbr1qn-/view?usp=sharing"  >
            <div class="row">
                <div class="col align-self-center text-dark">
                    Webinar Program Tabungan Qurban 2027 
                </div>
            </div>
        </a> 


        </div>
        
      </div>
    </div>
  </div>

  <div class="modal fade" id="myModal3">
    <div class="modal-dialog modal-dialog-centered">
      <div style="border:3px solid orange;border-radius:20px;" class="modal-content">
      
        <!-- Modal body -->
        <div  class="modal-body">
                <a style="text-decoration:none;" href="https://drive.google.com/drive/folders/14kBUJDBHvXnnua4Cb5x2n4_N46H-uDmr?usp=sharing" target="_blank" >
    
                    <div class="row">
                        <div class="col align-self-center text-dark">
                            Marketing Kit
                        </div>
                    </div>
                </a> 
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="myModalrplk">
    <div class="modal-dialog modal-dialog-centered">
      <div style="border:3px solid orange;border-radius:20px;" class="modal-content">
      
        <!-- Modal body -->
        <div  class="modal-body">
           <a style="text-decoration:none;" href="https://nusaqu.id/web2/" target="_blank" >

            <div class="row">

                <div class="col align-self-center text-dark">
                    Web Replika Tabungan Qurban
                </div>
                
            </div>

          </a> 
          <hr>

          <a style="text-decoration:none;" href="https://nusaqu.id/web/" target="_blank">

          <div class="row">
            
            <div class="col align-self-center text-dark">
                Web Replika Qurban 2025
            </div>
          
          </div>
          
        </a>
        
        </div>
        
      </div>
    </div>
  </div>

  <div class="modal fade" id="myModalstok">
    <div class="modal-dialog modal-dialog-centered">
      <div style="border:3px solid orange;border-radius:20px;" class="modal-content">
      
        <!-- Modal body -->
        <div  class="modal-body">

        <?php foreach($mitrabisnis as $key => $rows){  ?>

          
           <a style="text-decoration:none;" href="<?php echo site_url('reseller/stok/'.$rows->id_mitra)?>">

            <div class="row p-2">

                <div class="col align-self-center text-dark">
                    Stok <?= $rows->nama_mitra ?> <?= $rows->domisili_mitra ?>
                </div>
                
            </div>

          </a> 
        

          <!-- <a style="text-decoration:none;" href="<?= base_url('reseller/stokdepok'); ?>">

          <div class="row">
            
            <div class="col align-self-center text-dark">
                Stok Kandang Depok
            </div>
          
          </div>
          
        </a>

        <hr>  -->

       

        <?php } ?>

         <a style="text-decoration:none;" href="<?= base_url('reseller/stokkambingdomba'); ?>">

          <div class="row p-2">
            
            <div class="col align-self-center text-dark">
                Stok Kambing Tajurhalang
            </div>
          
          </div>
          
        </a> 
        
         <a style="text-decoration:none;" href="<?= base_url('reseller/stokkambingdombassp'); ?>">

          <div class="row p-2">
            
            <div class="col align-self-center text-dark">
                Stok Domba & Kambing Sasak Panjang
            </div>
          
          </div>
          
        </a> 

        </div>
        
      </div>
    </div>
  </div>