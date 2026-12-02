<div class="container-fluid mt-3 text-center " style="line-height:15px;max-width:600px;">
    <div class="row d-flex align-items-center">
        <div class="col">
            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
        </div>
    </div>
</div>

<div class="container-fluid pt-3" style="max-width:600px;margin-bottom:100px;">
    <div class="row">
        <div class="col">
            <a href="<?= base_url('kalkulatorkemitraan'); ?>" class="btn btn-block btn-success">Kembali</a>
        </div>
    </div>

    <form class="form-horizontal" method="post" action="<?php echo base_url('kalkulatorkemitraan/hitungbdomba');?>" enctype="multipart/form-data">
        <div class="row mt-3">
            <div class="col">
                <div style="background:white;border-radius:15px;" class="px-3 shadow py-3">
                    <div class="row text-center mt-2 mb-3">
                        <div class="col">
                            <h4>Kalkulator Kemitraan Sapi</h4>
                        </div>
                    </div>
                    <div class="row text-center mt-1 mb-1">
                        <div class="col">
                            <?= $this->session->flashdata('message'); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <span>Jumlah Pembiakan Domba :</span><br>
                            <span class="text-xs">Contoh : 3</span>
                            <div class="input-group">
                                <input type="number" id="jumlah-ekor" name="jml_domba" class="form-control mt-1" min="1" placeholder="Masukkan jumlah ekor">
                                <div class="input-group-prepend mt-1">
                                    <div class="input-group-text text-xs">Ekor</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <span>Nominal Investasi :</span><br>
                            <input type="text" id="nominal-investasi" class="form-control mt-1" readonly>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col text-right">
                            <input type="submit" class="btn btn-success" value="Hitung">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">Catatan:</div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <span>Harga 1 Ekor Indukan Rp 2.000.000</span>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col">
                            <span>Besarnya keuntungan berbeda-beda, dipengaruhi faktor seperti lama rawatan, perkembangan pertumbuhan sampai harga penjualan. Bisa jadi dengan modal sama hasilnya akan berbeda-beda.</span>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('jumlah-ekor').addEventListener('input', function () {
        const jumlahEkor = parseInt(this.value) || 0;
        const hargaPerEkor = 2000000;
        const nominalInvestasi = jumlahEkor * hargaPerEkor;

        // Format hasil dengan separator ribuan
        const formatter = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' });
        document.getElementById('nominal-investasi').value = formatter.format(nominalInvestasi);
    });
</script>
