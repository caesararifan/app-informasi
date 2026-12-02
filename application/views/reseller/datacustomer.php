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
    <div class="container-fluid mt-2"  style="max-width:600px;margin-bottom:100px;" >
        
        <div class="row mt-2">
        <div class="col">
            <div class="custom-card" data-toggle="modal" data-target="#guestModal" style="cursor: pointer;">
            <a  style="border-radius:15px;background:#FBB600;color:white;" class="btn" ><i class="fas fa-plus-circle"></i> Tambah Data Customer</a>
            </div>
        </div>
    </div>
    
    

    <div class="row mt-4" style="margin-bottom:100px;">

<div class="col">
 <?= $this->session->flashdata('message'); ?>
<div class="table-responsive text-nowrap">
             <table id="table1" class="table table-sm table-bordered table-striped " style="width:100%;">
                 <thead>
                     <tr>
                         <th>No</th>
                         <th>Kode</th>
                         <th>Nama</th>
                         <th>No</th>
                         <!-- <th>Email</th> -->
                         <th>Status</th>
                         <th>Chat</th>
                         <th>Aksi</th>

                     </tr>
                 </thead>
                 <tbody>

                    <?php
                        $count = 0;  
                        foreach($customer as $key => $rows){ 
                        $count++;
                    ?>
                     <tr>
                         <td class="text-center"> <?= $count; ?></td>

                         <td> <?= $rows['kode_mitra'] ?> </td>
                        
                         <td> <?= $rows['nama_customer'] ?> </td>

                         <td> <?= $rows['no_customer'] ?> </td>

                         <!-- <td> <?= $rows['email_customer'] ?> </td> -->

                       

                         <td class="text-center">
                           <?php $user = $this->db->get_where('pemesanan', ['id_customer' => $rows['id_customer']])->row_array();
                         
                         if ($user) {
                           
                            echo "<button class='btn btn-sm btn-success'>Sudah Beli</button>";

                         } else {
                            echo "<button class='btn btn-sm btn-danger'>Belum Beli</button>";
                         }
                         
                         ?>   
                         
                       </td>

                    

                         <td class="text-center">     <?php

                                $nomorhp = $rows['no_customer'];
                            
                                //Terlebih dahulu kita trim dl
                                $nomorhp = trim($nomorhp);
                                //bersihkan dari karakter yang tidak perlu
                                $nomorhp = strip_tags($nomorhp);     
                                // Berishkan dari spasi
                                $nomorhp= str_replace(" ","",$nomorhp);
                                // bersihkan dari bentuk seperti  (022) 66677788
                                $nomorhp= str_replace("(","",$nomorhp);
                                // bersihkan dari format yang ada titik seperti 0811.222.333.4
                                $nomorhp= str_replace(".","",$nomorhp); 
                        
                                //cek apakah mengandung karakter + dan 0-9
                                if(!preg_match('/[^+0-9]/',trim($nomorhp))){
                                    // cek apakah no hp karakter 1-3 adalah +62
                                    if(substr(trim($nomorhp), 0, 3)=='+62'){
                                        $nomorhp= trim($nomorhp);
                                    }
                                    // cek apakah no hp karakter 1 adalah 0
                                elseif(substr($nomorhp, 0, 1)=='0'){
                                        $nomorhp= '+62'.substr($nomorhp, 1);
                                    }
                                }
                            

                            $userphonegsm = $nomorhp;

                            // echo "<a class='btn btn-block  btn-success' href='https://api.whatsapp.com/send?phone=".$userphonegsm."&text=Hallo%20".$detailreseller->nama_reseller."%20..%20".$rows['jenis_produk']."'>Whatsapp Kesini</a>"; 
                            
                            echo "<a class='btn btn-sm btn-success' href='https://api.whatsapp.com/send?phone=".$userphonegsm."' target='_blank'><b><i class='fab fa-whatsapp'></i> Follow Up</b></a>";

                            // echo " <a href='".site_url('katalog/katalogdetail/'.$rows['id_product'])."' class='btn btn-block  btn-success'><i class='fas fa-info-circle'></i> Detail</a>
                            // ";  ?></td>

                             <td>
                   <button class="btn btn-sm btn-primary" 
                  data-toggle="modal" 
                  data-target="#editModal"
                  data-id="<?= $rows['id_customer']; ?>"
                  data-kode="<?= $rows['kode_mitra']; ?>"
                  data-nama="<?= $rows['nama_customer']; ?>"
                  data-no="<?= $rows['no_customer']; ?>"
                  data-email="<?= $rows['email_customer']; ?>">
                        Edit
                    </button>'

                 </td>

                  </tr>
                        
                    

                 <?php } ?>

                
                 
                 </tbody>
                 
             </table>
        </div>
