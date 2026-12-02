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
                <form action="<?php echo base_url('reseller/update_akunreseller') ?>" method="post">
                <div class="card-body">

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Kode Unik Mitra</span>
                            <input type="text" class="form-control" name="kode_reseller" value="<?php echo $akunreseller->kode_reseller?>" readonly />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Nama</span>
                            <input type="text" class="form-control" name="nama_reseller" value="<?php echo $akunreseller->nama_reseller ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">No HP</span>
                            <input type="text" class="form-control" name="no_reseller" value="<?php echo $akunreseller->no_reseller ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Email</span>
                            <input type="text" class="form-control" name="email_reseller" value="<?php echo $akunreseller->email_reseller ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Alamat</span>
                            <textarea style="height:120px;" class="form-control" name="alamat_reseller"><?php echo  $akunreseller->alamat_reseller ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Profesi</span>
                            <input type="text" class="form-control" name="profesi" value="<?php echo $akunreseller->profesi ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Rencana Jualan</span>
                            <select class="form-control" name="rencana" id="sel1">
                                                <option value="<?php echo $akunreseller->rencana ?>"><?php if ($akunreseller->rencana == null) {
                                                    echo "Pilih";
                                                } else {
                                                    echo $akunreseller->rencana;
                                                }  ?></option>
                                                <option value="Offline">Offline</option>
                                                <option value="Online">Online</option>
                                                <option value="Offline&Online">Offline & Online</option>
                                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Kandang</span>
                            <select class="form-control" name="kandang" id="sel1">
                                                <option value="<?php echo $akunreseller->kandang ?>"><?php if ($akunreseller->kandang == null) {
                                                    echo "Pilih";
                                                } else {
                                                    echo $akunreseller->kandang;
                                                }  ?></option>
                                              
                                               
                                                <option value="Punya">Punya</option>
                                                <option value="Tidak">Tidak</option>
                                           
                                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Mitra Bisnis</span>
                            <select class="form-control" name="mitrabisnis" id="sel1">
                                                <option value="<?php echo $akunreseller->mitrabisnis ?>"><?php if ($akunreseller->mitrabisnis == null) {
                                                    echo "Pilih";
                                                } else {
                                                    echo $akunreseller->mitrabisnis;
                                                }  ?></option>
                                              
                                               
                                                <option value="Berminat">Berminat</option>
                                                <option value="Tidak">Tidak</option>
                                           
                                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Nomor Rekening</span>
                            <input type="text" class="form-control" name="no_rekening" value="<?php echo $akunreseller->no_rekening ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Nama Rekening</span>
                            <input type="text" class="form-control" name="nama_rekening" value="<?php echo $akunreseller->nama_rekening ?>" >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col form-group">
                            <span class="text-xs">Bank</span>
                            <input type="text" class="form-control" name="bank_reseller" value="<?php echo $akunreseller->bank_reseller ?>" >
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

