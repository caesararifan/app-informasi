    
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
 <div class="container-fluid" style="max-width:600px;margin-bottom:100px;">

 <div class="row mt-3">
    <div class="col">
     <a href="<?= base_url('nusafarm/tambah_obat') ?>" style="border-radius:15px;background:#FBB600;color:white;" class="btn" ><i class="fas fa-plus-circle"></i> Tambah Obat</a>
    </div>
 </div>

 <div class="row">
    <div class="col">

        <div class="table-responsive text-nowrap">
                <table class="table table-bordered table-striped table-sm" id="table1" style="width:100%;">
                    <thead>
                        <tr>
                            <td>no</td>
                            <td>Kode Obat</td>
                            <td>Merk</td>
                            <td>Kandungan</td>
                            <td>Jumlah</td>
                            <td>Satuan</td>
                            <td>Jumlah Detail</td>
                            <td>Keterangan</td>
                            <td>Harga</td>
                            <td>Aksi</td>
                        </tr>
                    </thead>
                    <tbody>
                       <?php 

                        $count = 0;

                            foreach ($stokobat as $data) { 
                                $count++;
                                ?>
                            
                                <tr>
                                    <td><?= $count ?></td>
                                    <td><?= $data->kode_obat ?></td>
                                    <td><?= $data->merk ?></td>
                                    <td><?= $data->kandungan ?></td>
                                    <td><?php
                                    $satuan = $data->satuan;
                                    $jumlahd = $data->jumlah_detail;
                                        $hasil = $jumlahd/$satuan;
                                        
                                        echo $hasil ?></td>
                                    <td><?= $data->satuan ?></td>
                                    <td><?= $data->jumlah_detail ?> <?= $data->definisi ?> </td>
                                    <td><?= $data->keterangan ?></td>
                                    <td><?php  echo "Rp " . number_format($data->harga_obat, 0, ",", "."); ?></td>
                                    <td><button data-toggle="modal" data-target="#modalShow<?= $data->id_obat ?>" class="btn btn-success mr-2">
                                    <span class="fas fa-plus"></span> Stok
                                 </button></td>
                                   
                                </tr>
                            <?php } ?>
                       
                    </tbody>
                </table>
            </div>

    </div>
 </div>


 </div>
 <!-- /.container-fluid -->

</div>

<?php foreach ($stokobat as $data){ ?>
<div id="modalShow<?= $data->id_obat ?>" class="modal fade"  role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Tambah Stok <?= $data->merk ?> </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="post" action="<?php echo base_url('nusafarm/tambah_stok');?>">
                    <div class="modal-body mb-3">
                        <div class="row">
                            <div class="col">
                                
                                <div style="border-radius:15px;"  class="card">
                                <input type="hidden" class="form_control" name="id_obat" value="<?= $data->id_obat ?>">
                                <input type="number" class="form-control" name="tambah_stok" placeholder="Tambah Stok">
                                </div>
                                
                                <input type="submit" class="btn btn-block btn-success mt-3" value="Tambah" >
                            </div>
                        </div>
                    </div>
                    
            </form>

            </div>
        </div>
    </div>
</div>
<?php } ?>