<form method="post" action="<?= base_url('sistem-pengiriman/update_alamat_aksi');?>" class="d-flex flex-column w-100" style="max-height: 90vh;">
    
    <div class="modal-header border-0 pb-3 flex-shrink-0" style="background: linear-gradient(135deg, #d97706, #78350f); border-radius: 20px 20px 0 0;">
        <h5 class="modal-title m-0 fw-bolder text-white" style="letter-spacing: 0.5px;">
            <i class="fas fa-map-marked-alt me-2 text-warning"></i> Update Detail Alamat
        </h5>
        <button type="button" class="btn-close btn-close-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body overflow-auto bg-light p-3 p-md-4">
        
        <input type="hidden" name="id_customer" value="<?= $alamat->id_customer; ?>">
        <input type="hidden" name="id_alamat" value="<?= $alamat->id_alamat; ?>">

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="bg-white p-4 rounded-4 shadow-sm border position-relative h-100">
                    <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="fas fa-route me-1"></i> Data Wilayah
                    </span>
                    <div class="mt-4 pt-3">
                        <div class="form-group mb-3">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Alamat Lengkap Jalan</label>
                            <textarea class="form-control bg-light border-0" name="alamat" rows="3" required style="border-radius: 12px;"><?= $alamat->alamat_lengkap; ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Provinsi</label>
                                <select name="provinsi" class="form-select bg-light border-0 fw-bold" id="provinsi_edit" required style="border-radius: 12px;">
                                    <option value="">Pilih Provinsi</option>
                                    <?php foreach($provinsi as $prov): ?>
                                        <option value="<?= $prov->id ?>" <?= ($prov->id == $alamat->provinsi) ? 'selected' : '' ?>>
                                            <?= $prov->nama ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Kabupaten/Kota</label>
                                <select name="kota" class="form-select bg-light border-0 fw-bold" id="kabupaten_edit" required style="border-radius: 12px;">
                                    <option value="">Pilih Kabupaten</option>
                                    <?php 
                                    if($alamat->provinsi) {
                                        $list_kab = $this->db->order_by('nama','ASC')->get_where('wilayah_kabupaten', ['provinsi_id' => $alamat->provinsi])->result();
                                        foreach($list_kab as $kab): 
                                            $sel = ($kab->id == $alamat->kota) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $kab->id ?>" <?= $sel ?>><?= $kab->nama ?></option>
                                    <?php endforeach; } ?>
                                </select>
                            </div>
                            
                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Kecamatan</label>
                                <select name="kecamatan" class="form-select bg-light border-0 fw-bold" id="kecamatan_edit" required style="border-radius: 12px;">
                                    <option value="">Pilih Kecamatan</option>
                                    <?php 
                                    if($alamat->kota) {
                                        $list_kec = $this->db->order_by('nama','ASC')->get_where('wilayah_kecamatan', ['kabupaten_id' => $alamat->kota])->result();
                                        foreach($list_kec as $kec): 
                                            $sel = ($kec->id == $alamat->kecamatan) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $kec->id ?>" <?= $sel ?>><?= $kec->nama ?></option>
                                    <?php endforeach; } ?>
                                </select>
                            </div>

                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Kelurahan</label>
                                <select name="kelurahan" class="form-select bg-light border-0 fw-bold" id="kelurahan_edit" required style="border-radius: 12px;">
                                    <option value="">Pilih Kelurahan</option>
                                    <?php 
                                    if($alamat->kecamatan) {
                                        $list_kel = $this->db->order_by('nama','ASC')->get_where('wilayah_desa', ['kecamatan_id' => $alamat->kecamatan])->result();
                                        foreach($list_kel as $kel): 
                                            $sel = ($kel->id == $alamat->kelurahan) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $kel->id ?>" <?= $sel ?>><?= $kel->nama ?></option>
                                    <?php endforeach; } ?>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Kode Pos</label>
                                <input type="text" name="kode_pos" value="<?= $alamat->kode_pos; ?>" class="form-control bg-light border-0" style="border-radius: 12px;">
                            </div>
                            <div class="col-8">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Link Google Maps</label>
                                <input type="url" name="gmap" value="<?= $alamat->gmap; ?>" class="form-control bg-light border-0" placeholder="https://..." style="border-radius: 12px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white p-4 rounded-4 shadow-sm border position-relative h-100">
                    <span class="badge bg-primary position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill fw-bold shadow-sm">
                        <i class="fas fa-address-book me-1"></i> Kontak & Jadwal
                    </span>
                    <div class="mt-4 pt-3">
                        <div class="row g-3 mb-3">
                            <div class="col-7">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Penerima Utama</label>
                                <input type="text" name="nama_penerima" value="<?= $alamat->nama_penerima; ?>" class="form-control border-primary" style="border-radius: 12px;" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label fw-bold text-secondary small text-uppercase">No. HP (WA)</label>
                                <input type="text" name="no_penerima" value="<?= $alamat->no_penerima; ?>" class="form-control border-primary" style="border-radius: 12px;" required>
                            </div>
                            
                            <div class="col-7">
                                <label class="form-label text-muted small">Penerima Cadangan 1</label>
                                <input type="text" name="nama_penerima2" value="<?= $alamat->nama_penerima2; ?>" class="form-control bg-light border-0" style="border-radius: 12px;">
                            </div>
                            <div class="col-5">
                                <label class="form-label text-muted small">No HP Cadangan 1</label>
                                <input type="text" name="no_penerima2" value="<?= $alamat->no_penerima2; ?>" class="form-control bg-light border-0" style="border-radius: 12px;">
                            </div>
                            <div class="col-7">
                                <label class="form-label text-muted small">Penerima Cadangan 2</label>
                                <input type="text" name="nama_penerima3" value="<?= $alamat->nama_penerima3; ?>" class="form-control bg-light border-0" style="border-radius: 12px;">
                            </div>
                            <div class="col-5">
                                <label class="form-label text-muted small">No HP Cadangan 2</label>
                                <input type="text" name="no_penerima3" value="<?= $alamat->no_penerima3; ?>" class="form-control bg-light border-0" style="border-radius: 12px;">
                            </div>
                        </div>

                        <div class="row g-3 mb-3 border-top pt-3 mt-1">
                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Hari Kirim</label>
                                <select class="form-select bg-light border-0" name="tanggal_kirim" required style="border-radius: 12px;">
                                    <option value="">Pilih Hari</option>
                                    <option value="1" <?= ($alamat->tanggal_kirim == '1') ? 'selected' : '' ?>>H-7</option>
                                    <option value="2" <?= ($alamat->tanggal_kirim == '2') ? 'selected' : '' ?>>H-6</option>
                                    <option value="3" <?= ($alamat->tanggal_kirim == '3') ? 'selected' : '' ?>>H-5</option>
                                    <option value="4" <?= ($alamat->tanggal_kirim == '4') ? 'selected' : '' ?>>H-4</option>
                                    <option value="5" <?= ($alamat->tanggal_kirim == '5') ? 'selected' : '' ?>>H-3</option>
                                    <option value="6" <?= ($alamat->tanggal_kirim == '6') ? 'selected' : '' ?>>H-2</option>
                                    <option value="7" <?= ($alamat->tanggal_kirim == '7') ? 'selected' : '' ?>>H-1</option>
                                    <option value="8" <?= ($alamat->tanggal_kirim == '8') ? 'selected' : '' ?>>Hari H</option>
                                    <option value="9" <?= ($alamat->tanggal_kirim == '9') ? 'selected' : '' ?>>H+1</option>
                                    <option value="10" <?= ($alamat->tanggal_kirim == '10') ? 'selected' : '' ?>>H+2</option>
                                    <option value="11" <?= ($alamat->tanggal_kirim == '11') ? 'selected' : '' ?>>H+3</option>
                                </select>
                            </div>
                            
                            <!-- Bagian Sesi Waktu -->
                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Sesi Waktu</label>
                                <select class="form-select bg-light border-0" name="sesi_kirim" required style="border-radius: 12px;">
                                    <option value="">Pilih Sesi</option>
                                    <option value="1" <?= ($alamat->sesi_kirim == 1) ? 'selected' : '' ?>>Sesi 1 (Pagi-Siang)</option>
                                    <option value="2" <?= ($alamat->sesi_kirim == 2) ? 'selected' : '' ?>>Sesi 2 (Siang-Malam)</option>
                                </select>
                            </div>
                            
                            <!-- Bagian Kondisi Akses -->
                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Kondisi Akses</label>
                                <select class="form-select bg-light border-0" name="keadaan" style="border-radius: 12px;">
                                    <option value="">Pilih Kategori</option>
                                    <option value="Masuk Truk" <?= ($alamat->keadaan == 'Masuk Truk') ? 'selected' : '' ?>>Bisa Masuk Truk</option>
                                    <option value="Hanya Pickup" <?= ($alamat->keadaan == 'Hanya Pickup') ? 'selected' : '' ?>>Hanya Pickup</option>
                                </select>
                            </div>
                            
                            <!-- Bagian Kolom Sertifikat -->
                            <div class="col-6">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Sertifikat</label>
                                <input type="text" name="sertifikat" value="<?= $alamat->sertifikat; ?>" class="form-control bg-light border-0" style="border-radius: 12px;">
                            </div>
                        </div>

                        <div class="form-group mb-0">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Catatan Tambahan</label>
                            <textarea class="form-control bg-light border-0" name="catatan" rows="1" style="border-radius: 12px;"><?= $alamat->catatan; ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal-footer bg-white border-top p-3 flex-shrink-0 d-flex flex-column flex-md-row justify-content-between" style="border-radius: 0 0 20px 20px;">
        <button type="submit" class="btn btn-warning rounded-pill px-5 text-dark fw-bolder shadow-sm w-100 w-md-auto">
            <i class="fas fa-save me-2"></i> Update Alamat
        </button>
        <button type="button" class="btn btn-danger border fw-bold rounded-pill px-4 mb-2 mb-md-0 w-100 w-md-auto" onclick="$('#modalEditAlamat').modal('hide'); setTimeout(function(){$('#modalListAlamat').modal('show')}, 400);">
            <i class="fas fa-arrow-left me-1"></i> Batal & Kembali
        </button>
    </div>
</form>

<script>
    $('#provinsi_edit').change(function() {
        var id = $(this).val();
        $.ajax({
            url: "<?= base_url('sistem-pengiriman/get_kabupaten') ?>",
            method: "POST", data: { id: id },
            success: function(data) {
                $('#kabupaten_edit').html(data);
                $('#kecamatan_edit').html('<option value="">Pilih Kecamatan</option>');
                $('#kelurahan_edit').html('<option value="">Pilih Kelurahan</option>');
            }
        });
    });

    $('#kabupaten_edit').change(function() {
        var id = $(this).val();
        $.ajax({
            url: "<?= base_url('sistem-pengiriman/get_kecamatan') ?>",
            method: "POST", data: { id: id },
            success: function(data) {
                $('#kecamatan_edit').html(data);
                $('#kelurahan_edit').html('<option value="">Pilih Kelurahan</option>');
            }
        });
    });

    $('#kecamatan_edit').change(function() {
        var id = $(this).val();
        $.ajax({
            url: "<?= base_url('sistem-pengiriman/get_kelurahan') ?>",
            method: "POST", data: { id: id },
            success: function(data) {
                $('#kelurahan_edit').html(data);
            }
        });
    });
</script>