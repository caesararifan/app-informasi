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
                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalPen">Tambah Pegawai</button>
                 </div>
                 <!-- Card Body -->
                 <div class="card-body">
                 <div class="table-responsive">
                     <table id="table1" class="table">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Nama</th>
                                 <th>Nomor HP</th>
                                 <th>Posisi</th>
                                 <th>Nama Peternakan</th>
                                 <th>Action</th>
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  

                                foreach($pegawai as $rows){ 

                                $count++;
                            ?>
                             <tr>
                                 <td> <?= $count; ?> </td>
                                 <td> <?= $rows['nama'] ?> </td>
                                 <td> <?= $rows['no_auth'] ?> </td>
                                 <td>
                                     <?php if ( $rows['role_id'] == 1) {
                                         echo  "<button class='btn btn-danger btn-sm'> Super Admin</button>";
                                     } elseif ($rows['role_id'] == 2) {
                                         echo "<button class='btn btn-warning btn-sm'> Keuangan </button>";
                                     } elseif ($rows['role_id'] == 3) {
                                        echo "<button class='btn btn-info btn-sm'> Pendataan </button>";
                                     }else {
                                         echo "<button class='btn btn-danger btn-sm'> Lainnya</button>";
                                     } ?>

                                 </td>
                                 <td> <?= $rows['nama_mitra'] ?> </td>
                                 <td>   
                                    
                                    <?php  echo anchor('admin/reseller_detail/' .$rows['id_auth'],'<button class="btn btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>

                                    <a href="<?php echo site_url('admin/edit_reseller/'.$rows['id_auth']) ?>" class="btn  btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                        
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

<!-- Modal Add New Product -->
<div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Data Pegawai</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        
    </div>
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/createpegawai');?>" enctype="multipart/form-data" />

    <div class="modal-body">


    <div class="row">
                <div class="col-lg">
                    <div class="form-group">
                        <label for="usr">Posisi:</label>
                        <select class="form-control" id="sel1" name="role_id">
                            <option>Pilih</option>
                            <option value="1">Super Admin</option>
                            <option value="2">Keuangan</option>
                            <option value="3">Pendataan</option>
                            <option value="4">Pendataan</option>
                        </select>
                    </div>
                </div>
        </div>

        
            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">Nama Pegawai :</label>
                        <input type="text" name="nama" class="form-control">

                    </div> 
                
                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">NO HP Pegawai :</label>
                        <input type="text" name="no_auth" class="form-control">
                    </div> 
                
                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">Password :</label>
                        <input type="password" name="password" class="form-control bobot">
                        <input type="hidden" value="<?= $rows['kode_mitra'] ?>" name="kode_mitra"> 
                    </div> 
                
                </div>
            </div>
    </div>

    
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Tambah </button>
    </div>
    </form>
    </div>
</div>
</div>
