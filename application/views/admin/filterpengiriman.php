
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/filter');?>" enctype="multipart/form-data" />
            
<!-- Content Row -->

<div class="row mt-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Detail Filter</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

        <div class="row">

              <div class="col-lg-6">

                  <div class="form-group">
                      <label for="usr">Provinsi</label>

                     <select name="provinsi" class="form-control">

                                
                                <option> Pilih </option>

                                <?php 
                                    foreach($provinsi as $prov)
                                    {
                                       $query2 = $this->db->get_where('wilayah_provinsi', ['id' => $prov['provinsi']])->row_array();

                                        echo '<option value="'.$prov['provinsi'].'">'.$query2['nama'].'</option>';
                                    }
                                    
                                ?>

                                
                    </select>
                    
                  </div>

                  <div class="form-group">
                      <label for="usr">Kecamatan</label>

                     <select name="kecamatan" class="form-control" >

                                
                                <option> Pilih </option>

                                <?php 
                                    foreach($kecamatan as $prov)
                                    {
                                       $query2 = $this->db->get_where('wilayah_kecamatan', ['id' => $prov['kecamatan']])->row_array();

                                        echo '<option value="'.$prov['kecamatan'].'">'.$query2['nama'].'</option>';
                                    }
                                    
                                ?>

                                
                    </select>
                    
                  </div>

                  <div class="form-group">
                      <label for="usr">Tanggal Kirim</label>

                     <select name="tanggalkirim" class="form-control" i>

                                
                                <option value=""> Pilih </option>

                                <?php 
                                    foreach($tanggal_kirim as $tk)
                                    {

                                        if ( $tk['tanggal_kirim'] == 1) {

                                            $tanggalkirim = "H-7";
            
                                         } elseif ( $tk['tanggal_kirim'] == 2) {
            
                                            $tanggalkirim = "H-6";
            
                                         } elseif ( $tk['tanggal_kirim'] == 3) {
            
                                            $tanggalkirim = "H-5";
            
                                         } elseif ( $tk['tanggal_kirim'] == 4) {
            
                                            $tanggalkirim = "H-4";
            
                                         } elseif ( $tk['tanggal_kirim'] == 5) {
            
                                            $tanggalkirim = "H-3";
            
                                         } elseif ( $tk['tanggal_kirim'] == 6) {
            
                                            $tanggalkirim = "H-2";
            
                                         } elseif ( $tk['tanggal_kirim'] == 7) {
            
                                            $tanggalkirim = "H-1";
            
                                         } elseif ( $tk['tanggal_kirim'] == 8) {
            
                                            $tanggalkirim = "H";
            
                                         } elseif ( $tk['tanggal_kirim'] == 9) {
            
                                            $tanggalkirim = "H+1";
            
                                         } elseif ( $tk['tanggal_kirim'] == 10) {
            
                                            $tanggalkirim = "H+2";
            
                                         } elseif ( $tk['tanggal_kirim'] == 11) {
            
                                            $tanggalkirim = "H+3";
                                         } 

                                        echo '<option value="'.$tk['tanggal_kirim'].'">'.$tanggalkirim.'</option>';
                                    }
                                    
                                ?>

                                
                    </select>
                    
                  </div>
                  
                  <div class="form-group">
                      <label for="usr">Posisi Kandang</label>

                     <select name="posisikandang" class="form-control" >

                                
                                <option value=""> Pilih </option>
                                <?php foreach ($mitrabisnis as $item): ?>
                                                        <option value="<?= $item->id_mitra; ?>"><?= $item->nama_mitra; ?></option>
                                                <?php endforeach; ?>

                                
                    </select>
                    
                  </div>
            

              </div>

              <div class="col-lg-6">

              <div class="form-group">
                      <label for="usr">Kota</label>

                     <select name="kabupaten" class="form-control" >

                                
                                <option> Pilih </option>

                                <?php 
                                    foreach($kota as $prov)
                                    {
                                       $query3 = $this->db->get_where('wilayah_kabupaten', ['id' => $prov['kota']])->row_array();

                                        echo '<option value="'.$prov['kota'].'">'.$query3['nama'].'</option>';
                                    }
                                    
                                ?>

                                
                    </select>
                    
                  </div>

                  <div class="form-group">
                      <label for="usr">Kelurahan</label>

                     <select name="kelurahan" class="form-control">

                                
                                <option value=""> Pilih </option>

                                <?php 
                                    foreach($kelurahan as $prov)
                                    {
                                       $query2 = $this->db->get_where('wilayah_desa', ['id' => $prov['kelurahan']])->row_array();

                                        echo '<option value="'.$prov['kelurahan'].'">'.$query2['nama'].'</option>';
                                    }
                                    
                                ?>

                                
                    </select>
                    
                  </div>

                  <div class="form-group">
                      <label for="usr">Sesi Kirim</label>

                     <select name="sesikirim" class="form-control">

                                
                                <option value=""> Pilih </option>

                                <?php 
                                    foreach($sesikirim as $tk  )
                                    {

                                        if ( $tk['sesi_kirim'] == 1) {

                                            $sesikirim = "Sesi 1 (Jam 12 Malam - Jam 12 Siang)";
            
                                         } elseif ( $tk['sesi_kirim'] == 2) {
            
                                            $sesikirim = "Sesi 2 (Jam 12 Siang - Jam 12 Malam)";
            
                                         }

                                        echo '<option value="'.$tk['sesi_kirim'].'">'.$sesikirim.'</option>';
                                    }
                                    
                                ?>

                                
                    </select>
                    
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

