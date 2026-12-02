<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800"><?= $title; ?></h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <?= form_open_multipart('admin/updatedriver'); ?>
                        
                        <input type="hidden" name="id_driver" value="<?= $driver['id_driver']; ?>">
                        <input type="hidden" name="old_foto_driver" value="<?= $driver['foto_driver']; ?>">
                        <input type="hidden" name="old_foto_ktp" value="<?= $driver['foto_ktp']; ?>">

                        <div class="form-group">
                            <label>Kode Driver (Tidak bisa diubah)</label>
                            <input type="text" class="form-control" value="<?= $driver['kode_driver']; ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label>Nama Driver</label>
                            <input type="text" class="form-control" name="nama_driver" value="<?= $driver['nama_driver']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>No HP Driver</label>
                            <input type="text" class="form-control" name="no_driver" value="<?= $driver['no_driver']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Plat Nomor</label>
                            <input type="text" class="form-control" name="plat_nomor" value="<?= $driver['plat_nomor']; ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru (Kosongkan jika tidak ingin mengubah password)</label>
                            <input type="password" class="form-control" name="password_driver">
                        </div>

                        <div class="form-group">
                            <label>Foto Driver Saat Ini</label><br>
                            <?php if($driver['foto_driver']): ?>
                                <img src="<?= base_url('assets/img/fotoproduct/' . $driver['foto_driver']); ?>" width="100" class="mb-2">
                            <?php endif; ?>
                            <input type="file" class="form-control-file" name="foto_driver">
                            <small class="text-muted">Pilih file baru jika ingin mengganti foto driver.</small>
                        </div>

                        <div class="form-group">
                            <label>Foto KTP Saat Ini</label><br>
                            <?php if($driver['foto_ktp']): ?>
                                <img src="<?= base_url('assets/img/fotoproduct/' . $driver['foto_ktp']); ?>" width="100" class="mb-2">
                            <?php endif; ?>
                            <input type="file" class="form-control-file" name="foto_ktp">
                            <small class="text-muted">Pilih file baru jika ingin mengganti foto KTP.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="<?= base_url('admin/driver') ?>" class="btn btn-secondary">Batal</a>
                    
                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>