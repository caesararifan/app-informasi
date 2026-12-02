                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                       
                    </div>

                    <!-- Content Row -->
                    <!-- Content Row -->
                    <div class="row mb-4">
                    
                    <div class="col-lg-6">
                            <div class="card shadow">
                                <div class="card-header">
                                    Foto Recording
                                </div>
                                <div class="card-body">
                                    

                                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs1)?>" alt="Card image cap">
                                            </div>
                                            <div class="carousel-item">
                                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs2)?>" alt="Card image cap">
                                            </div>
                                            <div class="carousel-item">
                                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs3)?>" alt="Card image cap">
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
                                Data Sapi
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        Kode Unik
                                    </div>
                                    <div class="col">
                                        <?php echo $recording->kode_unik ?>
                                    </div>
                                </div>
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
                                <div class="row">
                                    <div class="col">
                                        Jenis Produk
                                    </div>
                                    <div class="col">
                                        <?php echo $recording->jenis_produk?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        Status
                                    </div>
                                    <div class="col">
                                    <?php if ( $recording->status_produk == 1) {
                                         echo  "Sold";
                                     } elseif ( $recording->status_produk == 2) {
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
                                <div class="row">
                                    <div class="col">
                                        Tanggal Masuk
                                    </div>
                                    <div class="col">
                                        <?php echo date('d F Y', strtotime($recording->tgl_masuk)); ?>
                                    </div>
                                </div>
    
                            </div>
                            </div>

                            <div class="card shadow mt-4" >
                                <div class="card-header">
                                    Data Recording
                                </div>
                            <div class="card-body">

                                    <div class="row">
                                        <div class="col">
                                            <b>judul :</b>
                                        </div>
                                        
                                    </div>
                                    <div class="row">
                                        
                                        <div class="col">
                                            <?php echo $recording->judul ?>
                                        </div>
                                    </div>


                                    <div class="row mt-2">
                                        <div class="col">
                                            <b>Keterangan :</b>
                                        </div>
                                        
                                    </div>

                                    <div class="row">
                                        
                                        <div class="col">
                                            <?php echo $recording->keterangan ?>
                                        </div>
                                    </div>
        
                                
        
                                </div>

                                <div class="card-footer">

                                    <?php if ($recording->kategorihs == 6) {
                                        echo anchor('admin/hapusprodut/' .$recording->id_product,'<button class="btn  btn-danger mt-2"><i class="fa fa-info-circle"></i> Hapus Recording</button>');
                                    } else if ($recording->kategorihs == 7) {
                                        echo anchor('bisnis/hapusprodut/' .$recording->id_product,'<button class="btn  btn-danger mt-2"><i class="fa fa-info-circle"></i> Hapus Recording</button>');
                                    } else {

                                        echo anchor('admin/hapusprodut/' .$recording->id_product,' <button class="btn  btn-danger mt-2"><i class="fa fa-info-circle"></i> Hapus Recording</button>');

                                        echo anchor('bisnis/penanganan/' .$recording->kode_recording,' <button class="btn btn-info mt-2"><i class="fas fa-medkit"></i> Penanganan</button>');

                                        echo " <button class='btn btn-success mt-2' data-toggle='modal' data-target='#ModalPen'><i class='fas fa-heartbeat'></i> Konfirmasi Sehat </button>";
                                    }; ?>
                                   

                                  
                                    </div>
                               
                            
                            </div>
                           
                           
                        </div>
                        
                    </div>

                    <div class="row mt-3">
                        <div class="col">
                            <?php if ($sehat != NULL) {
                                echo "<div class='alert alert-success'>
                                <strong>Alhamdulillah Sapinya Sudah Sehat Pada Tanggal ".date('d F Y', strtotime($sehat->tgl_konfirmasi))." Dikonfirmasi Oleh ".$sehat->nama_konfirmasi." </strong> 
                              </div>";
                            } else {
                               
                            } ?>
                        </div>
                    </div>

                    <?php if ($recording->kategorihs == 6) {
                           echo "Tidak Ada Data Penanganan";
                       } else if ($recording->kategorihs == 7) {
                           echo "Tidak Ada Data Penanganan";
                       } else {
                        
                        echo "<div class='row'>
                        <div class='col'>
                            <span style='font-size:30px;' class='text-black-50'>Data Penanganan</span>
                        </div>
                    </div>";

                       }; ?>

                   

                    <?php   

                        $count = 0;  
                        foreach($penanganan as $rows){ 
                        $count++;

                    ?>

                    <div class="row mt-3 mb-3">
                        <div class="col">
                            <div  class="card shadow" >
                                <div  class="card-header">
                                    <b> Penanganan Ke <?= $count ?> <?php echo date('d F Y', strtotime($rows->tgl_penanganan)); ?></b>
                                </div>
                                <div class="card-body">

                                    <div class="row">
                                            <div class="col">
                                                <b>Foto Penanganan</b>
                                            </div>
                                            
                                    </div>

                                   <div class="row mt-2">
                                    <div class="col-md-4 mb-2">
                                        <img style="border-radius:15px;width:80%;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->img_penanganan)?>" alt="Card image cap">
                                    </div>
                                    <div class="col-md-8">

                                        <div class="row">
                                            <div class="col">
                                                <b>Penanganan</b>
                                            </div>
                                            
                                        </div>

                                        <div class="row">
                                           
                                            <div class="col">
                                                <?= $rows->penanganan ?>
                                            </div>
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col">
                                                <b>Detail Penanganan</b>
                                            </div>
                                            
                                        </div>

                                        <div class="row">
                                           
                                            <div class="col">
                                                <?= $rows->detail_penanganan ?>
                                            </div>
                                        </div>
                                        
                                    </div>
                                   </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <?php } ?>
                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

<!-- Modal Add New Product -->
<div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Sehat</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        
    </div>
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/konfirmasisehat');?>" enctype="multipart/form-data" />

    <div class="modal-body">

            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">Nama Yang Menyatakan :</label>
                        <input type="text" name="nama_konfirmasi" class="form-control bobot">
                        <input type="hidden" name="kode_recording" value="<?= $rows->kode_recording ?>" class="form-control bobot">

                       
                    </div> 
                
                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">
                        <input type="date" name="tgl_konfirmasi" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="srt" />
                    </div> 
                
                </div>
            </div>
    </div>

    
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Konfirmasi Sehat </button>
    </div>
    </form>
    </div>
</div>
</div>
