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
                    
                    <embed src="<?= base_url('assets/dokumen/' . $dokumen->file_dokumen )?>" type='application/pdf' width='100%' height='700px'/>
                </div>                         
                </div>
            </div>
        </div>

        <div class="row mt-3">
        <div class="col-lg">
                <div  style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Detail Dokumen
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Nama Dokumen
                        </div>
                        <div class="col">
                            <?php echo $dokumen->nama_dokumen ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama Customer
                        </div>
                        <div class="col">
                            <?php echo $dokumen->nama_customer ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Kategori
                        </div>
                        <div class="col">
                            <?php 
                            
                                if ($dokumen->kategori == 1) {
                                    echo "Tabungan Qurban";
                                } else if ($dokumen->kategori == 2) {
                                    echo "Investasi";
                                } else {
                                    echo "Investasi";
                                } ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Tanggal dokumen
                        </div>
                        <div class="col">
                            <?php echo date('d F Y', strtotime($dokumen->tgl_dokumen)); ?>
                        </div>
                    </div>

                </div>
                </div>

                <div style="border-radius:15px;" class="card shadow mt-3 mb-3" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Deskripsi
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <?php echo $dokumen->deskripsi ?>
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

