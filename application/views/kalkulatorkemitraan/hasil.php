

<div class="container-fluid mt-3 text-center " style="line-height:15px;max-width:600px;">
    <div class="row d-flex align-items-center">
        <div class="col">
            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
        </div>
        
    </div>
</div>

<div  class="container-fluid pt-3" style="max-width:600px;margin-bottom:100px;">
    

<form class="form-horizontal" method="post" action="<?php echo base_url('auth/hitung');?>" enctype="multipart/form-data" />

    <div class="row mt-2">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-3">

            <div class="row text-center mt-2 mb-3">
                <div class="col">

                    <h4>Hasil Kalkulator Kemitraan</h4>
                    
                </div>
            </div>

                <div class="row">
                    <div class="col">

                        <span>Jumlah Kemitraan :  <?php  echo "Rp " . number_format($jumlah, 0, ",", ".");   ?></span>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="col">

                        <span>Lama Kemitraan :  <?= $lama_investasi ?> Bulan</span>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="col">

                        <span>Kategori Hewan :  
                            <?php if ($kategori == 1) {
                             echo "Ekonomis";

                        } elseif ($kategori == 2) {
                            echo "Medium";
                        } elseif ($kategori == 3) {
                            echo "Premium";
                        } ?>
                        </span>
                        
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col">

                    <span>Jumlah Hewan</span><br>

                        <?php 
                        
                        if ($jumlah2 == 0 || $jumlah2bulat == 0 ) {
                            
                            echo " 1 Ekor Rp " . number_format($sisajumlah, 0, ",", ".");" </span>";

                        } elseif ($sisajumlah == 0) {

                            echo  $jumlah2bulat." Ekor Rp " . number_format($kategori2, 0, ",", ".");" </span>";

                        } else {
                            
                            echo  $jumlah2bulat." Ekor Rp " . number_format($kategori2, 0, ",", ".");" </span>";
                            echo "<br> 1 Ekor Rp " . number_format($sisajumlah, 0, ",", ".");" </span>";
                        }
                        
                        
                        ?>
                    
                    <!-- <span> Jumlah Hewan : <br><?= $jumlah2bulat ?> Ekor  <?php  echo "Rp " . number_format($kategori2, 0, ",", ".");   ?> </span>
                    <br>
                    
                    1 Ekor  <?php  echo "Rp " . number_format($sisajumlah, 0, ",", ".");   ?> </span>
                          -->
                    </div>
                    
                </div>

                <div class="row mt-3">
                    <div class="col">

                    <table class="table table-sm text-xs">
                        <thead>
                            <tr class='bg-warning text-dark'>
                            
                            <th scope="col">Jml</th>
                            <th scope="col">Nominal</th>
                            <th scope="col">Proyeksi</th>
                            <th scope="col">ROI</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php 
                            
                            if ($jumlah2 == 0 || $jumlah2bulat == 0 ) {
                                
                                echo " 
                                       
                                       <tr>
                                       <th scope='row'>1</th>
                                       <td>Rp " . number_format($sisajumlah, 0, ",", ".")."</td>
                                       <td>Rp " . number_format($total4, 0, ",", ".")."</td>
                                       <td>".$roi2."</td>
                                       </tr>
                                       
                                    ";

                            } elseif ($sisajumlah == 0) {

                                $ttlinvest = $jumlah2bulat*$kategori2;
                                $ttluntung = $jumlah2bulat*$total2;

                                echo " 
                                       
                                <tr>
                                <th scope='row'>".$jumlah2bulat."</th>
                                <td>Rp " . number_format($ttlinvest, 0, ",", ".")."</td>
                                <td>Rp " . number_format($ttluntung, 0, ",", ".")."</td>
                                <td>".$roi."</td>
                                </tr>
                                
                                ";

                            } else {

                                $ttlinvest = $jumlah2bulat*$kategori2;
                                $ttluntung = $jumlah2bulat*$total2;

                                echo " 
                                       
                                       <tr>
                                       <th scope='row'>".$jumlah2bulat."</th>
                                       <td>Rp " . number_format($ttlinvest, 0, ",", ".")."</td>
                                       <td>Rp " . number_format($ttluntung, 0, ",", ".")."</td>
                                       <td>".$roi."</td>
                                       </tr>
                                       
                                     ";

                                echo " 
                                       
                                       <tr>
                                       <th scope='row'>1</th>
                                       <td>Rp " . number_format($sisajumlah, 0, ",", ".")."</td>
                                       <td>Rp " . number_format($total4, 0, ",", ".")."</td>
                                       <td>".$roi2."</td>
                                       </tr>
                                       
                                    ";
                                $jmlekor = 1+$jumlah2bulat;
                                $jmlinvestasi = $ttlinvest+$sisajumlah;
                                $jmluntung = $ttluntung+$total4;
                                $roi5 = $jmluntung/$jmlinvestasi*100;


                                echo " 
                                       
                                    <tr class='bg-warning text-dark'>
                                    <th scope='row'>".$jmlekor."</th>
                                    <td>Rp " . number_format($jmlinvestasi, 0, ",", ".")."</td>
                                    <td>Rp " . number_format($jmluntung, 0, ",", ".")."</td>
                                    <td>".number_format($roi5, 2, '.', '')."</td>
                                    </tr>
                                    
                                 ";
                                
                               
                            }
                            
                            
                            ?>

                           
                            
                           
                        </tbody>
                        </table>

                        
                        
                    </div>
                    
                </div>

                <div class="row">
                    <div class="col">
                        <a href="<?= base_url('kalkulatorkemitraan/penggemukansapi') ?>" class="btn btn-success"> Kembali </a>
                    </div>
                </div>

                
                
                
            </div>
        </div>
</form>
    </div>

   

    

     
   
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->

