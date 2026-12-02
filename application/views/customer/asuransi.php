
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
 <div class="container-fluid" style="max-width:600px;">

    <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row text-center">
                    <div class="col">
                    <h2><b>Total Asuransi</b></h2>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <h3 class="text-dark">
                                <?php  echo "Rp " . number_format($ttlasuransi, 0, ",", "."); ?>
                                </h3>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row text-center">
                    <div class="col">
                   <h6><b>Biaya Insiden</b></h6>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <h6 class="text-dark">
                                    <?php  echo "Rp " . number_format($ttlinsiden, 0, ",", "."); ?>
                                </h6>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>

        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow pb-2 pt-3">

                <div class="row text-center">
                    <div class="col">
                   <h6><b>Sisa Asuransi</b></h6>
                        
                        <div style="background:white;text-decoration:none;line-height:10px;" class="px-2">
                        <div class="row">
                            <div class="col">
                                <h6 class="text-dark">
                                    <?php $total = $ttlasuransi - $ttlinsiden; ?>
                                    <?php  echo "Rp " . number_format($total, 0, ",", "."); ?>
                                </h6>
                            </div>
                        </div>           
                        </div>
                        
                    </div>
                    
                </div>
                
            </div>
        </div>
    </div>

    <div class="row mt-4">
            <div class="col-lg" >
                <div style="border-radius:15px;" class="card shadow">
                    <a class="btn btn-block" style="border-radius:15px;background:#FBB600;color:white;" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                        Penjelasan Asuransi nusaQu <i class="fas fa-caret-down"></i>
                    </a>
                    <div class="collapse" style="border-radius:15px;" id="collapseExample">
                        <div class="card card-body" style="border-radius:15px;">
                        
                        <img style="width:100%;" class="img-fluid" src="<?= base_url('assets/img/penjelasan_asuransi.png'); ?>">

                        </div>
                    </div>
               
                
                </div>
            </div>
        </div>

    

     <div class="row mt-4" style="margin-bottom:100px;">
        <div class="col">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" style="color:#FBB600;" data-toggle="tab" href="#insiden">Data Insiden</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" style="color:#FBB600;"  data-toggle="tab" href="#asuransi">Data Asuransi</a>
            </li>
        </ul>
        <!-- Tab panes -->
            <div class="tab-content">
                
                    <div id="insiden" class="row tab-pane mt-4 active">
                    <?php 
                    if ($insiden == null) {

                        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data Insiden</h5></div>";
                
                    } else {          
                    foreach($insiden as $rows){ 
                    ?>
                        <div class="col-12 mb-3">
                            <div style="background:white;border-radius:15px;" class="card shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col  text-center">
                                        <span class="text-xs text-black-50">Kode Insiden</span><br>
                                        <h4 style="color:#FBB600;" class="card-title"><?php echo $rows->kode_insiden ?></h4>
                                    </div>
                                    <div class="col  text-center">
                                        <span class="text-xs text-black-50">Biaya Insiden</span><br>
                                        <h4 style="color:#FBB600;" class="card-title"><?php  echo "Rp " . number_format($rows->biaya_insiden, 0, ",", "."); ?></h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 ">
                                    <span class="text-xs text-black-50">Kode Unik</span><br>
                                        <?php echo $rows->kode_unik ?>
                                    </div>
                                    <div class="col-6  text-right">
                                    <span class="text-xs text-black-50">Tanggal Insiden</span><br>
                                        <?php echo date('d F Y', strtotime($rows->tgl_insiden)); ?>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                    <?php  echo anchor('customer/insiden_detail/' .$rows->id_insiden,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block" id="button"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        
                        <?php }} ?>
                        
                    </div>
                
                <div id="asuransi" class="row tab-pane fade"><br>

                <?php 
                    if ($asuransi == null) {

                        echo "<div class='col text-center mt-2 mb-4'><h5 class='text-black-50'>Belum Ada Data Asuransi</h5></div>";
                
                    } else {          
                    foreach($asuransi as $rows){ 
                    ?>
                        <div class="col-12 mb-3">
                            <div style="background:white;border-radius:15px;" class="card shadow">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col text-center">
                                        <span class="text-xs text-black-50">Kode Asuransi</span><br>
                                        <h4 style="color:#FBB600;" class="card-title"><?php echo $rows->kode_asuransi ?></h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 ">
                                    <span class="text-xs text-black-50">Kode Unik</span><br>
                                        <?php echo $rows->nama_customer ?>
                                    </div>
                                    <div class="col-6  text-right">
                                    <span class="text-xs text-black-50">Tanggal Asuransi</span><br>
                                        <?php echo date('d F Y', strtotime($rows->tgl_asuransi)); ?>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col">
                                    <?php  echo anchor('customer/asuransi_detail/' .$rows->kode_asuransi,'<button style="border-radius:15px;background:#FBB600;color:white;" class="btn btn-block" id="button"><i class="fa fa-info-circle"></i> Detail</button>')?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                        
                        <?php }} ?>
                        
                    </div>

                </div>
            </div>
            </div>

        </div>
        
     </div>
 
     
 </div>
 <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

