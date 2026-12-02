

<!-- <div style="background:orange;height:auto;" class="container-fluid pt-3 d-md-none pb-3 rounded">

    <div class="d-sm-block align-items-center justify-content-between">

        <h1 class="h3 d-none  mb-0 text-gray-800"><?= $title; ?></h1>
        <img style="width:10%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/nsflogo.png'); ?>"><p class="d-inline text-xs"> Hi <?= $customer['nama_customer'] ?? 'Customer'; ?></p>

    </div>

    <div style="margin-top:10px;" class="row px-3 mb-4">
                    
        <div class="col-3">
             <div class="row">
                 <div class="col">
                 <a href="">
                 <img style="width:100%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabunganqurban.png'); ?>">
                 <span class="text-center text-dark text text-xs">Dashboard</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col">
                 <a href="">
                 <img style="width:100%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabunganqurban.png'); ?>">
                 <span class="text-center text-dark text text-xs">Dashboard</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col">
                 <a href="">
                 <img style="width:100%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabunganqurban.png'); ?>">
                 <span class="text-center text-dark text text-xs">Dashboard</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col">
                 <a href="">
                 <img style="width:100%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabunganqurban.png'); ?>">
                 <span class="text-center text-dark text text-xs">Dashboard</span></a>
                 </div>
             </div>
         </div>
    
    
     </div>

     <div style="margin-top:-10px;" class="row px-3">
                    
         <div class="col-3">
             <div class="row py-2">
                 <div class="col">
                 <i style="width:100%;font-size:40px;" class="fas fa-fw fa-tachometer-alt"></i>
                 <span class="text-center text-xs">Dashboard</span>
                 </div>
             </div>
         </div>
         <div class="col-3">
         <div class="row py-2">
                 <div class="col">
                 <i style="width:100%;font-size:40px;" class="fas fa-fw fa-tachometer-alt"></i>
                 <span class="text-center text-xs">Dashboard</span>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row py-2">
                 <div class="col">
                 <i style="width:100%;font-size:40px;" class="fas fa-fw fa-tachometer-alt"></i>
                 <span class="text-center text-xs">Dashboard</span>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row py-2">
                 <div class="col">
                 <i style="width:100%;font-size:40px;" class="fas fa-fw fa-tachometer-alt"></i>
                 <span class="text-center text-xs">Dashboard</span>
                 </div>
             </div>
         </div>
    </div>
</div> -->

<div class="container-fluid mt-3 text-center " style="line-height:15px;max-width:600px;">
    <div class="row d-flex align-items-center">
        <div class="col-3">
            <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
        </div>
        <div class="col-9 text-left">

            <span class="text-xs d-inline text-black-50"> <b class="h6">Welcome back,</b> <br> 
            <b style="color:#C15C30;" class="h5">
            
            <?php 
            if ($this->session->userdata('no_customer') == null) {
                
                Echo "<a href='". base_url('auth') ."' class='btn btn-block mt-2 btn-success'>Login</a>";

            } else {
                Echo $customer['nama_customer'];
            }  ?>
