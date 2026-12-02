

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        
                    </div>

                    <!-- Content Row -->
                    <!-- Content Row -->
                    <div class="row mb-4">
                    
                        <div class="col-lg-4">
                            <div class="card shadow">
                            <div class="card-header">
                                Data Mitra
                            </div>
                                <div class="card-body">

                                    <div class="row">
                                        <div class="col">
                                            <span class="text-xs" >Nama</span><br>
                                            <?= $pemesanan->nama_customer ?>

                                        </div>
                                        
                                    </div>

                                    <div class="row mt-2">
                                        <div class="col">
                                            <span class="text-xs" >No HP</span><br>
                                            <?= $pemesanan->no_customer ?>
                                           
                                        </div>
                                    </div>

                                   

                                </div>                         
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card shadow" >
                            <div class="card-header">
                                Data Invoice
                            </div>
                            <div class="card-body">

                              <div class="row">
                                  <div class="col">
                                      <span class="text-xs" >No Invoice</span><br>
                                      <?= $pemesanan->invoice ?>
                             
                                  </div>

                                  <div class="col">
                                    <span class="text-xs" >Tanggal Transaksi</span><br>
                                      <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?>
                             
                                  </div>
                              </div>

                              <div class="row mt-4">
                              <div class="col">
                                  <a data-toggle="modal" data-target="#modalAdd" class="btn btn-sm btn-primary"> <i class="fas fa-plus"></i> Add </a>
                        <div class="table-responsive text-nowrap">
                        <table class="table table-sm text-center">
                            <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode unik</th>
                                <th>Jenis Produk</th>
                                <th>Target Bobot</th>
                                <th>Harga</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                             $count = 0;      
                                foreach($produk as $rows){ 
                                    $count ++;
                            ?>

                            <tr>
                            <td><?= $count;?></td>
                            <td><?= $rows->kode_unik; ?></td>
                            <td><?= $rows->jenis_produk; ?></td>
                            <td><?= $rows->target_bobot. " Kg"; ?></td>
                            <td><?php echo "Rp " . number_format($rows->harga_jual, 0, ",", "."); ?></td>
                            <td><a href="<?= site_url('pemesanan/hapus_itempemesanan/'.$rows->id_item.'/'.$pemesanan->invoice. '/' .$rows->kode_unik ) ?>" class="btn btn-danger btn-sm"><i class="fas fa-edit"></i> Hapus</a></td>
                            </tr>

                            <?php } ?>
                            <tr style="background:orange;color:white;">
                                <td colspan="4">
                                    <b>Total Tagihan</b>
                                </td>
                                <td>
                                    <b><?php  echo "Rp " . number_format($ttltbinv, 0, ",", "."); ?></b>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                        </div>
                        </div>

                              </div>

                           
                            </div>
                            </div>

                            

                            <div class="card shadow mt-4" >
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col">

                                  
                                        <?php if (!empty($pemesanan)): ?>
                                            <?= anchor('admin/hapuspemesanan/'.$pemesanan->invoice, '<button class="btn btn-danger"> Hapus Pemesanan</button>') ?>
                                        <?php else: ?>
                                            <div class="alert alert-danger">Data pemesanan tidak ditemukan.</div>
                                        <?php endif; ?>
                                        <button class="btn btn-success" id="btn-cetak">Cetak Invoice</button>
                                         <button type="button" class="btn btn-warning  btn-edit" 
                                                    data-id="<?php echo $pemesanan->id_pemesanan; ?>"
                                                    data-toggle="modal" data-target="#editModal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>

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


            <div class="row d-none">

