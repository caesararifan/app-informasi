
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('admin/updateinvestasi') ?>" method="post" id="SimpanData" enctype="multipart/form-data" />
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div class="card-header bg-gradient-primary">
                <h5 style="color:white;">Detail Investasi</h5>
                    
                </div>
                <!-- Card Body -->
                <div class="card-body">

                <div class="row">
                    <!-- <div class="col-lg-6">
                        <div class="form-group">
                            <label for="usr">No Pembayaran :</label>
                            <input type="text" name="kode_investasi" readonly class="form-control pmb" id="usr" value="<?= $noinvestasi; ?>" />
                        </div>
                    </div> -->

                    <div class="col-lg">
                        <div class="form-group">
                                <label for="usr">Tanggal Investasi :</label>
                                <input type="date" name="tgl_investasi"  value="<?= date('Y-m-d', strtotime($investasi->tgl_investasi)) ?>" class="form-control" id="tgl">
                            </div>
                        </div>
                </div>

            
            <div class="row">
                <div class="col-lg">
                    <label for="cstm">Data Customer :</label>
                    <div class="form-group">

                     <input type="text" class="form-control" value="<?php
                        $namacustomer = $this->db->get_where('customer', ['id_customer' => $investasi->id_customer])->row();
                        echo $namacustomer->nama_customer ?>" readonly/>

                    </div> 
                </div>
            </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->

<div class="row mt-4 mb-4">

<!-- Area Chart -->
<div class="col-xl col-lg">
    <div class="card shadow ">
        <!-- Card Header - Dropdown -->
        <div class="card-header bg-gradient-primary">
        <h5 style="color:white;">Data Investasi</h5>
            
        </div>
        <!-- Card Body -->
        <div class="card-body">

            <div class="row">

                <div class="col-lg-6">

                    <div class="form-group">
                       <label for="usr">Metode Pembayaran :</label>
                            <select class="form-control rekening" name="metode">

                                 <option value="<?= $investasi->metode?>"><?php 
                                        if ( $investasi->metode == "BCA") {
                                                    echo  "BCA : 6750408956 An Nanang Sugiarto";
                                                } elseif ($investasi->metode == "BRI") {
                                                    echo "BRI : 117301000283563 An Nanang Sugiarto";
                                                } elseif ($investasi->metode == "BNI") {
                                                    echo "BNI : 1639712904 An Nanang Sugiarto";
                                                } elseif ($investasi->metode == "Cash") {
                                                    echo "Cash Datang Ke Kandang Nusaqu";
                                                } elseif ($investasi->metode == "BCA P") {
                                                    echo "BCA : 7006666646 An PT Nusa Sentosa Indonesia";
                                                } elseif ($investasi->metode == "BRI P") {
                                                    echo "BRI : 053801002619307 An PT Nusa Sentosa Indonesia";
                                                } elseif ($investasi->metode == "BSI P") {
                                                    echo "BSI : 7319700409 An PT Nusa Sentosa Indonesia";
                                                } elseif ($investasi->metode == "MANDIRI P") {
                                                    echo "MANDIRI: 1570013332599 An PT Nusa Sentosa Indonesia";
                                                } elseif ($investasi->metode == "BNI P") {
                                                    echo "BNI: 2047571205 An PT Nusa Sentosa Indonesia";
                                                } elseif ($investasi->metode == "Lanjut") {
                                                    echo "Lanjutan Dari Tahun Kemarin";
                                                } else {
                                                    echo "Belum";
                                        } ?></option>

                                <option value="BCA">BCA : 6750408956 An Nanang Sugiarto</option>
                                <option value="BRI">BRI : 117301000283563 An Nanang Sugiarto</option>
                                <option value="BNI">BNI : 1639712904 An Nanang Sugiarto</option>
                                <option value="BCA P">BCA : 7006666646 An PT Nusa Sentosa Indonesia</option>
                                <option value="BRI P">BRI : 053801002619307 An PT Nusa Sentosa Indonesia</option>
                                <option value="BSI P">BSI : 7319700409 An PT Nusa Sentosa Indonesia</option>
                                <option value="MANDIRI P">MANDIRI: 1570013332599 An PT Nusa Sentosa Indonesia</option>
                                <option value="BNI P">BNI: 2047571205 An PT Nusa Sentosa Indonesia</option>
                                <option value="Cash">Cash Datang Ke Kandang Nusaqu</option>
                                <option value="Lanjut">Lanjutan Dari Tahun Kemarin</option>
                            </select>
                    </div>

                    <div class="form-group">

                        <label for="cstm">Banyaknya Uang :</label>
                        <input type="text" name="banyakuang_investasi"  value="<?= $investasi->banyakuang_investasi ?>" class="form-control jumlah">
                        <input type="text" name="id_investasi"  value="<?= $investasi->id_investasi ?>" class="form-control jumlah">

                    </div>

                    <div class="form-group">
                        <label for="comment">Keterangan :</label>
                        <textarea class="form-control" name="keterangan" rows="5" id="keterangan"><?= $investasi->keterangan ?></textarea>
                        <input type="hidden" name="status" value="1" class="form-control status">
                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="form-group">
                        <label for="comment">Bukti Investasi :</label>
                        <input type="file" name="bukti_investasi" class="form-control jumlah" size="20">
                    </div>
                    
                    <div class="form-group">

                        <label for="cstm">Jumlah Investasi :</label>
                        <input type="text" name="jumlah_investasi" value="<?= $investasi->jumlah_investasi ?>" class="form-control jumlah">

                    </div>

                </div>
                
            </div>
                     
        </div>

        <div class="card-footer">

                <button type="submit" class="btn btn-primary"><i class="fa fa-check"></i> Simpan</button>
                <button type="reset" class="btn btn-default">Batal</button>
        </div>  

        </div>
</form>
<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
</div>

<div class="modal fade" id="modal-item">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title">Pilih Customer</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body table-responsive">
                                <table class="table table-bordered table-striped" id="table1" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <td>Nama Customer</td>
                                            <td>No Telfon</td>
                                            <td>Aksi</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                       
                                            $query = $this->db->query("SELECT * FROM customer ORDER BY id_customer ASC");
                                            foreach ($query->result() as $data) { ?>
                                                <tr>
                                                    <td><?= $data->nama_customer ?></td>
                                                    <td><?= $data->no_customer ?></td>
                                                    <td width="15%">
                                                        <button class="btn btn-danger btn-block btn-sm" onclick="pilih_akun('<?= $data->id_customer ?>', '<?= $data->nama_customer ?>', '<?= $data->no_customer ?>')" data-dismiss="modal"><i class="fa fa-check" ></i> PILIH </button>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                       

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <div id="insert" class="modal fade">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header">

                    <h4 class="modal-title">Pilih Produk</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        
                    </div>
                    <div class="modal-body">
                        <select class="js-get-product form-control" id="prdk" name="">
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" data-dismiss="modal" class="btn btn-primary" id="selected">Add</button>
                        <button type="button" data-dismiss="modal" class="btn">Cancel</button>
                    </div>
                    </div>
                </div>
                </div>