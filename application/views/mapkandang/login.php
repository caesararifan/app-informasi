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

                                <form class="user" method="post" action="<?= base_url('auth/mapkandang'); ?>">

                                    <div class="form-group">
                                        <span class="text-xs">No Hp</span>
                                        <input type="text" class="form-control" id="no_hp" name="no_hp" >
                                        <?= form_error('no_hp', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <span class="text-xs">Password</span>
                                        <input type="password" class="form-control" id="password" name="password">
                                        <?= form_error('password', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <button style="background:orange;color:white;" type="submit" class="btn btn-block">
                                        Masuk
                                    </button>

                                </form>
                                
                                <!-- <div class="text-left mt-1 ">
                                    <a class="text-xs text-black-50" href="<?= base_url('auth/forgotpassword') ?>">Lupa Password ?</a> 
                                </div>
                                 -->
                            </div>
                        </div>
                    </div>

                    <div class="row text-center mt-3 mb-4 px-4">

          

                    </div>
                </div>
            </div>
        </div>
    </div>

   

</div>