<div class="col-12 col-md-4 mb-3">
    <div style="background:white;border-radius:15px;" class="card shadow">
       <div id="makepdf" class="card-body">
           <!-- <div style="background:orange;height:40px;" class="row">

           </div> -->
           <div class="row text-center mt-3">
               <div class="col-3 d-flex align-items-center  justify-content-end">
                   <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
               </div>
               <div class="col-6">
                   <h3 style="color:orange;">nusaQu Indonesia</h3>
                   <span class="text-xs">Office : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
               </div>
               <div class="col-3">
                   <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
               </div>
           </div>

           <div class="row mt-3 mx-4">
               <div class="col">
                   <hr style="border:2px solid orange;">
               </div>
           </div>

           <div class="row mt-3 mx-4">
               <div class="col">
                   <span class="small">Invoice Untuk </span>
                   <h5><?= $pemesanan->nama_customer ?></h5>
                   <span class="small"><?= $pemesanan->alamat ?></span>
                   
               </div>
               <div class="col text-right">
                   <h3>INVOICE</h3>
                   <span class="small">No Invoice : <?php echo $pemesanan->invoice ?> </span>
                   
                   <h5> <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?></h5>
               </div>
           </div>

           <div class="row mt-5 mx-4">
               <div  class="col text-center">
                   <div style="background:orange;color:white;" class="py-2">
                   <h5>PRODUCT</h5>
                   </div>
                   
               </div>
           </div>

           <div class="row mx-4">
               <div class="col">
               <table class="table text-center">
                   <thead>
                   <tr>
                       <th>No</th>
                       <th>Kode unik</th>
                       <th>Jenis Produk</th>
                       <th>Target Bobot</th>
                       <th>Harga</th>
                   </tr>
                   </thead>
                   <tbody>
                   <?php
                    $count = 0;      
                       foreach($produk as $rows){ 
                           $count ++;
                   ?>

                   <tr>
                   <td><?= $count;?></td>
                   <td><?= $rows->kode_unik; ?></td>
                   <td><?= $rows->jenis_produk; ?></td>
                   <td><?= $rows->target_bobot. " Kg"; ?></td>
                   <td><?php echo "Rp " . number_format($rows->harga_jual, 0, ",", "."); ?></td>
                   </tr>

                   <?php } ?>
                   <tr style="background:orange;color:white;">
                       <td colspan="4">
                           <b>Total Tagihan</b>
                       </td>
                       <td>
                           <b><?php  echo "Rp " . number_format($ttltbinv, 0, ",", "."); ?></b>
                       </td>
                   </tr>
                   </tbody>
               </table>
               </div>
           </div>

           <div class="row mx-4 mt-3">
               <div class="col">
                   <h6>Catatan</h6>
                   <span>Invoice ini bukan merupakan bukti pembelian dan pembayaran yang sah</span>
               </div>
           </div>
           <div class="row mx-4 mt-3">
               <div class="col">
                   <h6>Metode Pembayaran</h6>

                   <div class="row">
                       <div class="col">
                           <span>Rekening BCA : 7006666646</span>
                           
                       </div>
                   </div>
                   <div class="row mt-2">
                       <div class="col">
                           <span>Rekening BRI: 053801002619307</span>
                           
                       </div>
                   </div>
                   <div class="row mt-2">
                       <div class="col">
                           <span>Rekening BSI: 7319700409</span>
                           
                       </div>
                   </div>
                   <div class="row mt-2">
                       <div class="col">
                           <span>Rekening Mandiri: 1570013332599</span>
                           
                       </div>
                   </div>
                   <div class="row mt-2">
                       <div class="col">
                           <span>Rekening BNI: 2047571205</span>
                           
                       </div>
                   </div>
                   <div class="row mt-2">
                       <div class="col">
                           <h6>a.n PT Nusa Sentosa Indonesia</h6>
                       </div>
                   </div>
                   
                   
               </div>
           </div>

           <div class="row mx-4">
               <div class="col text-right">
                   <h6>Bogor,  <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?></h6>
                   <img style="width:25%;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>"><br>
                   <span class="mt-2">( Nanang Sugiarto )</span>
               </div>
           </div>


       </div>
    </div>
</div>

</div>


