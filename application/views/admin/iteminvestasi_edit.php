
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form class="form-horizontal" method="post" action="<?php echo base_url('admin/updateiteminvestasi');?>" enctype="multipart/form-data" />
            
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

                <div class="col">

                    <div class="form-group">
                    <label for="srt">Produk</label>
                        <input type="hidden" name="id_product" value="<?= $product->id_product ?>" class="form-control" id="usr">
                        <input type="hidden" name="id_investasi" value="<?= $product->id_investasi ?>" class="form-control" id="usr">

                        <?php 

                        $nq = $this->db->get_where('product', ['id_product' => $product->id_product])->row_array();
                        
                        ?>
                        <input type="text" name="id_prod" value="<?= $nq['kode_unik'] ?>" class="form-control" id="usr" readonly/>

                    </div>


                    <div class="form-group">
                    <label for="srt">Harga Beli</label>
                        <input type="text" name="harga_inves" value="<?= $product->harga_inves ?>" class="form-control" id="usr">
                    </div>

                    <div class="form-group">
                    <label for="srt">Harga Jual</label>
                        <input type="text" name="harga_jualinves" value="<?= $product->harga_jualinves ?>" class="form-control" id="usr">
                    </div>
                    
                      <div class="form-group">
                    <label for="srt">Target Bobot</label>
                        <input type="text" name="bobotinv" value="<?= $product->bobotinv ?>" class="form-control" id="usr">
                    </div>
                    
                     <div class="form-group">
                    <label for="srt">Nama</label>
                        <input type="text" name="namainv" value="<?= $product->namainv ?>" class="form-control" id="usr">
                    </div>

                    <div class="form-group">
                    <label for="srt">Kategori</label>
                    <select class="form-control" id="sel1" name="kategoriinv">
                            <option value="<?= $product->kategoriinv?>"><?php 
                              if ( $product->kategoriinv == 1) {
                                                    echo  "Premium";
                                                } elseif ($product->kategoriinv == 2) {
                                                    echo "Medium";
                                                } elseif ($product->kategoriinv == 3) {
                                                    echo "Ekonomis";
                                                } elseif ($product->kategoriinv == 4) {
                                                    echo "Kambing/Domba";
                                                } else {
                                                    echo "Belum";
                                        } ?></option>
                            <option value="1">Premium</option>
                            <option value="2">Medium</option>
                            <option value="3">Ekonomis</option>


                    </select>
                    </div>

                    <div class="form-group">
                    <label for="srt">Status</label>
                    <select class="form-control" id="sel1" name="status">
                            <option value="<?= $product->status?>"><?php 
                             if ($product->status == 1) {

                                echo "Sold";

                             } else {
                                echo "Ready";

                             } ?></option>
                            <option value="2">ready</option>
                            <option value="1">sold</option>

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

