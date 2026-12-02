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
<div class="container-fluid mt-3" style="max-width:600px;">
         <!-- Content Row -->
         
         <div class="row">
     <?php
      if ($dokumen == null) {

        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data Dokumen</h5><span class='text-black-50 small'>Jika Ada Kendala Mengenai Dokumen Harap Langsung Hubungi Customer Service</span></div>";
 
    } else {            
     foreach($dokumen as $rows){ 
     ?>
         <div class="col-12">
             <div style="background:white;border-radius:15px;" class="card shadow">
             <div class="card-body">
                 <div class="row">
                     <div class="col col-md text-center">
                        <span class="text-xs text-black-50">Judul Dokumen</span><br>
                         <h4 style="color:#FBB600;" class="card-title"><?php echo $rows->nama_dokumen ?></h4>
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-6 col-md-7">
                     <span class="text-xs text-black-50">Tanggal Dokumen</span><br>
                         <p><?php echo date('d F Y', strtotime($rows->tgl_dokumen)); ?></p>
                     </div>
                     <div class="col-6 col-md-5 text-right">
                     <span class="text-xs text-black-50">Kategori Dokumen</span><br>
                     <?php if ( $rows->kategori == 1) {
                                                 echo  "Tabungan Qurban";
                                                 
                                             } elseif ($rows->kategori == 2) {
                                                 echo "Investasi";
                                             } else {
                                                 echo "Salah";
                                             } ?>
                     </div>
                 </div>
                 <!-- <div class="row">
                     <div class="col-8 col-md-7">
                         <p><?php echo "Ke Rekening ".$rows->metode; ?></p>
                     </div>
                     <div class="col-4 col-md-5 text-right">
                     
                     </div>
                 </div> -->
                 <div class="row">
                     <div class="col">
                     <?php  echo anchor('customer/detail_dokumen/' .$rows->id_dokumen,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block"><i class="fa fa-info-circle"></i> Detail Dokumen</button>')?>
                     </div>
                 </div>
             </div>
         </div>
     </div>
         
         <?php } }?>
         
     </div>

        
     </div>

     
     <!-- /.container-fluid -->
 </div>
            <!-- End of Main Content -->

            
                <!-- Modal Edit Product -->
                <div class="modal fade" id="ModalEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Product</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <div class="form-group">
                            <label for="input1">Kode Unik Produk</label>
                            <input type="text" name="kode_unik" class="form-control kode_edit" id="input1" placeholder="Kode Unik">
                        </div>
                        <div class="form-group">
                            <label for="input2">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control nama_edit" id="input2" placeholder="Nama Produk">
                        </div>
                        <div class="form-group">
                            <label for="input3">Jenis Produk</label>
                            <input type="text" name="jenis_produk" class="form-control jenis_edit" id="input3" placeholder="Jenis Produk">
                        </div>
                        <div class="form-group">
                            <label for="input7">Status Produk</label>
                            <input type="text" name="status_produk" class="form-control status_edit" id="input7" placeholder="status Produk">
                        </div>
                        <div class="form-group">
                            <label for="input4">Target Bobot</label>
                            <input type="text" name="target_bobot" class="form-control bobot_edit" id="input4" placeholder="Target Bobot">
                        </div>
                        <div class="form-group">
                            <label for="input5">Harga Beli</label>
                            <input type="text" name="harga_beli" class="form-control beli_edit" id="input5" placeholder="Harga Beli">
                        </div>
                        <div class="form-group">
                            <label for="input6">Harga Jual</label>
                            <input type="text" name="harga_jual" class="form-control jual_edit" id="input6" placeholder="Harga Jual">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id_product" class="id_edit">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-edit">Edit</button>
                    </div>
                    </div>
                </div>
                </div>

                <!-- Modal Delete Product -->
                <div class="modal fade" id="ModalDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Delete Product</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Anda yakin mau menghapus data ini?
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id_product" class="id_product">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                        <button type="button" class="btn btn-primary btn-delete">Yes</button>
                    </div>
                    </div>
                </div>
                </div>

                <!-- Modal Add New Investasi -->
                <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Pembayaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>
                    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/createinvestasi');?>" enctype="multipart/form-data" />
                    <div class="modal-body">

                        <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm"> Kode Investasi :</label>
                                        <?php

                                        echo "<input type='text' name='kode_investasi' class='form-control' value='".$noinvestasi ."' readonly />";

                                        ?>
                                    </div> 
                                
                                </div>
                        </div>

                        <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Data Customer :</label>
                                        <select class="js-get-cs form-control id" id="cstm" name="id_customer">
                                    
                                        </select>

                                    </div> 
                                
                                </div>
                        </div>

                        <div class="row">
                                <div class="col-lg">
                                    <div class="form-group">
                                        <label for="usr">Metode Pembayaran :</label>
                                        <select class="form-control rekening" name="metode">
                                            <option value=""> Pilih </option>
                                            <option value="BCA">BCA : 6750408956 An Nanang Sugiarto</option>
                                            <option value="BRI">BRI : 117301000283563 An Nanang Sugiarto</option>
                                            <option value="BNI">BNI : 1639712904 An Nanang Sugiarto</option>
                                            <option value="Cash">Cash Datang Ke Kandang Nusaqu</option>
                                        </select>
                                    </div>
                                    
                                </div>
                        </div>


                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Jumlah Investasi :</label>
                                        <input type="text" name="jumlah_investasi" class="form-control">
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Tanggal Investasi :</label>
                                        <input type="date" name="tgl_investasi" class="form-control" id="tgl">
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
                                            <input type="file" name="bukti_investasi" class="form-control jumlah" size="20">
                                            <input type="hidden" name="status" value="1" class="form-control status">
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

                