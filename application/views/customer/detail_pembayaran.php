<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;" >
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
    <div class="container-fluid mt-3" style="max-width:600px;">
       
    <div class="row">
    <div class="col">
                <div style="border-radius:15px;" class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Bukti Pembayaran
                </div>
                <div class="card-body">
                     <?php
                                
                                if ($pembayaran->rekening == "Cash") { 

                                    echo "Tidak Ada Bukti Pembayaran Dikarenakan Cash";

                                } else {
                                    echo "<img class='card-img-top' src='". base_url('assets/img/buktitransfer/' . $pembayaran->bukti_pembayaran )."' alt='Card image cap'>";
                                }

                                ?>

                    
                </div>                         
                </div>
            </div>
    </div>
        <!-- Content Row -->
        <div class="row">
        
           
            <div class="col mt-3">
                <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    Data Pembayar
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Bayar
                        </div>
                        <div class="col">
                            <?php echo $pembayaran->no_pembayaran ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama Customer
                        </div>
                        <div class="col">
                           <?php echo $pembayaran->nama_customer ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Ke Rekening
                        </div>
                        <div class="col">
                           <?php echo $pembayaran->rekening ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Jumlah Bayar
                        </div>
                        <div class="col">
                        <?php
                            echo "Rp " . number_format($pembayaran->jumlah, 0, ",", ".");
                        ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Tanggal Bayar
                        </div>
                        <div class="col">
                           
                           <?php echo date('d F Y', strtotime($pembayaran->tgl_pembayaran)) ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Status
                        </div>
                        <div class="col">
                        <?php if ($pembayaran->status == 1) {
                             echo "Diterima" ;
                           }?>
                        </div>
                    </div>

                </div>
                </div>

                <div style="border-radius:15px;" class="card shadow mt-3 mb-3" >
                    <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                        Deskripsi
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                            <?php echo $pembayaran->keterangan ?>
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

