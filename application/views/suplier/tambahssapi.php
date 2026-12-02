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
    <div class="container-fluid mt-3"  style="max-width:600px;margin-bottom:100px;" >

        <div class="row">
         <div class="col-12  mb-3">
             <div style="background:white;border-radius:15px;" class="card shadow">
                <div class="card-body">
                <div class="row">
                        <div class="col-lg">
                            <div>

                                <?= $this->session->flashdata('message'); ?>

                                <form class="user" method="post" action="<?= base_url('suplier/createssapi'); ?>" enctype="multipart/form-data" />

                                <h3>Tambah Sapi</h3>

                                    <div class="form-group">
                                        <span class="text-xs">Kode</span>
                                        <input type="text" class="form-control" name="kode_ssuplier" value="<?= set_value('kode_ssuplier'); ?> ">
                                        <?= form_error('kode_ssuplier', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Jenis</span>
                                        <input type="text" class="form-control" name="jenis_ssuplier" >
                                        <?= form_error('jenis_ssuplier', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Bobot</span>
                                        <input type="text" class="form-control" name="bobot_ssuplier" >
                                        <?= form_error('bobot_ssuplier', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Harga</span>
                                        <input type="text" class="form-control" name="harga_ssuplier">
                                        <input type="hidden" class="form-control" name="kategori_ssuplier" value="1">
                                        <?= form_error('harga_ssuplier', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Foto Sapi 1</span>
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="img_ssuplier">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                        </div>

                                    </div>
                                    <div class="form-group">
                                        <span class="text-xs">Foto Sapi 2</span>
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="img_ssuplier2">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                        </div>

                                    </div>
                                    <div class="form-group">
                                        <span class="text-xs">Foto Sapi 3</span>
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="img_ssuplier3">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                        </div>

                                    </div>

                                   
                                    <div class="form-group mb-4 mt-2">
                                        <span class="text-xs">Tanggal</span>
                                        <input type="date" name="tgl_ssuplier" class="form-control"  value="<?= set_value('tgl_ssuplier'); ?>">
                                        <?= form_error('tgl_ssuplier', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                   
                                    
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block">
                                        Tambah Sapi
                                    </button>
                                    

                                </form>
                                
                            </div>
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
