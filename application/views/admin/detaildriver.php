<div class="container-fluid d-print-none">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail <?= $title; ?></h1>
        <a href="<?= base_url('admin/driver') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Lengkap Driver</h6>
                    <button class="btn btn-success btn-sm" onclick="window.print()">
                        <i class="fas fa-print mr-1"></i> Cetak Kartu Driver
                    </button>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <?php if ($driver['foto_driver']): ?>
                                <img src="<?= base_url('assets/img/fotoproduct/' . $driver['foto_driver']); ?>" class="img-profile rounded mb-3" style="width: 100%; max-width: 250px; object-fit: cover;" alt="Foto Driver">
                            <?php else: ?>
                                <img src="<?= base_url('assets/img/undraw_profile.svg'); ?>" class="img-profile rounded-circle mb-3" style="width: 200px;" alt="Default Profile">
                            <?php endif; ?>
                        </div>

                        <div class="col-md-8">
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th style="width: 30%;">Kode Driver</th>
                                    <td>: <strong><?= $driver['kode_driver']; ?></strong></td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>: <?= $driver['nama_driver']; ?></td>
                                </tr>
                                <tr>
                                    <th>Nomor Handphone</th>
                                    <td>: <?= $driver['no_driver']; ?></td>
                                </tr>
                                <tr>
                                    <th>Plat Nomor Kendaraan</th>
                                    <td>: <?= $driver['plat_nomor']; ?></td>
                                </tr>
                            </table>

                            <hr>
                            <h6 class="font-weight-bold">Foto KTP / Identitas:</h6>
                            <?php if ($driver['foto_ktp']): ?>
                                <img src="<?= base_url('assets/img/fotoproduct/' . $driver['foto_ktp']); ?>" class="img-thumbnail" style="max-height: 200px;" alt="Foto KTP">
                            <?php else: ?>
                                <p class="text-danger"><i>Foto KTP belum diunggah.</i></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $qr_data_driver = $driver['kode_driver']; ?>

<div id="print-area">
    <div class="kartu-cetak-a4">
        <div class="kartu-header">
            <h2>KARTU IDENTITAS DRIVER</h2>
            <p>PT NUSA SENTOSA INDONESIA</p>
        </div>
        
        <div class="kartu-body">
            <div class="kartu-konten">
                <img src="https://quickchart.io/qr?text=<?= urlencode($qr_data_driver) ?>&size=500&margin=1" alt="QR Code" class="qr-super-besar">
                <h1 class="kode-driver"><?= $driver['kode_driver']; ?></h1>
            </div>
        </div>
    </div>
</div>

<style>
    #print-area {
        display: none;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        
        #print-area, #print-area * {
            visibility: visible;
        }

        #print-area {
            display: block;
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            padding: 10mm;
        }

        .kartu-cetak-a4 {
            width: 190mm;
            height: 135mm;
            border: 3px solid #2c3e50;
            border-radius: 15px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
            overflow: hidden;
            border-left: 15mm solid #4e73df;
            display: flex;
            flex-direction: column;
        }

        .kartu-header {
            background-color: #f8f9fc;
            border-bottom: 2px solid #eaecf4;
            padding: 15px;
            text-align: center;
        }

        .kartu-header h2 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
            color: #2c3e50;
        }

        .kartu-header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #858796;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kartu-body {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ffffff;
            padding: 10px;
        }

        .kartu-konten {
            text-align: center;
        }

        .qr-super-besar {
            width: 320px;
            height: 320px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 3px solid #eaecf4;
            padding: 10px;
        }

        .kode-driver {
            margin: 0;
            font-size: 42px;
            font-weight: bold;
            color: #4e73df;
            letter-spacing: 3px;
        }
    }
</style>