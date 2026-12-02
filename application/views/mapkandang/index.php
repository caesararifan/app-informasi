

<div class="container-fluid mt-5 text-center " style="line-height:15px;max-width:600px;">
    <div class="row d-flex align-items-center">
        <div class="col">
            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
        </div>
        
    </div>
</div>

<div  class="container-fluid pt-3" style="max-width:600px;margin-bottom:100px;">
    
<div class="row text-center mt-3">
    <div class="col">
        <h3>Mapping Kandang nusaQu</h3>
        <?php
                            
                            if ($mapkandang == null) {

                            echo "";
                            
                            } else {

                                echo "<span> Hallo ".$mapkandang['nama']."</span> <a class=' ml-2 btn btn-sm btn-primary' data-toggle='modal' data-target='#logoutModalmk' href='#'>Logout</a>";
                            
                            }

                        ?>
    </div>
</div>

    <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row ">
                    <div class="col">
                   
                        <a style="text-decoration:none;" href="<?= base_url('mapkandang/bogor'); ?>">
                        <div style="background:white;text-decoration:none;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark" style="font-size:18px;">
                                    Nusa Farm Tajurhalang
                                </span>
                           
                            </div>
                            <div class="col text-right">
                                <i style="color:#C15C30;font-size:20px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:20px;" class="fas fa-chevron-right"></i>
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
            
            
            
            
            
        </div>
        
    </div>
    
    
    
    
     <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row ">
                    <div class="col">
                   
                        <a style="text-decoration:none;" href="<?= base_url('mapkandang/ciawi'); ?>">
                        <div style="background:white;text-decoration:none;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark" style="font-size:18px;">
                                    Wahyu Farm Ciawi
                                </span>
                           
                            </div>
                            <div class="col text-right">
                                <i style="color:#C15C30;font-size:20px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:20px;" class="fas fa-chevron-right"></i>
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
            
            
            
            
            
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row ">
                    <div class="col">
                   
                        <a style="text-decoration:none;" href="<?= base_url('mapkandang/ciseeng'); ?>">
                        <div style="background:white;text-decoration:none;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark" style="font-size:18px;">
                                    Nusa Farm Ciseeng
                                </span>
                           
                            </div>
                            <div class="col text-right">
                                <i style="color:#C15C30;font-size:20px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:20px;" class="fas fa-chevron-right"></i>
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>
    
     <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row ">
                    <div class="col">
                   
                        <a style="text-decoration:none;" href="<?= base_url('mapkandang/sasakpanjang'); ?>">
                        <div style="background:white;text-decoration:none;" class="py-2 px-2">
                        <div class="row">
                            <div class="col">
                                <span class="text-dark" style="font-size:18px;">
                                    Nusa Farm sasakpanjang
                                </span>
                           
                            </div>
                            <div class="col text-right">
                                <i style="color:#C15C30;font-size:20px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:20px;" class="fas fa-chevron-right"></i>
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-3 shadow py-2">

                <div class="row ">
                    <div class="col">
                   
                        <a style="text-decoration:none;" href="<?= base_url('mapkandang/domba'); ?>">
                        <div style="background:white;text-decoration:none;" class="py-2 px-2">
                        <div class="row">
                            <div class="col-8">
                                <span class="text-dark" style="font-size:18px;">
                                    nusaQu Domba
                                </span>
                           
                            </div>
                            <div class="col-4 text-right">
                                <i style="color:#C15C30;font-size:20px;" class="fas fa-chevron-right"></i><i style="color:orange;font-size:20px;" class="fas fa-chevron-right"></i>
                            </div>
                        </div>           
                        </div>
                        </a>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    

     
   
</div>
<!-- /.container-fluid -->
</div>
<!-- End of Main Content -->

<div class="modal fade" id="logoutModalmk" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog  modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Keluar Aplikasi ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Klik Logout Untuk Keluar Aplikasi</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a style="background:orange;color:white;" class="btn btn-primary" href="<?= base_url('auth/logoutmapkandang');?>">Logout</a>
                </div>
            </div>
        </div>
    </div>