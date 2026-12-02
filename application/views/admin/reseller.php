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
                                 <th>Email</th>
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
                                 <td> <?= $rows['email_reseller'] ?> </td>
                                 <td>   
                                    
                                    <?php  echo anchor('admin/reseller_detail/' .$rows['id_reseller'],'<button class="btn btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>

                                    <button data-toggle="modal" data-target="#modalShow<?= $rows['id_reseller'] ?>" class="btn btn-danger mr-2">
                                    <span class="fas fa-eye"></span> Reset
                                 </button>
                                        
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


<?php foreach($reseller as $rows){ ?>
<div id="modalShow<?= $rows['id_reseller'] ?>" class="modal fade"  role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Reset Password <?= $rows['nama_reseller'] ?> </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" action="<?php echo base_url('admin/reset_reseller');?>">
                    <div class="modal-body mb-3">
                        <div class="row">
                            <div class="col">
                                <span>Password Baru</span>
                                <div style="border-radius:15px;"  class="card">
                                <input type="hidden" class="form_control" name="id_reseller" value="<?= $rows['id_reseller'] ?>">
                                <input type="text" class="form-control" name="password_reseller">
                                </div>
                                
                                <input type="submit" class="btn btn-block btn-danger mt-3" value="Reset" >
                            </div>
                        </div>
                    </div>
                    
            </form>

            </div>
        </div>
    </div>
</div>
<?php } ?>