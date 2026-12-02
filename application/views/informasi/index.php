<?php
if (!function_exists('nq_ind')) {
  function nq_ind($id, $n) {
    echo '<ol class="carousel-indicators">';
    for ($i = 0; $i < $n; $i++) echo '<li data-target="#'.$id.'" data-slide-to="'.$i.'"'.($i === 0 ? ' class="active"' : '').'></li>';
    echo '</ol>';
  }
}
$e = function ($v) { return htmlspecialchars((string) $v); };
$img = function ($f) { return base_url('assets/img/' . $f); };

$hero = [
  ['img'=>'fotoinfo1.png','h'=>['Selamat datang','di Nusa Farm'],'b'=>['Terima kasih telah berkunjung ke kantor kami. Tim Sales siap mendampingi Anda memilih hewan terbaik.'],'q'=>true],
  ['img'=>'fotoinfo3.jpg','h'=>['Pilih langsung','di kandang'],'b'=>['Sehat & sesuai syariah','Timbangan digital akurat','Dokumen & SKKH resmi'],'list'=>true],
  ['img'=>'fotoinfo5.png','h'=>['Gratis ongkir','Jabodetabek'],'b'=>['Hewan qurban dirawat hingga hari H dan diantar sampai lokasi tujuan dengan aman & tepat waktu.']],
];
$programs = array_chunk([
  ['fa-piggy-bank','Tabungan Qurban','Menabung ringan tiap bulan, ibadah qurban lebih terencana.'],
  ['fa-handshake','Kemitraan Ternak','Budidaya bersama dengan sistem bagi hasil yang adil.'],
  ['fa-store','Program Reseller','Peluang usaha qurban dengan dukungan penuh NusaQu.'],
  ['fa-bolt','Qurban Praktis','Pesan, bayar, kirim — semua diurus hingga lokasi tujuan.'],
  ['fa-graduation-cap','Livestock Bootcamp','Pelatihan intensif manajemen peternakan & qurban modern.'],
  ['fa-mosque','Masqude','Program qurban terpadu khusus masjid & komunitas.'],
  ['fa-stethoscope','Layanan Kesehatan','Pemeriksaan & perawatan rutin oleh dokter hewan ahli.'],
  ['fa-seedling','Pakan Ternak','Formulasi pakan bernutrisi untuk pertumbuhan optimal.'],
  ['fa-leaf','Pupuk Organik','Pupuk organik ramah lingkungan dari olahan kandang.'],
], 3);
$faq = array_chunk([
  ['Apakah hewan qurban bisa dicicil?','Bisa, melalui Program Tabungan Qurban dengan DP ringan mulai Rp1 juta.'],
  ['Apakah bisa memilih hewan langsung?','Bisa. Anda dapat melihat & memilih langsung di kandang didampingi tim Sales.'],
  ['Apakah kesehatan hewan terjamin?','Ya. Seluruh hewan lolos pemeriksaan dokter hewan dan dilengkapi SKKH resmi.'],
  ['Apakah melayani pengiriman luar kota?','Ya, gratis ongkir Jabodetabek, Bandung Raya & Solo Raya (S&K berlaku).'],
], 2);
$testi = [
  ['Pelayanan memuaskan, hewannya sehat dan sesuai syariah. Terima kasih nusaQu!','Bpk. Ahmad F.','Jakarta'],
  ['Timbangannya transparan, dokumen lengkap. Sangat recommended untuk keluarga!','Ibu Siti Rahma','Bogor'],
  ['Pengiriman tepat waktu, sapi sampai dalam kondisi prima dan terawat.','Bpk. Dedi K.','Depok'],
];
$cabangInfo = [
  ['Nusa Farm Tajurhalang','Kandang utama & pusat pelayanan pelanggan NusaQu.','Kab. Bogor','fotoinfo1.png'],
  ['Nusa Farm Ciseeng','Sentra sapi qurban berkualitas dengan perawatan terbaik.','Kab. Bogor','fotoinfo3.jpg'],
  ['Nusa Farm Bekasi','Melayani kebutuhan qurban wilayah Bekasi & sekitarnya.','Bekasi','fotoinfo5.png'],
  ['Nusa Farm Sasak Panjang','Sentra domba & kambing qurban unggulan.','Kab. Bogor','fotoinfo8.png'],
  ['Nusa Farm Jampang','Pusat penggemukan sapi dengan pakan bernutrisi.','Kab. Bogor','fotoinfo6.png'],
  ['Nusa Farm Depok','Pilihan hewan qurban terdekat untuk warga Depok.','Kota Depok','fotoinfo7.png'],
  ['Nusa Farm Bandung','Melayani kebutuhan qurban wilayah Bandung Raya.','Bandung','fotoinfo1.png'],
  ['Nusa Farm Klaten','Sentra sapi Jawa Tengah untuk qurban premium.','Klaten','fotoinfo3.jpg'],
];
$daftarCabang = [
  ['all','Total seluruh cabang','Live update',6500],
  ['tajurhalang','Nusa Farm Tajurhalang','Cabang Bogor',4500],
  ['ciseeng','Nusa Farm Ciseeng','Cabang Bogor',4500],
  ['bekasi','Nusa Farm Bekasi','Cabang Bekasi',4500],
  ['sasak','Nusa Farm Sasak Panjang','Cabang Bogor',4500],
  ['jampang','Nusa Farm Jampang','Cabang Bogor',4500],
  ['depok','Nusa Farm Depok','Cabang Depok',4500],
  ['bandung','Nusa Farm Bandung','Cabang Bandung',4500],
  ['klaten','Nusa Farm Klaten','Cabang Jateng',4500],
];
$tier = [[3,'Sapi ekonomis','275 – 500 kg'],[2,'Sapi medium','525 – 750 kg'],[1,'Sapi premium','775 – 1000++ kg'],[5,'Sapi Bali','275 – 500 kg'],[4,'Doka','Domba & kambing']];
$qr = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=0&data=';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($title) ? htmlspecialchars($title) : 'NusaQu — Customer Information Center' ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --navy:#0f2942; --navy-2:#1b3d5f; --orange:#e4570f; --green:#1f7a4d;
  --bg:#e6ebef; --paper:#fff; --ink:#15222e; --mute:#566676; --line:#cdd6dd;
  --disp:'Barlow Condensed','Arial Narrow',sans-serif;
}
html{font-size:min(0.8333vw,1.4815vh)} /* skala proporsional layar TV 16:9 */
*{box-sizing:border-box}
body{font-family:'Barlow','Segoe UI',sans-serif;background:var(--bg);color:var(--ink);margin:0;font-size:1rem;-webkit-font-smoothing:antialiased}
.q{color:var(--orange)}

