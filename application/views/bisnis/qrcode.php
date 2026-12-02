 <!-- Begin Page Content -->
 <div class="container-fluid">
     <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
         <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
     </div>
     <!-- Content Row -->
     <div class="row">
         <!-- Area Chart -->
         <div class="col-xl col-lg">
             <div class="card shadow mb-4">
                 <!-- Card Header - Dropdown -->
                 <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">

                 <a data-toggle="modal" data-target="#modalAdd" class="btn btn-sm btn-primary float-right"> <i class="fas fa-plus"></i> Add </a>

                 </div>
                 <!-- Card Body -->
                 <div class="card-body">
                 <div class="table-responsive">
        <table class="table table-striped border">
            <thead class="text-center">
                <th class="table-order border">No</th>
                <th class="table-content border">Produk</th>
                <th class="table-content border">Link</th>
                <th class="table-action border">Action</th>
            </thead>

            <tbody>
                <?php foreach($qr_list as $key => $qr) { ?>

                <tr class="text-center">
                    
                    <!-- Number -->
                    <td class="border"><?= $key+1 ?></td>

                    <td class="border"><?= $qr['kode_unik'] ?></td>

                    <!-- Content -->
                    <td class="border"><?= $qr['content'] ?></td>

                    <!-- Action -->
                    <td class="border">

                        <!-- Show -->
                        <button data-toggle="modal" data-target="#modalShow<?= $qr['id_qr'] ?>" class="btn btn-sm btn-success mr-2">
                            <span class="fas fa-eye"></span> Show
                        </button>

                        <!-- Edit -->
                        <button data-toggle="modal" data-target="#modalEdit<?= $qr['id_qr'] ?>" class="btn btn-sm btn-primary mr-2 px-2">
                        <span class="fas fa-edit"></span> Edit
                        </button>

                        <!-- Delete -->
                        <button data-toggle="modal" data-target="#modalDelete<?= $qr['id_qr'] ?>" class="btn btn-sm btn-danger">
                        <span class="fas fa-trash"></span> Delete
                        </button>
                    </td>

                </tr>
                
                <?php } ?>

                <!-- Empty State -->
                <?php if(empty($qr_list)) { ?>
                    <tr class="text-center"><td colspan="3">Data not found</td></tr>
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

 <!-- Modal Add -->
<div id="modalAdd" class="modal fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= site_url('bisnis      /qradd_data') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mb-3">
                <div class="form-group">

                    <label for="cstm">Data Produk :</label>
                    <select class="js-get-product form-control id" id="cstm" name="content">

                    </select>

                </div> 
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Show -->
<?php foreach($qr_list as $key => $qr) { ?>
<div id="modalShow<?= $qr['id_qr'] ?>" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">QR Show</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body mb-3 text-center">

                <!-- QR Image -->
                <img src="<?= base_url($qr['file']) ?>" class="content-img" alt="<?= $qr['content'] ?>">

                <!-- Content -->
                <span class="form-control text-center"><?= $qr['content'] ?></span>

            </div>
        </div>
    </div>
</div>
<?php } ?>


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