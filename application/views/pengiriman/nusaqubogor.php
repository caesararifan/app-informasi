<div style="max-width:600px;" class="container">

    <div class="row mt-4">
        <div class="col">
            
            <a style="text-decoration:none;" href="<?= base_url('pengiriman'); ?>">
                <button class="btn btn-block btn-success"> <i class="fas fa-arrow-left "></i>  Beranda</button>
            </a>
            
        </div>
    </div>

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col">

            <div style="background:white;border-radius:10px;" class="card o-hidden px-3 py-3 shadow mt-4">
                <div class="card-body p-0">
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#home">Sesi 1</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#menu1">Sesi 2</a>
                        </li>
                       
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content pl-0 ml-0">
                        <div id="home" class="container tab-pane active"><br>
                        <!-- Nested Row within Card Body -->
                    <div class="table-responsive text-nowrap">
                     <table id="table1" class="table table-sm table-bordered table-striped small" style="width:100%;">
                     <thead>
                                            <tr>
                                                <th>No Urut</th>
                                                <th>Kode</th>
                                                <th>Hewan</th>
                                                <th>Status</th>
                                               
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                     
                                            foreach($suratjalan1 as $rows){ 
                                            
                                            ?>
                                                <tr>
                                                    <td><?php echo $rows['no_urut']; ?></td>
                                                    <td>
                                                        <?= $rows['kode_suratjalan'] ?>
                                                    </td>
                                                    <td>

                                                    <?php
                                                    $kode = $rows['kode_suratjalan'];

                                                    $query3345 = "SELECT *
                                                    FROM `item_suratjalan` JOIN `product`
                                                      ON `item_suratjalan`.`id_product` = `product`.`id_product`
                                                   WHERE `item_suratjalan`.`kode_suratjalan` = '$kode'";
                                
                                                    $produksj2 = $this->db->query($query3345)->result_array();

                                                    foreach($produksj2 as $rows6){ 

                                                        if ($rows6 == null) {
                                                            echo "Belum Ada";
                                                        } else {
                                                            echo $rows6['kode_unik']." ";
                                                            echo $rows6['bobot']."Kg, ";
                                                        }
                                                    
                                                        
                                                    }
                                                    
                                                    ?>

                                                    </td>
                                                    <td class="text-center">
                                                    <?php if ($rows['statussj'] == 1) {
                                    
                                                            echo "<p class='bg-primary text-light'> Persiapan Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 2) {
                                
                                                            echo "<p class='bg-info text-light'> Sudah Dikirim </p>";
                                
                                                        } else if ($rows['statussj'] == 3) {
                                
                                                            echo "<p class='bg-success text-light'> Terkirim </p>";
                                
                                                        } else {
                                                            
                                                            echo "<p class='bg-danger text-light'>Belum Dikirim </p>";
                                                        } ?>
                                                    </td>
                                                    
                                                    
                                                    
                                                </tr>

                                            <?php } ?>

                                        </tbody>
                         
                     </table>
                </div>
                
                        </div>
                        <div id="menu1" class="container tab-pane fade"><br>
                        <div class="table-responsive text-nowrap">
                        <table id="table2" class="table table-sm table-bordered table-striped small" style="width:100%;">
                     <thead>
                                            <tr>
                                                <th>No Urut</th>
                                                <th>Kode</th>
                                                <th>Hewan</th>
                                                <th>Status</th>
                                               
                                            </tr>
                                        </thead>

                                        <tbody>

                                            <?php    
                                     
                                            foreach($suratjalan2 as $rows2){ 
                                            
                                            ?>
                                                <tr>
                                                    <td><?php echo $rows2['no_urut']; ?></td>
                                                    <td>
                                                        <?= $rows2['kode_suratjalan'] ?>
                                                    </td>
                                                    <td>


                                                    <?php
                                                    $kode = $rows2['kode_suratjalan'];

                                                    $query334 = "SELECT *
                                                    FROM `item_suratjalan` JOIN `product`
                                                      ON `item_suratjalan`.`id_product` = `product`.`id_product`
                                                   WHERE `item_suratjalan`.`kode_suratjalan` = '$kode'";
                                
                                                    $produksj = $this->db->query($query334)->result_array();

                                                    foreach($produksj as $rows5){ 

                                                        if ($rows5 == null) {
                                                            echo "Belum Ada";
                                                        } else {
                                                            echo $rows5['kode_unik']." ";
                                                            echo $rows5['bobot']."Kg, ";
                                                           
                                                        }
                                                    
                                                        
                                                    }
                                                    
                                                    ?>

                                                    </td>
                                                    <td class="text-center">
                                                    <?php if ($rows2['statussj'] == 1) {
                                    
                                                            echo "<p class='bg-primary text-light'> Persiapan Dikirim </p>";
                                
                                                        } else if ($rows2['statussj'] == 2) {
                                
                                                            echo "<p class='bg-info text-light'> Sudah Dikirim </p>";
                                
                                                        } else if ($rows2['statussj'] == 3) {
                                
                                                            echo "<p class='bg-success text-light'> Terkirim </p>";
                                
                                                        } else {
                                                            
                                                            echo "<p class='bg-danger text-light'>Belum Dikirim </p>";
                                                        } ?>
                                                    </td>
                                                    
                                                    
                                                    
                                                </tr>

                                            <?php } ?>

                                        </tbody>
                         
                     </table>
                </div>
                        </div>
                        
                        </div>
                    </div>
                

                    
            </div>
        </div>
    </div>
 </div>

   

</div>
