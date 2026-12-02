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
    <div class="container-fluid mt-3 " style="max-width:600px;margin-bottom:100px;">
        <!-- Content Row -->
        <div class="row">
        <div class="col-lg">
            <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Data Diri 
                </div>
                <form action="<?php echo base_url('suplier/update_akunsuplier') ?>" method="post">
                <div class="card-body">

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Kode Unik Mitra</span>
                            <input type="text" class="form-control" name="kode_suplier" value="<?php echo $akunsuplier->kode_suplier?>" readonly />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Nama</span>
                            <input type="text" class="form-control" name="nama_suplier" value="<?php echo $akunsuplier->nama_suplier ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">No HP</span>
                            <input type="text" class="form-control" name="no_suplier" value="<?php echo $akunsuplier->no_suplier ?>" >
                        </div>
                    </div>

                    

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Lokasi</span>
                            <textarea style="height:120px;" class="form-control" name="lokasi_suplier"><?php echo  $akunsuplier->lokasi_suplier ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Data</button>
                </div>
                </form>
            </div>
        </div>
            
            
        </div>
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

