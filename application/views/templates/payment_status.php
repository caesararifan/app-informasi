<!-- Add Font Awesome CDN for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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

    <!-- Temporary Notification & Redirect -->
    <script>
        setTimeout(function(){
            window.location.href = "<?= base_url('customer/pembayaran'); ?>";
        }, 4000);
    </script>
    <div class="row justify-content-center">
        <div class="col">
            <div class="card border-0 shadow mt-4" style="border-radius:10px;">
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <?php
                        $trx_id = isset($trx_id) ? $trx_id : '-';
                        $bill_no = isset($bill_no) ? $bill_no : '-';
                        $bill_total = isset($bill_total) ? $bill_total : null;
                        $status = isset($status) ? $status : '-';
                        $message = isset($message) ? $message : '-';
                        $customer_name = isset($customer_name) ? $customer_name : '-';
                        ?>
                        <div class="mb-3">
                            <?php if($status == 'success'): ?>
                                <i class="fas fa-check-circle text-success" style="font-size:3rem;"></i>
                            <?php elseif($status == 'pending'): ?>
                                <i class="fas fa-hourglass-half text-warning" style="font-size:3rem;"></i>
                            <?php else: ?>
                                <i class="fas fa-times-circle text-danger" style="font-size:3rem;"></i>
                            <?php endif; ?>
                        </div>
                        <h4 class="font-weight-bold mb-2">
                            <?php if($status == 'success'): ?>
                                Pembayaran Berhasil!
                            <?php elseif($status == 'pending'): ?>
                                Pembayaran Pending
                            <?php else: ?>
                                Pembayaran Gagal
                            <?php endif; ?>
                        </h4>
                        <p class="text-muted mb-0">
                            <?= strip_tags($message); ?><br>
                            Anda akan diarahkan ke halaman tabungan anda dalam <span id="countdown">4</span> detik.
                        </p>
                    </div>
                    <div class="row justify-content-center mt-3">
                        <div class="col-md-10">
                            <div class="table-responsive">
                                <table class="table table-bordered bg-light">
                                    <tbody>
                                        <tr>
                                            <th class="text-right" style="width:40%">ID Transaksi</th>
                                            <td><?= $trx_id ? $trx_id : '-'; ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-right">Nama Customer :</th>
                                            <td><?= $customer_name ? $customer_name : '-'; ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-right">No. Pembayaran</th>
                                            <td><?= $bill_no ? $bill_no : '-'; ?></td>
                                        </tr>
                                        <tr>
                                            <th class="text-right">Total Pembayaran</th>
                                            <td><?= $bill_total ? number_format($bill_total,0,',','.') : '-'; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        var seconds = 5;
        var countdown = document.getElementById('countdown');
        setInterval(function(){
            seconds--;
            if(countdown) countdown.textContent = seconds;
        },1000);
    </script>

    <div class="row mt-4">
        <div class="col text-center text-black-50">
            <h6> Versi 1.3 </h6>
            <h6 class="small">nusaQu All Right Reserved</h6>
            <h6 class="small">Copyright &copy 2023</h6>
        </div>
    </div>