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
                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalPen">Pakan Keluar</button>
                 </div>
                 <!-- Card Body -->
                 <div class="card-body">
                 <div class="table-responsive">
                     <table id="table1" class="table">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Nama Pakan</th>
                                 <th>Jml Keluar</th>
                                 <th>Nama</th>
                                 <th>Tanggal</th>
                                 <!-- <th>Action</th> -->
                             </tr>
                         </thead>
                         <tbody>

                            <?php
                                $count = 0;  
                                foreach($pakankeluar as $rows){ 
                                $count++;
                            ?>
                             <tr>
                                 <td> <?= $count; ?> </td>
                                 <td> <?php  $namapakan = $this->db->get_where('tb_pakan', ['id_pakan' => $rows['id_pakan'] ])->row_array();
                                echo $namapakan['nama_pakan'] ?> </td>
                               
                                 <td> <?= number_format($rows['jml_pakankeluar'], 0, ',', '.')." Kg" ?> </td>
                                 <td> 
                                    <?php 
                                    
                                    $nama = $this->db->get_where('pakan_harian', ['id_pakanharian' => $rows['id_pakanharian']])->row_array();

                                    echo $nama['nama_pakanharian'];

                                    ?> </td>
                                 <td> <?php echo date('d F Y', strtotime($rows['tgl_keluar'])); ?> </td>
                                

                            
                                 
                                
                                 <!-- <td>   
                                    
                                    <?php  echo anchor('bisnis/product_detail/' .$rows['id_product'],'<button class="btn btn-success"><i class="fa fa-info-circle"></i> Detail</button>')?>

                                    <a href="<?php echo site_url('bisnis/edit_product/'.$rows['id_product']) ?>" class="btn  btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                        
                                 </td> -->
                                 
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


<div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Pakan Keluar</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        
    </div>
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/createpakankeluar');?>" enctype="multipart/form-data" />

    <div class="modal-body">

        <div class="row">
                <div class="col-lg">
                    <div class="form-group">

                        <label for="usr">Pakan :</label>
                        <select name="pakanharian" class="form-control" id="pakan">
                            <option value="">-- Pilih Pakan --</option>
                                <?php foreach ($pakanharian as $item): ?>
                                    <option value="<?= $item->id_pakanharian; ?>"><?= $item->nama_pakanharian; ?></option>
                                <?php endforeach; ?>
                        </select>

                    </div>
                </div>
        </div>


            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">tgl keluar :</label>
                        <input type="date" name="tgl_keluar" class="form-control bobot">
                        <input type="hidden" name="kode_mitra" value="<?php echo $mitra_bisnis['kode_mitra'] ?>" >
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