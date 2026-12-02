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
<div class="container-fluid mt-3 mb-4" style="max-width:600px;">
    <!-- Content Row -->
    <div class="row">
        <div class="col-lg">
            <div style="border-radius:15px;" class="card shadow">
            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/profile/'. $akun->img)?>" alt="Card image cap">
            
            </div>
                            
        </div>

    </div>

<div class="row mt-3">
<form action="<?php echo base_url('customer/update_profil') ?>" method="post" enctype="multipart/form-data" />
        <div class="col text-right">
        <input type="hidden" class="form-control" name="kode_mitra" value="<?php echo $akun->kode_mitra?>">

             <div class="custom-file mb-3">
                <input type="file" class="custom-file-input" id="customFile" name="img">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
            </div>

            <a href="<?= base_url('customer/akun'); ?>"><button type="button" class="btn btn-sm btn-primary">Kembali</button></a>
            <button type="submit" class="btn btn-sm btn-primary">Ubah Foto Profil</button>

        </div>
</form>
</div>
</div>
</div>
            <!-- End of Main Content -->

