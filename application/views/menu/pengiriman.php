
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
 <div class="container-fluid" style="max-width:600px;margin-bottom:80px;">


     <!-- Content Row -->
     <div class="row mt-4">
     <?php
      if ($tabqurban == null) {

        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data Pembayaran</h5><span class='text-black-50 small'>Info Mengenai Cara Bayar Via Aplikasi Disini</span><br><br>
        <button style='color:white;background:orange;' class='btn btn-sm'>Info Pembayaran</button></div>";
 
    } else {      
     foreach($tabqurban as $rows){ 
     ?>
         <div class="col-12 mb-4">
             <div style="background:white;border-radius:15px;" class="card  shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col-7 ">
                         <h5 style="font-color:#FBB600;" class="card-title">
                        
                            
                        <?php if ($rows->posisi_kandang == 1) {

                            echo "nusaQu Bogor";
                            
                        } else if ($rows->posisi_kandang == 2) {

                            echo "nusaQu Depok";

                        } else if ($rows->posisi_kandang == 3) {

                            echo "Kambing/Domba";

                        }

                        ?>


                        </h5>
                     </div>
                     <div class="col-5  text-center">

                    


                     <?php 
                     
                     $querystatus = "SELECT *
                            FROM `surat_jalan` JOIN `item_suratjalan`
                              ON `surat_jalan`.`kode_suratjalan` = `item_suratjalan`.`kode_suratjalan`
                           WHERE `item_suratjalan`.`id_product` = $rows->id_product
                        ";

                     $menu = $this->db->query($querystatus)->row_array();

                     if ($menu == null) {
                        
                         echo " <p class='bg-danger text-light'> Belum Ada Surat jalan </p>";

                     } else {

                        if ($menu['status'] == 1) {
                                    
                            echo "<p class='bg-primary text-light'> Persiapan Dikirim </p>";

                        } else if ($menu['status'] == 2) {

                            echo "<p class='bg-info text-light'> Proses kirim </p>";

                        } else if ($menu['status'] == 3) {

                            echo "<p class='bg-success text-light'> Terkirim </p>";

                        } else {
                            
                            echo "<p class='bg-warning text-dark'> Sudah Ada Surat Jalan </p>";
                        }
                     }

                     ?>



                     </p>
                             
                     </div>
                 </div>

                 <div class="row mt-2">
                    <div class="col-4 col-md-4">
                        <div id="carouselExampleControls<?php echo $rows->id_product ?>" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->foto1)?>" alt="Card image cap">
                            </div>
                            <div class="carousel-item">
                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->foto2)?>" alt="Card image cap">
                            </div>
                            <div class="carousel-item">
                            <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $rows->foto3)?>" alt="Card image cap">
                            </div>
                        </div>

                        <a class="carousel-control-prev" href="#carouselExampleControls<?php echo $rows->id_product ?>" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#carouselExampleControls<?php echo $rows->id_product ?>" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                        
                        </div>

                    </div>
                    <div class="col-8 col-md-8">


                     <div class="row ">
                        <div class="col">
                            <span class="text-black-50 text-xs">Detail</span>
                        </div>
                     </div>

                     <div class="row ">
                        <div class="col">
                          <?php echo $rows->kode_unik ?>, Bobot  <?php echo $rows->bobot ?>Kg, Harga <?php  echo "Rp " . number_format($rows->harga_jual, 0, ",", "."); ?>
                        </div>
                     </div>

                     <!-- <div class="row ">
                        <div class="col">
                            <span class="text-black-50 text-xs">Alamat</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                        Jl Program Raya RT003 RW004 NO07
                        </div>
                    </div> -->
 
                            
                    </div>
                 </div>
                 
                 <!-- <div class="row ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Alamat</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                    Jl Program Raya RT003 RW004 NO07
                    </div>
                 </div>

                 <div class="row mt-1">
                    <div class="col">
                        <span class="text-black-50 text-xs">Provinsi</span>
                    </div>
                    <div class="col">
                        <span class="text-black-50 text-xs">Kota</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                        Jawa Barat
                    </div>
                    <div class="col">
                        Depok
                    </div>
                 </div>

                 <div class="row mt-1 ">
                    <div class="col">
                        <span class="text-black-50 text-xs">Kecamatan</span>
                    </div>
                    <div class="col">
                        <span class="text-black-50 text-xs">Kelurahan</span>
                    </div>
                 </div>

                 <div class="row">
                    <div class="col">
                        Pancoran Mas
                    </div>
                    <div class="col">
                        Pancoran Mas
                    </div>
                 </div> -->
                
                 <div class="row mt-4">
                    <div class="col">
                        <?php $query = $this->db->get_where('alamat_produk', ['id_product' => $rows->id_product])->row_array();
                        
                        if ($query != null) {
                            echo "";
                        } else {
                            echo "<div class='alert alert-danger'>
                            <strong>Perhatian!</strong> Harap lengkapi Alamat Pengiriman.
                          </div>";
                        }

                        ?>


                    </div>
                 </div>

                 <div class="row mt-1">
                     <div class="col">
                     <?php  echo anchor('customer/detail_pengiriman/' .$rows->id_product,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block"><i class="fa fa-info-circle"></i> Detail Pengiriman</button>')?>
                     </div>
                 </div>
             </div>
         </div>
     </div>
         
         <?php }} ?>
         
     </div>
     
 </div>
 <!-- /.container-fluid -->
 </div>
 <!-- End of Main Content -->
  <!-- Modal Add New Product -->
 <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
         <div class="modal-header">
             <h5 class="modal-title" id="exampleModalLabel">Tambah Pembayaran</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">&times;</span>
             </button>
             
         </div>
         <form class="form-horizontal" method="post" action="<?php echo base_url('customer/createpembayaran');?>" enctype="multipart/form-data" />
         <div class="modal-body">
             <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm"> No Pembayaran :</label>
                             <?php
                             echo "<input type='text' name='no_pembayaran' class='form-control' value='".$nopembayaran ."' readonly />";
                             ?>
                         </div> 
                     
                     </div>
             </div>
             <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                         <label for="cstm"> Sisa Tabungan :</label>
                          <?php 
                             $sisa = $ttltb-$jumlah_bayar;
                             $total =  number_format($sisa, 0, ",", ".");
                             echo "<input type='text' name='' class='form-control' value='Rp ".$total ."' readonly />";
                          ?>
                     
                     </div></div>
             </div>
             <div class="row">
                     <div class="col-lg">
                         <div class="form-group">
                             <label for="usr">Rekening :</label>
                             <select class="form-control rekening" name="rekening">
                                 <option value=""> Pilih </option>
                                 <option value="BCA">BCA : 6750408956 An Nanang Sugiarto</option>
                                 <option value="BRI">BRI : 117301000283563 An Nanang Sugiarto</option>
                                 <option value="BNI">BNI : 1639712904 An Nanang Sugiarto</option>
                             </select>
                         </div>
                         <?php
                          echo "<input type='hidden' name='id_customer' class='form-control' value='".$customer['id_customer'] ."'>";
                         ?>
                         
                     </div>
             </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Jumlah Bayar :</label>
                             <input type="text" name="jumlah" class="form-control">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Tanggal Bayar :</label>
                             <input type="date" name="tgl_pembayaran" class="form-control" id="tgl">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Keterangan :</label>
                             <textarea class="form-control" name="keterangan" rows="5" id="keterangan"></textarea>
                             <input type="hidden" name="status" value="2" class="form-control status">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                              <div class="form-group">
                                 <label for="comment">Bukti Pembayaran :</label>
                                 <input type="file" name="bukti_pembayaran" class="form-control jumlah" size="20">
                             </div>
                         </div> 
                     
                     </div>
                 </div>
                 <!-- <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Bukti Transfer :</label>
                             <input type="File" name="bukti_transfer" class="form-control bukti">
                             <input type="hidden" name="status" value="1" class="form-control status">
                         </div> 
                     
                     </div>
                 </div> -->
         </div>
         
         <div class="modal-footer">
             <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
             <button type="submit" class="btn btn-primary btn-pembayaran">Save</button>
         </div>
         </form>
         </div>
     </div>
     </div>