</div>

       
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->


<div class="modal fade" id="guestModl" tabindex="-1" role="dialog" aria-labelledby="guestModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="guestModalLabel">Form Survey Kandang</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="<?= base_url('menu/add'); ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="name">Nama</label>
                                                 <input type="hidden" class="form-control" id="sumber" Value="<?= $reseller['id_reseller']; ?>" name="sumber">
                                                <input type="text" class="form-control" name="nama" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone">No Telepon</label>
                                                <input type="text" class="form-control" id="telepon" name="telepon"
                                                    required>
                                            </div>
                                        </div>
                                    </div>
                                   
                                    <div class="row">
                                        <!-- Baris untuk Alamat dan Sumber -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                        <label for="source">Tanggal</label>
                                        <input type="date" class="form-control" id="perihal" name="perihal" required>
                                    </div>

                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                        <label for="address">Domisili</label>
                                        <input type="text" class="form-control" name="alamat" required>
                                    </div>

                                        </div>
                                        <!--<div class="col-md-6">-->
                                        <!--    <div class="form-group">-->
                                        <!--        <label for="source">Sumber</label>-->
                                        <!--        <input type="text" class="form-control" id="sumber" Value="<?= $reseller['id_reseller']; ?>" name="sumber"-->
                                        <!--            required>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>




                                    <div class="form-group">
                                        <label for="source">Perihal</label>
                                        <input type="text" class="form-control" id="perihal" name="perihal" required>
                                    </div>
                                    
                                     <div class="form-group">
                                        <label for="source">Kandang Tujuan</label>
                                      <select name="ci3" id="ci3" class="form-control">
                                          <option value="option1">Kandang Tajurhalang</option>
                                          <option value="option2">Kandang Ciseeng</option>
                                          <option value="option3">Kandang Sasakpanjang</option>
                                           <option value="option3">Kandang Ciawi</option>
                                        </select>
                                    </div>
                                    
                                    
                                    <button type="submit" class="btn btn-primary"> <i
                                            class="fa-regular fa-paper-plane me-1"></i></i>Submit</button>
                                    

                                </form>
                            </div>
                        </div>
                    </div>
                </div>




                <div class="modal fade" id="guestModal" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Mitra</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>

                    <form method="post" action="<?php echo base_url('reseller/createcustomer');?>">
                    <div class="modal-body">

                            <!-- <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Kode Mitra :</label>
                                        <input type="text" name="kode_mitra" class="form-control kode" readonly value="">

                                    </div> 
                                
                                </div>
                            </div> -->

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Nama :</label>
                                        <input type="text" name="nama_customer" id="nama" class="form-control nama">

                                    </div> 
                                
                                </div>
                            </div>
                            

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">No HP / WA :</label>
                                        <input type="text" name="no_customer" class="form-control no">
                                        
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Email :</label>
                                        <input type="email" name="email_customer" class="form-control no">
                                        
                                    </div> 
                                
                                </div>
                            </div>

                            <!-- <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Alamat Mitra :</label>
                                        <textarea class="form-control alamat" name="alamat" rows="5" id="alamat"></textarea>
                                        <input type="hidden" name="password" class="form-control password" value="">

                                    </div> 
                                
                                </div> 
                            </div>  -->

                            <!-- <div class="row">
                                <div class="col">
                                <button type="button" class="btn btn-block btn-secondary" id="copy">Copy</button>
                                
                                <textarea id="copytext" style="width:100%;height:320px;" readonly />
                               
Selamat Datang Di nusaQu

Terima Kasih Sudah Menjadi Mitra Kami
Silahkan Login Ke Website Member Area Anda

Link Login : https://app.nusaqu.id/

Untuk Login :
No HP / Email Yang Di Daftarkan
Password :

Terima Kasih              
                                </textarea>
                                </div>
                            </div> -->


                    </div>
            
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-mitra">Save</button>
                    </div>

                    </form>

                    </div>
                </div>
                </div>





<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form action="<?= base_url('reseller/updatedatacs'); ?>" method="post">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_customer" id="edit-id">
          <div class="form-group">
            <label>Kode</label>
            <input type="text" class="form-control" name="kode_mitra" id="edit-kode" readonly>
          </div>
          <div class="form-group">
            <label>Nama</label>
            <input type="text" class="form-control" name="nama_customer" id="edit-nama">
          </div>

         <div class="form-group">
            <label>No</label>
            <input type="text" class="form-control" name="no_customer" id="edit-no">
          </div>

          <div class="form-group">
            <label>Email</label>
            <input type="email" class="form-control" name="email_customer" id="edit-email">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Simpan</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>


