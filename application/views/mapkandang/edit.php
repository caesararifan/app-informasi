<div style="max-width:600px;" class="container">

    <div class="row mt-4">
        <div class="col">

            <div style="background:white;border-radius:10px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row">
                    <div class="col text-center">

                        <?php
                            
                            if ($mapkandang == null) {
                            echo "";
                            
                            } else {

                                echo "<span> Hallo ".$mapkandang['nama']."</span> <a class=' ml-2 btn btn-sm btn-primary' data-toggle='modal' data-target='#logoutModalmk' href='#'>Logout</a>";
                            
                            }

                        ?>
                        <img style="width:100%;" class="img-fluid mt-2 mb-2" src="<?= base_url('assets/img/mapkandang.png'); ?>">
                    </div>
                    
                </div>

                
            </div>
        </div>
        
    </div>

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col">

            <div style="background:white;border-radius:10px;" class="card o-hidden px-3 py-3 shadow mt-4">
            <form class="form-horizontal" method="post" action="<?php echo base_url('mapkandang/update');?>" enctype="multipart/form-data" />
                <div class="card-body p-0">


                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Kode Unik :</label>
                                <input type="text" name="kode_unik" class="form-control bobot" value=" <?= $product->kode_unik; ?>" readonly />
                                <input type="hidden" name="id_product" class="form-control bobot" value=" <?= $product->id_product; ?>">
                            </div> 
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Nomor Kandang :</label>
                                <input type="text" name="no_kandang" class="form-control bobot" value=" <?= $product->no_kandang; ?>">
                            </div> 
                        </div>
                    </div>
                    
                    
                     <div class="row">
                        <div class="col">
                            <div class="form-group">
                                <label>Posisi Kandang :</label>
                                <select name="posisi_kandang" class="form-control bobot">
                                    <option value="2" <?= $product->posisi_kandang == 2 ? 'selected' : ''; ?>>Tajur
                                        Halang</option>
                                    <option value="5" <?= $product->posisi_kandang == 5 ? 'selected' : ''; ?>>Ciawi
                                    </option>
                                    <option value="7" <?= $product->posisi_kandang == 7 ? 'selected' : ''; ?>>Ciseeng
                                    </option>
                                    <option value="8" <?= $product->posisi_kandang == 8 ? 'selected' : ''; ?>>Sasak
                                        Panjang</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row text-right">
                        <div class="col">
                            <input type="submit" value="Update"  class="btn btn-primary">
                        </div>
                    </div>
                    
                </div>
            </form>
        </div>
    </div>
 </div>

    <div class="row mt-4 mb-4">
        <div class="col-6">

        <a style="text-decoration:none;color:gray;" href="https://wa.me/6281545842432">

            <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">

                <div class="row align-items-center">
                    <div class="col-4 text-center ">
                        <i style="font-size:40px;" class="fab fa-whatsapp text-success"></i>
                    </div>
                    <div style="line-height:17px;" class="col-8">
                        <span class="small">Whatsapp nusaQu</span>
                    </div>
                    
                </div>
</a>
                
            </div>
        </div>
        <div class="col-6">
        <a style="text-decoration:none;color:gray;" href="https://nusasentosafarm.com/">

            <div style="background:white;border-radius:10px;" class="px-3 py-2 shadow">

                <div class="row align-items-center">
                    <div class="col-4 text-center ">
                        <i style="font-size:40px;" class="fas fa-pager text-info"></i>
                    </div>
                    <div style="line-height:17px;" class="col-8">
                        <span class="small">nusaqu.id</span>

                    </div>
                    
                </div>
                
            </div>
        </div>
                                    </a>
    </div>


</div>

s