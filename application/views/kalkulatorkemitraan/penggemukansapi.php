

<div class="container-fluid mt-3 text-center " style="line-height:15px;max-width:600px;">
    <div class="row d-flex align-items-center">
        <div class="col">
            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
        </div>
        
    </div>
</div>

<div  class="container-fluid pt-3" style="max-width:600px;margin-bottom:100px;">

<div class="row">
    <div class="col">
        <a href="<?= base_url('kalkulatorkemitraan'); ?>" class="btn btn-block btn-success"> Kembali</a>
    </div>
</div>

<form class="form-horizontal" method="post" action="<?php echo base_url('kalkulatorkemitraan/hitung');?>" enctype="multipart/form-data" />

   
<div class="row mt-3">
        <div class="col">
            

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-3">


            <div class="row text-center mt-2 mb-3">
                <div class="col">

                    <h4>Kalkulator Kemitraan Sapi</h4>
                    
                </div>
            </div>

            <div class="row text-center mt-1 mb-1">
                <div class="col">

                <?= $this->session->flashdata('message'); ?>
                    
                </div>
            </div>

                <div class="row">
                    <div class="col">

                        <span>Nominal Kemitraan Sapi :</span><br>
                        <span class="text-xs">Contoh : Rp 15.000.000</span>

                        <div class="input-group">
                            <div class="input-group-prepend mt-1">
                                <div class="input-group-text text-xs">Rp</div>
                            </div>
                            <input type="text"  id="currency-field" pattern="^\Rp\d{1,3}(,\d{3})*(\.\d+)?Rp" value="" data-type="currency" name="jumlah_investasi" class="form-control mt-1">
                        </div>
                        
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col">

                        <span>Jangka Waktu Kemitraan Sapi :</span>
                          
                           
                            <select class="form-control mt-1" id="exampleFormControlSelect1" name="lama_investasi">

                                <option value="11">11 Bulan</option>
                                <option value="10">10 Bulan</option>
                                <option value="9">9 Bulan</option>
                                <option value="8">8 Bulan</option>
                                <option value="7">7 Bulan</option>
                                <option value="6">6 Bulan</option>
                                <option value="5">5 Bulan</option>
                                <option value="4">4 Bulan</option>
                                <option value="3">3 Bulan</option>
                                <option value="2">2 Bulan</option>
                                <option value="1">1 Bulan</option>

                            </select>
                    
                        
                    </div>
                    
                </div>

                <div class="row mt-3">
                    <div class="col">

                        <span>Kategori Sapi :</span>
                          
                           
                            <select class="form-control mt-1" id="exampleFormControlSelect1" name="kategori">

                                <option value="3">Premium</option>
                                <option value="2">Medium</option>
                                <option value="1">Ekonomis</option>
                            
                            </select>
                        
                        
                    </div>
                    
                </div>

                <div class="row mt-3">

                    <div class="col text-right">
                    
                    <input type="submit" class="btn btn-success" value="Hitung"></input>    
                    
                    </div>
                    
                </div>

                 <div class="row mt-3">

                    <div class="col">
                    
                    Catatan :
                    
                    </div>
                    
                </div>

                 <div class="row mt-3">

                    <div class="col">
                    
                    <span>Besarnya keuntungan berbeda beda, dipengaruhi faktor seperti harga belanja, lama rawatan, perkembangan pertumbuhan sampai harga penjualan. Bisa jadi dengan modal sama hasilnya akan berbeda beda.</span>

                    </div>
                    
                </div>

                  <div class="row mt-3">

                    <div class="col">
                    
                    Kategori Hewan :
                    <ul>
                        <li>Premium : 775 kg - 1 Ton Up (Mulai Dari 40 juta)</li>
                        <li>Medium : 525 kg - 750 kg (Mulai Dari 25 Juta)</li>
                        <li>Ekonomis : 275 kg - 500 kg (Mulai Dari 15 Juta)</li>
                    </ul>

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