/* ===== grid ===== */
.board{height:100vh;overflow:hidden;display:grid;gap:.6rem;padding:.6rem;grid-template-columns:repeat(24,1fr);
  grid-template-rows:auto minmax(0,1.1fr) minmax(0,1fr) minmax(0,1fr) 9.6rem auto}
.a-head{grid-column:1/-1;grid-row:1}
.a-video{grid-column:1/9;grid-row:2/4}
.a-hero{grid-column:1/9;grid-row:4}
.a-cat{grid-column:9/14;grid-row:2/5}
.a-stok{grid-column:14/25;grid-row:2}
.a-scan{grid-column:14/19;grid-row:3}
.a-promo{grid-column:19/25;grid-row:3}
.a-prog{grid-column:14/19;grid-row:4}
.a-faq{grid-column:19/25;grid-row:4}
.a-testi{grid-column:1/9;grid-row:5}
.a-cab{grid-column:9/25;grid-row:5}
.a-foot{grid-column:1/-1;grid-row:6}

.panel{background:var(--paper);border:1px solid var(--line);border-radius:4px;overflow:hidden;display:flex;flex-direction:column;min-height:0;position:relative}
.pt{font:600 1.2rem/1 var(--disp);letter-spacing:.02em;color:var(--navy);padding:.6rem .9rem .5rem;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;flex:0 0 auto}
.pt .tag{font:600 .85rem/1 'Barlow',sans-serif;color:var(--mute);letter-spacing:0}
.live{display:inline-flex;align-items:center;gap:.4rem;color:var(--green);font:600 .85rem/1 'Barlow',sans-serif}
.live:before{content:"";width:.5rem;height:.5rem;border-radius:50%;background:var(--green)}

