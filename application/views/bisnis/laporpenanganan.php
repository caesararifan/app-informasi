
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
       
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/createlaporanpenanganan');?>" enctype="multipart/form-data" />
            

    <div class="row mt-4 mb-5">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Hewan Sakit</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">


         <div class="row">

                <div class="col">

                    <b>Kode Recording :</b>

                </div>

                <div class="col">

                    <b>Kode Unik :</b>

                </div>

               
           </div>

           <div class="row">

                <div class="col">

                    <?php echo $recording->kode_recording ?>

                </div>

                <div class="col">

                <?php echo $recording->kode_unik ?>
                    
                </div>

               
           </div>
         
            <div class="row mt-2">

                <div class="col">

                    <b>Judul :</b>

                </div>

                <div class="col">

                    <b>Keterangan :</b>

                </div>

               
           </div>

           <div class="row">

                <div class="col">

                    <?php echo $recording->judul ?>

                </div>

                <div class="col">

                <?php echo $recording->keterangan ?>
                    
                </div>

               
           </div>

           <div class="row mt-3">
            <div class="col">
            <?php if ($recording->kategorihs == 1) {
                      Echo "<button class='btn btn-success btn-block'><i class='fas fa-virus'></i> Ringan</button>";
                  } elseif ($recording->kategorihs == 2) {
                      Echo "<button class='btn btn-warning btn-block'><i class='fas fa-virus'></i> Sedang</button>";
                  } else {
                      Echo "<button class='btn btn-danger btn-block'><i class='fas fa-virus'></i> Berat</button>";
                  }; ?>
               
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
        <h5 style="color:white;">Detail Penanganan</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">

              <div class="col-lg">

                  <div class="form-group">
                      <label for="usr">Penanganan</label>
                      <input type="text" name="penanganan" class="form-control" id="usr">
                      <input type="hidden" name="kode_recording" value="<?php echo $recording->kode_recording ?>" class="form-control" id="usr">
                  </div>

                  <div class="form-group">
                      <label for="comment">Detail Penanganan</label>
                      <textarea class="form-control" name="detail_penanganan" rows="4" id="comment"></textarea>
                  </div>

                  <div class="form-group">
                      <label for="srt">Tanggal Penanganan</label>
                      <input type="date" name="tgl_penanganan" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="srt" />
                  </div>

              </div>   
              
          </div>
                                
        </div>

    </div>

    <div class="row mt-4">


    <div class="col-xl col-lg">

    <div class="card shadow ">
       
        <div class="card-header bg-gradient-primary">
            <h5 style="color:white;">Foto Recording</h5> 
        </div>
       
        <div class="card-body">

            <span class="small">Image 1</span>

            <div class="custom-file my-2">
                    <input type="file" class="custom-file-input" id="customFile" name="img_penanganan">
                    <label class="custom-file-label text-left" for="customFile">Choose file</label>
            </div> 
    
        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-primary">Tambah</button>
            <button type="reset" class="btn btn-default">Batal</button>

        </div>  

    </div>


</form>
<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

                