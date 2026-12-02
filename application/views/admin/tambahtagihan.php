<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
       
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('admin/createtagihan') ?>" method="post" enctype="multipart/form-data" />
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                <h5 style="color:white;">Detail Suplier</h5>
                    
                </div>
                <!-- Card Body -->
                <div class="card-body">

                <div class="row">

                    <div class="col-lg">
                        <div class="form-group">

                                <label for="usr">Tanggal Tagihan :</label>
                                <input type="date" name="tgl_tagihan" class="form-control" id="tgl">

                        </div>
                    </div>

                </div>

            
                <div class="row">

                    <div class="col-lg">
                        <label for="cstm">Data Suplier :</label>
                        <div class="form-group">

                            <select class="js-get-sp form-control id" id="cstm" name="id_suplier">
                                            
                            </select>

                        </div> 
                    </div>

                </div>


                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->

<div class="row mt-4 mb-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Data Tagihan</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

            <div class="row">

                <div class="col">

                    <div class="form-group">

                        <label for="cstm">Judul tagihan :</label>
                        <input type="text" name="judul_tagihan" class="form-control jumlah">

                    </div>

                    <div class="form-group">

                        <label for="comment">Keterangan :</label>
                        <textarea class="form-control" name="keterangan_tagihan" rows="5" id="keterangan"></textarea>
                        

                    </div>

                     <div class="form-group">

                        <label for="cstm">Jumlah Tagihan :</label>
                        <input type="text" name="jumlah_tagihan" class="form-control jumlah">

                    </div>

                    
                    <div class="form-group">

                        <label for="comment">Bukti Tagihan :</label>
                        <input type="file" name="bukti_tagihan" class="form-control jumlah" size="20">

                    </div>

                </div>

            
                
                
            </div>
                     
        </div>

        <div class="card-footer">

                <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
                <button type="reset" class="btn btn-default">Batal</button>
        </div>  

        </div>
</form>
<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
</div>

