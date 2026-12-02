<div style="max-width:600px;" class="container">

    <div class="row mt-4">
        <div class="col">

            <div class="px-3  pb-2 pt-3 ">

                <div class="row">
                    <div class="col text-center">
                        <img style="width:55%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                    </div>
                    
                </div>

                <div class="row mt-2">

                    <div class="col text-center">
                        <span class="small text-black-50">Pantau ternak anda kapanpun dan dimana pun </span>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col">

            <div style="background:white;border-radius:10px;" class="card o-hidden border-0  shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg">
                            <div class="px-4 pt-4">

                                <?= $this->session->flashdata('message'); ?>

                                <form class="user" method="post" action="<?= base_url('auth/reseller'); ?>">

                                    <div class="form-group">
                                        <span class="text-xs">Email / No Hp</span>
                                        <input type="text" class="form-control" id="no_reseller" name="no_reseller" >
                                        <?= form_error('no_reseller', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <span class="text-xs">Password</span>
                                        <input type="password" class="form-control" id="password_reseller" name="password_reseller">
                                        <?= form_error('password_reseller', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block">
                                        Masuk
                                    </button>

                                </form>
                                
                                <!-- <div class="text-left mt-1 ">
                                    <a class="text-xs text-black-50" href="<?= base_url('auth/forgotpassword') ?>">Lupa Password ?</a> 
                                </div> -->
                                <div class="text-left mt-1 ">
                                    <a class="text text-black-50" href="<?= base_url('auth/daftar_reseller') ?>">Belum Punya Akun ?? Daftar Disini</a> 
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row text-center mt-3 mb-4 px-4">

                    <div class="col-4">

                        <a style="text-decoration:none;color:gray;" href="https://wa.me/6281545842432">

                            <div>

                                <div class="row align-items-center">
                                    <div class="col text-center ">
                                        <i style="font-size:30px;" class="fab fa-whatsapp text-success"></i><br>
                                        <span class="small">Wa nusaQu</span>
                                    </div>
                                    
                                </div>
                        </a>
                                
                            </div>
                        </div>
                        <div class="col-4">

                        <a style="text-decoration:none;color:gray;" href="<?php echo base_url('data');?>">

                            <div>

                                <div class="row align-items-center">
                                    <div class="col text-center ">
                                        <i style="font-size:30px;" class="fas fa-server text-danger"></i><br>
                                        <span class="small">Stok Sapi</span>
                                    </div>
                                    
                                </div>
                        </a>
                                
                            </div>
                        </div>
                        <div class="col-4">
                        <a style="text-decoration:none;color:gray;" href="https://nusaqu.id/">

                            <div>

                                <div class="row align-items-center">
                                    <div class="col text-center ">
                                        <i style="font-size:30px;" class="fas fa-pager text-info"></i><br>
                                        <span class="small">nusaqu.id</span>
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

    <div class="row mt-4 mb-5">
        <div class="col text-center text-black-50">
            <h6> Versi 1.3 </h6>
            <h6 class="small">nusaQu All Right Reserved</h6>
            <h6 class="small">Copyright &copy 2023</h6>
        </div>
    </div>

    <!-- <div class="row mt-4 mb-4">
        <div class="col-6">

        <a style="text-decoration:none;color:gray;" href="https://wa.me/6281545842432">

            <div class="px-3 py-2">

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

            <div  class="px-3 py-2">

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
        
    </div> -->


</div>