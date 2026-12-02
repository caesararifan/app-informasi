<div style="max-width:600px;" class="container mb-5">

    <div class="row mt-4">
        <div class="col">
            <div class="px-3 pb-2 pt-3 ">
                <div class="row">
                    <div class="col text-center">
                        <img style="width:55%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form class="user" method="post" action="<?= base_url('auth/createdriver'); ?>" enctype="multipart/form-data">
        
        <div class="row justify-content-center">
            <div class="col">
                <div style="background:white;border-radius:10px;" class="card o-hidden border-0 shadow mt-4">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg">
                                <div class="px-4 pt-4 pb-4">

                                    <?= $this->session->flashdata('message'); ?>

                                    <h3>Data Driver</h3>

                                    <div class="form-group">
                                        <span class="text-xs">Nama Driver</span>
                                        <input type="text" class="form-control" name="nama_driver" value="<?= set_value('nama_driver'); ?>" required>
                                        <?= form_error('nama_driver', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">No Telp/WA</span>
                                        <input type="text" class="form-control" name="no_driver" required>
                                        <?= form_error('no_driver', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Plat Nomor</span>
                                        <input type="text" class="form-control" name="plat_nomor" required>
                                        <?= form_error('plat_nomor', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Password</span>
                                        <input type="password" class="form-control" name="password_driver" required>
                                        <?= form_error('password_driver', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Jenis Krangkeng</span>
                                        <select class="form-control" name="jenis_k" id="sel1" required>
                                            <option value="" disabled selected>Pilih</option>
                                            <option value="Besi">Besi</option>
                                            <option value="Bambu">Bambu</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col">
                <div style="background:white;border-radius:10px;" class="card o-hidden border-0 shadow mt-4">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg">
                                <div class="px-4 pt-4 pb-4">

                                    <h3>Foto Data</h3>

                                    <div class="form-group mt-2">
                                        <span class="text-xs">Foto KTP</span>
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFileKtp" name="foto_ktp" required>
                                            <label class="custom-file-label text-left" for="customFileKtp">Choose file</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group mt-2">
                                        <span class="text-xs">Foto Drivers</span>
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFileDriver" name="foto_driver" required>
                                            <label class="custom-file-label text-left" for="customFileDriver">Choose file</label>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col">
                <div style="background:white;border-radius:10px;" class="card o-hidden border-0 shadow mt-4">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg">
                                <div class="px-4 pt-4 pb-4">
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block">
                                        Daftar Driver
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>

</div>

<script>
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>