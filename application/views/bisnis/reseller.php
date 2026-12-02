 <!-- Begin Page Content -->
 <div class="container-fluid">
     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
         <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
     </div>
     <!-- Content Row -->
     <div class="row ">
         <!-- Area Chart -->
         <div class="col-xl col-lg">
             <div class="card shadow mb-4">
                 <!-- Card Header - Dropdown -->
                 <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                 <a href="<?= base_url('admin/product_add') ?>" class="btn btn-primary">Tambah Reseller</a>
                 </div>
                 <!-- Card Body -->
                 <div class="card-body">
                 <div class="table-responsive">
                     <table id="table1" class="table">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Kode Reseller</th>
                                 <th>Nama</th>
                                 <th>Nomor HP</th>
                                 <th>Status</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  

                                foreach($reseller as $rows){ 

                                $count++;
                            ?>
                             <tr>
                                 <td> <?= $count; ?> </td>
                                 <td> <?= $rows['kode_reseller'] ?> </td>
                                 <td> <?= $rows['nama_reseller'] ?> </td>
                                 <td> <?= $rows['no_reseller'] ?> </td>
                                 <td>
                                     <?php if ( $rows['status_akun'] == 1) {
                                         echo  "<button class='btn btn-warning btn-sm'> Belum Aktif </button>";
                                     } elseif ($rows['status_akun'] == 2) {
                                         echo "<button class='btn btn-success btn-sm'> Sudah Aktif </button>";
                                     } else {
                                         echo "<button class='btn btn-danger btn-sm'> Ditolak </button>";
                                     } ?>

                                 </td>
                                 <td>   
                                    
                                    <?php  echo anchor('admin/reseller_detail/' .$rows['id_reseller'],'<button class="btn btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>

                                    <a href="<?php echo site_url('admin/edit_reseller/'.$rows['id_reseller']) ?>" class="btn  btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                        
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
                                    </div>
                                    
 <!-- /.container-fluid -->

<!-- End of Main Content -->