<div id="modalAdd" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url('pemesanan/tambah_itempemesanan') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mb-3">
                <div class="form-group">

                    <label for="cstm">Data Produk :</label>
                    <select class="js-get-product form-control id" id="cstm" name="id_product">

                    </select>

                </div> 
                <input type="hidden" class="form-control" value="<?= $pemesanan->invoice ?>" name="invoice" >
                <input type="hidden" class="form-control" value="<?= $pemesanan->id_customer ?>" name="id_customer" >
                harga
                <input type="text" class="form-control" name="harga_item">
                bobot
                <input type="text" class="form-control" name="target_bobot" >


                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

 <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="fas fa-edit"></i> Edit Data Pemesanan
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editForm">
                    <div class="modal-body">
                        <input type="hidden" id="edit_id_pemesanan" name="id_pemesanan">
                        
                        <div class="form-group row">
                            <label for="edit_id_customer" class="col-sm-3 col-form-label">
                                <i class="fas fa-user"></i> Customer
                            </label>
                            <div class="col-sm-9">
                                <select class="form-control" id="edit_id_customer" name="id_customer" required>
                                    <option value="">Pilih Customer</option>
                                    <?php foreach($customers as $customer): ?>
                                    <option value="<?php echo $customer->id_customer; ?>">
                                        <?php echo $customer->nama_customer; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="edit_tanggal_pesan" class="col-sm-3 col-form-label">
                                <i class="fas fa-calendar-alt"></i> Tanggal Pesan
                            </label>
                            <div class="col-sm-9">
                                <input type="date" class="form-control" id="edit_tanggal_pesan" 
                                       name="tanggal_pesan" required>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="edit_id_reseller" class="col-sm-3 col-form-label">
                                <i class="fas fa-store"></i> Reseller
                            </label>
                            <div class="col-sm-9">
                                <select class="form-control" id="edit_id_reseller" name="id_reseller" required>
                                    <option value="">Pilih Reseller</option>
                                    <?php foreach($resellers as $reseller): ?>
                                    <option value="<?php echo $reseller->id_reseller; ?>">
                                        <?php echo $reseller->nama_reseller; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

 <script>
    document.getElementById('btn-cetak').addEventListener('click', function() {
        // Ambil elemen yang ingin dicetak
        var element = document.getElementById('makepdf');
        
        // Ambil nama customer dan nomor invoice dari PHP untuk dijadikan nama file
        var namaCustomer = "<?= addslashes($pemesanan->nama_customer) ?>";
        var noInvoice = "<?= $pemesanan->invoice ?>";
        
        var opt = {
            margin:       0.5,
            filename:     'Invoice_' + namaCustomer + '_' + noInvoice + '.pdf', 
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2, useCORS: true },
            jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(element).save();
    });
    
    $(document).ready(function() {
            // Event when edit button is clicked
            $('.btn-edit').on('click', function() {
                var id = $(this).data('id');
                
                // Get pemesanan data via AJAX
                $.ajax({
                    url: '<?php echo base_url('pemesanan/get_editpemesanan'); ?>',
                    type: 'POST',
                    data: {id: id},
                    dataType: 'json', 
                    success: function(data) {
                        $('#edit_id_pemesanan').val(data.id_pemesanan);
                        $('#edit_id_customer').val(data.id_customer);
                        $('#edit_tanggal_pesan').val(data.tanggal_pesan);
                        $('#edit_id_reseller').val(data.id_reseller);
                    },
                    error: function() {
                        showAlert('error', 'Gagal memuat data pemesanan!');
                    }
                });
            });
            
            // Submit edit form
            $('#editForm').on('submit', function(e) {
                e.preventDefault();
                
                $.ajax({
                    url: '<?php echo base_url('pemesanan/update_pemesanan'); ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $('.btn[type="submit"]').prop('disabled', true);
                    },
                    success: function(response) {
                        $('.btn[type="submit"]').prop('disabled', false);
                        
                        if(response.status == 'success') {
                            $('#editModal').modal('hide');
                            showAlert('success', response.message);
                            // Reload page after successful update
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            showAlert('error', response.message);
                        }
                    },
                    error: function() {
                        $('.btn[type="submit"]').prop('disabled', false);
                        showAlert('error', 'Terjadi kesalahan sistem!');
                    }
                });
            });
            
            // Function to show alert
            function showAlert(type, message) {
                var alertClass = (type == 'success') ? 'alert-success' : 'alert-danger';
                var alertIcon = (type == 'success') ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
                
                var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                               '<i class="' + alertIcon + '"></i> ' + message +
                               '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                               '<span aria-hidden="true">&times;</span>' +
                               '</button>' +
                               '</div>';
                
                $('#alert-container').html(alertHtml);
                
                // Auto hide alert after 5 seconds
                setTimeout(function() {
                    $('.alert').fadeOut();
                }, 5000);
            }
        });
    </script>
