<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kwitansi Pembayaran Faspay</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
	<div class="row">
		<div class="col-12 col-lg mb-3">
			<div style="background:white;border-radius:15px;" class="card shadow">
				<div id="makepdf2" class="card-body">
					<div class="row text-center mt-3">
						<div class="col-3 d-flex align-items-center justify-content-end">
							<img style="width:80%;" class="img-fluid" src="<?= base_url('assets/img/nusaqu.png'); ?>">
						</div>
						<div class="col-6">
							<h2 style="color:orange;">nusaQu Indonesia</h2>
							<span class="text-xs">Office : Palmas Cluster No.198, Pd. Cabe Ilir, Pamulang, Tangerang Selatan, Banten 1541, Tanggerang Selatan,  Banten 15418</span><br>
							<span class="text-xs">Farm : Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kabupaten Bogor, Jawa Barat 16320</span>
						</div>
						<div class="col-3 d-flex align-items-center justify-content-">
							<img style="width:60%;" class="img-fluid" src="<?= base_url('assets/img/nusafarm.png'); ?>">
						</div>
					</div>
					<hr style="border:2px solid orange;">
					<div class="row mt-3 mx-4">
						<div class="col">
							<span class="small">Sudah Diterima Dari </span>
							<h3><?= $pembayaran->nama_customer ?></h3>
						</div>
						<div class="col text-right">
							<h3>KUITANSI</h3>
							<span class="small">No Kuitansi : <?= $pembayaran->no_pembayaran ?> </span>
							<h5><?= date('d F Y', strtotime($pembayaran->tgl_pembayaran)); ?></h5>
						</div>
					</div>
					<div class="row mt-4 mx-4">
						<div class="col text-center" style="background:orange;color:white;">
							<h4>Detail Kuitansi</h4>
						</div>
					</div>
					<div class="row mt-4 mx-4">
						<div class="col-md-3"><h6>Banyaknya Uang</h6></div>
						<div class="col-md-1"><h6>:</h6></div>
						<div class="col-md-8"><h6><?= $pembayaran->banyakuang ?></h6></div>
					</div>
					<hr style="border: 1px solid lightgray; width:90%;">
					<div class="row mt-4 mx-4">
						<div class="col-md-3"><h6>Untuk Pembayaran</h6></div>
						<div class="col-md-1"><h6>:</h6></div>
						<div class="col-md-8"><h6><?= $pembayaran->keterangan ?></h6></div>
					</div>
					<hr style="border: 1px solid lightgray; width:90%;">
					<div class="row mt-4 mx-4">
						<div class="col-md-3"><h6>Jumlah</h6></div>
						<div class="col-md-1"><h6>:</h6></div>
						<div class="col-md-8"><h6>Rp <?= number_format($pembayaran->jumlah, 0, ",", "."); ?></h6></div>
					</div>
					<hr style="border: 1px solid lightgray; width:90%;">
					<div class="row mt-3 mx-5">
						<div class="col-md-4 py-4 text-center">
							<h5>Sudah Dibayar</h5>
							<span>Rp <?= number_format($jumlah_bayar, 0, ",", "."); ?></span>
						</div>
						<div class="col-md-4 py-4 text-center">
							<h5>Sisa Pembayaran</h5>
							<span>
								<?php $sisa = $ttltb - $jumlah_bayar; ?>
								Rp <?= number_format($sisa, 0, ",", "."); ?>
							</span>
						</div>
						<div class="col-md-4 py-4 text-center">
							<h5>Total Pembayaran</h5>
							<span>Rp <?= number_format($ttltb, 0, ",", "."); ?></span>
						</div>
					</div>
					<div class="row mx-4 mt-4">
						<div class="col">
							<h6>Catatan :</h6>
							<span>Kuitansi ini merupakan bukti pembelian dan pembayaran yang sah</span>
						</div>
					</div>
					<div class="row mx-4 mt-4">
						<div class="col text-right">
							<h6>Bogor, <?= date('d F Y', strtotime($pembayaran->tgl_pembayaran)); ?></h6>
							<img style="width:25%;" class="img-fluid" src="<?= base_url('assets/img/ttd.png'); ?>"><br>
							<span class="mt-2">( Nanang Sugiarto )</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</body>
</html>
