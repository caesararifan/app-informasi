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
    <div class="container-fluid mt-1" style="max-width:600px;margin-bottom:100px;">

        <div class="row mt-3">
            <div class="col">

                <?php if ($sehat != NULL) {
                        echo "<div class='alert alert-success' style='border-radius:15px;'>
                        <strong>Alhamdulillah Sapinya Sudah Sehat Pada Tanggal ".date('d F Y', strtotime($sehat->tgl_konfirmasi))." Dikonfirmasi Oleh ".$sehat->nama_konfirmasi." </strong> 
                        </div>";
                    } else {    
                } ?>

            </div>
        </div>
      
        <div class="row">
            <div  class="col-lg mt-1">
                <div style="border-radius:15px;"  class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data Recording</b>
                </div>
                <div class="card-body">
                <div class="row">
                        <div class="col-5">
                            <b>Kode</b>
                        </div>
                        <div class="col-7">
                            <?php echo $recording->kode_recording ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                            <b>Judul</b>
                        </div>
                        <div class="col-7">
                            <?php echo $recording->judul ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                        <b>keterangan</b>
                        </div>
                        <div class="col-7">
                            <?php echo $recording->keterangan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                        <b>Tanggal</b>
                        </div>
                        <div class="col-7">
                        <?php echo date('d F Y', strtotime($recording->tgl_recording)); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-5">
                        <b>Kategori</b>
                        </div>
                        <div class="col-7">
                        <?php if ($recording->kategorihs == 1) {
                                   
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-info text-light'> <i class='fas fa-virus'></i> Ringan</span>";

                               } elseif ($recording->kategorihs == 2) {

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-warning text-light'> <i class='fas fa-virus'></i> Sedang</span>";

                               } else if ($recording->kategorihs == 3) {
                                 
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-danger text-light'> <i class='fas fa-virus'></i> Berat</span>";

                               } else if ($recording->kategorihs == 4) { 
                                 
                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-medkit'></i> Treatment</span>";

                               } else if ($recording->kategorihs == 5) { 

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-heartbeat'></i> Sembuh</span>";

                               }  else if ($recording->kategorihs == 6) { 

                                   echo "<span style='border-radius:5px;' class=' p-1 bg-success text-light'> <i class='fas fa-syringe'></i> Vaksin</span>";

                               } else if ($recording->kategorihs == 7) { 

                                   echo "<p class='bg-success text-light'> <i class='fas fa-notes-medical'></i> Lainnya</p>";

                               }; ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Foto Recording</b></span>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs1)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' . $recording->fotohs3)?>" alt="Card image cap">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col text-right">

                            <?php echo anchor('nusafarm/editrecording/' .$recording->kode_recording,' <button style="border-radius:15px;" class="btn btn-danger mt-2"><i class="fas fa-edit"></i> Edit Recording</button>'); ?>
                            
                        </div>
                    </div>
                    

                </div>
                </div>

            </div>
            
            
        </div>

        <div class="row mb-3">
            <div  class="col-lg mt-3">
                <div style="border-radius:15px;"  class="card shadow">
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Data Hewan</b>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            Kode Unik Produk
                        </div>
                        <div class="col">
                            <?php echo $recording->kode_unik ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Nama
                        </div>
                        <div class="col">
                        <?php if ($recording->nama_produk == Null) {

                            echo "Belum Ada";

                            } else {

                            echo $recording->nama_produk;

                            } 
                            ?> 
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Jenis Produk
                        </div>
                        <div class="col">
                            <?php echo $recording->jenis_produk ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Kategori
                        </div>
                        <div class="col">
                        <?php if ( $recording->kategori == 1) {
                                         echo  "Premium";
                                     } elseif ($recording->kategori == 2) {
                                         echo "Medium";
                                     } elseif ($recording->kategori == 3) {
                                        echo "Ekonomis";
                                     } else {
                                         echo "Belum";
                                     } ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col">
                            Target Bobot
                        </div>
                        <div class="col">
                            <?php echo $recording->bobot." Kg"; ?>
                        </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col">
                            Harga
                        </div>
                        <div class="col">
                            <?php echo $recording->harga_item ?>
                        </div>
                    </div> -->

                </div>
                </div>

                <div class="row mt-3">
                    <div class="col text-center">
                                     <?php if ($recording->kategorihs == 6) {
                                        echo anchor('admin/hapusprodut/' .$recording->id_product,'<button class="btn  btn-danger mt-2"><i class="fa fa-info-circle"></i> Hapus Recording</button>');
                                    
                                    } else if($recording->kategorihs == 5) {

                                        echo anchor('admin/hapusprodut/' .$recording->id_product,'<button class="btn  btn-danger mt-2"><i class="fa fa-info-circle"></i> Hapus Recording</button>');

                                    } else {

                                        echo anchor('admin/hapusprodut/' .$recording->id_product,' <button class="btn btn-sm btn-danger mt-2"><i class="fa fa-info-circle"></i> Hapus Recording</button>');

                                        echo anchor('nusafarm/penanganan/' .$recording->kode_recording,' <button class="btn btn-sm btn-primary mt-2"><i class="fas fa-medkit"></i> Treatment</button>');

                                        echo " <button class='btn btn-sm btn-success mt-2' data-toggle='modal' data-target='#ModalPen'><i class='fas fa-heartbeat'></i> Konfirmasi Sehat </button>";
                                    }; ?>
                    </div>
                </div>

                <?php
                if ($penanganan == null) {

                    echo "Belum Ada Data Treatment";
             
                } else {
                $count = 0;
                 foreach($penanganan as $rows){ 
                $count++ ?>

        <div class="row mt-4">
        <div class="col">
            <div style="border-radius:15px;" class="card shadow" >
                <div style="border-radius:15px;background:#FBB600;color:white;" class="card-header">
                    <b>Treatment Ke <?= $count ?></b>
                </div>
                <div class="card-body">
               



                    <div class="row">
                        <div class="col">
                        <span style="font-size:18px;"><b> Treatment Ke <?= $count ?></b></span>
                        </div>
                    
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            Kode treatment
                        </div>
                        <div class="col-8">
                            <?php echo $rows->kode_penanganan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                            Judul
                        </div>
                        <div class="col-8">
                            <?php echo $rows->penanganan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                        keterangan
                        </div>
                        <div class="col-8">
                            <?php echo $rows->detail_penanganan ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                        Tanggal
                        </div>
                        <div class="col-8">
                        <?php echo date('d F Y', strtotime($rows->tgl_penanganan)); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    
                   
                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Foto Treatment</b></span>
                        </div>
                    </div>
                    <div class="row mt-2 mb-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $rows->img_penanganan)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $rows->img_penanganan2)?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $rows->img_penanganan3)?>" alt="Card image cap">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col text-right">
                            <?php echo anchor('nusafarm/penanganan/' .$recording->kode_recording,' <button style="border-radius:15px;" class="btn btn-danger mt-2"><i class="fas fa-edit"></i> Edit Treatment</button>'); ?>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Obat Treatment</b></span>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col">
                            <table class="table table-sm table-bordered">
                                <thead class=" thead-dark">
                                    <tr>
                                    
                                    <th scope="col">Merk</th>
                                    <th scope="col">Dosis</th>
                                    <th scope="col" width="20%">Aksi</th>
                                    
                                    </tr>
                                </thead>
                                <tbody>
                                <?php 
                                                                    
                                    $this->db->select('*');
                                    $this->db->from('item_penanganan');
                                    $this->db->join('tb_obat','tb_obat.id_obat = item_penanganan.id_obat');
                                    $this->db->where('item_penanganan.kode_penanganan', $rows->kode_penanganan);
                                    $query2 = $this->db->get();

                                    foreach ($query2->result() as $data) { ?>
                                        
                                            <?php if ($data != NULL) { ?>
                                                <tr>

                                                <td><?= $data->merk ?></td>
                                                <td><?= $data->dosis ?> <?= $data->definisi ?></td>
                                                <td><?php echo anchor('nusafarm/penanganan/' .$recording->kode_recording,' <button style="border-radius:15px;" class="btn btn-sm btn-danger"><i class="fas fa-edit"></i> Edit </button>'); ?>
                        </div></td>
                                            </tr>

                                           <?php } else { ?>

                                            <tr>
                                           
                                                <td><?php echo "Belum ada Data Obat"; ?></td>
                                                <td><?= "Belum ada Data Obat" ?></td>
                                           </tr>
                                        
                                    <?php }} ?>
                                
                                </tbody>
                                </table>
                        </div>
                    </div>


                        <?php 
                            $eval = $this->db->get_where('evaluasi_penanganan', ['kode_penanganan' => $rows->kode_penanganan])->row_array();

                            if ($eval) { ?>

                            

                <div class="row mt-2">
                    <div class="col">
                    <span style="font-size:18px;"><b> Evaluasi Treatment</b></span>
                    </div>
                </div>
               
                    <div class="row mt-3">
                        <div class="col-4">
                            Judul
                        </div>
                        <div class="col-8">
                            <?php echo $eval['judul_evaluasi'] ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                        keterangan
                        </div>
                        <div class="col-8">
                            <?php echo $eval['keterangan_evaluasi'] ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    <div class="row">
                        <div class="col-4">
                        Tanggal
                        </div>
                        <div class="col-8">
                        <?php echo date('d F Y', strtotime($eval['tgl_evaluasi'])); ?>
                        </div>
                    </div>
                    <hr class="my-1">
                    
                   
                    <div class="row mt-3">
                        <div class="col">
                            <span><b>Foto Evaluasi</b></span>
                        </div>
                    </div>
                    <div class="row mt-2 mb-2">
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $eval['fotoeval1'])?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $eval['fotoeval2'])?>" alt="Card image cap">
                        </div>
                        <div class="col">
                        <img style="border-radius:15px;" class="card-img-top" src="<?= base_url('assets/img/fotoproduct/' .  $eval['fotoeval3'])?>" alt="Card image cap">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col text-right">
                            <?php echo anchor('nusafarm/penanganan/' .$recording->kode_recording,' <button style="border-radius:15px;" class="btn btn-danger mt-2"><i class="fas fa-edit"></i> Edit Evaluasi</button>'); ?>
                        </div>
                    </div>
                   


                            <?php } else { ?>

                                <div class="row mt-1 mb-3">
                                    <div class="col text-right">
                                    <?php echo anchor('nusafarm/evaluasi/' .$rows->kode_penanganan,' <button class="btn btn-sm btn-danger mt-2"><i class="fas fa-medkit"></i> Evaluasi</button>'); ?>
                                    </div>
                                </div>



                           <?php }

                            ?>

                   
