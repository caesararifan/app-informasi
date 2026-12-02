
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('admin/createsuratjalan') ?>" method="post" id="SimpanData" enctype="multipart/form-data" />
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                <h5 style="color:white;">Detail Surat Jalan</h5>
                    
                </div>
                <!-- Card Body -->
                <div class="card-body">

                <div class="row">
                    <div class="col-lg">
                        <div class="form-group">
                                <label for="usr">Hari Kirim :</label>

                                <select class="form-control" id="sel1" name="srtgl_kirim">
                                        <option value="0">Pilih</option>
                                        <option value="1">H-7</option>
                                        <option value="2">H-6</option>
                                        <option value="3">H-5</option>
                                        <option value="4">H-4</option>
                                        <option value="5">H-3</option>
                                        <option value="6">H-2</option>
                                        <option value="7">H-1</option>
                                        <option value="8">H</option>
                                        <option value="9">H+1</option>
                                        <option value="10">H+2</option>
                                        <option value="11">H+3</option>
                                        
                                </select>

                            </div>
                        </div>

                        <div class="col-lg">
                        <div class="form-group">
                                <label for="usr">Sesi Kirim :</label>
                                <select class="form-control" id="sel1" name="srsesi_kirim">
                                    <option value="">Pilih</option>
                                    <option value="1">Sesi 1 (Jam 12 Malam - Jam 12 Siang)</option>
                                    <option value="2">Sesi 2 (Jam 12 Siang - Jam 12 Malam)</option>
                                    
                            </select>
                            </div>
                        </div>
                </div>

            
            <div class="row">
                <div class="col-lg">
                    <label for="cstm">keterangan Surat Jalan :</label>
                    <div class="form-group">

                       <textarea class="form-control" name="keterangansj"></textarea>
                    </div> 
                </div>
            </div>


            <div class="row">
                <div class="col">
                <div class="form-group">
                                <label for="usr">Posisi Kandang :</label>

                                <select class="form-control" id="sel1" name="posisi_suratjalan">

                                        <option value="0">Pilih</option>

                                        
                                                <option value="">Pilih</option>
                                                <?php foreach ($mitrabisnis as $item): ?>
                                                        <option value="<?= $item->id_mitra; ?>"><?= $item->nama_mitra; ?></option>
                                                <?php endforeach; ?>
                                    
                                        
                                </select>

                            </div>
                        </div>
                </div>
            </div>

                </div>
                <div class="card-footer">

                <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
                <button type="reset" class="btn btn-default">Batal</button>
        </div>  
            </div>
        </div>
        
    </div>
    

   
</form>
<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
</div>

