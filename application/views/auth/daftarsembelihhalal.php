<div style="max-width:600px;" class="container mb-5">

    <div class="row mt-4">
        <div class="col">

            <div class="px-3  pb-2 pt-3 ">

                <div class="row">

                    <div class="col text-center">

                        <img style="width:55%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">

                    </div>
                    
                </div>

            </div>

        </div>
        
    </div>

    <form class="user" method="post" action="<?= base_url('auth/createsembelihhalal'); ?> " enctype="multipart/form-data" />

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col">

            <div style="background:white;border-radius:10px;" class="card o-hidden border-0  shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg">
                            <div class="px-4 pt-4 pb-4">

                                <?= $this->session->flashdata('message'); ?>

                               
                                <h3>Data</h3>

                                    <div class="form-group">
                                        <span class="text-xs">Nama Lengkap (Untuk Penulisan Sertifikat) </span>
                                        <input type="text" class="form-control" name="nama_lengkap" value="<?= set_value('nama_lengkap'); ?> ">
                                        <?= form_error('nama_lengkap', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">No Whatsapp</span>
                                        <input type="text" class="form-control" name="no_wa">
                                        <?= form_error('no_wa', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Jenis Kelamin</span>
                                            <select class="form-control" name="jenis_k" id="sel1">
                                                <option value="Pilih">Pilih</option>
                                                <option value="Laki Laki">Laki Laki</option>
                                                <option value="Perempuan">Perempuan</option>
                                            </select>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Alamat Lengkap</span>
                                        <input type="text" class="form-control" name="alamat_lengkap">
                                        <?= form_error('alamat_lengkap', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Apakah Pernah Mengikuti Pelatihan Sejenis ??</span>
                                            <select class="form-control" name="pernah_pelatihan" id="sel1">
                                                <option value="Pilih">Pilih</option>
                                                <option value="Pernah">Pernah</option>
                                                <option value="Belum Pernah">Belum Pernah</option>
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

            <div style="background:white;border-radius:10px;" class="card o-hidden border-0  shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg">
                            <div class="px-4 pt-4 pb-4">

                                <h3>File Data</h3>

                                <p>Jika Anda Adalah Customer nusaQu Silahkan Upload Bukti Pembayaran Ataupun Kontrak</p>
                                <p>Jika Anda Bukan Customer nusaQu Silahkan Upload Bukti Pembayaran Untuk Daftar</p>

                                    <div class="form-group mt-2">
                                        <span class="text-xs">File Pendukung</span>
                                        <div class="custom-file my-2">
                                                <input type="file" class="custom-file-input" id="customFile" name="file_pendukung">
                                                <label class="custom-file-label text-left" for="customFile">Choose file</label>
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

            <div style="background:white;border-radius:10px;" class="card o-hidden border-0  shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg">
                            <div class="px-4 pt-4 pb-4">

                                    
                                    
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block">
                                        Daftar 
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