<!-- 
                    <div class="row my-5">
                        <div class="col">
                            <hr style="border:2px solid orange;">
                        </div>
                    </div>
               -->
                </div>
            </div>
        </div>
     </div>

     <?php }} ?>

     <?php
     
     if ($sehat) { 
        
        echo "
        <div class='row mb-4'>
            <div  class='col-lg mt-3'>
                <div style='border-radius:15px;'  class='card shadow'>
                <div style='border-radius:15px;background:#FBB600;color:white;' class='card-header'>
                    <b>Konfirmasi Sehat</b>
                </div>
                <div class='card-body'>
                    <div class='row'>
                        <div class='col'>
                            Dikonfirmasi Oleh 
                        </div>
                        <div class='col'>".
                        $sehat->nama_konfirmasi."
                        </div>
                    </div>
                    <hr class='my-1'>
                    <div class='row'>
                        <div class='col'>
                            Tanggal Sembuh
                        </div>
                        <div class='col'>".
                        date('d F Y', strtotime($sehat->tgl_konfirmasi))."
                        </div>
                    </div>
                   
                </div>
                </div>

            </div>
            
            
        </div>";
        } ?>

    
     
    </div>
    <!-- /.container-fluid -->
</div>
            <!-- End of Main Content -->

<!-- Modal Add New Product -->
<div class="modal fade" id="ModalPen" aria-labelledby="exampleModalLabel" aria-hidden="true">

<div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Konfirmasi Sehat</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        
    </div>
    <form class="form-horizontal" method="post" action="<?php echo base_url('nusafarm/konfirmasisehat');?>" enctype="multipart/form-data" />

    <div class="modal-body">

            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">

                        <label for="cstm">Nama Yang Menyatakan :</label>
                        <input type="text" name="nama_konfirmasi" class="form-control bobot">
                        <input type="hidden" name="kode_recording" value="<?= $recording->kode_recording ?>" class="form-control bobot">

                       
                    </div> 
                
                </div>
            </div>

            <div class="row">
                <div class="col-lg">
                
                    <div class="form-group">
                        <input type="date" name="tgl_konfirmasi" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="srt" />
                    </div> 
                
                </div>
            </div>
    </div>

    
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success">Konfirmasi Sehat </button>
    </div>
    </form>
    </div>
</div>
</div>