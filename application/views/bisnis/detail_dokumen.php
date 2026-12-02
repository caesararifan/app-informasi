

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
                    
                    <div class="col-lg">
                            <div class="card shadow">
                            <div class="card-header">
                                File Dokumen
                            </div>
                            <div class="card-body">
                                <embed src="<?= base_url('assets/dokumen/' . $dokumen->file_dokumen )?>" type='application/pdf' width='100%' height='700px'/>
                            </div>                         
                            </div>
                        </div>
                    </div>

                    <div class="row">

                    <div class="col-lg">

                            <div class="card shadow" >
                            <div class="card-header">
                                Data Dokumen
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
                                <div class="row">
                                    <div class="col">
                                        Nama Customer
                                    </div>
                                    <div class="col">
                                        <?php echo $dokumen->nama_customer ?>
                                    </div>
                                </div>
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

                            <div class="card shadow mt-4" >
                            <div class="card-header">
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

