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
        <div class="row">
        <div class="col-lg">
                <div style="border-radius:15px;" class="card shadow">
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detailtabq->foto1)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detailtabq->foto2)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $detailtabq->foto3)?>" alt="Card image cap">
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
                            <?php echo $detailtabq->kode_unik ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama
                        </div>
                        <div class="col">
                       <?php
                                $id_customer = $this->session->userdata('id_customer');

                                // Ambil data item_investasi berdasarkan customer yang login
                                $this->db->select('item_investasi.*, investasi.id_customer');
                                $this->db->from('item_investasi');
                                $this->db->join('investasi', 'investasi.id_investasi = item_investasi.id_investasi');
                                $this->db->where('investasi.id_customer', $id_customer);
                                $this->db->where('item_investasi.id_product', $detailtabq->id_product);

                                $invinv = $this->db->get()->row();

                               if ($invinv && !empty($invinv->namainv)) {
                                // Jika data investasi ditemukan dan nama investasi tidak kosong
                                echo $invinv->namainv;
                            } else {
                                // Jika tidak ada data investasi, cek nama produk
                                if (!empty($detailtabq->nama_produk)) {
                                    echo $detailtabq->nama_produk;
                                } else {
                                    echo "Belum Ada";
                                }
                            }
                                ?>

                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Jenis Produk
                        </div>
                        <div class="col">
                            <?php echo $detailtabq->jenis_produk ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Kategori
                        </div>
                        <div class="col">
                            
                            <?php  if ($invinv && !empty($invinv->kategoriinv)) {
                                // Jika data investasi ditemukan dan nama investasi tidak kosong
                                if ( $invinv->kategoriinv == 1) {
                                         echo  "Premium";
                                     } elseif ($invinv->kategoriinv == 2) {
                                         echo "Medium";
                                     } elseif ($invinv->kategoriinv == 3) {
                                        echo "Ekonomis";
                                     } elseif ($invinv->kategoriinv == 5) {
                                        echo "Bali";
                                     } else {
                                         echo "Belum";
                                     }
                            } else {
                                // Jika tidak ada data investasi, cek nama produk
                                if (!empty($detailtabq->kategori)) {
                                    
                                    if ( $detailtabq->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($detailtabq->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($detailtabq->kategori == 3) {
                                        echo "Ekonomis";
                                     } elseif ($detailtabq->kategori == 5) {
                                        echo "Bali";
                                     } else {
                                         echo "Belum";
                                     }
                                    
                                } else {
                                    echo "Belum Ada";
                                }
                            }  ?>
                        
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Target Bobot
                        </div>
                        <div class="col">
                            
                            <?php  if ($invinv && !empty($invinv->bobotinv)) {
                                // Jika data investasi ditemukan dan nama investasi tidak kosong
                                echo $invinv->bobotinv." Kg";
                            } else {
                                // Jika tidak ada data investasi, cek nama produk
                                if (!empty($detailtabq->bobot)) {
                                    $detailtabq->bobot." Kg";
                                } else {
                                    echo "Belum Ada";
                                }
                            }  ?>
                            
                        </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col">
                            Harga
                        </div>
                        <div class="col">
                            <?php echo $detailtabq->harga_item ?>
                        </div>
                    </div> -->

                </div>
                </div>

                <div style="border-radius:15px;" class="card shadow mt-3" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Deskripsi</b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                         <?php echo $detailtabq->deskripsi_produk ?>
                        </div>
                    </div>

                </div>
                </div>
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
                        <canvas id="myaChart" style="width:100%;"></canvas>
                    </div>

                </div>
            </div>
        </div>
     </div>

     <?php 
     
        $nama_bulan= "";
        $bobot=null;

        foreach($bobottabq as $rows){
        
        $bulan = $rows->bulan;
        $nama_bulan .= "'$bulan'". ", ";
        $bbt = $rows->bobot_timbangan;
        $bobot .= "'$bbt'". ", ";
    
    } ?>

     <script>

        const xValues = [<?php echo $nama_bulan; ?>];

        new Chart("myaChart", {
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
            <span style="font-size:20px;" class="text-black-50">Data Timbangan</span>
        </div>
        </div>
        
        <div class="row mt-3">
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
                    <?php foreach($bobottabq as $rows){ ?>
                    <td><?php echo $rows->bulan ?></td>
                    <?php } ?>
                </tr>
                <tr>
                    <?php foreach($bobottabq as $rows){ ?>
                    <td><?php echo $rows->kode_unik ?></td>
                    <?php } ?>
                </tr>
                <tr>
                    <?php foreach($bobottabq as $rows){ ?>
                    <td><?php echo $rows->bobot_timbangan ?> Kg</td>
                    <?php } ?>
                </tr>
            
                </tbody>
            </table>
            </div>
        </div>

        <div class="row mt-2">
            <div class="col">
                <span style="font-size:20px;" class="text-black-50">Recording Ternak</span>
            </div>
        </div>

        <div class="row">
            <div class="col">
               <div style="border-radius:15px;background:#FBB600;color:white;" class="card shadow mt-3" >
              
                    <div class="card-body">

                        <div class="row">
                            <div class="col text-dark">
                                Kondisi Saat ini
                            </div>
                            <div class="col text-dark">
                                <?php 

                                if ($recordingsekarang == NULL) {

                                    echo "<i class='fas fa-heartbeat' style='color:green;'></i> Sehat";

                                } else {

                                    if ($recordingsekarang->kategorihs == 1) {
                                        echo "<i class='fas fa-virus' style='color:red;'></i> Sedang Sakit";
                                    } else if ($recordingsekarang->kategorihs == 2) {
                                        echo "<i class='fas fa-virus' style='color:red;'></i> Sedang Sakit";
                                    } else if ($recordingsekarang->kategorihs == 3) {
                                        echo "<i class='fas fa-virus' style='color:red;'></i> Sedang Sakit";
                                    } else if ($recordingsekarang->kategorihs == 4) {
                                        echo "<i class='fas fa-virus' style='color:red;'></i> Sedang Sakit";
                                    } else if ($recordingsekarang->kategorihs == 5) {
                                        echo "<i class='fas fa-heartbeat' style='color:green;'></i> Sehat";
                                    } else if ($recordingsekarang->kategorihs == 6) {
                                        echo "<i class='fas fa-heartbeat' style='color:green;'></i> Sehat";
                                    } else if ($recordingsekarang->kategorihs == 7) {
                                        echo "<i class='fas fa-heartbeat' style='color:green;'></i> Sehat";
                                    } else {
                                        echo "<i class='fas fa-heartbeat' style='color:green;'></i> Sehat";
                                    }
                                }
                                
                                
                                ?>
                            </div>
                        </div>

                        
                                   
                    </div>
                </div>
            </div>
            
        </div>

        <?php foreach($detrecording as $rows){ ?>
        <a style="text-decoration:none;" href="<?= base_url('customer/recording_detail/'.$rows->kode_recording); ?>">
        <div class="row ">
            <div class="col">
               <div style="border-radius:15px;" class="card shadow mt-3" >
              
                    <div class="card-body">

                        <div class="row">
                            <div class="col text-dark">
                                <?php echo $rows->judul ?>
                            </div>
                            <div class="col text-dark">
                                <?php echo $rows->kode_recording ?>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col text-black-50">
                                <?php if ($rows->kategorihs == 1) {
                                         Echo "<i class='fas fa-virus' style='color:red;'></i> Sakit Ringan";
                                     } elseif ($rows->kategorihs == 2) {
                                         Echo "<i class='fas fa-virus' style='color:red;'></i> Sakit Sedang";
                                     } else if ($rows->kategorihs == 3) {
                                         Echo "<i class='fas fa-virus' style='color:red;'></i> Berat";
                                     } else if ($rows->kategorihs == 4) { 
                                         Echo "<i class='fas fa-medkit' style='color:green;'></i> Penanganan";
                                     } else if ($rows->kategorihs == 5) { 
                                         Echo "<i class='fas fa-heartbeat' style='color:green;'></i> Sembuh";
                                     }  else if ($rows->kategorihs == 6) { 
                                         Echo "<i class='fas fa-syringe' style='color:green;'></i> Vaksin";
                                     } else if ($rows->kategorihs == 7) { 
                                         Echo "<i class='fas fa-notes-medical' style='color:green;'></i> Lainnya";
                                     }; ?>
                            </div>
                            <div class="col text-black-50">
                                <?= date('d F Y', strtotime($rows->tgl_recording));?>
                            </div>
                           
                        </div>
                                   
                    </div>
                </div>
            </div>
            
        </div>
        </a>
        <?php } ?>
     
     
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

