
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
        
    </div>

    <!-- Content Row -->
    <form action="<?php echo base_url('bisnis/createrumuspakan') ?>" method="post" id="SimpanData">
    <div class="row">

        <!-- Area Chart -->
        <div class="col-xl col-lg">
            <div class="card shadow">
                <!-- Card Header - Dropdown -->
                <div style="background:orange;" class="card-header">
                <span style="color:white;font-size:20px;">Detail Pemesanan</span>
                    
                </div>
                <!-- Card Body -->
                <div class="card-body">

                <div class="row">

                    <div class="col-lg">
                        <div class="form-group">
                                <label for="usr">Nama Rumus</label>
                                <input type="text" name="nama_rumus" class="form-control" id="usr">
                                <input type="hidden" name="kode_mitra" value="<?= $mitra_bisnis['kode_mitra'] ?>" class="form-control" id="usr">
                        </div>
                    </div>

                </div>

                 <div class="row">

                    <div class="col-lg">
                        <div class="form-group">
                                <label for="usr">Jumlah Hewan</label>
                                <input type="text" name="jumlah_hewan" class="form-control" id="usr">
                        </div>
                    </div>

                </div>


                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4 mb-5">

    <!-- Area Chart -->
    <div class="col-xl col-lg">
        <div class="card shadow ">
            <!-- Card Header - Dropdown -->
            <div style="background:orange;" class="card-header">
            <h5 style="color:white;font-size:20px;">Detail produk</h5>
                
            </div>
            <!-- Card Body -->
            <div class="card-body">

            <div class="row">
            <div class="col-lg">

            <!-- Dropdown template, tersembunyi di HTML -->
            <select id="bahanTemplate" style="display:none;">
                <option value="">Pilih Bahan</option>
                <?php foreach ($datapakan2 as $option): ?>
                    <option value="<?php echo $option->id_pakan; ?>"><?php echo $option->nama_pakan; ?></option>
                <?php endforeach; ?>
            </select>

            <!-- Tabel dan script untuk menambahkan baris input -->
            <table class="table" id="pakanTable" border="1">
                <tr>
                    <th>Nama Bahan</th>
                    <th>Takaran (gram)</th>
                    <th>Aksi</th>
                </tr>
                <tr>
                    <td>
                        <select class="form-control" name="id_pakan[]" required>
                            <option value="">Pilih Bahan</option>
                            <?php foreach ($datapakan2 as $option): ?>
                                <option value="<?php echo $option->id_pakan; ?>"><?php echo $option->nama_pakan; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><input class="form-control" type="number" name="jml_penggunaan[]" step="0.01" required></td>
                    <td><button type="button" class="addRow">Tambah Baris</button></td>
                </tr>
            </table>
                                                    
            </div>
        </div>
        
    </div>

    <div class="card-footer text-right">

            
            <button type="reset" class="btn btn-default">Batal</button>
            <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Simpan</button>
        </div>  

    </div>
    </form>
    <!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
