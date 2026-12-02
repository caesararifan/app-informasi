<?php
// ============================================================
// LOGIKA FUNGSIONAL (dipertahankan dari kode lama)
// ============================================================

// Mapping jenis hewan berdasarkan type_document
$type = isset($contract['type_document']) ? (int)$contract['type_document'] : 1;

$config = [
    1 => ['nama' => 'Sapi',    'judul' => 'SAPI'],
    2 => ['nama' => 'Domba',   'judul' => 'DOMBA'],
    3 => ['nama' => 'Kambing', 'judul' => 'KAMBING'],
];

$hewan      = $config[$type]['nama'];   // Sapi / Domba / Kambing
$judulHewan = $config[$type]['judul'];  // SAPI / DOMBA / KAMBING

// ============================================================
// DATA DEFAULT (fallback bila $contract / $items belum di-pass dari controller)
// ============================================================
if (!isset($contract)) {
    $contract = [
        'type_document' => $type,
        'hari'          => '.....',
        'tanggal'       => '....',
        'bulan'         => '....',
        'tahun'         => '2026',
        'nama'          => '.....',
        'alamat'        => '.....',
        'nik'           => '.....',
        'jumlah_hewan'  => '.....',
    ];
}
if (!isset($items)) {
    $items = [];
}

// Hitung total / grand total
$total = 0;
if (!empty($items)) {
    foreach ($items as $item) {
        $qty   = !empty($item['qty'])   ? (int)$item['qty']     : 1;
        $harga = !empty($item['harga']) ? (float)$item['harga'] : 0;
        $total += ($type == 1) ? ($harga * $qty) : $harga;
    }
}

