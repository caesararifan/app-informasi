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

    <form class="user" method="post" action="<?= base_url('nusafarm/createobat'); ?>" enctype="multipart/form-data" />

            <div class="row mt-4">
             <div class="col-12  mb-2">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Evaluasi Treatment</b>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-lg">
                            <div>
                                 <div class="form-group">
                                    <label for="usr">Merk</label>
                                    <input type="text" name="merk" class="form-control" id="usr">
                                    
                                </div>

                                <div class="form-group">
                                    <label for="usr">Kandungan</label>
                                    <input type="text" name="kandungan" class="form-control" id="usr">
                                    
                                </div>

                                <div class="form-group">
                                    <label for="usr">Isi Per Kemasan</label>
                                    <input type="text" name="satuan" class="form-control" id="usr">
                                    
                                </div>

                                <div class="form-group">
                                    <label for="usr">Jumlah Stok</label>
                                    <input type="text" name="jumlah_detail" class="form-control" id="usr">
                                    
                                </div>

                                <div class="form-group">
                                    <label for="comment">Keterangan</label>
                                    <textarea class="form-control" name="keterangan" rows="4" id="comment"></textarea>
                                </div>

                                <div class="form-group">
                                    <label for="usr">Harga</label>
                                    <input type="text" name="harga_obat" class="form-control" id="usr">
                                    
                                </div>

                                <div class="form-group">
                                    <label for="srt">Satuan</label>
                                        <select class="form-control" id="sel1" name="definisi">
                                            
                                            <option>Pilih Satuan</option>
                                            <option value="ml">Ml</option>
                                            <option value="btr">Btr</option>
                                            
                                        </select>
                                    </div>

                                    <button style="border-radius:15px;" type="submit" class="btn btn-success btn-block mt-4">
                                        Tambah Obat
                                    </button>
                                    
                                
                            </div>
                        </div>
                    </div>
                    

                </div>
            </div>
         </div>

         </div>



         
        </div>
        </form>
                                
       
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->


           