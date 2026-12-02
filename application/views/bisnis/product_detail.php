                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <!-- Content Row -->
                    <div class="row mb-4">
                    
                    <div class="col-lg-6">
                            <div class="card shadow">
                                <div class="card-header">
                                    Foto Sapi
                                </div>
                                <div class="card-body">
                                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $product->foto1)?>" alt="Card image cap">
                                            </div>
                                            <div class="carousel-item">
                                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $product->foto2)?>" alt="Card image cap">
                                            </div>
                                            <div class="carousel-item">
                                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $product->foto3)?>" alt="Card image cap">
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

                        <div class="col-lg-6">
                            <div class="card shadow" >
                            <div class="card-header">
                                Data
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        Kode Unik
                                    </div>
                                    <div class="col">
                                        <?php echo $product->kode_unik ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Nama
                                    </div>
                                    <div class="col">

                                        <?php if ($product->nama_produk == Null) {

                                            echo "Belum Ada";

                                            } else {

                                            echo $product->nama_produk;

                                            } 
                                        ?> 

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Jenis Produk
                                    </div>
                                    <div class="col">
                                        <?php echo $product->jenis_produk?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Status
                                    </div>
                                    <div class="col">
                                    <?php if ( $product->status_produk == 1) {
                                         echo  "Sold";
                                     } elseif ( $product->status_produk == 2) {
                                         echo "Ready";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Kategori
                                    </div>
                                    <div class="col">
                                    <?php if ( $product->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($product->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($product->kategori == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Tanggal Masuk
                                    </div>
                                    <div class="col">
                                        <?php echo date('d F Y', strtotime($product->tgl_masuk)); ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Sumber
                                    </div>
                                    <div class="col">
                                    <?php if ( $product->sumber == 1) {
                                         echo  "nusaQu";
                                     } elseif ($product->sumber == 2) {
                                         echo "Mandiri";
                                     } else {
                                         echo "Tidak Ada";
                                     } ?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Harga Beli
                                    </div>
                                    <div class="col">
                                     <?php echo "Rp " . number_format($product->harga_beli, 0, ",", ".");?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Harga Jual
                                    </div>
                                    <div class="col">
                                     <?php echo "Rp " . number_format($product->harga_jual, 0, ",", ".");?>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col">
                                        Untung
                                    </div>
                                    <div class="col">
                                    <?php 
                                    
                                    if ($product->sumber == 1) {

                                        if ($product->kategori == 1) {

                                            $feemarketing = 1500000;
                                            
            
                                        } elseif ($product->kategori == 2) {

                                            $feemarketing = 750000;
                                            
                                        } else {

                                            $feemarketing = 500000;
                                            
                                        }

                                        $untung2 = $product->harga_jual - $product->harga_beli;
                                        $total2 = ($untung2 - $feemarketing) * 10 / 100;
        
                                    } elseif ($product->sumber == 2) {

                                        if ($product->kategori == 1) {

                                            $feemarketing = 1500000;
                                            
            
                                        } elseif ($product->kategori == 2) {

                                            $feemarketing = 750000;
                                            
                                        } else {

                                            $feemarketing = 500000;
                                            
                                        }

                                    

                                        $untung2 = $product->harga_jual - $product->harga_beli;
                                        $total2 = ($untung2 - $feemarketing) * 40 / 100;
                                        
                                    } else {

                                        $untung2 = 500000;
                                        
                                    }

                                    if ($product->status_produk == 1) {
                                        echo "Rp " . number_format($total2, 0, ",", ".");
                                    } else {
                                        echo "Belum Laku";
                                    }
                                    ?>
                                    </div>
                                </div>

    
                            </div>
                            </div>

                            

                            <div class="card shadow mt-4" >
                                <div class="card-header">
                                    Deskripsi
                                </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                    <?php echo $product->deskripsi_produk ?>
                                    </div>
                                </div>
    
                            </div>
                            
                            </div>
                            <?php  echo anchor('admin/hapusproduct/' .$product->id_product,'<button class="btn btn-block btn-danger"><i class="fa fa-info-circle"></i> Hapus Produk</button>')?>
                        </div>
                        
                    </div>

                    

                    <div class="row mt-3">
                        <div class="col">
                            <span style="font-size:30px;" class="text-black-50">Grafik Timbangan</span>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col">
                            <div style="border-radius:15px;" class="card shadow" >
                                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                                    <b>Grafik Timbangan</b>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="myaaChart" style="width:100%;height:330px;"></canvas>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <?php 

                        
                        $nama_bulan= "";
                        $bobot=null;

                        foreach($bobotproduct as $rows){
                        
                        $bulan = $rows->bulan;
                        $nama_bulan .= "'$bulan'". ", ";
                        $bbt = $rows->bobot_timbangan;
                        $bobot .= "'$bbt'". ", ";
                    
                    } ?>

                    <script>

                        const xValues = [<?php echo $nama_bulan; ?>];

                        new Chart("myaaChart", {
                        type: "line",
                        data: {
                            labels: xValues,
                            datasets: [{ 
                            data: [<?php echo $bobot; ?>],
                            borderColor: "orange",
                            pointBorderWidth:10,
                            pointHitRadius:10,
                            pointStyle:'circle' ,
                            fill: false
                            }]
                        },
                        options: {
                            
                            legend: {display: false}
                            
                        }
                        });

                    </script>

                    <div class="row mt-3">
                        <div class="col">
                            <span style="font-size:30px;" class="text-black-50">Data Timbangan</span>
                        </div>
                    </div>
                    
                    <div class="row mt-3 mb-3">

                            <div class="col-3 ">
                                
                            <table class="table shadow">

                                <thead style="background:#FBB600;">
                                <tr>
                                    <td>Bulan</td>
                                </tr>
                                <tr>
                                    <td>Kode</td>
                                </tr>
                                <tr>
                                    <td>Bobot</td>
                                </tr>
                                </thead>
                            </table>
                            </div>
                            <div class="col-9 table-responsive">
                            <table class="table shadow">
                                <tbody>
                            
                                <tr>
                                    <?php foreach($bobotproduct as $rows){ ?>
                                    <td><?php echo $rows->bulan ?></td>
                                    <?php } ?>
                                </tr>
                                <tr>
                                    <?php foreach($bobotproduct as $rows){ ?>
                                    <td><?php echo $rows->kode_unik ?></td>
                                    <?php } ?>
                                </tr>
                                <tr>
                                    <?php foreach($bobotproduct as $rows){ ?>
                                    <td><?php echo $rows->bobot_timbangan ?> Kg</td>
                                    <?php } ?>
                                </tr>
                            
                                </tbody>
                            </table>
                            </div>
                        </div>


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

