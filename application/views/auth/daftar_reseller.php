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
    <form method="post" action="<?= base_url('auth/createreseller'); ?>">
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

                               

                                <h3>Data Diri Reseller</h3>

                                        <input type="hidden" name="reference_reseller" value="<?= $id_reseller; ?>">
                                    <div class="form-group">
                                        <span class="text-xs">Nama Reseller</span>
                                        <input type="text" class="form-control" name="nama_reseller" value="<?= set_value('nama_reseller'); ?> ">
                                        <?= form_error('nama_reseller', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">No Telp/WA</span>
                                        <input type="text" class="form-control" name="no_reseller" >
                                        <?= form_error('no_reseller', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Email Reseller</span>
                                        <input type="text" class="form-control" name="email_reseller" >
                                        <?= form_error('email_reseller', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Profesi</span>
                                        <input type="text" class="form-control" name="profesi">
                                        <?= form_error('profesi', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Rencana Jualan</span>
                                            <select class="form-control" name="rencana" id="sel1">
                                                <option value="Pilih">Pilih</option>
                                                <option value="Offline">Offline</option>
                                                <option value="Media Sosial">Online</option>
                                                <option value="Marketplace">Offline & Online</option>
                                            </select>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Apakah punya peternakan sapi ??</span>
                                            <select class="form-control" name="kandang" id="sel1">
                                                <option value="Pilih">Pilih</option>
                                                <option value="Punya">Punya</option>
                                                <option value="Tidak">Tidak</option>
                                            </select>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Jika punya, apakah berminat menjadi mitra bisnis</span>
                                            <select class="form-control" name="mitrabisnis" id="sel1">
                                                <option value="Pilih">Pilih</option>
                                                <option value="Berminat">Berminat</option>
                                                <option value="Tidak">Tidak</option>
                                            </select>
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Alamat Reseller</span>
                                        <textarea class="form-control" rows="5" id="comment" name="alamat_reseller"></textarea>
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

                                <h3>Data Bank Reseller</h3>
                                <span >Data Ini Untuk Pencairan Fee Reseller</span>

                                    
                                    <div class="form-group mt-4">
                                        <span class="text-xs">Nomor Rekening</span>
                                        <input type="text" class="form-control" name="no_rekening" value="<?= set_value('no_rekening'); ?> ">
                                        <?= form_error('no_rekening', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group mt-2">
                                        <span class="text-xs">Nama Rekening</span>
                                        <input type="text" class="form-control" name="nama_rekening" value="<?= set_value('nama_rekening'); ?> ">
                                        <?= form_error('nama_rekening', '<small class="text-danger">', '</small>'); ?>
                                    </div>

                                    <div class="form-group mt-2">
                                        <span class="text-xs">Bank</span>
                                        <input type="text" class="form-control" name="bank_reseller" value="<?= set_value('bank_reseller'); ?> ">
                                        <?= form_error('bank_reseller', '<small class="text-danger">', '</small>'); ?>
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

                                    <div class="form-group">
                                        
                                        <input type="checkbox" name="checkbox" value="Yes" />
                                        <span class="text-xs">Mematuhi standar harga yang sudah ditentukan nusaQu</span>
                                        <?= $this->session->flashdata('checkbox'); ?>
                                    </div><div class="form-group">
                                        
                                        <input type="checkbox" name="checkbox" value="Yes" />
                                        <span class="text-xs">Senantiasa berkoordinasi dengan pihak nusaQu dan konsumen</span>
                                        <?= $this->session->flashdata('checkbox'); ?>
                                    </div><div class="form-group">
                                        
                                        <input type="checkbox" name="checkbox" value="Yes" />
                                        <span class="text-xs">Ikut bertanggungjawab sampai pengiriman hewan qurban</span>
                                        <?= $this->session->flashdata('checkbox'); ?>
                                    </div><div class="form-group">
                                        
                                        <input type="checkbox" name="checkbox" value="Yes" />
                                        <span class="text-xs">Mematuhi <a href="<?= base_url('syarat-dan-ketentuan'); ?>"> Syarat Dan Ketentuan Yang Berlaku</a></span>
                                        <?= $this->session->flashdata('checkbox'); ?>
                                    </div>
                                    
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block">
                                        Daftar Reseller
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