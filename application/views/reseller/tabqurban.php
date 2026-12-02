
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
    <div class="container-fluid mt-3" style="max-width:600px;margin-bottom:100px;">
        <!-- Content Row -->
        <!-- Content Row -->
        <!-- <div class="row">
        <div class="col-lg">
                <div style="border-radius:15px;" class="card shadow">
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detailstok->foto1)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detailstok->foto2)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detailstok->foto3)?>" alt="Card image cap">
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
        </div> -->

        <div class="row mb-4">
            <div  class="col-lg mt-3">
                <div style="border-radius:15px;"  class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data</b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Unik Produk
                        </div>
                        <div class="col">
                            <?php echo $detailreseller->no_reseller ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama
                        </div>
                        <div class="col">
                        <?php if ($detailreseller->nama_reseller == Null) {

                            echo "Belum Ada";

                            } else {

                            echo $detailreseller->nama_reseller;

                            } 
                            ?> 
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Whatsapp
                        </div>
                        <div class="col">

                        <?php echo "<a href='https://api.whatsapp.com/send?phone=".$detailreseller->no_reseller."&text=Hallo%20".$detailreseller->nama_reseller."%20..%20'>Whatsapp Kesini</a>"; ?>
                        
                        <?php if ($detailreseller->nama_reseller == Null) {

                            echo "Belum Ada";

                            } else {

                            echo $detailreseller->nama_reseller;

                            } 
                            ?> 
                        </div>
                    </div>
                    
                    

                </div>
                </div>

                <div style="border-radius:15px;" class="card shadow mt-3" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Deskripsi</b>
                </div>
                <div class="card-body">
                    

                </div>
                </div>
            </div>
            
            
        </div>

        
        
        
        
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

