<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    
    <style>
        body {
            background-color: #f0f2f5;
        }
        #makepdf {
            background-color: white;
            padding: 30px;
        }
        .bg-oranye-cetak {
            background-color: orange !important;
            color: white !important;
        }
    </style>
</head>
<body>

    <div class="text-center mt-4" id="status-download">
        <h5 style="color: #C15C30;">Menyiapkan Dokumen PDF...</h5>
        <p class="small text-muted">Mohon tunggu, Invoice akan terunduh secara otomatis.</p>
    </div>

    <div class="row justify-content-center mt-3">
        <div class="col-12 col-md-8 col-lg-7 mb-5">
            <div style="border-radius:15px;" class="card shadow" id="invoice-card">
                
                <div id="makepdf" class="card-body">
                    
                    <div class="row text-center mt-3">
                        <div class="col-3 d-flex align-items-center  justify-content-end">
                            <img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>" crossorigin="anonymous">
                        </div>
                        <div class="col-6">
                            <h3 style="color:orange;">nusaQu Indonesia</h3>
                            <span class="text-xs">Office : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
                        </div>
                        <div class="col-3">
                            <img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>" crossorigin="anonymous">
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                            <hr style="border:2px solid orange;">
                        </div>
                    </div>

                    <div class="row mt-3 mx-4">
                        <div class="col">
                            <span class="small">Invoice Untuk </span>
                            <h5><?= $pemesanan->nama_customer ?></h5>
                            <span class="small"><?= $pemesanan->alamat ?></span>
                        </div>
                        <div class="col text-right">
                            <h3>INVOICE</h3>
                            <span class="small">No Invoice : <?php echo $pemesanan->invoice ?> </span>
                            <h5> <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?></h5>
                        </div>
                    </div>

                    <div class="row mt-5 mx-4">
                        <div  class="col text-center">
                            <div class="py-2 bg-oranye-cetak">
                                <h5>PRODUCT</h5>
                            </div>
                        </div>
                    </div>

                    <div class="row mx-4 mt-3">
                        <div class="col">
                            <table class="table text-center table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Kode unik</th>
                                        <th>Jenis Produk</th>
                                        <th>Target Bobot</th>
                                        <th>Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $count = 0;      
                                    foreach($produk as $rows){ 
                                        $count ++;
                                    ?>
                                    <tr>
                                        <td><?= $count;?></td>
                                        <td><?= $rows->kode_unik; ?></td>
                                        <td><?= $rows->jenis_produk; ?></td>
                                        <td><?= $rows->target_bobot. " Kg"; ?></td>
                                        <td><?php echo "Rp " . number_format($rows->harga_jual, 0, ",", "."); ?></td>
                                    </tr>
                                    <?php } ?>
                                    <tr class="bg-oranye-cetak">
                                        <td colspan="4" class="text-right">
                                            <b>Total Tagihan</b>
                                        </td>
                                        <td>
                                            <b><?php  echo "Rp " . number_format($ttltbinv, 0, ",", "."); ?></b>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row mx-4 mt-3">
                        <div class="col">
                            <h6>Catatan</h6>
                            <span>Invoice ini bukan merupakan bukti pembelian dan pembayaran yang sah</span>
                        </div>
                    </div>
                    <div class="row mx-4 mt-3">
                        <div class="col">
                            <h6>Metode Pembayaran</h6>

                            <div class="row">
                                <div class="col">
                                    <span>Rekening BCA : 6750408956</span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col">
                                    <span>Rekening BRI: 117301000283563</span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col">
                                    <span>Rekening BNI: 1639712904</span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col">
                                    <h6>a.n Nanang Sugiarto</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mx-4 mt-4">
                        <div class="col text-right">
                            <h6>Bogor,  <?php echo date('d F Y', strtotime($pemesanan->tanggal_pesan)); ?></h6>
                            <img style="width:25%;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>" crossorigin="anonymous"><br>
                            <span class="mt-2">( Nanang Sugiarto )</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            var element = document.getElementById('makepdf');
            
            var opt = {
                margin:       0.3, 
                filename:     'Invoice_<?= $pemesanan->nama_customer ?>.pdf', 
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true }, 
                jsPDF:        { unit: 'in', format: 'a4', orientation: 'portrait' }
            };

            setTimeout(function() {
                html2pdf().set(opt).from(element).save().then(function() {
                    document.getElementById('status-download').innerHTML = `
                        <h5 style="color: green;">✔ Unduhan Berhasil!</h5>
                        <p class="small text-muted">File PDF Invoice telah tersimpan di perangkat Anda.</p>
                        <button onclick="window.close()" class="btn btn-secondary mt-2">Tutup Halaman</button>
                    `;
                });
            }, 1000);
        };
    </script>
</body>
</html>