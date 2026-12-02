<div class="container">

<div class="row mt-4">
        <div class="col">

            <div style="background:white;border-radius:10px;" class="px-3 shadow pb-2 pt-3 ">

                <div class="row">
                    <div class="col text-center">
                        <img style="width:40%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
                    </div>
                    
                </div>

                <div class="row mt-2">

                    <div class="col text-center">
                        <span class=" text-xs text-black-50">Reset Password <b><?= $this->session->userdata('reset_email') ?></b> , Harap Masukan Password Barua</span>
                                   
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <!-- Outer Row -->
    <div class="row justify-content-center">

        <div class="col-lg-5">

            <div style="background:white;border-radius:10px;" class="card o-hidden border-0  shadow mt-4">
                <div class="card-body p-0">
                    <!-- Nested Row within Card Body -->
                    <div class="row">
                        <div class="col-lg">
                            <div class="p-4">

                                <?= $this->session->flashdata('message'); ?>

                                <form class="user" method="post" action="<?= base_url('auth/changepassword'); ?>">
                                    <div class="form-group">
                                    <span class="text-xs">Password Baru</span>
                                        <input type="password" class="form-control" id="password1" name="password1">
                                        <?= form_error('password1', '<small class="text-danger pl-3">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                    <span class="text-xs">Ulangi Password</span>
                                        <input type="password" class="form-control" id="password2" name="password2">
                                        <?= form_error('password2', '<small class="text-danger pl-3">', '</small>'); ?>
                                    </div>
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-primary btn-user btn-block">
                                        Ganti Password
                                    </button>
                                </form>
                                
                                <div class="text-left mt-1 ">
                                    <a  class="text-xs text-black-50" href="<?= base_url('auth/forgotpassword') ?>">Lupa Password ?</a> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>