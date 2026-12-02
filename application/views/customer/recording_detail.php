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
      
        <div class="row mb-4">
            <div  class="col-lg mt-3">
                <div style="border-radius:15px;"  class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data Recording</b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Judul
                        </div>
                        <div class="col">
                            <?php echo $recording_detail->judul ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            keterangan
                        </div>
                        <div class="col">
                            <?php echo $recording_detail->keterangan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Foto Recording
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording_detail->fotohs1)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording_detail->fotohs2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording_detail->fotohs3)?>" alt="Card image cap">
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
                    <b>Data Penanganan</b>
                </div>
                <div class="card-body">
                <?php
                if ($penanganan == null) {

                    echo "Belum Ada Data Penanganan";
             
                } else {
                $count = 0;
                 foreach($penanganan as $rows){ 
                $count++ ?>



                    <div class="row">
                        <div class="col">
                        <b> Penanganan Ke <?= $count ?></b>
                        </div>
                    
                    </div>
                    <div class="row">
                        <div class="col-md-3 mt-2">
                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->img_penanganan)?>" alt="Card image cap">
                        </div>
                        <div class="col-md-9 mt-2">
                         <b> Penanganan :</b>  <?= $rows->penanganan ?> <br>
                         <b> Detail Penanganan :</b> <?= $rows->detail_penanganan?>  <br>
                         <b> Tanggal Penanganan :</b>  <?= date('d F Y', strtotime($rows->tgl_penanganan));?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <hr>
                        </div>
                    </div>
                <?php }} ?>
                </div>
            </div>
        </div>
     </div>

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

    
     
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

