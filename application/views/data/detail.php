<div style="max-width:600px;" class="container">

    <!-- <div class="row mt-4">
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

    <div class="row mt-4">
        <div class="col">

            <div style="background:white;border-radius:10px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row">
                    <div class="col text-center">
                        <img style="width:40%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                    </div>
                    
                </div>

                <div class="row mt-2">

                    <div class="col text-center">
                        <span class=" text-xs text-black-50">Website nusaQu, Lihat Data Stok Dan Detail Sapi Disini  </span>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <!-- Outer Row -->

        <div class="row mt-3">
            <div class="col-lg">
                <div style="border-radius:15px;" class="card shadow">

                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detail->foto1)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detail->foto2)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detail->foto3)?>" alt="Card image cap">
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
        </div>
        

                

                <div style="border-radius:15px;" class="card shadow mt-3" >
               
                    <div class="card-body" style="border-radius:15px;">
                    <div class="row">
                            <div class="col">
                                <span class="small" style="color:#FBB600;">Kode Unik</span><br>
                                <span >

                                <?php echo $detail->kode_unik ?>
                                </span>

                            </div>
                            <div class="col">
                                <span class="small" style="color:#FBB600;">Nama</span><br>
                                <span >

                                <?php if ($detail->nama_produk == Null) {

                                    echo "Belum Ada";

                                    } else {

                                    echo $detail->nama_produk;

                                    } 
                                ?> 
  
                                </span>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col">
                                <span class="small" style="color:#FBB600;">Jenis</span><br>
                                <span>

                                <?php echo $detail->jenis_produk ?>
                                </span>

                            </div>
                            <div class="col">
                                <span class="small" style="color:#FBB600;">Kategori</span><br>
                                <span >

                                <?php if ( $detail->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($detail->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($detail->kategori == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                } ?>

  
                                </span>
                            </div>
                        </div>

                        <?php 
                
                if ($detail->status_produk == 1) { ?>
                    
                

                <?php } elseif ($detail->status_produk == 2) { ?>

                        <div class="row mt-2">
                            <div class="col">
                                <span class="small" style="color:#FBB600;">Lama Rawatan</span><br>
                                <span >

                                <?php
                                  date_default_timezone_set('Asia/Jakarta');
                                $tanggal = $detail->tgl_masuk;
                                    $awal  = date_create($tanggal);
                                    $akhir = date_create(); // waktu sekarang
                                    $diff  = date_diff( $awal, $akhir );
                                    echo $diff->m . ' bulan';
                                 
                                ?>
                                </span>

                            </div>
                            <div class="col">
                                <!--<span class="small" style="color:#FBB600;">Bobot Sekarang</span><br>-->
                                <!--<span >-->

                                 <?php
                                //  $this->db->select('*');
                                //  $this->db->from('timbangan');
                                //  $this->db->where('id_product', $detail->id_product);
                                //  $this->db->order_by('id_timbangan', 'DESC');
                                //  $query2 = $this->db->get()->row_array();

                                //  if ($query2) {

                                    // echo $query2['bobot_timbangan']." Kg";

                                //  } else {
                                    
                                    // echo "Belum Ada";
                                //  }

                                
                                ?>

  
                                <!--</span>-->
                            </div>
                            
                        </div>
                        <?php } ?>

                    </div>

                </div>
                
               

                <?php 
                
                if ($detail->status_produk == 1) { ?>
                    
                <div style="border-radius:15px;" class="card shadow mt-3" >
               
                    <div class="card-body" style="border-radius:15px;background:red;color:white;">
                        <div class="row">

                            <div class="col text-center">
                                
                                <span style="font-size:25px;"><b>SOLD !!!</b></span>
                            </div>
                            
                        </div>
                    </div>

                </div>

                <?php } elseif ($detail->status_produk == 2) { ?>

                <div style="border-radius:15px;" class="card shadow mt-3" >
               
                    <div class="card-body" style="border-radius:15px;background:#FBB600;color:white;">
                        <div class="row">
                            <div class="col">
                                <span class="small">Target bobot</span><br>
                                <span style="font-size:17px;"><b><?php echo $detail->bobot." Kg"; ?></b></span>
                            </div>
                            <div class="col">
                                <span class="small">Harga</span><br>
                                <span style="font-size:17px;"><b><?php  echo "Rp " . number_format($detail->harga_jual, 0, ",", "."); ?></b></span>
                            </div>
                        </div>

                    </div>

                </div>
                
                <?php } ?>


        



    <div class="row mt-4 mb-4">
        <div class="col-6">

        <a style="text-decoration:none;color:gray;" href="https://wa.me/6281545842432">

            <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">

                <div class="row align-items-center">
                    <div class="col-4 text-center ">
                        <i style="font-size:40px;" class="fab fa-whatsapp text-success"></i>
                    </div>
                    <div style="line-height:17px;" class="col-8">
                        <span class="small">Whatsapp nusaQu</span>
                    </div>
                    
                </div>
</a>
                
            </div>
        </div>
        <div class="col-6">
        <a style="text-decoration:none;color:gray;" href="https://nusasentosafarm.com/">

            <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">

                <div class="row align-items-center">
                    <div class="col-4 text-center ">
                        <i style="font-size:40px;" class="fas fa-pager text-info"></i>
                    </div>
                    <div style="line-height:17px;" class="col-8">
                        <span class="small">nusaqu.id</span>

                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>


</div>