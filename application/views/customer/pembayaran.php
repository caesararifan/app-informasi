
<div class="container-fluid mt-3 text-center" style="line-height:15px;max-width:600px;">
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
 <div class="container-fluid" style="max-width:600px;margin-bottom:80px;">

 <div class="row mt-3">
        <div class="col">

            <div style="background:white;border-radius:15px;" class="px-2 shadow py-3 ">

                <div class="row">
                    <div class="col">
                    <img style="width:10%;" class="img-fluid rounded-circle" src="<?= base_url('assets/img/tabungan.png'); ?>"><span><b>Tabungan Terkumpul</b></span>
                        <div style="background:white;text-decoration:none;line-height:10px;" class=" px-2">
                        <div class="row">
                            <div class="col">
                                <h4 class="text-dark">
                                    <?php  echo "Rp " . number_format($jumlah_bayar, 0, ",", ".");   ?>
                                </h4>
                            </div>
                        </div>           
                        </div>
                    </div>
                    
                </div>
                <div class="row mt-2 px-2">
                    <div class="col">
                        <span><b>Total Tabungan</b></span><br>
                        <span class="text-dark">
                            <?php  echo "Rp " . number_format($ttltb, 0, ",", ".");   ?>
                        </span>
                    </div>
                    <div class="col">
                        <span><b>Sisa Tabungan</b></span> <br>
                        <span class="text-dark">
                        <?php 
                            $sisa = $ttltb-$jumlah_bayar;
                            echo "Rp " . number_format($sisa, 0, ",", ".");   ?>
                        </span>
                    </div>
                    
                </div>
                
            </div>
        </div>
        
    </div>

    <div class="row mt-3">
        <div class="col">
             <div style="background:white;border-radius:15px;" class="px-3 shadow py-3">

                <div class="row">
                    <div class="col">
                    <span><b>Waktu Tersisa</b></span>
                    <h6 class="text-dark mt-1">
                        <?php
                            $tanggal_adha = tanggal_idul_adha();

                            if ($tanggal_adha === null) {
                                echo 'Tanggal Idul Adha belum tersedia';
                            } else {
                                $awal  = date_create();
                                $akhir = date_create($tanggal_adha);
                                $diff  = date_diff($awal, $akhir);
                            
                                echo $diff->m . ' bulan, ';
                                echo $diff->d . ' hari ';
                                echo ' lagi Menuju Idul Adha';
                            }
                        ?>
                    </h6>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col">
                    <span><b>Progres Tabungan</b></span>
                    <div class="mt-2" >
                                 <?php 

                                 if ($jumlah_bayar == 0) {
                                    $persen = 0;
                                 } else {
                                    $persen=$jumlah_bayar/$ttltb*100;    
                                 }
                                 
                                 
                                 echo "<div class='progress' style='height:25px;'>
                                 <div class='progress-bar' style='width:". round($persen)."%;height:25px;background:#C15C30;'>". round($persen)."%</div></div>";   
                                     
                                 ?>
                             </div>
                    </div>
                    
                </div>

            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col">
            <div style="background:white;border-radius:15px;" class="px-3 shadow py-3">
                <!-- Menu tambah tabungan beserta field input dan submit -->
                <form action="<?= base_url('payment/tambah_tabungan'); ?>" method="post">
                    <div class="form-group">
                        <label for="jumlah_tabungan">Tambah Tabungan</label>
                        <input type="text" class="form-control" id="jumlah_tabungan" name="jumlah_tabungan" placeholder="Masukkan jumlah tabungan" required autocomplete="off" oninput="formatRupiah(this)">

                        <script>
                        function formatRupiah(input) {
                            let value = input.value.replace(/[^,\d]/g, '').toString();
                            let split = value.split(',');
                            let sisa = split[0].length % 3;
                            let rupiah = split[0].substr(0, sisa);
                            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                            if (ribuan) {
                                let separator = sisa ? '.' : '';
                                rupiah += separator + ribuan.join('.');
                            }

                            rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
                            input.value = rupiah;
                        }

                        document.addEventListener('DOMContentLoaded', function() {
                            var form = document.querySelector('form');
                            var displayInput = document.querySelector('input[name="jumlah_tabungan"]');
                            if (displayInput) {
                                form.addEventListener('submit', function() {
                                    document.getElementById('jumlah_tabungan').value = displayInput.value.replace(/\D/g, '');
                                });
                            }
                        });
                        </script>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-6 mb-2 mb-md-0">
                            <!-- Sesuaikan format pesan dan nomor telepon #SENC-->
                            <a
                                href="https://wa.me/6281545842432?text=Halo%20admin%20nusaqu,%20saya%20ingin%20melakukan%20konfirmasi%20pembayaran"
                                target="_blank"
                                class="btn btn-block"
                                style="background-color:#C15C30; color:white">
                                Konfirmasi Manual
                            </a>
                        </div>
                        <div class="col-12 col-md-6">
                            <button type="submit" name="metode" value="gateway" class="btn btn-block" style="background-color:#FBB600; color:white">Konfirmasi Instan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

     <div class="row d-none mt-3">
         <!-- Earnings (Monthly) Card Example -->
         <div class="col-xl-12 col-md-12 mb-4">
             <div style="background:white;border-radius:15px;" class="card shadow">
                 <div class="card-body">
                     <div class="row">
                         <div class="col-lg-3">
                             <div style="color:#FBB600;" class=" font-weight-bold">
                              Jumlah Tabungan Terkumpul  
                             </div>
                             <div class=" mb-0 font-weight-bold text-gray-800 mt-1">
                                 <?php  echo "Rp " . number_format($jumlah_bayar, 0, ",", ".");   ?>
                                 
                             </div>
                         </div>
                         <div style="color:#FBB600;" class="col-lg-3 mt-3">
                             <div class=" font-weight-bold">
                              Total Target Tabungan 
                             </div>
                             <div  style="color:#FBB600;" class=" mb-0 font-weight-bold text-gray-800 mt-1">
                                 <?php  echo "Rp " . number_format($ttltb, 0, ",", ".");   ?>
                                 
                             </div>
                         </div>
                         <div  style="color:#FBB600;" class="col-lg-3 mt-3">
                             <div class=" font-weight-bold">
                               Total Sisa Tabungan 
                             </div>
                             <div class=" mb-0 font-weight-bold text-gray-800 mt-1">
                                 <?php 
                                      $sisa = $ttltb-$jumlah_bayar;
                                 
                                 echo "Rp " . number_format($sisa, 0, ",", ".");   ?>
                                 
                             </div>
                         </div>
                         <div  style="color:#FBB600;" class="col-lg-3 mt-3">
                             <div class=" font-weight-bold">
                                Waktu Tersisa
                             </div>
                             <div class=" mb-0 font-weight-bold text-gray-800 mt-1">
                             <?php
                                 $awal  = date_create();
                                 $akhir = date_create('2024-06-17'); // waktu sekarang
                                 $diff  = date_diff( $awal, $akhir );
                                 echo $diff->m . ' bulan, ';
                                 echo $diff->d . ' hari ';
                                 echo ' lagi Menuju Idul Adha';
                                 ?>
                                 
                             </div>
                         </div>
                     </div>
                     <div  style="color:#FBB600;" class="row mt-3">
                         <div class="col">
                             <div class=" font-weight-bold">
                                 Progres Tabungan Qurban
                             </div>
                             <div class="mt-1" >
                                 <?php 

                                 if ($jumlah_bayar == 0) {
                                    $persen = 0;
                                 } else {
                                    $persen=$jumlah_bayar/$ttltb*100;    
                                 }
                                 
                                 echo "<div class='progress' style='height:25px;'>
                                 <div class='progress-bar' style='width:". round($persen)."%;height:25px;background:#FBB600;'>". round($persen)."%</div></div>";   
                                     
                                 ?>
                             </div>
                         </div>
                     
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <div class="row mt-4">
        <div class="col">
            <span style="font-size:15px;" class="text-black-50">Data Pembayaran</span>
        </div>
     </div>

     <!-- <div class="row mb-3 mt-3">
         <div class="col">
             <h4>
                 <button style="background:#C15C30;color:white;border-radius:15px;" type="button" class="btn" data-toggle="modal" data-target="#ModalPen"><i class="fas fa-plus"></i> Tambah Pembayaran</button>
             </h4>
         </div>
     </div> -->

     <!-- Content Row -->
     <div class="row">
    <div class="col-12">
    <?php if ($pembayaran == null) { ?>
        <div class="text-center mt-2 mb-4">
            <h5 class="text-black-50">Belum Ada Data Pembayaran</h5>
            <span class="text-black-50 small">Info Mengenai Cara Bayar Via Aplikasi Disini</span><br><br>
            <button style="color:white;background:orange;" class="btn btn-sm">Info Pembayaran</button>
        </div>
    <?php } else { ?>
        <div class="table-responsive">
            <table class="table table-bordered shadow" style="background:white;border-radius:15px;overflow:hidden;font-size:13px;">
                <thead style="background:#FBB600;color:white;font-size:13px;">
                    <tr>
                        <th class="align-middle">No</th>
                        <th class="align-middle">No Pembayaran</th>
                        <th class="align-middle">Tanggal</th>
                        <th class="align-middle">Jumlah</th>
                        <th class="align-middle">Status</th>
                        <th class="align-middle">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no=1; 
                    $bulanMap = [
                        '01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun',
                        '07'=>'Jul','08'=>'Agu','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'
                    ];

                    usort($pembayaran, function($a, $b) {
                        return strtotime($b->tgl_pembayaran) - strtotime($a->tgl_pembayaran);
                    });

                    foreach($pembayaran as $rows): 
                        $tgl = strtotime($rows->tgl_pembayaran);
                        $day = date('d', $tgl);
                        $month = $bulanMap[date('m', $tgl)];
                        $year = substr(date('Y', $tgl), -2);
                        $tglSingkat = $day.' '.$month.' '.$year;
                    ?>
                    <tr>
                        <td class="align-middle text-center"><?php echo $no++; ?></td>
                        <td class="align-middle" style="color:#FBB600;"><b><?php echo $rows->no_pembayaran ?></b></td>
                        <td class="align-middle"><?php echo $tglSingkat; ?></td>
                        <td class="align-middle"><?php echo number_format($rows->jumlah, 0, ",", "."); ?></td>
                        <td class="align-middle text-center">
                            <?php if ($rows->status == 1) {
                                echo "<span class='badge bg-success text-light' style='font-size:12px;'>Diterima</span>";
                            } elseif ($rows->status == 2 || $rows->status == 4) {
                                echo "<span class='badge bg-warning text-dark' style='font-size:12px;'>Pending</span>";
                            } else {
                                echo "<span class='badge bg-danger text-light' style='font-size:12px;'>Ditolak</span>";
                            } ?>
                        <td class="align-middle text-center">
                            <?php 
                            if ($rows->status == 2 || $rows->status == 3) {

                                // Status Pending/Ditolak, tampilkan tombol konfirmasi WA
                                $waLink = "https://wa.me/6281545842432?text=Halo%20admin%20nusaqu,%20saya%20ingin%20melakukan%20konfirmasi%20pembayaran%0ANo%20Pembayaran%20: " . urlencode($rows->no_pembayaran) . "%0A";
                                echo '<a href="'.$waLink.'" target="_blank" class="btn btn-sm bg-warning text-dark" style="border-radius:10px;background:#25D366;color:white;font-size:12px;"><i class="fab fa-whatsapp"></i> Konfirmasi</a>';
                            } elseif ($rows->status == 4) {
                                echo '<a href="'.$rows->keterangan.'" target="_blank" class="btn btn-sm bg-warning text-dark" style="border-radius:10px;background:#25D366;color:white;font-size:12px;"><i class="fas fa-credit-card"></i> Bayar</a>';
                            } else {
                                echo anchor(
                                    'customer/detail_pembayaran/' .$rows->id_pembayaran,
                                    '<button style="border-radius:10px;background:#FBB600;color:white;" class="btn btn-sm"><i class="fa fa-info-circle"></i> Detail</button>'
                                );
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php } ?>
    </div>
     
 </div>
 <!-- /.container-fluid -->
 </div>
 <!-- End of Main Content -->
  <!-- Modal Add New Product -->
 <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-lg" role="document">
         <div class="modal-content">
         <div class="modal-header">
             <h5 class="modal-title" id="exampleModalLabel">Tambah Pembayaran</h5>
             <button type="button" class="close" data-dismiss="modal" aria-label="Close">
             <span aria-hidden="true">&times;</span>
             </button>
             
         </div>
         <form class="form-horizontal" method="post" action="<?php echo base_url('customer/createpembayaran');?>" enctype="multipart/form-data" />
         <div class="modal-body">
             <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm"> No Pembayaran :</label>
                             <?php
                             echo "<input type='text' name='no_pembayaran' class='form-control' value='".$nopembayaran ."' readonly />";
                             ?>
                         </div> 
                     
                     </div>
             </div>
             <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                         <label for="cstm"> Sisa Tabungan :</label>
                          <?php 
                             $sisa = $ttltb-$jumlah_bayar;
                             $total =  number_format($sisa, 0, ",", ".");
                             echo "<input type='text' name='' class='form-control' value='Rp ".$total ."' readonly />";
                          ?>
                     
                     </div></div>
             </div>
             <div class="row">
                     <div class="col-lg">
                         <div class="form-group">
                             <label for="usr">Rekening :</label>
                             <select class="form-control rekening" name="rekening">
                                 <option value=""> Pilih </option>
                                 <option value="BCA">BCA : 6750408956 An Nanang Sugiarto</option>
                                 <option value="BRI">BRI : 117301000283563 An Nanang Sugiarto</option>
                                 <option value="BNI">BNI : 1639712904 An Nanang Sugiarto</option>
                             </select>
                         </div>
                         <?php
                          echo "<input type='hidden' name='id_customer' class='form-control' value='".$customer['id_customer'] ."'>";
                         ?>
                         
                     </div>
             </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Jumlah Bayar :</label>
                             <input type="text" name="jumlah" class="form-control">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Tanggal Bayar :</label>
                             <input type="date" name="tgl_pembayaran" class="form-control" id="tgl">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Keterangan :</label>
                             <textarea class="form-control" name="keterangan" rows="5" id="keterangan"></textarea>
                             <input type="hidden" name="status" value="2" class="form-control status">
                         </div> 
                     
                     </div>
                 </div>
                 <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                              <div class="form-group">
                                 <label for="comment">Bukti Pembayaran :</label>
                                 <input type="file" name="bukti_pembayaran" class="form-control jumlah" size="20">
                             </div>
                         </div> 
                     
                     </div>
                 </div>
                 <!-- <div class="row">
                     <div class="col-lg">
                     
                         <div class="form-group">
                             <label for="cstm">Bukti Transfer :</label>
                             <input type="File" name="bukti_transfer" class="form-control bukti">
                             <input type="hidden" name="status" value="1" class="form-control status">
                         </div> 
                     
                     </div>
                 </div> -->
         </div>
         
         <div class="modal-footer">
             <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
             <button type="submit" class="btn btn-primary btn-pembayaran">Save</button>
         </div>
         </form>
         </div>
     </div>
     </div>