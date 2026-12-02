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
    <div class="container-fluid mt-3" style="max-width:600px;">
        <!-- Content Row -->
        <!-- Content Row -->
        <div class="row">
        
        <div class="col-lg">
                <div style="border-radius:15px;" class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    File Dokumen
                </div>
                <div class="card-body">
                    
                    <embed src="<?= base_url('assets/dokumen/' . $insiden_detail->dokumen_insiden )?>" type='application/pdf' width='100%' height='700px'/>

                </div>                         
                </div>
            </div>
        </div>

        <div class="row mt-3" style="margin-bottom:100px;">
        <div class="col-lg">
                <div  style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Detail Insiden
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Insiden
                        </div>
                        <div class="col">
                            <?php echo $insiden_detail->kode_insiden ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Kode Sapi
                        </div>
                        <div class="col">
                            <?php echo $insiden_detail->kode_unik ?>
                        </div>
                    </div>
                    
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Tanggal Insiden
                        </div>
                        <div class="col">
                            <?php echo date('d F Y', strtotime($insiden_detail->tgl_insiden)); ?>
                        </div>
                    </div>

                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Biaya Penggunaan Asuransi
                        </div>
                        <div class="col">
                        <?php  echo "Rp " . number_format($insiden_detail->biaya_insiden, 0, ",", "."); ?>
                        </div>
                    </div>

                </div>
                </div>

                
            </div>
        </div>
            
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

