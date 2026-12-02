
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/updateproduct');?>" enctype="multipart/form-data" />
            
    <!-- Content Row -->

    <div class="row mt-4">

    <!-- Area Chart -->
    <div class="col-xl col-lg">
        <div class="card shadow ">
            <!-- Card Header - Dropdown -->
            <div class="card-header bg-gradient-primary">
            <h5 style="color:white;">Detail Produk</h5>
                
            </div>
            <!-- Card Body -->
            <div class="card-body">

            <div class="row">

                <div class="col-lg-6">

                    <div class="form-group">
                        <label for="usr">Kode Unik</label>

                        <input type="hidden" name="id_product" value="<?= $product->id_product ?>" class="form-control" id="usr">

                        <input type="text" name="kode_unik" value="<?= $product->kode_unik ?>" class="form-control" id="usr">
                    </div>

                    <div class="form-group">
                    <label for="srt">Nama Produk</label>
                        <input type="text" name="nama_produk" value="<?= $product->nama_produk ?>" class="form-control" id="srt">
                    </div>

                    <div class="form-group">
                    <label for="srt">Jenis Produk</label>
                        <input type="text" name="jenis_produk" value="<?= $product->jenis_produk ?>" class="form-control" id="usr">
                        <input type="hidden" readonly name="status_produk" class="form-control" value="2" id="usr" />
                    </div>

                    <div class="form-group">
                    <label for="srt">Harga Beli</label>
                        <input type="text" name="harga_beli" value="<?= $product->harga_beli ?>" class="form-control" id="usr">
                    </div>

                    <div class="form-group">
                    <label for="srt">Harga Jual</label>
                        <input type="text" name="harga_jual" value="<?= $product->harga_jual ?>" class="form-control" id="usr">
                    </div>

                    <div class="form-group">
                    <label for="srt">Link Video</label>
                        <input type="link_video" name="link_video" value="<?= $product->link_video ?>" class="form-control" id="usr">
                    </div>

                    <div class="form-group">
                    <label for="srt">Posisi Kandang</label>
                    <select class="form-control" id="sel1" name="posisi_kandang">
                        
                            <option value="<?= $product->posisi_kandang?>"><?php 
                             
                             $user = $this->db->get_where('mitra_bisnis', ['id_mitra' => $product->posisi_kandang])->row_array();
                             
                             echo $user['nama_mitra']
                             ?></option>

                            <?php
                            
                            
                            $mitrabisnis = $this->db->get('mitra_bisnis')->result();
                             
                            
                            foreach ($mitrabisnis as $item): ?>
                                    <option value="<?= $item->id_mitra; ?>"><?= $item->nama_mitra; ?></option>
                            <?php endforeach; ?>

                           

                    </select>
                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="form-group">
                        <label for="comment">Deskripsi Produk:</label>
                        <textarea class="form-control" name="deskripsi_produk" rows="4" id="comment"><?= $product->deskripsi_produk ?></textarea>
                    </div>

                    <div class="form-group">
                    <label for="srt">Tanggal Masuk</label>
                    
                        <input type="date" name="tgl_masuk" class="form-control" value="<?php echo strftime('%Y-%m-%d', strtotime($product->tgl_masuk)); ?>"" id="srt">
                        
                    </div>

                    <div class="form-group">
                    <label for="srt">Bobot</label>
                        <input type="text" name="bobot" value="<?= $product->bobot ?>" class="form-control" id="usr">
                    </div>

                    <div class="form-group">
                    <label for="srt">Status</label>
                    <select class="form-control" id="sel1" name="status_produk">
                            <option value="<?= $product->status_produk?>"><?php 
                             if ($product->status_produk == 1) {

                                echo "Sold";

                             } else {
                                echo "Ready";

                             } ?></option>
                            <option value="2">ready</option>
                            <option value="1">sold</option>

                    </select>
                    </div>

                    <div class="form-group">
                    <label for="srt">Kategori</label>
                    <select class="form-control" id="sel1" name="kategori">
                            <option value="<?= $product->kategori?>"><?php 
                             if ($product->kategori == 1) {

                                echo "Premium";

                             } elseif ($product->kategori == 2) {

                                echo "Medium";

                             } elseif ($product->kategori == 3) {

                                echo "Ekonomis";

                             } elseif ($product->kategori == 4) {

                                echo "Kambing/Domba";

                             } elseif ($product->kategori == 5) {

                                echo "Bali";

                             } else {

                                echo "Pilih";

                             } ?></option>

                            <option value="1">Premium</option>
                            <option value="2">Medium</option>
                            <option value="3">Ekonomis</option>
                            <option value="5">Bali</option>
                            <option value="4">Kambing/Domba</option>

                    </select>
                    </div>

                    <div class="form-group">
                    <label for="srt">Nomor Kandang</label>
                        <input type="text" name="no_kandang" value="<?= $product->no_kandang ?>" class="form-control" id="usr">
                    </div>

                </div>
                
            </div>
                                    
            </div>
        </div>

    <div class="row mt-4">


<div class="col-xl col-lg">
    <div class="card shadow ">
       
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Foto Produk</h5>
            
        </div>
       
        <div class="card-body">
        
        <div class="row">
            <div class="col">
                <span>Image 1</span>
                <img class="card-img-top mt-2" src="<?= base_url('assets/img/fotoproduct/' . $product->foto1 )?>" alt="Card image cap">
            </div>
            <div class="col">
                <span>Image 2</span>
                <img class="card-img-top mt-2" src="<?= base_url('assets/img/fotoproduct/' . $product->foto2 )?>" alt="Card image cap">
            </div>
            <div class="col">
                <span>Image 3</span>
                <img class="card-img-top mt-2" src="<?= base_url('assets/img/fotoproduct/' . $product->foto3 )?>" alt="Card image cap">

            </div>
        </div>

        <span class="small">Image 1</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto1">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        <span class="small">Image 2</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto2">
                <label class="custom-file-label text-left" for="customFile">Choose file</label>
        </div>

        <span class="small">Image 3</span>

        <div class="custom-file my-2">
                <input type="file" class="custom-file-input" id="customFile" name="foto3">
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

<div class="modal fade" id="modal-item">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title">Pilih Customer</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body table-responsive">
                                <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <td>Nama Customer</td>
                                            <td>No Telfon</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM customer ORDER BY id_customer ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->nama_customer ?></td>
                                                    <td><?= $data->no_customer ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_akun('<?= $data->id_customer ?>', '<?= $data->nama_customer ?>', '<?= $data->no_customer ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                       

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="insert" class="modal fade">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header">

                    <h4 class="modal-title">Pilih Produk</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                    </div>
                    <div class="modal-body">
                        <select class="js-get-product form-control" id="prdk" name="">
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-primary" id="selected">Add</button>
                        <button type="button" data-dismiss="modal" class="btn">Cancel</button>
                    </div>
                    </div>
                </div>
                </div>