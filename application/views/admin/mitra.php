                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->

                    <div class="row">
                        <div class="col">
                        <?= $this->session->flashdata('message'); ?>
                        </div>
                    </div>

                    <div class="row">
                    

                        <!-- Area Chart -->
                        <div class="col-xl col-lg">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalPen">Tambah Mitra</button>
                               

                                    
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                <div class="table-responsive">
                                    <table id="table1" class="table">

                                        <thead>

                                            <tr>
                                                <th>No</th>
                                                <th>Kode</th>
                                                <th>Nama</th>
                                                <th>No</th>
                                                <th>Email</th>
                                                <th>Aksi</th>
                                            </tr>

                                        </thead>
                                        
                                        <tbody>

                                        <?php    
                                            $count = 0;  
                                            foreach($mitra as $rows){ 
                                            $count++;
                                            ?>
                                                <tr>
                                                    <td><?= $count; ?></td>
                                                    <td><?= $rows->kode_mitra ?></td>
                                                    <td><?= $rows->nama_customer ?></td>
                                                    <td>

                                                        <?php 

                                                            echo "<a class='btn btn-success' href='https://api.whatsapp.com/send?phone=". $rows->no_customer."' target='_blank'><i class='fab fa-whatsapp'></i> ". $rows->no_customer."</a>";

                                                        ?>

                                                    </td>

                                                    <td> <?= $rows->email_customer ?> <?php


                                                   ?>  </td>
                                                  
                                                    <td>

                                                    <?php if (empty($rows->has_account)) {

                                                        echo '<form method="post" action="'.base_url('admin/generate_akun/'.$rows->id_customer).'" class="d-inline">';
                                                        echo '<button type="submit" class="btn btn-small btn-info"><i class="fa fa-info-circle"></i> Generate Akun</button>';
                                                        echo '</form>';

                                                        

                                                    } ?>

                                                        <?php if (!empty($rows->has_account)) : ?>
                                                        <button
                                                            type="button"
                                                            class="btn btn-small btn-success btn-show-password"
                                                            data-name="<?= html_escape($rows->no_customer) ?>"
                                                            data-id="<?= (int) $rows->id_customer ?>">
                                                            <i class="fa fa-info-circle"></i> Detail
                                                        </button>
                                                        <?php else : ?>
                                                        <button type="button" class="btn btn-small btn-secondary" disabled>
                                                            Akun Belum Dibuat
                                                        </button>
                                                        <?php endif; ?>
                                                        
                                                         <button type="button" class="btn btn-warning btn-sm btn-edit" 
                                                        data-id="<?php echo $rows->id_customer; ?>"
                                                        data-toggle="modal" data-target="#editModal"
                                                        title="Edit Customer">
                                                        <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        
                                                          <button class="btn btn-danger btn-sm btn-delete-customer" 
                                                                data-id="<?= $rows->id_customer ?>"
                                                                data-nama="<?= $rows->nama_customer ?>"
                                                                data-phone="<?= $rows->no_customer ?>">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </button>


                                                        <!-- <?php  echo anchor('admin/detail_pembayaran/' .$rows->id_customer,'<button class="btn btn-small btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?> -->
                                                        <!-- <a href="<?php echo site_url('admin/products/edit/'.$rows->id_customer) ?>"
                                                        class="btn btn-small btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                                        <a onclick="deleteConfirm('<?php echo site_url('admin/products/delete/'.$rows->id_customer) ?>')"
                                                        href="#!" class="btn btn-small btn-danger"><i class="fas fa-trash"></i> Hapus</a> -->
                                                    </td>

                                                </tr>

                                            <?php } ?>

                                            
                                        </tbody>
                                        
                                    </table>

                                </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                   

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Modal Add New Product -->
            <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Tambah Mitra</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        
                    </div>

                    <form method="post" action="<?php echo base_url('admin/createmitra');?>">
                    <div class="modal-body">

                            <!--<div class="row">-->
                            <!--    <div class="col-lg">-->
                            <!--        <div class="form-group">-->
                            <!--            <label for="cstm">Kode Mitra :</label>-->
                            <!--            <input type="text" name="kode_mitra" class="form-control kode" readonly value="<?= $kode_mitra; ?>">-->
                            <!--        </div> -->
                            <!--    </div>-->
                            <!--</div>-->

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Nama :</label>
                                        <input type="text" name="nama_customer" id="nama" class="form-control nama">

                                    </div> 
                                
                                </div>
                            </div>
                            

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">No HP / WA :</label>
                                        <input type="text" name="no_customer" class="form-control no">
                                        
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Email :</label>
                                        <input type="email" name="email_customer" class="form-control no">
                                        
                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-lg">
                                
                                    <div class="form-group">

                                        <label for="cstm">Alamat Mitra :</label>
                                        <textarea class="form-control alamat" name="alamat" rows="5" id="alamat"></textarea>
                                        <input type="hidden" name="password" class="form-control password" value="<?= $password; ?>">

                                    </div> 
                                
                                </div>
                            </div>

                            <div class="row">
                                <div class="col">
                                <button type="button" class="btn btn-block btn-secondary" id="copy">Copy</button>
                                
                                <textarea id="copytext" style="width:100%;height:320px;" readonly />
                               
Selamat Datang Di nusaQu

Terima Kasih Sudah Menjadi Mitra Kami
Silahkan Login Ke Website Member Area Anda

Link Login : https://app.nusaqu.id/

Untuk Login :
No HP / Email Yang Di Daftarkan
Password : <?= $password; ?> 

Terima Kasih              
                                </textarea>
                                </div>
                            </div>


                    </div>
            
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-mitra">Save</button>
                    </div>

                    </form>

                    </div>
                </div>
                </div>

                <!-- Modal Edit Product -->
                <div class="modal fade" id="ModalEdit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Product</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                    <div class="form-group">
                            <label for="input1">Kode Unik Produk</label>
                            <input type="text" name="kode_unik" class="form-control kode_edit" id="input1" placeholder="Kode Unik">
                        </div>
                        <div class="form-group">
                            <label for="input2">Nama Produk</label>
                            <input type="text" name="nama_produk" class="form-control nama_edit" id="input2" placeholder="Nama Produk">
                        </div>
                        <div class="form-group">
                            <label for="input3">Jenis Produk</label>
                            <input type="text" name="jenis_produk" class="form-control jenis_edit" id="input3" placeholder="Jenis Produk">
                        </div>
                        <div class="form-group">
                            <label for="input7">Status Produk</label>
                            <input type="text" name="status_produk" class="form-control status_edit" id="input7" placeholder="status Produk">
                        </div>
                        <div class="form-group">
                            <label for="input4">Target Bobot</label>
                            <input type="text" name="target_bobot" class="form-control bobot_edit" id="input4" placeholder="Target Bobot">
                        </div>
                        <div class="form-group">
                            <label for="input5">Harga Beli</label>
                            <input type="text" name="harga_beli" class="form-control beli_edit" id="input5" placeholder="Harga Beli">
                        </div>
                        <div class="form-group">
                            <label for="input6">Harga Jual</label>
                            <input type="text" name="harga_jual" class="form-control jual_edit" id="input6" placeholder="Harga Jual">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id_product" class="id_edit">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary btn-edit">Edit</button>
                    </div>
                    </div>
                </div>
                </div>

                <!-- Modal Delete Product -->
                <div class="modal fade" id="ModalDelete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Delete Product</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Anda yakin mau menghapus data ini?
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id_product" class="id_product">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                        <button type="button" class="btn btn-primary btn-delete">Yes</button>
                    </div>
                    </div>
                </div>
                </div>

<div class="modal fade" id="passwordModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Akun</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <pre>

Selamat Datang Di nusaQu

Terima Kasih Sudah Menjadi Mitra Kami
Silahkan Login Ke Website Member Area Anda

Link Login : https://app.nusaqu.id/

Untuk Login :
No HP : <span id="modalNama"> </span>
Password : <span id="modalPassword"></span>

Terima Kasih

        </pre>

       
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                                                                                            <script>
                                                        $(document).ready(function() {
                                                            $('.btn-show-password').on('click', function() {
                                                                var button = $(this);
                                                                var customerId = button.data('id');

                                                                $('#modalNama').text(button.data('name'));
                                                                $('#modalPassword').text('Memuat kata sandi...');
                                                                $('#passwordModal').modal('show');

                                                                $.ajax({
                                                                    url: '<?= base_url('admin/get_customer_initial_password'); ?>',
                                                                    type: 'POST',
                                                                    data: { id_customer: customerId },
                                                                    dataType: 'json'
                                                                }).done(function(response) {
                                                                    if (response && response.status === 'success' && typeof response.password === 'string') {
                                                                        $('#modalPassword').text(response.password);
                                                                    } else {
                                                                        $('#modalPassword').text(
                                                                            (response && response.message) || 'Kata sandi awal tidak tersedia.'
                                                                        );
                                                                    }
                                                                }).fail(function() {
                                                                    $('#modalPassword').text('Kata sandi tidak dapat dimuat. Silakan coba kembali.');
                                                                });
                                                            });

                                                            $('#passwordModal').on('hidden.bs.modal', function() {
                                                                $('#modalNama').text('');
                                                                $('#modalPassword').text('');
                                                            });
                                                        });
                                                        </script>

                                                        
     <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="editModalLabel">
                        <i class="fas fa-user-edit"></i> Edit Data Customer
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="editForm">
                    <div class="modal-body">
                        <input type="hidden" id="edit_id_customer" name="id_customer">
                        
                        <div class="form-group">
                            <label for="edit_nama_customer">
                                <i class="fas fa-user text-primary"></i> Nama Customer
                            </label>
                            <input type="text" class="form-control" id="edit_nama_customer" 
                                   name="nama_customer" placeholder="Masukkan nama customer" required>
                            <small class="form-text text-muted">Minimal 3 karakter, maksimal 100 karakter</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_no_customer">
                                        <i class="fas fa-phone text-success"></i> No. Telepon
                                    </label>
                                    <input type="text" class="form-control" id="edit_no_customer" 
                                           name="no_customer" placeholder="Contoh: 081234567890" required>
                                    <small class="form-text text-muted">Minimal 10 digit, maksimal 15 digit</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_email_customer">
                                        <i class="fas fa-envelope text-info"></i> Email
                                    </label>
                                    <input type="email" class="form-control" id="edit_email_customer" 
                                           name="email_customer" placeholder="customer@example.com">
                                    <small class="form-text text-muted">Format email yang valid</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_alamat">
                                <i class="fas fa-map-marker-alt text-danger"></i> Alamat
                            </label>
                            <textarea class="form-control" id="edit_alamat" name="alamat" rows="3" 
                                      placeholder="Masukkan alamat lengkap customer" ></textarea>
                            <small class="form-text text-muted">Minimal 10 karakter, maksimal 255 karakter</small>
                        </div>
                            <hr>


                     <div class="form-group">
                            <label>
                                <i class="fas fa-lock text-primary"></i> Reset Password
                            </label>
                            <input type="text" class="form-control"
                                   name="password_customer" placeholder="Reset Password ..">
                     </div>
</div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-warning" id="btnUpdate">
                            <i class="fas fa-save"></i> Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
      <!-- Modal Delete Customer -->
<div class="modal fade" id="modalDeleteCustomer" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus Data
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="formDeleteCustomer">
                <div class="modal-body">
                    <input type="hidden" name="id_customer" id="delete_id_customer">
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i>
                        <strong>Perhatian!</strong> Data yang dihapus tidak dapat dikembalikan.
                    </div>
                    
                    <div class="mb-3">
                        <p>Anda akan menghapus customer:</p>
                        <div class="card bg-light">
                            <div class="card-body">
                                <strong id="delete_customer_name"></strong><br>
                                <small class="text-muted" id="delete_customer_phone"></small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="konfirmasi_hapus">
                            Ketik <strong class="text-danger">SIAP HAPUS</strong> untuk konfirmasi:
                        </label>
                        <input type="text" 
                               class="form-control" 
                               name="konfirmasi_hapus" 
                               id="konfirmasi_hapus" 
                               placeholder="Ketik: SIAP HAPUS"
                               autocomplete="off"
                               required>
                        <small class="form-text text-muted">
                            * Harus persis sesuai (huruf besar semua)
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Hapus Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Event when edit button is clicked
            $('.btn-edit').on('click', function() {
                var id = $(this).data('id');
                
                // Reset form
                $('#editForm')[0].reset();
                
                // Get customer data via AJAX
                $.ajax({
                    url: '<?php echo base_url('admin/get_editcustomer'); ?>',
                    type: 'POST',
                    data: {id: id},
                    dataType: 'json',
                    beforeSend: function() {
                        // Show loading in modal
                        $('#editModal .modal-body').append('<div class="text-center" id="loading"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading...</div>');
                    },
                    success: function(data) {
                        $('#loading').remove();
                        if(data) {
                            $('#edit_id_customer').val(data.id_customer);
                            $('#edit_nama_customer').val(data.nama_customer);
                            $('#edit_no_customer').val(data.no_customer);
                            $('#edit_email_customer').val(data.email_customer);
                            $('#edit_alamat').val(data.alamat);
                        }
                    },
                    error: function() {
                        $('#loading').remove();
                        showAlert('error', 'Gagal memuat data customer!');
                    }
                });
            });
            
           
            
            // Submit edit form
            $('#editForm').on('submit', function(e) {
                e.preventDefault();
                
                $.ajax({
                    url: '<?php echo base_url('admin/update_customer'); ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    beforeSend: function() {
                        $('#btnUpdate').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
                    },
                    success: function(response) {
                        $('#btnUpdate').prop('disabled', false).html('<i class="fas fa-save"></i> Update');
                        
                        if(response.status == 'success') {
                            $('#editModal').modal('hide');
                            showAlert('success', response.message); 
                            
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            var errorHtml = '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                            '<i class="fas fa-exclamation-circle"></i> ' + response.message +
                                            '<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>' +
                                            '</div>';
                            
                            $('#editForm .modal-body').prepend(errorHtml);
                            
                            $('#editModal').animate({ scrollTop: 0 }, 'slow');
                        }
                    },
                    error: function() {
                        $('#btnUpdate').prop('disabled', false).html('<i class="fas fa-save"></i> Update');
                        showAlert('error', 'Terjadi kesalahan sistem!');
                    }
                });
            });
            
            // Input validation
            $('#edit_no_customer').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            // Function to show alert
            function showAlert(type, message) {
                var alertClass = (type == 'success' || type == 'info') ? 'alert-' + type : 'alert-danger';
                var alertIcon = (type == 'success') ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
                
                var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                                '<i class="' + alertIcon + '"></i> ' + message +
                                '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                                '<span aria-hidden="true">&times;</span>' +
                                '</button>' +
                                '</div>';
                
                // Targetkan ke container di halaman utama
                $('#alert-container').html(alertHtml);
                
                // Scroll ke atas halaman agar terlihat
                $('html, body').animate({scrollTop: 0}, 500);
            
                // Auto close setelah 5 detik
                setTimeout(function() {
                    $('.alert').fadeOut('slow');
                }, 5000);
            }
        });
        
        $(document).on('click', '.btn-delete-customer', function() {
    var id = $(this).data('id');
    var nama = $(this).data('nama');
    var phone = $(this).data('phone');
    
    $('#delete_id_customer').val(id);
    $('#delete_customer_name').text(nama);
    $('#delete_customer_phone').text(phone);
    $('#konfirmasi_hapus').val('');
    
    $('#modalDeleteCustomer').modal('show');
});
        
        // Submit form delete
