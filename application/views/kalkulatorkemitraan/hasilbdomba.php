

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

                    <h4>Hasil Kalkulator Pembiakan Domba/Kambing</h4>
                    
                </div>
            </div>

                <div class="row">
                    <div class="col">

                        <span>Jumlah Kemitraan :  <?php  echo "Rp " . number_format($nominal_investasi, 0, ",", ".");   ?></span><br>
                        
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <hr>
                    </div>
                </div>

                <div class="row">
                    <div class="col text-center">
                        Estimasi Perhitungan <br>                                                   
                        <span><b>Jumlah Indukan : <?= $jumlah_domba ?> Ekor</b></span>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <span><b>Estimasi 1</b></span>
                    <table class="table table-bordered text-xs">
                        <thead style="background:orange;color:white;">
                            <tr>
                            <th scope="col">Jumlah & Jenis</th>
                            <th scope="col">2 Jantan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                      
                            <td>Harga Jual</td>
                            <td>Rp 4.000.000</td>
                         
                            </tr>
                            <tr>
                     
                            <td>Total Harga Jual</td>
                            <td> <?php
                            $totalharga = $jumlah_domba*4000000;                        
                            echo "Rp " . number_format($totalharga, 0, ",", "."); ?>
                            </td>
                          
                            </tr>
                            <tr>
                            
                            <td><b>Bagi Hasil 30%</b></td>
                            <td><b><?php
                            $totalhargafix = $totalharga*30/100;                        
                            echo "Rp " . number_format($totalhargafix, 0, ",", "."); ?></b></td>
                     
                            </tr>

                            <tr>
                            
                            <td>ROI 1 - 2 Tahun</td>
                            <td><?php
                            $roi = $totalhargafix/$nominal_investasi*100;                        
                            echo $roi."%"; ?></td>
                     
                            </tr>
                        </tbody>
                        </table>
                    </div>

                    </div>

                    <div class="row mt-2">
                    <div class="col">
                        <span><b>Estimasi 2</b></span>
                    <table class="table table-bordered text-xs">
                        <thead style="background:orange;color:white;">
                            <tr>
                            <th scope="col">Jumlah & Jenis</th>
                            <th scope="col">1 Jantan, 1 Betina</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                      
                            <td>Harga Jual</td>
                            <td>Rp 2.700.000</td>
                         
                            </tr>
                            <tr>
                     
                            <td>Total Harga Jual</td>
                            <td> <?php
                            $totalharga = $jumlah_domba*2700000;                        
                            echo "Rp " . number_format($totalharga, 0, ",", "."); ?>
                            </td>
                          
                            </tr>
                            <tr>
                            
                            <td><b>Bagi Hasil 30%</b></td>
                            <td><b><?php
                            $totalhargafix = $totalharga*30/100;                        
                            echo "Rp " . number_format($totalhargafix, 0, ",", "."); ?></b></td>
                     
                            </tr>

                            <tr>
                            
                            <td>ROI 1 - 2 Tahun</td>
                            <td><?php
                            $roi = $totalhargafix/$nominal_investasi*100;                        
                            echo $roi."%"; ?></td>
                     
                            </tr>
                        </tbody>
                        </table>
                    </div>
                    
                    </div>

                    <div class="row mt-2">
                    <div class="col">
                        <span><b>Estimasi 3</b></span>
                    <table class="table table-bordered text-xs">
                        <thead style="background:orange;color:white;">
                            <tr>
                            <th scope="col">Jumlah & Jenis</th>
                            <th scope="col">2 Betina</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                      
                            <td>Harga Jual</td>
                            <td>Rp 1.400.000</td>
                         
                            </tr>
                            <tr>
                     
                            <td>Total Harga Jual</td>
                            <td> <?php
                            $totalharga = $jumlah_domba*1400000;                        
                            echo "Rp " . number_format($totalharga, 0, ",", "."); ?>
                            </td>
                          
                            </tr>
                            <tr>
                            
                            <td><b>Bagi Hasil 30%</b></td>
                            <td><b><?php
                            $totalhargafix = $totalharga*30/100;                        
                            echo "Rp " . number_format($totalhargafix, 0, ",", "."); ?></b></td>
                     
                            </tr>

                            <tr>
                            
                            <td>ROI 1 - 2 Tahun</td>
                            <td><?php
                            $roi = $totalhargafix/$nominal_investasi*100;                        
                            echo $roi."%"; ?></td>
                     
                            </tr>
                        </tbody>
                        </table>
                    </div>
                    
                    </div>

                    <div class="row mt-2">
                    <div class="col">
                        <span><b>Estimasi 4</b></span>
                    <table class="table table-bordered text-xs">
                        <thead style="background:orange;color:white;">
                            <tr>
                            <th scope="col">Jumlah & Jenis</th>
                            <th scope="col">1 Jantan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                      
                            <td>Harga Jual</td>
                            <td>Rp 2.000.000</td>
                         
                            </tr>
                            <tr>
                     
                            <td>Total Harga Jual</td>
                            <td> <?php
                            $totalharga = $jumlah_domba*2000000;                        
                            echo "Rp " . number_format($totalharga, 0, ",", "."); ?>
                            </td>
                          
                            </tr>
                            <tr>
                            
                            <td><b>Bagi Hasil 30%</b></td>
                            <td><b><?php
                            $totalhargafix = $totalharga*30/100;                        
                            echo "Rp " . number_format($totalhargafix, 0, ",", "."); ?></b></td>
                     
                            </tr>

                            <tr>
                            
                            <td>ROI 1 - 2 Tahun</td>
                            <td><?php
                            $roi = $totalhargafix/$nominal_investasi*100;                        
                            echo $roi."%"; ?></td>
                     
                            </tr>
                        </tbody>
                        </table>
                    </div>
                    
                    </div>

                    <div class="row mt-2">
                    <div class="col">
                    <span><b>Estimasi 5</b></span>
                    <table class="table table-bordered text-xs">
                        <thead style="background:orange;color:white;">
                            <tr>
                            <th scope="col">Jumlah & Jenis</th>
                            <th scope="col">1 Betina</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                      
                            <td>Harga Jual</td>
                            <td>Rp 700.000</td>
                         
                            </tr>
                            <tr>
                     
                            <td>Total Harga Jual</td>
                            <td> <?php
                            $totalharga = $jumlah_domba*700000;                        
                            echo "Rp " . number_format($totalharga, 0, ",", "."); ?>
                            </td>
                          
                            </tr>
                            <tr>
                            
                            <td><b>Bagi Hasil 30%</b></td>
                            <td><b><?php
                            $totalhargafix = $totalharga*30/100;                        
                            echo "Rp " . number_format($totalhargafix, 0, ",", "."); ?></b></td>
                     
                            </tr>

                            <tr>
                            
                            <td>ROI 1 - 2 Tahun</td>
                            <td><?php
                            $roi = $totalhargafix/$nominal_investasi*100;                        
                            echo $roi."%"; ?></td>
                     
                            </tr>
                        </tbody>
                        </table>
                    </div>
                    
                    </div>

               

                <div class="row mt-3">
                    <div class="col">
                        <a href="<?= base_url('kalkulatorkemitraan/pembiakandomba') ?>" class="btn btn-success"> Kembali </a>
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