</b>

            <?php 
            if ($this->session->userdata('no_customer') == null) {
                
                Echo "Login Untuk Membuka Semua Fitur";

            } else {

                echo "<br>".$customer['kode_mitra'];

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
                    <!-- <div class="carousel-item">
                        <img  style="border-radius:15px;"  class="d-block w-100" src="<?= base_url('assets/img/artikel4.png'); ?>" alt="Second slide">
                    </div> -->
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

    <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2 ">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabungan.png'); ?>"> <span><b>Tabungan Qurban</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('customer/tabqurban'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">
                                <h4 class="text-dark">
                                    <?= $jmltb ?> Ekor
                                </h4>
                            <span class="text-xs text-black-50">
                                <?php  echo "Rp " . number_format($ttltb, 0, ",", "."); ?>
                            </span>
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
                    <img style="width:10%;" class="img-fluid" src="<?= base_url('assets/img/investasi.png'); ?>"> <span><b>Mitra Ternak</b></span>
                        <a style="text-decoration:none;" href="<?= base_url('customer/investasi'); ?>">
                        <div style="background:white;text-decoration:none;line-height:10px;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-9">
                                <h4 class="text-dark">
                                    <?php  echo "Rp " . number_format($ttlinvs, 0, ",", "."); ?>
                                </h4>
                                <span class="text-xs text-black-50">
                                    Jumlah Investasi <?= $jmlinvs ?> Invoice
                                </span>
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

    <div class="row mt-4 px-2">
                    
        <div class="col-3">
             <div class="row">
                 <div class="col text-center">
                 <a style="text-decoration:none;" href="<?= base_url('customer/tabqurban'); ?>">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/tabungan.png'); ?>">
                 <span class="text-center text-dark text text-xs">Tabungan</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
                <div class="col text-center">
                <a style="text-decoration:none;" href="<?= base_url('customer/pembayaran'); ?>">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/pembayaran.png'); ?>">
                 <span class="text-center text-dark text text-xs">Pembayaran</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                <a style="text-decoration:none;" href="<?= base_url('customer/order'); ?>">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/transaksi.png'); ?>">
                 <span class="text-center text-dark text text-xs">Transaksi</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                <a data-toggle="modal" data-target="#myModal2">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/dokumen.png'); ?>">
                 <span class="text-center text-dark text text-xs">Dokumen</span></a>
                 </div>
             </div>
         </div>
         
    
     </div>

     <div style="margin-top:20px;" class="row px-2">
                    
        <div class="col-3">
             <div class="row">
                 <div class="col text-center">
                 <a style="text-decoration:none;" href="<?= base_url('customer/investasi'); ?>">
                 <img style="width:80%;" src="<?= base_url('assets/img/investasi.png'); ?>">
                 <span class="text-center text-dark text text-xs">investasi</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                 <a style="text-decoration:none;" href="https://nusaqu.id/faq">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/faq.png'); ?>">
                 <span class="text-center text-dark text text-xs">FAQ</span></a>
                 </div>
             </div>
         </div>
         <div class="col-3">
             <div class="row">
             <div class="col text-center">
                 <a style="text-decoration:none;" href="https://wa.me/6281545842432">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/konsul.png'); ?>">
                 <span class="text-center text-dark text text-xs">Konsultasi</span></a>
                 </div>
             </div>
         </div>
           <div class="col-3">
             <div class="row">
             <div class="col text-center">
                 <a style="text-decoration:none;" href="https://solusiqurban.com/">
                 <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/logo.png'); ?>">
                 <span class="text-center text-dark text text-xs">Katalog</span></a>
                 </div>
             </div>
         </div>
         <!--<div class="col-3">-->
         <!--    <div class="row">-->
         <!--    <div class="col text-center">-->
         <!--        <a data-toggle="modal" data-target="#myModal">-->
         <!--        <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/produk.png'); ?>">-->
         <!--        <span class="text-center text-dark text text-xs">Lainnya</span></a>-->
         <!--        </div>-->
         <!--    </div>-->
         <!--</div>-->
         
     </div>
     

     
     <div style="margin-top:20px;" class="row px-2">
                    
      <div class="col-3">
           <div class="row">
               <div class="col text-center">
               <a style="text-decoration:none;" href="https://nusaqu.id/nusafarm">
               <img style="width:80%;" src="<?= base_url('assets/img/nusafarm2.png'); ?>">
               <span class="text-center text-dark text text-xs">Nusa Farm</span></a>
               </div>
           </div>
       </div>
       <div class="col-3">
           <div class="row">
           <div class="col text-center">
               <a style="text-decoration:none;" href="https://meat.nusaqu.id/">
               <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusameat.png'); ?>">
               <span class="text-center text-dark text text-xs">Nusa Meat</span></a>
               </div>
           </div>
       </div>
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

     <!-- <div class="row mt-4">
        <div class="col">
            <span style="font-size:15px;" class="text-black-50">Artikel Terbaru</span>
        </div>
        <div class="col text-right">
            <span style="font-size:12px;color:#C15C30;">Lihat Semua</span>
        </div>
     </div>


     <div class="row mt-3">
     
        <div class="col">
        <a style="text-decoration:none;" href="<?= base_url('customer/tabqurban'); ?>">
            <div style="background:white;border-radius:15px;" class="shadow text-dark">

                <div class="row">
                    <div class="col">
                    <img  style="border-radius:15px;"  class="d-block w-100" src="<?= base_url('assets/img/artikel5.png'); ?>">
                    </div>
                </div>

                <div class="row pt-3 px-3">
                    
                    <div class="col">
                        
                    <h6 class="text-dark">Tabungan Qurban</h6>
                    
                    <p class="text-xs text-black-50 mt-2">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut at nulla purus. Vivamus mattis risus felis, ac ultrices lorem gravida nec. Donec sed velit at massa venenatis </p> 

                    </div>
                    
                </div>
                </a>
            </div>
          
        </div>
        
    </div>

    <div class="row mt-3">
     
        <div class="col">
        <a style="text-decoration:none;" href="<?= base_url('customer/tabqurban'); ?>">
            <div style="background:white;border-radius:15px;" class="shadow text-dark">

                <div class="row">
                    <div class="col">
                    <img  style="border-radius:15px;"  class="d-block w-100" src="<?= base_url('assets/img/artikel5.png'); ?>">
                    </div>
                </div>

                <div class="row pt-3 px-3">
                    
                    <div class="col">
                        
                    <h6 class="text-dark">Tabungan Qurban</h6>
                    
                    <p class="text-xs text-black-50 mt-2">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut at nulla purus. Vivamus mattis risus felis, ac ultrices lorem gravida nec. Donec sed velit at massa venenatis </p> 

                    </div>
                    
                </div>
                </a>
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
           <a style="text-decoration:none;" href="<?= base_url('customer/dokumen_tabq'); ?>"  >
          <div class="row">
            <div class="col-3 ">
                <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/tabungan.png'); ?>">
            </div>
            <div class="col-9 align-self-center text-dark">
                Dokumen Tabungan Qurban
            </div>
          </div>
          </a> 
          <hr>

          <a style="text-decoration:none;" href="<?= base_url('customer/dokumen_investasi'); ?>">
          <div class="row">
            
            <div class="col-3">
                <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/investasi.png'); ?>">
            </div>
            <div class="col-9 align-self-center text-dark">
                Dokumen Investasi
            </div>
          

        </div>
        </a>
        </div>
        
      </div>
    </div>
  </div>