// ============================================================
// PATH ASSET — pakai base_url() CI3 bila tersedia, fallback bila tidak
// ============================================================
if (function_exists('base_url')) {
    $logoNusaqu = base_url('assets/img/nusaqu.png');              // logo header (full color, untuk halaman 1)
    $logoMark   = base_url('assets/img/logo.png');                // logo kecil/footer
    $bgPage     = base_url('assets/img/template_kontrak.png'); // background wave bawah (full page, PNG)
} else {
    // fallback bila file ini dirender di luar konteks CodeIgniter (mis. untuk preview manual)
    $logoNusaqu = 'assets/img/nusaqu.png';
    $logoMark   = 'assets/img/logo.png';
    $bgPage     = 'assets/img/Kerta_Kontrak_Bawah.png';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1, user-scalable=no" />
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>Kontrak <?= $judulHewan ?></title>
    <style>
    
        @font-face {
            font-family: 'Open Sans';
            src: url('<?= base_url("assets/font/Open_sans_extra_bold.ttf") ?>') format('truetype');
            font-weight: 500;
            font-style: normal;
        }
        
        /* ===== Reset & font dasar ===== */
        * { box-sizing: border-box; -webkit-font-smoothing: antialiased; }
        body, html {
            margin: 0;
            padding: 0;
            font-family: "Times New Roman", Times, serif;
            background-color: #e9e9e9;
            color: #1a1a1a;
        }

        p {
            text-align: justify;
            margin: 6px 0;
            font-size: 12pt;
            line-height: 1.6;
        }

        /* ===== Judul utama ===== */
        h1 {
            font-family: "Open Sans", serif;
            font-size: 16pt;
            font-weight: bold;          /* lebih tebal */
            font-style: italic;
            text-align: center;
            margin: 25px 0 70px 0;
            line-height: 1.5;
            letter-spacing: 0;
        }

        h3 {
            font-size: 14pt;
            font-weight: 700;
            margin: 10px 0 4px 0;
            line-height: 1.5;
        }

        h4 { font-size: 14pt; margin: 0; }

        ol.numbered-list {
            margin: 4px 0 8px 0;
            padding-left: 20px;
            text-align: justify;
        }
        ol.numbered-list li {
            margin-bottom: 5px;
            font-size: 12pt;
            padding-bottom: 15px;
            line-height: 1.6;
        }
        
        ol.numbered-list-pasal-2 {
            /*margin: 4px 0 8px 0;*/
            margin-top: -2px;
            padding-left: 40px;
            text-align: justify;
            line-height: 1.6;
        }
        
        ol.numbered-list-pasal-6 {
            /*margin: 4px 0 8px 0;*/
            margin-top: -2px;
            padding-left: 20px;
            text-align: justify;
            line-height: 1.6;
        }
        
        ol.numbered-list-hakpihak {
            margin-top: -2px;
            padding-left: 40px;
            text-align: justify;
            line-height: 1.6;
        }

        .emphasis { font-weight: 700; }

        /* ===== Halaman (kertas A4) ===== */
        .container {
            position: relative;
            padding: 28px 72px 80px 72px;
            background-color: #ffffff;
            background-image: var(--bg-page);
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: top center;
            width: 210mm;
            min-height: 297mm;
            max-width: 100%;
            margin: 20px auto;
            box-sizing: border-box;
            overflow: hidden;
            page-break-after: always;
            page-break-inside: avoid;   /* TAMBAH INI */
            box-shadow: 0 0 8px rgba(0,0,0,0.25);
        }

        /* Strip kuning atas */
        .top-bar {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 18px;
            background-color: #fbc02d;
            z-index: 3;
        }

        /* Logo header halaman 1 */
        .logo-header {
            display: block;
            margin: 0 auto 12px auto;
            width: 190px;
        }

        /* ===== Konten ===== */
        .content {
            position: relative;
            z-index: 3;
            margin-top: 18px;
            display: block;          
            padding-bottom: 8px;
            overflow: hidden;
        }

        /* ===== Identitas pihak ===== */
        .layout-row {
            display: flex;
            align-items: center;
            margin: 10px 0;
            width: 100%;
        }
        .label-number {
            font-weight: 700;
            font-size: 12px;
            width: 22px;
            flex-shrink: 0;
        }
        .text-content {
            display: grid;
            grid-template-columns: 62px 1fr;
            row-gap: 4px;
            font-size: 16px;
            line-height: 1.6;
        }
        .text-content strong { font-weight: 700; }

        /* ===== Tanda tangan ===== */
        .ttd-wrap {
            margin-top: 30px;
            width: 100%;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: flex-start;
            min-height: unset;   /* hapus min-height */
            overflow: visible;   /* hapus hidden */
        }
        .ttd-col {
            width: 45%;
            text-align: center;
            position: static;    /* bukan absolute lagi */
        }
        .ttd-col p { text-align: center; font-size: 12pt; margin: 4px 0; }
        .ttd-space { height: 70px; }

        /* ===== Watermark logo (tengah halaman, abu-abu, besar) ===== */
        .watermark {
            position: absolute;
            top: 46%;
            left: 50%;
            width: 90%;
            transform: translate(-50%, -50%);
            opacity: 0.09;
            filter: grayscale(100%);
            z-index: 0;
            pointer-events: none;
            user-select: none;
        }
        .footer-text {
            position: absolute;
            bottom: 22px;
            right: 22px;
            font-size: 10.5px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1a1a1a;
            z-index: 4;
        }

        /* ===== Tabel lampiran ===== */
        table.rincian-table {
            width: 92%;
            margin: 6px auto 0 auto;
            border-collapse: collapse;
            font-size: 12px;
        }
        table.rincian-table th {
            border: 1px solid #c9890f;
            background-color: #f6a823;
            color: #1a1a1a;
            padding: 8px;
            font-weight: 700;
            text-align: center;
        }
        table.rincian-table td {
            border: 1px solid #c9890f;
            padding: 7px 9px;
            background-color: #fdf1d6;
        }
        table.rincian-table tr.total-row td {
            font-weight: 700;
            background-color: #f6c860;
            text-align: center;
        }
        table.rincian-table tr.total-row td.total-value {
            text-align: right;
        }

        .lampiran-label {
            text-align: right;
            margin: 0 0 30px 0;
            font-weight: 700;
            font-size: 12px;
        }
        .lampiran-title {
            text-align: center;
            font-weight: 700;
            font-size: 13px;
            margin: 18px 0 12px 0;
        }
        
        h2.sub-judul {
            font-family: "Times New Roman", Times, serif;
            font-size: 16pt;
            font-weight: bold;          /* lebih tebal */
            text-align: center;
            margin: 25px 0 25px 0;
            line-height: 1.5;
            letter-spacing: 0;
        }
        
        h2.sub-judul-hal3 {
            font-family: "Times New Roman", Times, serif;
            font-size: 16pt;
            font-weight: bold;          /* lebih tebal */
            text-align: center;
            margin: 5px 0 10px 0;
            line-height: 1.0;
        }

        @media print {
            @page {
                size: A4;
                margin: 0;
            }
        
            body, html {
                width: 210mm;
                background: #fff !important;
            }
        
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        
            /* ===== KUNCI: setiap container = 1 halaman A4 persis ===== */
            .container {
                width: 210mm !important;
                height: 297mm !important;        /* FIXED height, bukan min-height */
                min-height: unset !important;
                margin: 0 !important;
                padding: 28px 72px 80px 72px !important;
                box-sizing: border-box !important;
                box-shadow: none !important;
                overflow: hidden !important;
                page-break-after: always !important;
                page-break-inside: avoid !important;
                display: block !important;
                position: relative !important;
            }
        
            .content {
                display: block !important;
                overflow: hidden !important;
                position: relative !important;
                z-index: 3;
            }
        
            /* Sembunyikan elemen browser yang tidak perlu */
            .top-bar {
                display: block !important;
            }
        
            .watermark {
                display: block !important;
            }
        }
    </style>
</head>

<body>

    <?php
    /**
     * Helper untuk render satu halaman supaya tidak duplikasi markup
     * dekorasi (top-bar, background wave, watermark, footer) di setiap halaman.
     */
    function render_page_decor_open($bgPage, $logoMark) {
        ?>
        <div class="container" style="--bg-page: url('<?= $bgPage ?>');">
            <div class="top-bar"></div>
            <img src="<?= $logoMark ?>" alt="" class="watermark" />
        <?php
    }

    function render_page_decor_close() {
        ?>
            <!--<div class="footer-text">PT Nusa Sentosa Indonesia</div>-->
        </div>
        <?php
    }
    ?>

    <!-- ===================== HALAMAN 1 ===================== -->
    <?php render_page_decor_open($bgPage, $logoMark); ?>
        <div class="content">
            <img src="<?= $logoNusaqu ?>" alt="Logo Perjanjian" class="logo-header" />

            <h1>
                SURAT PERJANJIAN TABUNGAN QURBAN <?= strtoupper($judulHewan) ?> 2027<br />
                DI KANDANG " NUSAQU INDONESIA "
            </h1>

            <p>
                Pada hari <?= $contract['hari']; ?> tanggal <?= $contract['tanggal']; ?> bulan
                <?= $contract['bulan']; ?> tahun <?= $contract['tahun']; ?>,
                bertempat di kandang
                <b style="font-style: italic">"nusaQu Indonesia"</b> Jln. Kandang Sapi
                RT.02 RW.08 Kel. Sasak Panjang Kec. Tajur Halang Kab. Bogor Jawa
                Barat, telah dibuat dan ditandatangani
                <strong>SURAT PERJANJIAN KERJASAMA TABUNGAN HEWAN QURBAN <?= strtoupper($judulHewan) ?> 2027</strong>
                antara pihak-pihak:
            </p>

            <!-- Section I -->
            <div class="layout-row">
                <div class="label-number">I.</div>
                <div class="text-content">
                    <strong>Nama</strong><div>: <?= $contract['nama']; ?></div>
                    <strong>Alamat</strong><div>: <?= $contract['alamat']; ?></div>
                    <strong>NIK</strong><div>: <?= $contract['nik']; ?></div>
                </div>
            </div>

            <p>
                Merupakan penabung hewan Qurban <?= strtolower($hewan) ?> di kandang terpadu
                <b style="font-style: italic">"nusaQu Indonesia"</b> yang untuk
                selanjutnya disebut sebagai <strong>PIHAK PERTAMA</strong>.
            </p>

            <!-- Section II -->
            <div class="layout-row">
                <div class="label-number">II.</div>
                <div class="text-content">
                    <strong>Nama</strong><div>: Nanang Sugiarto</div>
                    <strong>Alamat</strong><div>: Jl. Talas IV No. 103 RT 002 RW 002 Kel. Pondok Cabe Ilir Kec. Pamulang Kota Tangerang Prov. Banten</div>
                    <strong>NIK</strong><div>: 3578032901860001</div>
                </div>
            </div>

            <p>
                Merupakan pengelola di kandang terpadu <b style="font-style: italic">"nusaQu Indonesia"</b>
                yang untuk selanjutnya disebut sebagai <strong>PIHAK KEDUA</strong>.
            </p>

            <p>
                Kedua belah pihak menyatakan sepakat untuk melakukan perjanjian
                tabungan hewan Qurban <?= strtolower($hewan) ?> dikandang
                <b style="font-style: italic">"nusaQu Indonesia"</b> dengan ketentuan
                seperti yang diuraikan dalam pasal-pasal berikut:
            </p>
        </div>
    <?php render_page_decor_close(); ?>

    <!-- ===================== HALAMAN 2 ===================== -->
    <?php render_page_decor_open($bgPage, $logoMark); ?>
        <div class="content">
            <h2 class="sub-judul-hal3">PASAL I <br />OBJEK KESEPAKATAN</h2>
            <ol class="numbered-list">
                <li>
                    Ruang lingkup perjanjian ini meliputi dasar kerjasama tabungan hewan
                    Qurban <?= strtolower($hewan) ?> antara kedua belah pihak, yaitu
                    <span class="emphasis">PIHAK PERTAMA</span>
                    sebagai penabung,
                    <span class="emphasis">PIHAK KEDUA</span> sebagai
                    mitra pengelola kandang penggemukan <?= strtolower($hewan) ?>
                    <b style="font-style: italic">"nusaQu Indonesia"</b>
                </li>
                <li>
                    <span class="emphasis">PIHAK PERTAMA</span> setiap
                    bulan menyetor sejumlah uang untuk menabung hewan Qurban sebanyak <?= $contract['jumlah_hewan']; ?>
                    ekor <?= strtolower($hewan) ?> dan dicatat di buku tabungan Qurban rincian terlampir.
                </li>
                <li>
                    <span class="emphasis">PIHAK KEDUA</span>
                    menyediakan hewan Qurban, mengelola dan penggemukan <?= strtolower($hewan) ?> tanpa
                    mengenakan biaya perawatan ternak <?= strtolower($hewan) ?> yang mencakup meliputi
                    kandang, pakan, dan perawatan ternak <?= strtolower($hewan) ?> kepada
                    <span class="emphasis">PIHAK PERTAMA</span>.
                </li>
                <li>
                    Usaha yang berkaitan dengan perawatan dan penggemukan ternak <?= strtolower($hewan) ?>
                    berlokasi di kandang di Kandang Nusaqu Indonesia yang beralamat di
                    Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang,
                    Kabupaten Bogor, Jawa Barat 16320.
                </li>
            </ol>

            <h2 class="sub-judul-hal3">PASAL II <br />HAK DAN KEWAJIBAN</h2>

            <h3>A. Kewajiban Pihak Pertama</h3>
            <ol class="numbered-list-pasal-2">
                <li>
                    Menyetorkan sejumlah uang tiap bulannya kepada
                    <span class="emphasis">PIHAK KEDUA</span> sebagai
                    tabungan hewan Qurban <?= strtolower($hewan) ?>.
                </li>
            </ol>

            <h3>B. Hak Pihak Pertama</h3>
            <ol class="numbered-list-pasal-2">
                <li>Memilih hewan Qurban <?= strtolower($hewan) ?> sebelum dilakukan perjanjian hewan Qurban <?= strtolower($hewan) ?>.</li>
                <li>Mendapatkan harga dan bobot <?= strtolower($hewan) ?> sesuai yang disepakati bersama di awal hingga <?= strtolower($hewan) ?> terkirim ke tempat penyembelihan hewan Qurban.</li>
                <li>Jika bobot hewan Qurban tidak sesuai dengan perjanjian dan atau hewan Qurban tidak sehat maka hewan Qurban diganti dengan sesuai perjanjian awal.</li>
                <li>Mendapatkan buku tabungan Qurban.</li>
                <li>Melakukan pemantauan dan evaluasi perkembangan hewan Qurban <?= strtolower($hewan) ?>.</li>
            </ol>

            <h3>C. Kewajiban Pihak Kedua</h3>
            <ol class="numbered-list-pasal-2">
                <li>Menyiapkan hewan Qurban <?= strtolower($hewan) ?>.</li>
                <li>Mencatat uang tabungan Qurban dibuku tabungan Qurban setiap bulannya.</li>
                <li>Menyediakan kandang untuk kegiatan pemeliharaan dan penggemukan <?= strtolower($hewan) ?>.</li>
                <li>Memberikan pakan ternak <?= strtolower($hewan) ?> secara teratur.</li>
                <li>Merawat ternak <?= strtolower($hewan) ?>.</li>
                <li>Menjaga kebersihan kandang.</li>
                <li>Memberikan informasi perkembangan hewan Qurban <?= strtolower($hewan) ?>.</li>
            </ol>
        </div>
    <?php render_page_decor_close(); ?>

    <!-- ===================== HALAMAN 3 ===================== -->
    <?php render_page_decor_open($bgPage, $logoMark); ?>
        <div class="content">
            <h3>D. Hak Pihak Kedua</h3>
            <ol class="numbered-list-pasal-2">
                <li>Menerima uang tabungan Qurban <?= strtolower($hewan) ?> tiap bulannya.</li>
                <li>Bertanggung jawab penuh atas pengelolaan kandang dan ternak <?= strtolower($hewan) ?>.</li>
            </ol>

            <h2 class="sub-judul-hal3">PASAL III <br />KONDISI <?= strtoupper($hewan) ?></h2>
            
            <h3>A. <?= $hewan ?> Sakit dan Mati</h3>
            <ol class="numbered-list-pasal-2" style="list-style: none; padding-left: 20px;">
                <li>Apabila kondisi <?= strtolower($hewan) ?> sakit dan jika mati, maka
                <strong>PIHAK KEDUA</strong> bertanggung jawab menggantikan dengan
                <?= strtolower($hewan) ?> yang baru.</li>
            </ol>
            <!--<h3>A. <?= $hewan ?> Sakit dan Mati</h3>-->
            <!--<p>-->
            <!--    Apabila kondisi <?= strtolower($hewan) ?> sakit dan jika mati, maka-->
            <!--    <strong>PIHAK KEDUA</strong> bertanggung jawab menggantikan dengan-->
            <!--    <?= strtolower($hewan) ?> yang baru.-->
            <!--</p>-->
            <h2 class="sub-judul-hal3">PASAL IV <br />MASA BERLAKU</h2>
            <p>
                Kesepakatan ini terhitung sejak tanggal ditandatangani perjanjian
                kerjasama ini yaitu pada hari <?= $contract['hari']; ?> tanggal <?= $contract['tanggal']; ?> bulan
                <?= $contract['bulan']; ?> tahun
                <?= $contract['tahun']; ?> sampai dengan terkirimnya <?= strtolower($hewan) ?> tersebut ke tempat pengurbanan.
            </p>

            <h2 class="sub-judul-hal3">PASAL V <br />KEKUATAN HUKUM</h2>
            <p>
                Kesepakatan ini tertulis dan bermaterai serta ditandatangani secara
                elektronik oleh kedua belah pihak sehingga memiliki kekuatan hukum dan
                selanjutnya dijadikan sebagai dasar gerak usaha.
            </p>

            <h2 class="sub-judul-hal3">PASAL VI <br />FORCE MAJURE</h2>
            <ol class="numbered-list-pasal-6">
                <li>
                    Force Majeure adalah hal-hal yang mempengaruhi
                    pelaksanaan kerjasama ini, yang diluar kuasa kedua belah pihak,
                    seperti bencana alam, huru hara, kerusuhan dan keadaan darurat
                    yang secara resmi dikeluarkan pemerintah.
                </li>
                <li>
                    Apabila terjadi force majeure, <strong>PIHAK KEDUA</strong> harus
                    memberitahukan secara tertulis kepada
                    <strong>PIHAK PERTAMA</strong> dalam waktu secepat-cepatnya
                    setelah terjadi force majeure, dan untuk ini
                    <strong>PIHAK KEDUA</strong> tidak dikenakan kewajiban atau denda
                    apapun juga.
                </li>
            </ol>

            <h2 class="sub-judul-hal3">PASAL VII <br />PERSELISIHAN</h2>
            <ol class="numbered-list-pasal-6">
                <li>
                    Selama masa kontrak perjanjian kerjasama ini
                    <strong>PIHAK PERTAMA</strong> maupun
                    <strong>PIHAK KEDUA</strong> tidak dapat merubah atau membatalkan
                    atau memutuskan kontrak ini secara sepihak, kecuali ada
                    kesepakatan bersama antara kedua belah pihak.
                </li>
                <li>
                    Apabila terjadi perbedaan dalam pemahaman dan penafsiran
                    kesepakatan ini, kedua belah pihak sepakat untuk menyelesaikan
                    melalui musyawarah yang didasari oleh nilai-nilai kekeluargaan.
                </li>
            </ol>
        </div>
    <?php render_page_decor_close(); ?>
    
    <?php render_page_decor_open($bgPage, $logoMark); ?>
        <div class="content">
            <h2 class="sub-judul">PASAL VIII<br />TAMBAHAN</h2>
            <p>
                Bahwa hal-hal yang tidak dan atau belum cukup diatur dalam surat
                perjanjian ini akan diputuskan bersama oleh kedua belah pihak secara
                musyawarah.
            </p>

            <h2 class="sub-judul">PASAL IX<br />PENUTUP</h2>
            <p>
                Demikian surat perjanjian kerjasama ini dibuat rangkap 2 (dua)
                bermaterai dan mempunyai kekuatan hukum yang cukup untuk digunakan
                sebagaimana mestinya oleh para pihak yang berkepentingan. Apabila
                terjadi kekeliruan di kemudian hari akan dilakukan perbaikan
                seperlunya.
            </p>

            <div class="ttd-wrap">
                <div class="ttd-col">
                    <br />
                    <br />
                    <p style="font-weight:700;">Pihak Pertama</p>
                    <div class="ttd-space"></div>
                    <p style="font-weight:700;">( <?= htmlspecialchars($contract['nama']) ?> )</p>
                </div>
                <div class="ttd-col">
                    <p>Bogor, <?= $contract['tanggal'] ?> <?= $contract['bulan'] ?> <?= $contract['tahun'] ?></p>
                    <p style="font-weight:700; margin-top:6px;">Pihak Kedua</p>
                    <div class="ttd-space"></div>
                    <p style="font-weight:700;">( Nanang Sugiarto )</p>
                </div>
            </div>
        </div>
    <?php render_page_decor_close(); ?>

    <!-- ===================== HALAMAN 4 — LAMPIRAN (BEDA PER JENIS) ===================== -->
    <?php render_page_decor_open($bgPage, $logoMark); ?>
        <div class="content" style="text-align: center;">
            <p class="lampiran-label" style="text-align: right; width: 100%;">
                Lampiran : Lampiran <?= $hewan ?> Tabungan Qurban
            </p>

            <h3 class="lampiran-title">Rincian <?= $hewan ?> Tabungan Qurban</h3>

            <?php if ($type == 1): ?>
            <table class="rincian-table">
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th>Bobot</th>
                        <th>Jumlah/ekor</th>
                        <th>Harga/ekor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)): foreach ($items as $item):
                        // ===== FALLBACK: support data lama & baru =====
                        $ket   = !empty($item['keterangan'])  ? $item['keterangan']  : ($item['product_name'] ?? '-');
                        $bobot = !empty($item['target_bobot']) ? $item['target_bobot'] : '-';
                        $qty   = !empty($item['qty'])          ? $item['qty']          : '1';
                        $harga = !empty($item['harga'])        ? (float)$item['harga'] : 0;
                    ?>
                    <tr>
                        <td style="text-align:center;"><?= htmlspecialchars($ket) ?></td>
                        <td style="text-align:center;"><?= htmlspecialchars($bobot) ?></td>
                        <td style="text-align:center;"><?= htmlspecialchars($qty) ?></td>
                        <td style="text-align:center;">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td colspan="3">Total</td>
                        <td class="total-value" style="text-align:center;">Rp <?= number_format($total, 0, ',', '.') ?></td>
                    </tr>
                    <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">Tidak ada data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php elseif ($type == 2): ?>
                <table class="rincian-table" style="width:80%;">
                    <thead>
                        <tr>
                            <th>Keterangan</th>
                            <th>Target Bobot</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)): foreach ($items as $item):
                            $ket   = !empty($item['keterangan'])  ? $item['keterangan']  : ($item['product_name'] ?? '-');
                            $bobot = !empty($item['target_bobot']) ? $item['target_bobot'] : '-';
                            $harga = !empty($item['harga'])        ? (float)$item['harga'] : 0;
                        ?>
                        <tr>
                            <td style="text-align:center;"><?= htmlspecialchars($ket) ?></td>
                            <td style="text-align:center;"><?= htmlspecialchars($bobot) ?></td>
                            <td style="text-align:center;">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="2">Grand Total</td>
                            <td class="total-value" style="text-align:center;">Rp <?= number_format($total, 0, ',', '.') ?></td>
                        </tr>
                        <?php else: ?>
                        <tr><td colspan="3" style="text-align:center;">Tidak ada data</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            <?php elseif ($type == 3): ?>
                <table class="rincian-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Target Bobot</th>
                            <th>QTY</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($items)): foreach ($items as $item):
                            $kode  = !empty($item['kode'])         ? $item['kode']         
                                   : (!empty($item['keterangan'])  ? $item['keterangan']   
                                   : ($item['product_name'] ?? '-'));
                            $bobot = !empty($item['target_bobot']) ? $item['target_bobot'] : '-';
                            $qty   = !empty($item['qty'])          ? $item['qty']          : '1';
                            $harga = !empty($item['harga'])        ? (float)$item['harga'] : 0;
                        ?>
                        <tr>
                            <td style="text-align:center;"><?= htmlspecialchars($kode) ?></td>
                            <td style="text-align:center;"><?= htmlspecialchars($bobot) ?></td>
                            <td style="text-align:center;"><?= htmlspecialchars($qty) ?></td>
                            <td style="text-align:center;">Rp <?= number_format($harga, 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="3">Grand Total</td>
                            <td class="total-value" style="text-align:center;">Rp <?= number_format($total, 0, ',', '.') ?></td>
                        </tr>
                        <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;">Tidak ada data</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    <?php render_page_decor_close(); ?>

</body>
</html>

<script>
    window.onload = function () {
        window.print();
    };
</script>