$('#formDeleteCustomer').on('submit', function(e) {
    e.preventDefault();
    
    var konfirmasi = $('#konfirmasi_hapus').val();
    
    if (konfirmasi !== 'SIAP HAPUS') {
        showAlert('danger', 'Konfirmasi salah! Ketik "SIAP HAPUS" dengan benar (huruf besar semua)');
        return false;
    }
    
    var submitBtn = $(this).find('button[type="submit"]');
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menghapus...');
    
    $.ajax({
        url: '<?= base_url('admin/delete_customer') ?>',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                showAlert('success', response.message);
                setTimeout(function() {
                    $('#modalDeleteCustomer').modal('hide');
                    location.reload();
                }, 1500);
            } else {
                showAlert('danger', response.message);
                submitBtn.prop('disabled', false).html('<i class="fas fa-trash"></i> Hapus Data');
            }
        },
        error: function() {
            showAlert('danger', 'Terjadi kesalahan sistem');
            submitBtn.prop('disabled', false).html('<i class="fas fa-trash"></i> Hapus Data');
        }
    });
});

// Function untuk menampilkan alert Bootstrap
function showAlert(type, message) {
    var alertHtml = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
                    message +
                    '<button type="button" class="close" data-dismiss="alert">' +
                    '<span>&times;</span>' +
                    '</button>' +
                    '</div>';
    
    // Tambahkan di dalam modal body (sebelum form)
    $('.modal-body').prepend(alertHtml);
    
    // Auto hide after 3 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow', function() {
            $(this).remove();
        });
    }, 3000);
}

// Reset modal when closed
$('#modalDeleteCustomer').on('hidden.bs.modal', function() {
    $('#formDeleteCustomer')[0].reset();
    $('.alert').remove();
    $(this).find('button[type="submit"]').prop('disabled', false).html('<i class="fas fa-trash"></i> Hapus Data');
});
        
    </script>
