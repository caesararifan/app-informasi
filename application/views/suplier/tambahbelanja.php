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

                                <form class="user" method="post" action="<?= base_url('suplier/createbelanja'); ?>" enctype="multipart/form-data" />

                                <h3>Tambah Belanja</h3>

                                    <div class="form-group">
                                        <span class="text-xs">Judul</span>
                                        <input type="text" class="form-control" name="judul_belanja">
                                      
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Jumlah Hewan</span>
                                        <input type="text" class="form-control" name="jumlah_hewan">
                                       
                                    </div>

                                    <div class="form-group">
                                        <span class="text-xs">Total Belanja</span>
                                          <div class="input-group">
                                            <div class="input-group-prepend mt-1">
                                                <div class="input-group-text text-xs">Rp</div>
                                            </div>
                                            <input type="text"  id="currency-field" pattern="^\Rp\d{1,3}(,\d{3})*(\.\d+)?Rp" value="" data-type="currency" name="total_belanja" class="form-control mt-1">
                                        </div>
                                       
                                    </div>

                                     <div class="form-group">

                                        <span class="text-xs">Keterangan</span>
                                        <textarea name="keterangan" class="form-control" cols="10" rows="3"></textarea>
                                       
                                     </div>


                                    <div class="form-group">
                                        <span class="text-xs">Bukti Belanja</span>
                                        <div class="custom-file my-2">
                                            <input type="file" class="custom-file-input" id="customFile" name="bukti_belanja">
                                            <label class="custom-file-label text-left" for="customFile">Choose file</label>
                                        </div>

                                    </div>

                                   
                                    <div class="form-group mb-4 mt-2">
                                        <span class="text-xs">Tanggal</span>
                                        <input type="date" name="tgl_belanja" class="form-control">
                                      
                                    </div>

                                   
                                    
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block">

                                        Tambah Belanja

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
