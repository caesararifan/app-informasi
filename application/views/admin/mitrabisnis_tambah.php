
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createmitrabisnis');?>" enctype="multipart/form-data" />
            
<!-- Content Row -->

<div class="row mt-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Detail Mitra Bisnis</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">

              <div class="col-lg-6">

                  <div class="form-group">
                  <label for="srt">Nama Mitra Bisnis</label>
                      <input type="text" name="nama_mitra" class="form-control">
                  </div>

                  <div class="form-group">
                  <label for="srt">No HP Mitra</label>
                      <input type="text" name="no_mitra" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                      <label for="srt">Password</label>
                      <input type="text" name="password_mitra" class="form-control" id="usr">
                  </div>

                 

              </div>

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="comment">Alamat Mitra</label>
                      <textarea class="form-control" name="alamat_mitra" rows="4" id="comment"></textarea>
                  </div>


              </div>
              
          </div>
                                
        </div>
    </div>

    <div class="row mt-4">


<div class="col-xl col-lg">
    <div class="card shadow ">
       
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Foto Mitra Bisnis</h5>
            
        </div>
       
        <div class="card-body">

        <span class="small">Foto Mitra Bisnis 1</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto_mitra">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        <span class="small">Foto Mitra Bisnis 2</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto_mitra2">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        <span class="small">Foto Mitra Bisnis 3</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto_mitra3">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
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