/* carousel */
.carousel,.carousel-inner,.carousel-item{height:100%}
.fill{flex:1;min-height:0}
.fill .carousel-item.active,.fill .carousel-item-next,.fill .carousel-item-prev{display:flex;flex-direction:column}
.carousel-indicators{margin:0 0 .35rem;z-index:5}
.carousel-indicators li{width:1.3rem;height:.2rem;margin:0 .15rem;border:0;background:var(--navy);opacity:.2;transition:opacity .3s}
.carousel-indicators .active{background:var(--orange);opacity:1}
.on-dark .carousel-indicators li{background:#fff;opacity:.35}
.on-dark .carousel-indicators .active{background:#fff;opacity:1}

/* ===== header ===== */
.a-head{background:var(--paper);border:1px solid var(--line);border-radius:4px;display:flex;align-items:stretch}
.hc{display:flex;align-items:center;padding:.55rem 1.1rem}
.hc+.hc{border-left:1px solid var(--line)}
.logo{height:2.9rem;width:auto}
.h-title{flex:1}
.h-title h1{font:700 2.4rem/1 var(--disp);letter-spacing:.01em;color:var(--navy);margin:0}
.h-title p{margin:.2rem 0 0;font-size:.95rem;color:var(--mute);font-weight:500}
.clock{font:700 2.7rem/1 var(--disp);color:var(--ink);font-variant-numeric:tabular-nums}
.date{font-size:.9rem;color:var(--mute);font-weight:600;margin-top:.15rem}
.hqr img{width:3.7rem;height:3.7rem;display:block}
.hqr div{margin-left:.7rem;font:600 1.1rem/1.15 var(--disp);color:var(--navy)}

/* ===== video ===== */
.a-video{background:var(--navy);border-radius:4px;overflow:hidden;display:flex;flex-direction:column;color:#fff}
.vframe{position:relative;aspect-ratio:16/9;background:#000;flex:0 0 auto}
.vframe iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.vinfo{flex:1;padding:.8rem 1.1rem;display:flex;flex-direction:column;justify-content:center;min-height:0}
.vinfo h3{font:600 1.7rem/1.1 var(--disp);margin:0 0 .55rem}
.vinfo ul{list-style:none;margin:0;padding:0;display:flex;gap:1.4rem;font-size:.98rem;font-weight:500;color:#cfdbe6}
.vinfo li i{color:#6fd39c;margin-right:.4rem}

/* ===== hero ===== */
.a-hero{border-radius:4px;overflow:hidden;color:#fff;position:relative;background:var(--navy-2)}
.hslide{background-size:cover;background-position:center;padding:1rem 1.3rem 1.6rem;flex-direction:column;justify-content:center}
.hslide h2{font:700 2.5rem/1.02 var(--disp);margin:0 0 .6rem}
.hslide p{font-size:1.1rem;line-height:1.4;margin:0;max-width:34rem;color:#e6eef5}
.hslide ul{list-style:none;margin:0;padding:0;font-size:1.15rem;font-weight:600}
.hslide ul li{padding:.2rem 0}
.hslide ul i{color:#6fd39c;margin-right:.55rem}
.hslide .sig{margin-top:.6rem;font-weight:600;font-size:1rem;color:#fff}
.hslide .sig .q{color:#ffb27c}

/* ===== katalog ===== */
.prod{position:relative;height:100%;background:var(--navy)}
.prod img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.prod .ov{position:absolute;inset:0;padding:.9rem 1rem 1.7rem;display:flex;flex-direction:column;justify-content:space-between;background:linear-gradient(to top,rgba(8,20,34,.92) 0,rgba(8,20,34,.55) 32%,rgba(8,20,34,0) 58%)}
.prod .tg{align-self:flex-start;background:var(--orange);color:#fff;font:600 .95rem/1 var(--disp);letter-spacing:.04em;padding:.3rem .6rem;border-radius:2px}
.prod .nm{font:700 2.1rem/1.05 var(--disp);color:#fff}
.prod .bb{font-size:1.05rem;font-weight:600;color:#dbe6ef;margin-top:.25rem}
.prod .hg{display:inline-block;margin-top:.5rem;background:#fff;color:var(--navy);font:700 1.9rem/1 var(--disp);padding:.3rem .7rem;border-radius:2px}
.prod .mt{margin-top:.55rem;font-size:.9rem;font-weight:600;color:#c4d3e0}
.prod .mt i{margin-right:.4rem}
.ops{flex:0 0 auto;display:flex;align-items:center;justify-content:space-between;padding:.7rem .95rem;border-top:1px solid var(--line)}
.ops small{display:block;font-size:.85rem;color:var(--mute);font-weight:600}
.ops b{font:700 1.7rem/1.05 var(--disp);color:var(--navy)}
.badge-s{background:var(--green);color:#fff;font:600 1rem/1 var(--disp);letter-spacing:.04em;padding:.4rem .8rem;border-radius:2px}
.badge-s.closed{background:#b42318}

/* ===== stok ===== */
.s-slide{padding:.2rem .9rem 1.4rem}
.s-name{display:flex;align-items:baseline;justify-content:space-between;padding:.55rem 0 .35rem}
.s-name b{font:600 1.45rem/1 var(--disp);color:var(--ink)}
.s-name span{font-size:.9rem;font-weight:600;color:var(--mute)}
.s-row{flex:1;min-height:0;display:grid;grid-template-columns:repeat(5,1fr)}
.s-col{display:flex;flex-direction:column;justify-content:center;padding:0 1rem;border-left:1px solid var(--line)}
.s-col:first-child{border-left:0;padding-left:0}
.s-col .t{font-size:1rem;font-weight:700;color:var(--navy)}
.s-col .n{font:700 4.6rem/1 var(--disp);color:var(--ink);font-variant-numeric:tabular-nums;margin:.1rem 0}
.s-col .n small{font:600 1.1rem/1 'Barlow',sans-serif;color:var(--mute);margin-left:.35rem}
.s-col .r{font-size:.92rem;font-weight:500;color:var(--mute)}

/* ===== scan & promo ===== */
.scan{padding:.7rem .95rem 1.5rem;align-items:center;justify-content:space-between;gap:1rem;flex-direction:row}
.scan h3{font:700 1.65rem/1.05 var(--disp);color:var(--navy);margin:0 0 .35rem}
.scan p{font-size:.98rem;line-height:1.35;color:var(--mute);margin:0}
.scan .qrb{flex:0 0 auto;border:1px solid var(--line);padding:.35rem;border-radius:2px}
.scan .qrb img{width:7.2rem;height:7.2rem;display:block}
.pm{padding:.8rem 1.1rem 1.5rem;justify-content:center}
.pm .lbl{font-size:.95rem;font-weight:600;color:var(--mute);margin-bottom:.5rem}
.og{display:grid;grid-template-columns:repeat(3,1fr);gap:0}
.og div{padding:.2rem .8rem;border-left:1px solid var(--line)}
.og div:first-child{border-left:0;padding-left:0}
.og b{display:block;font:700 1.6rem/1.05 var(--disp);color:var(--green)}
.og span{font-size:.85rem;color:var(--mute);font-weight:500}
.pm .big{font:700 2.9rem/1 var(--disp);color:var(--navy)}
.pm .big small{font:600 1.15rem/1 'Barlow',sans-serif;color:var(--orange);margin-right:.4rem}
.pm .sub{font-size:.95rem;color:var(--mute);margin-top:.4rem}

/* ===== program & faq ===== */
.pg{padding:.35rem .9rem 1.4rem;justify-content:space-around}
.pg>div{display:flex;align-items:center;gap:.8rem}
.pg i{flex:0 0 2.3rem;height:2.3rem;border:1.5px solid var(--navy);color:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.95rem}
.pg b{display:block;font-size:1.05rem;color:var(--navy);line-height:1.15}
.pg span{display:block;font-size:.88rem;color:var(--mute);line-height:1.25}
.fq{padding:.3rem 1rem 1.4rem;justify-content:space-around}
.fq b{display:block;font-size:1.08rem;color:var(--navy);line-height:1.2}
.fq span{display:block;font-size:.95rem;color:var(--mute);line-height:1.3;margin-top:.15rem}
.fq>div+div{border-top:1px solid var(--line);padding-top:.5rem}

/* ===== bawah ===== */
.tc{padding:.8rem 1.1rem 1.5rem;justify-content:center}
.tc .st{color:#e0a100;font-size:.85rem;letter-spacing:.1rem}
.tc p{font:600 1.3rem/1.25 var(--disp);color:var(--ink);margin:.25rem 0 .4rem}
.tc small{font-size:.92rem;color:var(--mute);font-weight:600}
.bl{padding:.4rem 1rem 1.4rem;display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:1fr 1fr;gap:0 1rem;align-content:center}
.bl div{font-size:1rem;font-weight:600;color:var(--navy);display:flex;align-items:center;gap:.5rem;border-bottom:1px solid var(--line)}
.bl div i{color:var(--orange);font-size:.8rem}
.bs{padding:.4rem 1rem 1.4rem;flex-direction:row;align-items:center;gap:1.1rem}
.bs .ph{flex:0 0 10.5rem;height:100%;background-size:cover;background-position:center;border-radius:2px;background-color:var(--navy-2)}
.bs b{font:700 1.6rem/1.05 var(--disp);color:var(--navy)}
.bs p{margin:.25rem 0 0;font-size:1rem;color:var(--mute);line-height:1.3}
.bs em{font-style:normal;display:inline-block;margin-top:.35rem;font-size:.9rem;font-weight:600;color:var(--orange)}

/* ===== footer ===== */
.a-foot{background:var(--navy);color:#fff;border-radius:4px;display:flex;align-items:stretch;overflow:hidden;min-height:3rem}
.fl{background:var(--orange);display:flex;align-items:center;padding:0 1.3rem;font:600 1.15rem/1 var(--disp);letter-spacing:.03em}
.fm{flex:1;overflow:hidden;display:flex;align-items:center}
.mt-track{display:flex;white-space:nowrap;animation:mq 34s linear infinite}
.mt-track div{font-size:1.05rem;font-weight:500;padding-right:2rem}
.mt-track i{font-style:normal;margin:0 1.2rem;color:#ffb27c}
@keyframes mq{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.fs{display:flex;align-items:center;gap:1.6rem;padding:0 1.3rem;font-weight:600;font-size:1rem;white-space:nowrap;border-left:1px solid rgba(255,255,255,.18)}
.fs i{margin-right:.45rem;color:#ffb27c}
@media (prefers-reduced-motion:reduce){.mt-track{animation:none}}

/* ===== mobile / tablet ===== */
@media (max-width:991.98px){
  html{font-size:16px} body{overflow:auto}
  .board{height:auto;overflow:visible;display:flex;flex-direction:column}
  .a-head{flex-wrap:wrap} .a-hero,.a-testi,.a-cab,.a-cat,.a-scan,.a-promo,.a-prog,.a-faq{min-height:15rem}
  .a-cat{min-height:26rem} .a-cab{min-height:12rem}
  .s-row{grid-template-columns:repeat(2,1fr)} .s-col{padding:.5rem}
  .carousel,.carousel-inner,.carousel-item{height:auto}
  .scan,.bs{flex-direction:column;text-align:center} .bl{grid-template-columns:1fr}
  .vinfo ul{flex-wrap:wrap} .fs{display:none}
}
</style>
</head>
<body>
<div class="board">

  <!-- HEADER -->
  <header class="a-head">
    <div class="hc"><img class="logo" src="<?= $img('nusaqu.png') ?>" alt="Logo NusaQu"></div>
    <div class="hc h-title">
      <div>
        <h1>Customer Information Center</h1>
        <p>Selamat datang di kantor pelayanan NusaQu — amanah, transparan &amp; sesuai syariah</p>
      </div>
    </div>
    <div class="hc">
      <div>
        <div class="clock" id="jam">09:00</div>
        <div class="date" id="tanggal">Rabu, 2 Desember 2026</div>
      </div>
    </div>
    <div class="hc hqr">
      <img src="<?= $qr ?>https://nusaqu.id/katalog" alt="QR Katalog">
      <div>Scan untuk<br>katalog lengkap</div>
    </div>
  </header>

  <!-- VIDEO -->
  <section class="a-video">
    <div class="vframe">
      <iframe src="https://www.youtube.com/embed/-ZgSrq7QlEA?autoplay=1&mute=1&loop=1&playlist=-ZgSrq7QlEA&controls=0&rel=0&modestbranding=1&playsinline=1&iv_load_policy=3" title="Video Kandang NusaQu" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
    </div>
    <div class="vinfo">
      <h3>Perawatan terbaik untuk hewan qurban pilihan Anda</h3>
      <ul>
        <li><i class="fas fa-check"></i>100% sesuai syariah</li>
        <li><i class="fas fa-check"></i>Pakan bernutrisi</li>
        <li><i class="fas fa-check"></i>Bersertifikat sehat</li>
      </ul>
    </div>
  </section>

  <!-- HERO -->
  <section class="a-hero on-dark">
    <div id="heroCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6500" data-pause="false">
      <div class="carousel-inner">
        <?php foreach ($hero as $i => $h): ?>
          <div class="carousel-item hslide <?= $i === 0 ? 'active' : '' ?>" style="background-image:linear-gradient(rgba(15,41,66,.88),rgba(15,41,66,.88)),url('<?= $img($h['img']) ?>')">
            <h2><?= $e($h['h'][0]) ?><br><?= $e($h['h'][1]) ?></h2>
            <?php if (!empty($h['list'])): ?>
              <ul><?php foreach ($h['b'] as $li): ?><li><i class="fas fa-check"></i><?= $e($li) ?></li><?php endforeach; ?></ul>
            <?php else: ?>
              <p><?= $e($h['b'][0]) ?></p>
            <?php endif; ?>
            <?php if (!empty($h['q'])): ?><div class="sig">“Qurban mudah, amanah &amp; berkesan bersama nusa<span class="q">Q</span>u”</div><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <?php nq_ind('heroCar', count($hero)); ?>
    </div>
  </section>

  <!-- KATALOG + JAM -->
  <section class="a-cat panel">
    <div class="pt">Katalog pilihan</div>
    <div class="fill on-dark">
      <div id="productCarousel" class="carousel slide carousel-fade" data-ride="carousel" data-interval="5500" data-pause="false">
        <div class="carousel-inner">
          <?php if (!empty($product)): ?>
            <?php foreach ($product as $idx => $p): ?>
              <?php
                $namaProduk  = $p['nama_product'] ?? $p['nama_produk'] ?? $p['nama'] ?? 'Hewan Qurban NusaQu';
                $bobotProduk = $p['bobot'] ?? $p['berat'] ?? '';
                $hargaProduk = isset($p['harga']) ? (float) $p['harga'] : 0;
                $fotoFile    = $p['foto'] ?? $p['gambar'] ?? '';
                $fotoUrl     = !empty($fotoFile)
                  ? (preg_match('/^https?:\/\//i', $fotoFile) ? $fotoFile : base_url('assets/img/product/' . $fotoFile))
                  : $img('fotoinfo1.png');
                $mitraNama   = $p['nama_mitra'] ?? 'Nusa Farm Official';
              ?>
              <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                <div class="prod">
                  <img src="<?= $e($fotoUrl) ?>" onerror="this.src='<?= $img('fotoinfo1.png') ?>'" alt="<?= $e($namaProduk) ?>">
                  <div class="ov">
                    <span class="tg">Ready stok</span>
                    <div>
                      <div class="nm"><?= $e($namaProduk) ?></div>
                      <?php if (!empty($bobotProduk)): ?><div class="bb">Bobot ± <?= $e($bobotProduk) ?> kg</div><?php endif; ?>
                      <?php if ($hargaProduk > 0): ?><div class="hg">Rp <?= number_format($hargaProduk, 0, ',', '.') ?></div><?php endif; ?>
                      <div class="mt"><i class="fas fa-shield-halved"></i><?= $e($mitraNama) ?></div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <?php foreach ([
              ['fotoinfo1.png','Pilihan favorit','Sapi Limousin & Simental','Bobot 275 – 1.000++ kg','Tersedia di semua cabang','fa-qrcode','Scan QR untuk detail harga'],
              ['fotoinfo8.png','Doka unggulan','Domba & Kambing Qurban','Sehat, gemuk & layak qurban','Gratis perawatan hingga H-1','fa-shield-halved','Garansi sehat NusaQu'],
            ] as $i => $f): ?>
              <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <div class="prod">
                  <img src="<?= $img($f[0]) ?>" alt="<?= $e($f[2]) ?>">
                  <div class="ov">
                    <span class="tg"><?= $e($f[1]) ?></span>
                    <div>
                      <div class="nm"><?= $e($f[2]) ?></div>
                      <div class="bb"><?= $e($f[3]) ?></div>
                      <div class="hg" style="font-size:1.5rem"><?= $e($f[4]) ?></div>
                      <div class="mt"><i class="fas <?= $f[5] ?>"></i><?= $e($f[6]) ?></div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <?php nq_ind('productCarousel', !empty($product) ? min(count($product), 8) : 2); ?>
      </div>
    </div>
    <div class="ops">
      <div><small>Jam pelayanan</small><b>08.00 – 17.00 WIB</b></div>
      <span class="badge-s" id="opsBadge">BUKA</span>
    </div>
  </section>

  <!-- STOK -->
  <section class="a-stok panel">
    <div class="pt">Ketersediaan stok hari ini <span class="live">Live</span></div>
    <div class="fill">
      <div id="stokCar" class="carousel slide" data-ride="carousel" data-pause="false">
        <div class="carousel-inner">
          <?php foreach ($daftarCabang as $index => $cab): ?>
            <?php $s = $stok[$cab[0]] ?? []; ?>
            <div class="carousel-item s-slide <?= $index === 0 ? 'active' : '' ?>" data-interval="<?= $cab[3] ?>">
              <div class="s-name"><b><?= $e($cab[1]) ?></b><span><?= $e($cab[2]) ?></span></div>
              <div class="s-row">
                <?php foreach ($tier as $t): ?>
                  <div class="s-col">
                    <div class="t"><?= $e($t[1]) ?></div>
                    <div class="n"><?= $s[$t[0]] ?? '-' ?><small>ekor</small></div>
                    <div class="r"><?= $e($t[2]) ?></div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php nq_ind('stokCar', count($daftarCabang)); ?>
      </div>
    </div>
  </section>

  <!-- SCAN -->
  <section class="a-scan panel">
    <div class="pt">Akses cepat pelanggan</div>
    <div class="fill">
      <div id="scanCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6000" data-pause="false">
        <div class="carousel-inner">
          <?php foreach ([
            ['Scan QR katalog','Arahkan kamera HP untuk melihat daftar harga, bobot, dan video detail tiap hewan.','katalog'],
            ['Klaim souvenir kunjungan','Scan dan tunjukkan QR ini kepada tim Pelayanan Tamu kami.','hadiah'],
          ] as $i => $sc): ?>
            <div class="carousel-item scan <?= $i === 0 ? 'active' : '' ?>">
              <div><h3><?= $e($sc[0]) ?></h3><p><?= $e($sc[1]) ?></p></div>
              <div class="qrb"><img src="<?= $qr ?>https://nusaqu.id/<?= $sc[2] ?>" alt="QR <?= $e($sc[0]) ?>"></div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php nq_ind('scanCar', 2); ?>
      </div>
    </div>
  </section>

  <!-- PROMO -->
  <section class="a-promo panel">
    <div class="pt">Promo &amp; penawaran spesial</div>
    <div class="fill">
      <div id="promoCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="5500" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active pm">
            <div class="lbl">Gratis biaya pengiriman wilayah</div>
            <div class="og">
              <?php foreach (['Jabodetabek','Bandung Raya','Solo Raya'] as $kota): ?>
                <div><b><?= $kota ?></b><span>S&amp;K berlaku</span></div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="carousel-item pm">
            <div class="lbl">Program tabungan qurban</div>
            <div class="big"><small>DP mulai</small>Rp1.000.000</div>
            <div class="sub">Cicilan ringan, amanah &amp; terencana bersama nusa<span class="q">Q</span>u</div>
          </div>
        </div>
        <?php nq_ind('promoCar', 2); ?>
      </div>
    </div>
  </section>

  <!-- PROGRAM -->
  <section class="a-prog panel">
    <div class="pt">Program &amp; layanan NusaQu</div>
    <div class="fill">
      <div id="progCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="7000" data-pause="false">
        <div class="carousel-inner">
          <?php foreach ($programs as $i => $grp): ?>
            <div class="carousel-item pg <?= $i === 0 ? 'active' : '' ?>">
              <?php foreach ($grp as $pr): ?>
                <div><i class="fas <?= $pr[0] ?>"></i><div><b><?= $e($pr[1]) ?></b><span><?= $e($pr[2]) ?></span></div></div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <?php nq_ind('progCar', count($programs)); ?>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="a-faq panel">
    <div class="pt">Pertanyaan yang sering diajukan</div>
    <div class="fill">
      <div id="faqCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="8000" data-pause="false">
        <div class="carousel-inner">
          <?php foreach ($faq as $i => $grp): ?>
            <div class="carousel-item fq <?= $i === 0 ? 'active' : '' ?>">
              <?php foreach ($grp as $f): ?>
                <div><b><?= $e($f[0]) ?></b><span><?= $e($f[1]) ?></span></div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <?php nq_ind('faqCar', count($faq)); ?>
      </div>
    </div>
  </section>

  <!-- TESTIMONI -->
  <section class="a-testi panel">
    <div class="pt">Kata pelanggan kami</div>
    <div class="fill">
      <div id="testiCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="7000" data-pause="false">
        <div class="carousel-inner">
          <?php foreach ($testi as $i => $t): ?>
            <div class="carousel-item tc <?= $i === 0 ? 'active' : '' ?>">
              <div class="st"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p>“<?= $e($t[0]) ?>”</p>
              <small><?= $e($t[1]) ?>, <?= $e($t[2]) ?></small>
            </div>
          <?php endforeach; ?>
        </div>
        <?php nq_ind('testiCar', count($testi)); ?>
      </div>
    </div>
  </section>

  <!-- CABANG -->
  <section class="a-cab panel">
    <div class="pt">Jaringan kandang cabang NusaQu <span class="tag"><?= count($cabangInfo) ?> lokasi</span></div>
    <div class="fill">
      <div id="cabangCar" class="carousel slide carousel-fade" data-ride="carousel" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active bl" data-interval="6000">
            <?php foreach ($cabangInfo as $c): ?><div><i class="fas fa-location-dot"></i><?= $e($c[0]) ?></div><?php endforeach; ?>
          </div>
          <?php foreach ($cabangInfo as $c): ?>
            <div class="carousel-item bs" data-interval="4500">
              <div class="ph" style="background-image:url('<?= $img($c[3]) ?>')"></div>
              <div><b><?= $e($c[0]) ?></b><p><?= $e($c[1]) ?></p><em><?= $e($c[2]) ?></em></div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php nq_ind('cabangCar', count($cabangInfo) + 1); ?>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="a-foot">
    <div class="fl">Info pelayanan</div>
    <div class="fm">
      <div class="mt-track">
        <?php for ($k = 0; $k < 2; $k++): ?>
          <div<?= $k ? ' aria-hidden="true"' : '' ?>>Selamat datang di kantor NusaQu — silakan registrasi di meja Pelayanan Tamu<i>•</i>Jaga kebersihan area kantor &amp; kandang<i>•</i>Dilarang memberi makan hewan tanpa pendampingan petugas<i>•</i>Utamakan keselamatan dan kenyamanan bersama<i>•</i></div>
        <?php endfor; ?>
      </div>
    </div>
    <div class="fs">
      <span><i class="fab fa-instagram"></i>@nusaqu.id</span>
      <span><i class="fab fa-whatsapp"></i>0811-1278-888</span>
    </div>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const pad = n => n < 10 ? '0' + n : n;

function tick(){
  const d = new Date(), h = d.getHours();
  document.getElementById('jam').textContent = pad(h) + ':' + pad(d.getMinutes());
  document.getElementById('tanggal').textContent = hari[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
  const badge = document.getElementById('opsBadge');
  if (badge) {
    const isOpen = h >= 8 && h < 17;
    badge.textContent = isOpen ? 'BUKA' : 'TUTUP';
    badge.classList.toggle('closed', !isOpen);
  }
}
tick();
setInterval(tick, 1000);
</script>
</body>
</html>