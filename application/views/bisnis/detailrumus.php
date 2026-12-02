                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Content Row -->
                    <!-- Content Row -->
                    <div class="row mb-4">
                    
                   
                        <div class="col-lg">
                            <div class="card shadow" >
                            <div class="card-header">
                                Detail
                            </div>
                            <div class="card-body">
                                
                            
                            <div class="row">
                                    <div class="col">
                                        <span class="text-xs">Nama Rumus</span><br>
                                        <b><?= $detailrumus['nama_rumus'] ?></b>
                                    </div>
                                    <div class="col">
                                        <span class="text-xs">Jumlah Hewan</span><br>
                                        <b><?php echo $detailrumus['jumlah_hewan']?> Ekor</b>
                                    </div>
                                    <div class="col">
                                        <span class="text-xs">Aksi</span><br>
                                        <a href="" class="btn btn-sm btn-info" > Edit</a>
                                        <a href="" class="btn btn-sm btn-danger" > Hapus</a>
                                    </div>
                            </div>
                               
                               
                               
                                
                               
                                
                               
                            
    
                            </div>
                            </div>

                    <div class="row mb-4 mt-4">
                    
                   
                        <div class="col-lg">
                            <div class="card shadow" >
                            <div class="card-header">
                                Pakan
                            </div>
                            <div class="card-body">
                                
                            
                            <div class="row">
                                <div class="col">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#ModalPen">Tambah Pakan</button>
                            <div class="table-responsive mt-3">
                                <table id="table1" class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Pakan</th>
                                            <th>Pengggunaan</th>
                                            <th>Aksi</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php
                                                

                                        $this->db->select('*');
                                        $this->db->from('item_rumuspakan');
                                        $this->db->where('id_rumuspakan', $detailrumus['id_rumuspakan']);
                                        $query = $this->db->get()->result_array();

                                            $count = 0;  
                                            foreach($query as $rows){ 
                                            $count++;
                                        ?>
                                        <tr>
                                            <td> <?= $count; ?> </td>
                                            <td> <?php  $namapakan = $this->db->get_where('tb_pakan', ['id_pakan' => $rows['id_pakan'] ])->row_array();
                                            echo $namapakan['nama_pakan'] ?> </td>
                                        
                                            <td><?= $rows['jml_penggunaan'] ?> Kg</td>
                                            <td>   <a href="" class="btn btn-sm btn-info" > Edit</a>
                                            <?php echo anchor('bisnis/hapuspakanrumus/' .$rows['id_itemrumus'],'<button class="btn btn-sm btn-danger" onclick="return confirm(\'Apakah Anda yakin ingin menghapus item ini?\')">Hapus</button>')?></td>
                                            

                                        
                                            
                                            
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
                            
                        </div>
                        
                    </div>

                


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Tambah Pakan Rumus</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        
    </div>
    <form class="form-horizontal" method="post" action="<?php echo base_url('bisnis/createpakanrumus');?>" enctype="multipart/form-data" />

    <div class="modal-body">

        <div class="row">
                <div class="col-lg">
                    <div class="form-group">

                    <label for="usr">Pakan :</label>
                        <select name="id_pakan" class="form-control" id="pakan">
                            <option value="">-- Pilih Pakan --</option>
                                <?php foreach ($datapakan2 as $item): ?>
                                    <option value="<?= $item->id_pakan; ?>"><?= $item->nama_pakan; ?></option>
                                <?php endforeach; ?>
                        </select>
                    </div>
                </div>
        </div>


            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">Jumlah Penggunaan :</label>
                        <input type="text" name="jml_penggunaan" class="form-control">
                        <input type="hidden" name="id_rumuspakan" value="<?php echo $detailrumus['id_rumuspakan'] ?>" >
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