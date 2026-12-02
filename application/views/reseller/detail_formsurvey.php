<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;" >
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

    <?php
        
        $menu = $this->uri->segment(3);
        $query = $this->db->get_where('alamat_produk', ['id_product' => $menu])->row_array();

        ?>
    <!-- Begin Page Content -->
    <div class="container-fluid mt-3" style="max-width:600px;margin-bottom:100px;">

    <div class="row mt-4 mb-2">
        <div class="col">
            <div class="alert alert-success">
                <div class="row">
                    <div class="col">
                        <strong>Status</strong>

                        <?php 

                            if ($formsurvey == null) {

                                echo "Belum Ada Surat jalan";

                            } else {

                                if ($formsurvey->status_fs == 1) {
                                    
                                    echo "Sudah Sampai Kandang";

                                } else if ($formsurvey->status_fs == 2) {

                                    echo "Selesai";

                                } else if ($formsurvey->status_fs == 3) {

                                    echo "Terkirim";

                                } else {
                                    
                                    echo "Akan Berkunjung";
                                }
                               

                            }

                        ?>

                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <hr class="my-2"> 
                    </div>
                </div>
                <div class="row">
                    <div class="col-9">
                        <strong>Kode Survey</strong>
                        <?php echo $formsurvey->kode_fs  ?>
                    </div>
                </div>
            
    
              
            </div>
        </div>
    </div>
       
        <div class="row">
        <div class="col">
                <div style="border-radius:15px;" class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Informasi Customer
                </div>
                <div class="card-body">

                <div class="row ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Nama</span>
                    </div>
                    <div class="col">
                         <span class="text-black-50 text-xs">No</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                    <?PHP echo $formsurvey->nama_customer; ?>
                    
                    </div>
                    <div class="col">
                        <?PHP echo $formsurvey->no_customer; ?>
                    </div>
                 </div>

                 <div class="row mt-1">
                    <div class="col">
                        <span class="text-black-50 text-xs">Tanggal</span>
                    </div>
                    <div class="col">
                        <span class="text-black-50 text-xs">Jam</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                        <?PHP echo $formsurvey->tanggal_fs; ?>
                    </div>
                    <div class="col">
                        <?PHP echo $formsurvey->jam_fs; ?>
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Domisili</span>
                    </div>
                    <div class="col">
                        <span class="text-black-50 text-xs">Perihal</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                         <?PHP echo $formsurvey->domisili_fs; ?>
                    </div>
                    <div class="col">
                         <?PHP if ($formsurvey->perihal_fs == 1) {
                            echo "Tabungan Qurban";
                         } elseif ($formsurvey->perihal_fs == 2) {
                             echo "Kemitraan Sapi";
                         } else {
                            echo "Lainnya";
                         }  ?>
                    </div>
                 
                </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Catatan</span>
                    </div>
                    
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">

                    <?PHP echo $formsurvey->catatan_fs; ?>

                    </div>
                   
                 </div>


                <div class="row mt-1 text-center ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Kandang Tujuan</span>
                    </div>
                    
                 </div>

                 <div class="row mt-1 text-center ">
                    <div class="col">

                    
                    <button class="btn btn-block btn-success"><?PHP if ($formsurvey->kandang_fs == 1) {

                            echo "NusaQu Tajurhalang";

                         } elseif ($formsurvey->kandang_fs == 2) {

                             echo "NusaQu Ciseeng";

                         } else {

                            echo "NusaQu Sasak Panjang";

                         }  ?>

                         </button>
                    </div>
                   
                 </div>

                

            
                </div>

                
                                 
                </div>
                
            </div>
        </div>

          <div class="row mt-3">
        <div class="col">
                <div style="border-radius:15px;" class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    QR Code Kunjungan
                </div>
                <div class="card-body">

                <div class="alert alert-primary" role="alert">
                    Jangan lupa untuk memberikan QR Code ini kepada konsumen yang akan berkunjung ke kandang NusaQu
                </div>


                <?php
                // Ganti spasi jadi underscore, hapus karakter aneh
                $nama_file = preg_replace('/[^a-zA-Z0-9_]/', '', str_replace(' ', '_', $formsurvey->nama_customer));
                ?>

                <div class="row mt-1 justify-content-center align-items-center">
                    <div class="col text-center">
                        <img src="<?= base_url($formsurvey->file_fs) ?>"
                            class="content-img img-fluid rounded shadow"
                            style="width: 80%; max-width: 400px;"
                            alt="QR Code">
                        
                    <a href="<?= base_url($formsurvey->file_fs) ?>"
                        download="QR_<?= $nama_file ?>.png"
                        class="btn btn-success mt-3">
                         <i class="fa fa-download" ></i> Download QR Code
                        </a>
                    </div>
                </div>

                </div>

                
                                 
                </div>
                
            </div>
        </div>


       
        
        <!-- Content Row -->
        <div class="row">
        
           
            <div class="col mt-3">
                <div style="border-radius:15px;" class="card shadow" >
                    <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                        Status Kunjungan
                    </div>
                <div class="card-body">
                
                 <?php if ($formsurvey->status_fs == 0) { ?>

                    
                    <div class="row">
                        <div class="col-7">
                             <b>Form Survey Berhasil Di Buat</b>
                          

                        </div>
                        <div class="col text-right">
                            <span class="text-xs"><?php date_default_timezone_set('Asia/Jakarta');
                             echo date('d F Y, H:i', strtotime($formsurvey->created_at)) . ' WIB';   ?></span>
                        </div>
                    </div>

                    <!-- <hr style="border:1px solid lightgray;">

                    <div class="row mt-3">
                        <div class="col">
                              
                                Form Survey Berhasil Di Buat
                          
                        </div>
                        <div class="col text-right">
                            04.00
                        </div>
                    </div> -->

                    <?php } elseif ($formsurvey->status_fs == 1) { ?>

                    <div class="row">
                        <div class="col-7">
                           
                            <b>Customer Sudah Sampai Di Kandang</b>

                        </div>
                        <div class="col text-right">
                             <span class="text-xs" > <?php date_default_timezone_set('Asia/Jakarta');
                             echo date('d F Y, H:i', strtotime($formsurvey->update_at)) . ' WIB';   ?></span> 
                           
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <span class="text-xs" >Penerima Tamu : <?= $formsurvey->penerima_tamu ?></span> 
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col">
                           <span class="text-xs" >Keterangan : <?= $formsurvey->keterangan_fs ?></span> 
                        </div>
                          <div class="col text-right">
                           <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#fotoModal">Foto Kunjungan</a>
                        </div>
                    </div>
                    

                    <hr>
                    <div class="row">
                        <div class="col-7">
                           
                           <b> Form Survey Berhasil Di Buat </b>

                        </div>
                        <div class="col text-right">
                              <span class="text-xs" > <?php date_default_timezone_set('Asia/Jakarta');
                             echo date('d F Y, H:i', strtotime($formsurvey->created_at)) . ' WIB';   ?></span> 
                           
                        </div>
                    </div>

                        
                   <?php  } elseif ($formsurvey->status_fs == 2) { ?>

                     <div class="row text-center bg-success text-light p-1" style="border-radius:10px;">
                        <div class="col">
                           
                            <b>Customer Jadi Beli</b>

                        </div>
                       
                    </div>
                    <div class="row text-center mt-2">
                        <div class="col">
                            <?= $formsurvey->catatan_updatefs ?>
                        </div>
                        
                    </div>

                    <div class="row text-center mt-2">
                        <div class="col">
                            <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#fotobeli">Foto Pembelian</a>
                        </div>
                    </div>
                   
                    <hr>

                     <div class="row">
                        <div class="col-7">
                           
                            <b>Customer Sudah Sampai Di Kandang</b>

                        </div>
                        <div class="col text-right">
                             <span class="text-xs" > <?php date_default_timezone_set('Asia/Jakarta');
                             echo date('d F Y, H:i', strtotime($formsurvey->update_at)) . ' WIB';   ?></span> 
                           
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <span class="text-xs" >Penerima Tamu : <?= $formsurvey->penerima_tamu ?></span> 
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col">
                           <span class="text-xs" >Keterangan : <?= $formsurvey->keterangan_fs ?></span> 
                        </div>
                          <div class="col text-right">
                           <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#fotoModal">Foto Kunjungan</a>
                        </div>
                    </div>
                    

                    <hr>
                    <div class="row">
                        <div class="col-7">
                           
                           <b> Form Survey Berhasil Di Buat </b>

                        </div>
                        <div class="col text-right">
                              <span class="text-xs" > <?php date_default_timezone_set('Asia/Jakarta');
                             echo date('d F Y, H:i', strtotime($formsurvey->created_at)) . ' WIB';   ?></span> 
                           
                        </div>
                    </div>
                   <?php } elseif ($formsurvey->status_fs == 3) { ?>
                    

                    <div class="row text-center bg-danger text-light p-1" style="border-radius:10px;">
                        <div class="col">
                           
                            <b>Customer Belum Jadi Beli</b>

                        </div>
                       
                    </div>
                    <div class="row text-center mt-2">
                        
                        <div class="col">
                            <?= $formsurvey->catatan_updatefs ?>
                        </div>
                        
                    </div>

                    <!-- <div class="row text-center mt-2">
                        <div class="col">
                            <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#fotobeli">Foto Pembelian</a>
                        </div>
                    </div> -->
                   
                    <hr>

                     <div class="row">
                        <div class="col-7">
                           
                            <b>Customer Sudah Sampai Di Kandang</b>

                        </div>
                        <div class="col text-right">
                             <span class="text-xs" > <?php date_default_timezone_set('Asia/Jakarta');
                             echo date('d F Y, H:i', strtotime($formsurvey->update_at)) . ' WIB';   ?></span> 
                           
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <span class="text-xs" >Penerima Tamu : <?= $formsurvey->penerima_tamu ?></span> 
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col">
                           <span class="text-xs" >Keterangan : <?= $formsurvey->keterangan_fs ?></span> 
                        </div>
                          <div class="col text-right">
                           <a href="#" class="btn btn-sm btn-success" data-toggle="modal" data-target="#fotoModal">Foto Kunjungan</a>
                        </div>
                    </div>
                    

                    <hr>
                    <div class="row">
                        <div class="col-7">
                           
                           <b> Form Survey Berhasil Di Buat </b>

                        </div>
                        <div class="col text-right">
                              <span class="text-xs" > <?php date_default_timezone_set('Asia/Jakarta');
                             echo date('d F Y, H:i', strtotime($formsurvey->created_at)) . ' WIB';   ?></span> 
                           
                        </div>
                    </div>

                   <?php } ?>

                </div>
                  

                </div>
                </div>
            </div>

                 <!-- Content Row -->
       


            

                </div>
            </div>
            
            
        </div>
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

<!-- Modal -->
<div class="modal fade" id="fotoModal" tabindex="-1" role="dialog" aria-labelledby="fotoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="fotoModalLabel">Foto Kunjungan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body text-center">
        <img src="<?= base_url('assets/img/profile/' . $formsurvey->foto_fs); ?>" class="img-fluid rounded" alt="Foto Tamu">
      </div>

    </div>
  </div>
</div>

<div class="modal fade" id="fotobeli" tabindex="-1" role="dialog" aria-labelledby="fotoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="fotoModalLabel">Foto Pembelian</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body text-center">
        <img src="<?= base_url('assets/img/profile/' . $formsurvey->fotobeli_fs); ?>" class="img-fluid rounded" alt="Foto Tamu">
      </div>

    </div>
  </div>
</div>  
