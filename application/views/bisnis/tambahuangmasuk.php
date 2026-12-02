
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
       
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/createuangmasuk');?>" enctype="multipart/form-data" />
            

    
<!-- Content Row -->

<div class="row mt-4 mb-5">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Detail Uang Masuk</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">

              <div class="col-lg">

                  <div class="form-group">
                      <label for="usr">Keterangan</label>
                      <input type="text" name="keterangan" class="form-control">
                  </div>

                  <div class="form-group">
                  <label for="srt">Jenis Pemasukan</label>
                  <select class="form-control" id="sel1" name="jenis_pemasukan">
                        <option>Pilih</option>
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer">Transfer</option>
                        <option value="Lainnya">Lainnya</option>
                   </select>
                  </div>

                  <div class="form-group">
                      <label for="usr">Jumlah Pemasukan</label>
                      <input type="text" name="jumlah_pemasukan" id="currency-field" pattern="^\Rp\d{1,3}(,\d{3})*(\.\d+)?Rp" value="" data-type="currency" class="form-control" placeholder="">
                  </div>

                  <div class="form-group">
                  <label for="srt">Tanggal Pemasukan</label>
                      <input type="date" name="tgl_pemasukan" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="srt" />
                  </div>

                  

              </div>

              
              
          </div>
                                
        </div>
    </div>

    <div class="row mt-4">


<div class="col-xl col-lg">
    <div class="card shadow ">
       
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Foto Laporan</h5>
            
        </div>
       
        <div class="card-body">

        <span class="small">Image 1</span>

            <div class="custom-file my-2">
                    <input type="file" class="custom-file-input" id="customFile" name="img_pemasukan">
                    <label class="custom-file-label text-left" for="customFile">Choose file</label>
            </div>

        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-primary"> Tambah Pemasukan</button>
            <button type="reset" class="btn btn-default"> Batal</button>

        </div>  

    </div>
</form>
<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

