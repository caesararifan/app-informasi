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
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $hewan->foto1)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $hewan->foto2)?>" alt="Card image cap">
                        </div>
                        <div class="carousel-item">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $hewan->foto3)?>" alt="Card image cap">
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
                            <?php echo $hewan->kode_unik ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama
                        </div>
                        <div class="col">
                        <?php if ($hewan->nama_produk == Null) {

                            echo "Belum Ada";

                            } else {

                            echo $hewan->nama_produk;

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
                            <?php echo $hewan->jenis_produk ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Kategori
                        </div>
                        <div class="col">
                        <?php if ( $hewan->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($hewan->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($hewan->kategori == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Target Bobot
                        </div>
                        <div class="col">
                            <?php echo $hewan->bobot." Kg"; ?>
                        </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col">
                            Harga
                        </div>
                        <div class="col">
                            <?php echo $hewan->harga_item ?>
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
                         <?php echo $hewan->deskripsi_produk ?>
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
        <a style="text-decoration:none;" data-toggle="modal" data-target="#modalShow<?= $rows->kode_recording ?>">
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

<!-- Modal Show -->
<?php foreach($detrecording as $rows){ ?>
<div id="modalShow<?= $rows->kode_recording ?>" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Data Recording</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mb-3">

            <!-- Mulai -->


        <div class="row">
            <div class="col">

                <?php
                
                $this->db->select('*');
                $this->db->from('item_sehat');
                $this->db->where('kode_recording', $rows->kode_recording);
            
                $sehat = $this->db->get()->row();

                if ($sehat != NULL) {
                        echo "<div class='alert alert-success' style='border-radius:15px;'>
                        <strong>Alhamdulillah Sapinya Sudah Sehat Pada Tanggal ".date('d F Y', strtotime($sehat->tgl_konfirmasi))." Dikonfirmasi Oleh ".$sehat->nama_konfirmasi." </strong> 
                        </div>";
                    } else {    
                } ?>

            </div>
        </div>

        <?php 
        
        $this->db->select('*');
        $this->db->from('recording');
        $this->db->join('product','product.id_product = recording.id_product');
        $this->db->where('recording.kode_recording', $rows->kode_recording);
        $recording = $this->db->get()->row();

        ?>
        <div class="row text-xs">
            <div  class="col-lg">
                <div style="border-radius:15px;"  class="card">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data Recording</b>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-5">
                            <b>Kode</b>
                        </div>
                        <div class="col-7">
                            <?php echo $recording->kode_recording ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                            <b>Judul</b>
                        </div>
                        <div class="col-7">
                            <?php echo $recording->judul ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                        <b>keterangan</b>
                        </div>
                        <div class="col-7">
                            <?php echo $recording->keterangan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                        <b>Tanggal</b>
                        </div>
                        <div class="col-7">
                        <?php echo date('d F Y', strtotime($recording->tgl_recording)); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                        <b>Kategori</b>
                        </div>
                        <div class="col-7">
                        <?php if ($recording->kategorihs == 1) {
                                   
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-info text-light'> <i class='fas fa-virus'></i> Ringan</span>";

                               } elseif ($recording->kategorihs == 2) {

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-warning text-light'> <i class='fas fa-virus'></i> Sedang</span>";

                               } else if ($recording->kategorihs == 3) {
                                 
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-danger text-light'> <i class='fas fa-virus'></i> Berat</span>";

                               } else if ($recording->kategorihs == 4) { 
                                 
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-medkit'></i> Treatment</span>";

                               } else if ($recording->kategorihs == 5) { 

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-heartbeat'></i> Sembuh</span>";

                               }  else if ($recording->kategorihs == 6) { 

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-syringe'></i> Vaksin</span>";

                               } else if ($recording->kategorihs == 7) { 

                                   echo "<p class='bg-success text-light'> <i class='fas fa-notes-medical'></i> Lainnya</p>";

                               }; ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Foto Recording</b></span>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs1)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs3)?>" alt="Card image cap">
                        </div>
                    </div>

                   
                    

                </div>
                </div>

            </div>
            
            
        </div>

        <div class="row text-xs">
            <div  class="col-lg mt-3">
                <div style="border-radius:15px;"  class="card">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data Hewan</b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Unik Produk
                        </div>
                        <div class="col">
                            <?php echo $recording->kode_unik ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama
                        </div>
                        <div class="col">
                        <?php if ($recording->nama_produk == Null) {

                            echo "Belum Ada";

                            } else {

                            echo $recording->nama_produk;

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
                            <?php echo $recording->jenis_produk ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Kategori
                        </div>
                        <div class="col">
                        <?php if ( $recording->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($recording->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($recording->kategori == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Target Bobot
                        </div>
                        <div class="col">
                            <?php echo $recording->bobot." Kg"; ?>
                        </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col">
                            Harga
                        </div>
                        <div class="col">
                            <?php echo $recording->harga_item ?>
                        </div>
                    </div> -->

                </div>
                </div>

               

                <?php

                $this->db->select('*');
                $this->db->from('penanganan');
                $this->db->where('kode_recording', $rows->kode_recording);
                $this->db->order_by("id_penanganan", "ASC");   

                $penanganan = $this->db->get()->result();

                if ($penanganan == null) {

                    echo "Belum Ada Data Treatment";
             
                } else {
                $count = 0;
                 foreach($penanganan as $rows){ 
                $count++ ?>

        <div class="row mt-3 text-xs">
        <div class="col">
            <div style="border-radius:15px;" class="card" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Treatment Ke <?= $count ?></b>
                </div>
                <div class="card-body">
               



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
                    <hr class="my-1">
                    
                   
                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Foto Treatment</b></span>
                        </div>
                    </div>
                    <div class="row mt-2 mb-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $rows->img_penanganan)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $rows->img_penanganan2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $rows->img_penanganan3)?>" alt="Card image cap">
                        </div>
                    </div>

                   

                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Obat Treatment</b></span>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <table class="table table-sm table-bordered">
                                <thead class=" thead-dark">
                                    <tr>
                                    
                                    <th scope="col">Merk</th>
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


                        <?php 
                            $eval = $this->db->get_where('evaluasi_penanganan', ['kode_penanganan' => $rows->kode_penanganan])->row_array();

                            if ($eval) { ?>

                            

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
                    
                   
                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Foto Evaluasi</b></span>
                        </div>
                    </div>
                    <div class="row mt-2 mb-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $eval['fotoeval1'])?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $eval['fotoeval2'])?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $eval['fotoeval3'])?>" alt="Card image cap">
                        </div>
                    </div>

                  
                   


                            <?php } else { ?>



                           <?php }

                            ?>

                   
<!-- 
                    <div class="row my-5">
                        <div class="col">
                            <hr style="border:2px solid orange;">
                        </div>
                    </div>
               -->
                </div>
            </div>
        </div>
     </div>

     <?php }} ?>

     <?php
     
     if ($sehat) { 
        
        echo "
        <div class='row mb-4'>
            <div  class='col-lg mt-3'>
                <div style='border-radius:15px;'  class='card shadow'>
                <div style='border-radius:15px;background:#FBB600;color:white;' class='card-header'>
                    <b>Konfirmasi Sehat</b>
                </div>
                <div class='card-body'>
                    <div class='row'>
                        <div class='col'>
                            Dikonfirmasi Oleh 
                        </div>
                        <div class='col'>".
                        $sehat->nama_konfirmasi."
                        </div>
                    </div>
                    <hr class='my-1'>
                    <div class='row'>
                        <div class='col'>
                            Tanggal Sembuh
                        </div>
                        <div class='col'>".
                        date('d F Y', strtotime($sehat->tgl_konfirmasi))."
                        </div>
                    </div>
                   
                </div>
                </div>

            </div>
            
            
        </div>";
        } ?>



            
            <!-- Selesai -->

            </div>
        </div>
    </div>
</div>
<?php } ?>