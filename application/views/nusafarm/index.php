<div class="container-fluid mt-3 text-center " style="line-height:15px;max-width:600px;">
    <div class="row d-flex align-items-center">
        <div class="col-3">
            <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
        </div>
        <div class="col-9 text-left">

            <span class="text-xs d-inline text-black-50"> <b class="h6">Welcome back,</b> <br> 
            <b style="color:#C15C30;" class="h5">
            
            <?php 
            if ($this->session->userdata('no_pegawai') == null) {
                
                Echo "<a href='". base_url('auth') ."' class='btn btn-block mt-2 btn-success'>Login</a>";

            } else {
                Echo $nusafarm['nama_pegawai'];
            }  ?></b>

            <?php 
            if ($this->session->userdata('no_pegawai') == null) {
                
                Echo "Login Untuk Membuka Semua Fitur";

            } else {

                

            }  ?>
            </span>

        </div>
    </div>
</div>

<div  class="container-fluid pt-3" style="max-width:600px;margin-bottom:100px;">
    <!-- <div class="row">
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
    </div> -->

    <div class="row">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2 ">

                <div class="row">
                    <div class="col">
                    <span><b>Recording Kesehatan Hewan</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('nusafarm/recording'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">

                                <h4 class="text-dark">

                                    <?= $jmlrecordingsakit; ?> Ekor
                                </h4>
                           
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

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2 ">

                <div class="row">
                    <div class="col">
                    <span><b>Management Stok Obat</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('nusafarm/stokobat'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">

                                <h4 class="text-dark">

                                    <?= $jmlobat; ?> Obat

                                </h4>
                           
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

    <!-- <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row">
                    <div class="col">
                    <span><b>Jumlah Sapi Di Supply</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('suplier/ssuplier'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-9">
                                <h4 class="text-dark">
                                    <?php  echo $jmlssuplier." Ekor"; ?>
                                </h4>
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
                    <span><b>Tagihan Lainnya</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('suplier/tagihanlainnya'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-9">
                                <h4 class="text-dark">
                                    
                                <?= $jmltagihan ?> Buah

                                </h4>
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
                    <span><b>Sisa Tagihan</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('suplier/keuangan'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-9">
                                <h4 class="text-dark">
                                <?php 
                                    $jmlh = $ttlssuplier + $ttltagihanlainnya;
                                    $tghn = $jmlh - $ttlbyrsuplier;

                                    echo "Rp " . number_format($tghn, 0, ",", "."); ?>
                                </h4>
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
    </div> -->

   

   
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
           <a style="text-decoration:none;" href="<?= base_url('suplier/video_pembelajaran'); ?>"  >

            <div class="row">

                <div class="col align-self-center text-dark">
                    Video Pembelajaran
                </div>
                
            </div>

          </a> 
          <hr>

          <a style="text-decoration:none;" href="<?= base_url('suplier/video_fbads'); ?>">

          <div class="row">
            
            <div class="col align-self-center text-dark">
                Tutorial FB Ads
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
           <a style="text-decoration:none;" href="https://drive.google.com/drive/folders/1JLpPL7mFUi9c8MOR7zfXFXDhBzOaZ_K8" target="_blank" >

            <div class="row">

                <div class="col align-self-center text-dark">
                    Marketing Kit Tabungan
                </div>
                
            </div>

          </a> 
          <hr>

          <a style="text-decoration:none;" href="https://drive.google.com/drive/folders/1f_30LDhquuRUVl4DnJw2iXfT2pqCJuty" target="_blank">

          <div class="row">
            
            <div class="col align-self-center text-dark">
                Marketing Kit Qurban
            </div>
          
          </div>
          
        </a>
        </div>
        
      </div>
    </div>
  </div>