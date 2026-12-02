<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NusaQu — Customer Information Center</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Source+Sans+3:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>
:root{
  --primary:#ea580c; --primary-dark:#c2410c; --primary-deep:#9a3412;
  --primary-soft:#fff3e8; --navy:#0c2440; --purple:#86198f;
  --yellow:#ffb020; --leaf:#3f9142; --line:#f0e2d4; --muted:#7a7168;
}
html{font-size:min(0.8333vw, 1.4815vh);} /* auto-scale semua ukuran TV */
body{font-family:'Source Sans 3','Segoe UI',sans-serif;background:#f4ede6;color:#241a12;margin:0}
.q{color:var(--primary-deep)}
.em{filter:brightness(0) invert(1)}

/* ============ GRID ============ */
.board{height:100vh;overflow:hidden;display:grid;gap:.625rem;padding:.625rem;
  grid-template-columns:repeat(24,1fr);
  grid-template-rows:auto minmax(0,1.08fr) minmax(0,1fr) minmax(0,1.06fr) auto auto;}
.area-header   {grid-column:1/-1;  grid-row:1}
.area-video    {grid-column:1/9;   grid-row:2/4}
.area-hero     {grid-column:1/9;   grid-row:4}
.area-alur     {grid-column:9/13;  grid-row:2/4}
.area-stok     {grid-column:13/25; grid-row:2}
.area-scanpromo{grid-column:13/25; grid-row:3;display:flex;gap:.625rem;align-items:stretch;min-height:0}
.area-prog     {grid-column:9/17;  grid-row:4}
.area-faq      {grid-column:17/25; grid-row:4}
.area-bottom   {grid-column:1/-1;  grid-row:5}
.area-footer   {grid-column:1/-1;  grid-row:6}

.panel{background:#fff;border:1px solid var(--line);border-radius:.5rem;overflow:hidden;display:flex;flex-direction:column;min-height:0}
.panel-head{padding:.5rem .75rem;color:#fff;font-weight:800;letter-spacing:.08em;text-align:center;font-size:.92rem;text-transform:uppercase}
.head-primary{background:var(--primary)} .head-navy{background:var(--navy)} .head-purple{background:var(--purple)}
.carousel,.carousel-inner,.carousel-item{height:100%}

/* Indikator terlihat di semua carousel */
.carousel-indicators{margin-bottom:.4rem;z-index:6}
.carousel-indicators li{width:.55rem;height:.55rem;margin:0 .22rem;border-width:0;border-radius:50%;
  background:#d8c2ae;box-shadow:0 0 0 1px rgba(0,0,0,.15);opacity:1;transition:.3s}
.carousel-indicators .active{background:var(--primary);width:1rem;border-radius:.5rem;box-shadow:0 0 0 1px rgba(0,0,0,.2)}

/* ============ HEADER ============ */
.area-header{background:#fff;border:1px solid var(--line);border-radius:.5rem;display:flex;align-items:stretch;overflow:hidden}
.h-cell{display:flex;align-items:center;padding:.625rem 1.125rem}
.divider{border-left:1px solid var(--line)}
.title-cell{justify-content:center;text-align:center}
.title-main{font-family:Oswald;font-size:2rem;font-weight:700;color:var(--primary-deep);margin:0;letter-spacing:.02em}
.time-ic{font-size:2rem;color:#241a12}
.time{font-family:Oswald;font-size:1.9rem;font-weight:700;line-height:1}
.qr-sm{width:4rem;height:4rem}
.qr-label{color:var(--primary-deep);font-size:.9rem;line-height:1.1}

/* ============ VIDEO ============ */
.area-video{border-radius:.5rem;overflow:hidden;position:relative;color:#fff;
  background-image:linear-gradient(rgba(0,0,0,.1),rgba(0,0,0,.4)),url('images/kandang.jpg'),linear-gradient(140deg,#8a5a34,#5d3c22 60%,#3f2814);
  background-size:cover,cover,cover;background-position:center}
.badge-video{position:absolute;top:.75rem;left:.75rem;background:var(--primary);padding:.375rem .875rem;border-radius:.25rem;font-weight:800;font-size:.78rem;letter-spacing:.06em;z-index:2}
.play-btn{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:5.5rem;height:5.5rem;border:3px solid #fff;border-radius:50%;background:rgba(0,0,0,.25);display:flex;align-items:center;justify-content:center;cursor:pointer;z-index:2}
.play-btn i{font-size:1.9rem;color:#fff;margin-left:.3rem}
.video-caption{position:absolute;left:1rem;bottom:.875rem;font-size:.95rem;font-weight:600}

/* ============ HERO ============ */
.area-hero{border-radius:.5rem;overflow:hidden;position:relative;color:#fff}
.hero-slide{background-size:cover,cover,cover;background-position:center}
.bg-a{background-image:linear-gradient(rgba(20,10,4,.6),rgba(20,10,4,.35)),url('images/farm.jpg'),linear-gradient(150deg,#8a4a16 0%,#5b3413 55%,#3a2210 100%)}
.bg-b{background-image:linear-gradient(rgba(20,10,4,.6),rgba(20,10,4,.35)),url('images/kandang2.jpg'),linear-gradient(150deg,#a4562a,#6d3a1a 60%,#42210d)}
.bg-c{background-image:linear-gradient(rgba(20,10,4,.55),rgba(20,10,4,.35)),url('images/promo.jpg'),linear-gradient(150deg,var(--primary),var(--primary-deep))}
.hero-title{font-family:Oswald;font-weight:700;font-size:1.8rem;line-height:1.15}
.text-yellow{color:var(--yellow)}
.hero-left{border-right:2px solid rgba(255,255,255,.3)}
.hero-text{font-size:.95rem}
.hero-quote{font-size:.88rem;font-weight:600}
.hero-quote .qmark{color:var(--yellow);font-weight:900}
.mini-logo{font-weight:900;color:#ffd9b0} .mini-logo .q{color:var(--yellow)}
.hero-chip{display:inline-block;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.35);border-radius:2rem;padding:.2rem .7rem;margin:.15rem .25rem .15rem 0;font-size:.8rem;font-weight:700}

/* Tinggi carousel mengikuti kotak panel */
.alur-v { height: 430px; }   /* sesuaikan dengan tinggi kotak kamu */
#productCarousel,
#productCarousel .carousel-inner,
#productCarousel .carousel-item { height: 100%; }

/* Foto penuh satu kotak */
.product-fill {
    position: relative;
    height: 100%;
    border-radius: 15px;
    overflow: hidden;
}
.product-foto {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    object-fit: cover;   /* foto besar memenuhi kotak, tidak gepeng */
}

/* Overlay gradasi supaya tulisan terbaca */
.product-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 10px;
    background: linear-gradient(180deg,
                rgba(0,0,0,.65) 0%,
                rgba(0,0,0,.25) 30%,
                rgba(0,0,0,0) 55%,
                rgba(0,0,0,.55) 100%);
}

/* Tulisan di bagian atas foto */
.product-top  { color: #fff; text-align: left; }
.product-nama { font-size: 14px; font-weight: 700; text-shadow: 0 1px 3px rgba(0,0,0,.7); }
.product-bobot{ font-size: 12px; text-shadow: 0 1px 3px rgba(0,0,0,.7); }
.product-harga{
    display: inline-block;
    margin-top: 4px;
    background: #e02020;      /* merah seperti semula */
    color: #fff;
    font-weight: 700;
    font-size: 14px;
    padding: 2px 10px;
    border-radius: 10px;
}

/* Thumbnail + mitra di bawah foto */
.thumb-group img {
    width: 46px; height: 46px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #fff;
    margin-right: 6px;
}
.mitra-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    padding: 3px 8px;
    background: #FFFACD;
    border-radius: 10px;
    font-size: 12px;
    color: #000;
    text-decoration: none;
}
.mitra-badge img {
    width: 20px; height: 20px;
    border-radius: 50%;
    object-fit: cover;
}

.area-video .video-frame {
  position: relative;
  width: 100%;
  aspect-ratio: 16 / 9;
  overflow: hidden;
  border-radius: 16px; /* sesuaikan dengan desain kamu */
}

.area-video .video-frame iframe {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border: 0;
}

/* ============ STOK MINIMALIS (ANGKA PALING MENONJOL) ============ */
.stok-carousel{flex:1;min-height:0}
.stok-carousel .carousel-item.active,
.stok-carousel .carousel-item-next,
.stok-carousel .carousel-item-prev{display:flex;flex-direction:column}
.stok-slide-label{display:flex;align-items:center;gap:.5rem;padding:.55rem .9rem 0;
  font-weight:800;font-size:.82rem;letter-spacing:.06em;color:var(--primary-deep);flex:0 0 auto}
.stok-slide-label i{color:var(--primary)}
.stok-slide-label .lbl-chip{margin-left:auto;background:var(--primary-soft);border:1px solid #f3d9c4;
  border-radius:2rem;padding:.1rem .6rem;font-size:.62rem;color:var(--primary-deep)}
.stok-carousel .stok-grid{flex:1;min-height:0;padding-top:.5rem}
.stok-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:.625rem;padding:.75rem}

/* Kartu bersih: tanpa ikon, angka jadi bintang utama */
.stok-card{background:#fff;border:1px solid var(--line);border-top:.3rem solid var(--primary);
  border-radius:.5rem;display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:.6rem .4rem;min-height:0;box-shadow:0 1px 2px rgba(0,0,0,.04)}
.stok-card.t-eko{border-top-color:#d9a441}
.stok-card.t-med{border-top-color:var(--primary)}
.stok-card.t-prem{border-top-color:var(--primary-deep)}

.stok-label{font-size:.66rem;font-weight:800;letter-spacing:.12em;color:var(--muted);text-transform:uppercase}
.stok-num{font-family:Oswald;font-size:3rem;font-weight:700;color:var(--primary-deep);line-height:1;
  margin:.45rem 0 .3rem;display:flex;align-items:baseline;gap:.35rem;justify-content:center}
.stok-num .unit{font-size:1.05rem;font-weight:800;color:var(--primary);letter-spacing:.04em} /* "ekor" ikut menonjol */
.stok-range{font-size:.64rem;color:var(--muted);font-weight:700;background:var(--primary-soft);
  border-radius:2rem;padding:.12rem .55rem}

/* ============ ALUR + JAM OPERASIONAL ============ */
.alur-v{flex:1;display:flex;flex-direction:column;justify-content:space-evenly;padding:.4rem .9rem 0;min-height:0}

.ops{background:var(--primary);border-radius:.5rem;color:#fff;display:flex;align-items:center;gap:.6rem;padding:.5rem .9rem;margin:.5rem .75rem .75rem}
.ops i{font-size:1.5rem}
.ops-label{font-size:.68rem;letter-spacing:.14em;font-weight:800;opacity:.92}
.ops-time{font-family:Oswald;font-size:1.15rem;font-weight:700}

/* ============ SCAN QR + PROMO ============ */
.scan-panel{flex:0 0 47%} .promo-panel{flex:1}
.scan-carousel{flex:1;min-height:0}
/* Slide 1: kolom rapi tanpa mockup HP, anti-tabrakan */
.scan-body-col{gap:.35rem;padding:.5rem .9rem 1.1rem;justify-content:center;overflow:hidden}
.scan-note{margin:0;font-size:.7rem}
.scan-title{font-weight:800;font-size:.95rem;margin:0}
.scan-title span{display:block;font-weight:600;font-size:.8rem}
.scan-list{gap:.3rem}
.scan-list li{font-size:.8rem}
.scan-tip{margin:0;font-size:.72rem;padding:.4rem .6rem}
.gift-ic{font-size:2.4rem;color:var(--primary)}
.gift-title{font-family:Oswald;font-weight:700;color:var(--primary-deep);font-size:1.25rem;margin-top:.3rem}
.gift-text{font-size:.85rem;font-weight:600;margin:.3rem 0 .5rem}
.gift-qr{background:#fff;border:2px dashed var(--primary);border-radius:.5rem;padding:.35rem;display:inline-block}
.gift-qr img{width:5.25rem;height:5.25rem;display:block}
.promo-carousel{flex:1;min-height:0}
.promo-card{border-radius:.5rem;padding:1rem;height:100%;display:flex;flex-direction:column;justify-content:space-between}
.promo-ongkir{background:#f3e9f7}
.promo-title{color:var(--purple);font-family:Oswald;font-weight:700;font-size:1.35rem;line-height:1.15}
.promo-truck{color:var(--purple);font-size:2.6rem}
.promo-tabungan{background:var(--primary-soft)}
.promo-sub{color:var(--primary);font-weight:800;font-size:.95rem}
.promo-price{font-family:Oswald;color:var(--primary);font-weight:700;font-size:1.45rem;line-height:1.1}
.per{font-size:.85rem;font-weight:600;color:var(--primary)}
.jar{width:3.875rem;height:4.625rem;border:3px solid #b98a4a;border-radius:.625rem;background:linear-gradient(to top,#d9a441 0 55%,#fff 55%);position:relative}
.jar .sprout{position:absolute;top:-1.5rem;left:50%;transform:translateX(-50%);font-size:1.3rem}

/* ============ PROGRAM / PRODUK ============ */
.prog-body{flex:1;min-height:0}
.prog-slide{display:flex;gap:.5rem;padding:.6rem .7rem .9rem;height:100%}
.prog-card{flex:1;background:var(--primary-soft);border:1px solid #f3d9c4;border-radius:.5rem;display:flex;flex-direction:column;align-items:center;text-align:center;padding:.6rem .4rem;min-width:0}
.prog-ic{width:2.6rem;height:2.6rem;flex:0 0 2.6rem;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.15rem}
.prog-name{font-weight:800;font-size:.8rem;margin-top:.4rem;line-height:1.15}
.prog-desc{font-size:.68rem;color:var(--muted);margin-top:.2rem}

/* ============ FAQ ============ */
.faq-wrap{flex:1;position:relative;min-height:0;
  background-image:linear-gradient(90deg,#fff 55%,rgba(255,255,255,.1)),url('images/sapi-faq.jpg'),linear-gradient(120deg,#fff 60%,#d8a06a 85%,#96683c);
  background-size:cover,cover,cover;background-position:center,right,center}
.faq-item{display:flex;padding:.625rem 1.125rem 0;max-width:75%}
.q-ic{width:1.625rem;height:1.625rem;flex:0 0 1.625rem;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;margin-right:.625rem;margin-top:.125rem}
.faq-q{font-weight:800;font-size:.95rem}
.faq-a{font-size:.82rem;color:var(--muted)}

/* ============ BAWAH ============ */
.area-bottom{background:#fff;border:1px solid var(--line);border-radius:.5rem;display:flex;gap:1.125rem;padding:.875rem 1.125rem;align-items:stretch}
.bottom-title{color:var(--primary);font-weight:800;font-size:.85rem;letter-spacing:.06em;margin-bottom:.5rem}
.testi-wrap{flex:0 0 28%;display:flex;flex-direction:column}
.testi-wrap .carousel{flex:1}
.testi-card{border:1px solid var(--line);border-radius:.5rem;padding:.625rem;gap:.75rem;height:100%}
.testi-photo{width:5.25rem;flex:0 0 5.25rem;border-radius:.375rem;background:linear-gradient(140deg,#e8a06a,#a4562a);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.8rem}
.stars i{color:var(--yellow);font-size:.85rem}
.testi-text{font-size:.8rem;margin:.25rem 0}
.testi-name{font-size:.8rem;font-weight:700}
.gallery{flex:1;min-width:0}
.thumb{flex:1;border-radius:.5rem;background:linear-gradient(140deg,#a9825a,#6d4c33) center/cover;display:flex;align-items:center;justify-content:center;font-size:2.4rem;overflow:hidden;margin-right:.75rem}
.thumb:last-child{margin-right:0}
/* Kandang cabang */
.branch-wrap{flex:0 0 34%;display:flex;flex-direction:column;min-width:0}
.branch-wrap .carousel{flex:1;min-height:0}
.branch-grid{display:grid;grid-template-columns:1fr 1fr;gap:.35rem .5rem;height:100%;align-content:space-evenly;padding:0 .25rem .9rem}
.branch-pill{display:flex;align-items:center;gap:.45rem;font-weight:700;font-size:.72rem;background:var(--primary-soft);
  border:1px solid #f3d9c4;border-radius:2rem;padding:.2rem .7rem;white-space:nowrap;overflow:hidden}
.branch-pill i{color:var(--primary);font-size:.7rem}
.branch-pill.active{background:var(--primary);border-color:var(--primary);color:#fff}
.branch-pill.active i{color:#fff}
.branch-slide{display:flex;gap:.7rem;height:100%;padding:0 .25rem .9rem}
.branch-photo{width:9.5rem;flex:0 0 9.5rem;border-radius:.5rem;background:linear-gradient(140deg,#a9825a,#6d4c33) center/cover;display:flex;align-items:center;justify-content:center;font-size:2.2rem;color:#fff}
.branch-name{font-family:Oswald;font-weight:700;font-size:1.05rem;color:var(--primary-deep);line-height:1.1}
.branch-desc{font-size:.76rem;color:var(--muted);margin-top:.2rem}
.branch-chip{display:inline-block;background:var(--primary-soft);border:1px solid #f3d9c4;color:var(--primary-deep);border-radius:2rem;padding:.1rem .6rem;font-size:.65rem;font-weight:800;margin-top:.35rem}

/* ============ FOOTER MARQUEE ============ */
.area-footer{background:var(--primary-dark);color:#fff;border-radius:.5rem;display:flex;align-items:center;overflow:hidden;min-height:3.25rem}
.foot-label{background:var(--primary-deep);display:flex;align-items:center;gap:.625rem;padding:.875rem 2.125rem .875rem 1.125rem;font-weight:800;letter-spacing:.08em;
  clip-path:polygon(0 0,calc(100% - 1rem) 0,100% 50%,calc(100% - 1rem) 100%,0 100%)}
.foot-marquee{flex:1;overflow:hidden;display:flex;align-items:center;
  -webkit-mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent);
          mask-image:linear-gradient(90deg,transparent,#000 5%,#000 95%,transparent)}
.marquee-track{display:flex;align-items:center;white-space:nowrap;animation:marquee 30s linear infinite;will-change:transform}
.marquee-content{font-size:.9rem;font-weight:600}
.marquee-content i{font-style:normal;margin:0 1.25rem;opacity:.55}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
.foot-soc{display:flex;gap:1.125rem;padding:0 1.125rem;font-weight:700;font-size:.9rem;white-space:nowrap}
.ig{color:#ffd3e0} .wa{color:#d9f7d0}

/* ============ FALLBACK LAYAR KECIL ============ */
@media (max-width:991.98px){
  html{font-size:16px} body{overflow:auto}
  .board{height:auto;overflow:visible;display:flex;flex-direction:column}
  .area-hero{min-height:14rem} .area-video{min-height:20rem}
  .area-scanpromo,.area-bottom{flex-direction:column}
  .stok-grid{grid-template-columns:repeat(2,1fr)}
  .prog-slide,.branch-slide{flex-direction:column}
  .branch-photo{width:100%;height:9rem}
  .branch-grid{grid-template-columns:1fr}
  .faq-item{max-width:100%}
  .carousel,.carousel-inner,.carousel-item{height:auto}
  .stok-carousel .carousel-item{display:flex;flex-direction:column}
  .hero-slide{min-height:14rem}
  .hero-compact{flex-direction:column;align-items:flex-start!important}
  .hero-left{border-right:0}
}
@media (min-width:992px){ body{overflow:hidden} }
</style>
</head>
<body>
<div class="board">

  <!-- ================= HEADER ================= -->
  <header class="area-header">
    <div class="h-cell">
      <div>
        <div><img src="<?= base_url('assets/img/nusaqu.png') ?>" width="100" alt="1"></div>
      </div>
    </div>
    <div class="h-cell flex-fill title-cell">
      <div class="w-100">
        <h1 class="title-main">CUSTOMER INFORMATION CENTER</h1>
        <!-- Ganti nama cabang sesuai lokasi display -->
    
      </div>
    </div>
    <div class="h-cell divider">
      <i class="far fa-clock time-ic"></i>
      <div class="ml-2">
        <div class="time" id="jam">13:30</div>
        <small class="d-block text-muted" id="tanggal">Selasa, 4 Agustus 2026</small>
      </div>
    </div>
    <div class="h-cell divider">
      <img class="qr-sm" src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=https://nusaqu.id/katalog" alt="QR Katalog">
      <div class="ml-2"><small class="text-muted d-block">SCAN UNTUK</small><b class="qr-label">KATALOG<br>LENGKAP</b></div>
    </div>
  </header>

 <!-- ================= VIDEO ================= -->
<section class="area-video">
  <span class="badge-video">VIDEO KANDANG</span>

  <div class="video-frame">
    <iframe
      class="video-youtube"
      src="https://www.youtube.com/embed/-ZgSrq7QlEA?autoplay=1&mute=1&loop=1&playlist=-ZgSrq7QlEA&controls=0&rel=0&modestbranding=1&playsinline=1&iv_load_policy=3"
      title="Video Kandang"
      frameborder="0"
      allow="autoplay; encrypted-media; picture-in-picture"
      allowfullscreen>
    </iframe>
  </div>

  <div class="video-caption">Perawatan terbaik untuk<br>hewan qurban pilihan Anda</div>
</section>


  <!-- ================= HERO CAROUSEL ================= -->
  <section class="area-hero">
    <div id="heroCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6000" data-pause="false">
      <div class="carousel-inner">
        <div class="carousel-item active hero-slide bg-a">
          <div class="d-flex h-100 p-3 align-items-center hero-compact">
            <div class="hero-left pr-3 mr-3"><h2 class="hero-title">SELAMAT DATANG<br><span class="text-yellow">DI NUSA FARM</span></h2></div>
            <div>
              <p class="hero-text m-0">Terima kasih telah berkunjung. Kami siap memberikan pelayanan terbaik untuk Anda.</p>
              <div class="hero-quote mt-2"><span class="qmark">“</span>Qurban mudah, amanah &amp; berkesan bersama <span class="mini-logo">nusa<span class="q">Q</span>u</span></div>
            </div>
          </div>
        </div>
        <div class="carousel-item hero-slide bg-b">
          <div class="d-flex h-100 p-3 align-items-center hero-compact">
            <div class="hero-left pr-3 mr-3"><h2 class="hero-title">PILIH LANGSUNG<br><span class="text-yellow">DI KANDANG</span></h2></div>
            <div>
              <span class="hero-chip"><i class="fas fa-check"></i> Sehat &amp; sesuai syariah</span>
              <span class="hero-chip"><i class="fas fa-check"></i> Timbangan akurat</span>
              <span class="hero-chip"><i class="fas fa-check"></i> Dokumen resmi</span>
            </div>
          </div>
        </div>
        <div class="carousel-item hero-slide bg-c">
          <div class="d-flex h-100 p-3 align-items-center hero-compact">
            <div class="hero-left pr-3 mr-3"><h2 class="hero-title">GRATIS ONGKIR<br><span class="text-yellow">JABODETABEK</span></h2></div>
            <div><p class="hero-text m-0">Hewan qurban dikirim sampai tujuan dengan aman dan tepat waktu.</p><i class="fas fa-truck-fast fa-2x text-yellow mt-2"></i></div>
          </div>
        </div>
      </div>
      <ol class="carousel-indicators">
        <li data-target="#heroCar" data-slide-to="0" class="active"></li>
        <li data-target="#heroCar" data-slide-to="1"></li>
        <li data-target="#heroCar" data-slide-to="2"></li>
      </ol>
    </div>
  </section>

  <!-- ================= ALUR + JAM OPERASIONAL ================= -->
  <section class="area-alur panel">
    <div class="panel-head head-navy">Katalog</div>
    <div class="alur-v">
       <div id="productCarousel" class="carousel slide" data-ride="carousel" data-interval="6000">
           
        </div>

    </div>
    <div class="ops">
      <i class="far fa-clock"></i>
      <div><small class="ops-label d-block">JAM OPERASIONAL</small><div class="ops-time">08.00 – 17.00 WIB</div></div>
    </div>
  </section>

  <!-- ================= STOK CAROUSEL (TOTAL → PER CABANG) ================= -->
<section class="area-stok panel">
  <div class="panel-head head-primary">STOK HARI INI</div>
  <div id="stokCar" class="carousel slide stok-carousel" data-ride="carousel" data-pause="false">
    <div class="carousel-inner">

      <!-- SLIDE TOTAL -->
      <div class="carousel-item active" data-interval="6000">
        <div class="stok-slide-label"><i class="fas fa-warehouse"></i> TOTAL SELURUH CABANG <span class="lbl-chip">UPDATE HARIAN</span></div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['all'][3] ?><small class="unit">ekor</small></div><small class="stok-range">275 – 500 kg</small></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['all'][2] ?><small class="unit">ekor</small></div><small class="stok-range">525 – 750 kg</small></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['all'][1] ?><small class="unit">ekor</small></div><small class="stok-range">775 – 1000++ kg</small></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['all'][5] ?><small class="unit">ekor</small></div><small class="stok-range">275 – 500 kg</small></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['all'][4] ?><small class="unit">ekor</small></div><small class="stok-range">Domba &amp; Kambing</small></div>
        </div>
      </div>

      <!-- SLIDE PER CABANG -->
      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM TAJURHALANG</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['tajurhalang'][3] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['tajurhalang'][2] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['tajurhalang'][1] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['tajurhalang'][5] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['tajurhalang'][4] ?><small class="unit">ekor</small></div></div>
        </div>
      </div>

      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM CISEENG</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['ciseeng'][3] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['ciseeng'][2] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['ciseeng'][1] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['ciseeng'][5] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['ciseeng'][4] ?><small class="unit">ekor</small></div></div>
        </div>
      </div>

      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM BEKASI</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['bekasi'][3] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['bekasi'][2] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['bekasi'][1] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['bekasi'][5] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['bekasi'][4] ?><small class="unit">ekor</small></div></div>
        </div>
      </div>

      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM SASAK PANJANG</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['sasak'][3] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['sasak'][2] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['sasak'][1] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['sasak'][5] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['sasak'][4] ?><small class="unit">ekor</small></div></div>
        </div>
      </div>

      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM JAMPANG</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['jampang'][3] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['jampang'][2] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['jampang'][1] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['jampang'][5] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['jampang'][4] ?><small class="unit">ekor</small></div></div>
        </div>
      </div>

      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM DEPOK</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num">-<small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num">-<small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num">-<small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num">-<small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num">-<small class="unit">ekor</small></div></div>
        </div>
      </div>

      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM BANDUNG</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['bandung'][3] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['bandung'][2] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['bandung'][1] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['bandung'][5] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['bandung'][4] ?><small class="unit">ekor</small></div></div>
        </div>
      </div>

      <div class="carousel-item" data-interval="4500">
        <div class="stok-slide-label"><i class="fas fa-location-dot"></i> NUSA FARM KLATEN</div>
        <div class="stok-grid">
          <div class="stok-card t-eko"><small class="stok-label">SAPI EKONOMIS</small><div class="stok-num"><?= $stok['klaten'][3] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI MEDIUM</small><div class="stok-num"><?= $stok['klaten'][2] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-prem"><small class="stok-label">SAPI PREMIUM</small><div class="stok-num"><?= $stok['klaten'][1] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-med"><small class="stok-label">SAPI BALI</small><div class="stok-num"><?= $stok['klaten'][5] ?><small class="unit">ekor</small></div></div>
          <div class="stok-card t-eko"><small class="stok-label">DOKA</small><div class="stok-num"><?= $stok['klaten'][4] ?><small class="unit">ekor</small></div></div>
        </div>
      </div>
    </div>

    <ol class="carousel-indicators">
      <li data-target="#stokCar" data-slide-to="0" class="active"></li>
      <li data-target="#stokCar" data-slide-to="1"></li>
      <li data-target="#stokCar" data-slide-to="2"></li>
      <li data-target="#stokCar" data-slide-to="3"></li>
      <li data-target="#stokCar" data-slide-to="4"></li>
      <li data-target="#stokCar" data-slide-to="5"></li>
      <li data-target="#stokCar" data-slide-to="6"></li>
      <li data-target="#stokCar" data-slide-to="7"></li>
      <li data-target="#stokCar" data-slide-to="8"></li>
    </ol>
  </div>
</section>

  <!-- ================= SCAN QR + PROMO ================= -->
  <div class="area-scanpromo">
    <section class="panel scan-panel">
      <div class="panel-head head-primary">CARA SCAN QR</div>
      <div id="scanCar" class="carousel slide scan-carousel" data-ride="carousel" data-interval="6000" data-pause="false">
        <div class="carousel-inner">
         <div class="carousel-item active">

            <div class="scan-body d-flex flex-column align-items-center justify-content-center text-center">
              <i class="fas fa-qrcode scan-ic"></i>
              <div class="scan-title">SCAN QR CODE</div>
              <p class="scan-text m-0">Scan QR Code ini untuk melihat katalog lengkap<br>produk &amp; program NusaQu.</p>
              <div class="scan-qr mt-2"><img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=https://nusaqu.id/katalog" alt="QR Katalog"></div>
            </div>
          
        </div>
          <div class="carousel-item">
            <div class="scan-body d-flex flex-column align-items-center justify-content-center text-center">
              <i class="fas fa-gift gift-ic"></i>
              <div class="gift-title">HADIAH MENARIK MENANTI!</div>
              <p class="gift-text m-0">Tunjukkan QR Code ini kepada pelayan tamu<br>&amp; dapatkan hadiah menarik dari NusaQu.</p>
              <div class="gift-qr mt-2"><img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=https://nusaqu.id/hadiah" alt="QR Hadiah"></div>
            </div>
          </div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#scanCar" data-slide-to="0" class="active"></li>
          <li data-target="#scanCar" data-slide-to="1"></li>
        </ol>
      </div>
    </section>

    <section class="panel promo-panel">
      <div class="panel-head head-purple">PROMO MENARIK</div>
      <div id="promoCar" class="carousel slide promo-carousel" data-ride="carousel" data-interval="5000" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active"><div class="promo-card promo-ongkir m-2">
            <div class="row">
              <div class="col">
                <div class="promo-title">FREE ONGKIR<br>JABODETABEK</div>
                
                <small class="text-muted">S&amp;K Berlaku</small>
              </div>
              <div class="col">
                <div class="promo-title">FREE ONGKIR<br>Bandung Raya</div>
                
                <small class="text-muted">S&amp;K Berlaku</small>
              </div>
              <div class="col">
                <div class="promo-title">FREE ONGKIR<br>Solo Raya</div>
                
                <small class="text-muted">S&amp;K Berlaku</small>
              </div>
            </div>
            
          </div></div>
          <div class="carousel-item"><div class="promo-card promo-tabungan m-2">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <div class="promo-sub">TABUNGAN QURBAN</div>
                <small class="text-muted">DP Hanya</small>
                <div class="promo-price">Rp1.000.000</div>
                <small class="text-muted d-block mt-1">Qurban lebih mudah bersama <b>nusa<span class="q">Q</span>u</b></small>
              </div>
              <div class="jar"><span class="sprout">🌱</span></div>
            </div>
          </div></div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#promoCar" data-slide-to="0" class="active"></li>
          <li data-target="#promoCar" data-slide-to="1"></li>
        </ol>
      </div>
    </section>
  </div>

  <!-- ================= PROGRAM / PRODUK ================= -->
  <section class="area-prog panel">
    <div class="panel-head head-navy">PROGRAM / PRODUK NUSAQU</div>
    <div id="progCar" class="carousel slide prog-body" data-ride="carousel" data-interval="7000" data-pause="false">
      <div class="carousel-inner">
        <div class="carousel-item active"><div class="prog-slide">
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-piggy-bank"></i></div><div class="prog-name">TABUNGAN QURBAN</div><div class="prog-desc">Menabung ringan tiap bulan, qurban tanpa terasa.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-handshake"></i></div><div class="prog-name">KEMITRAAN TERNAK</div><div class="prog-desc">Budidaya bersama dengan bagi hasil yang adil.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-store"></i></div><div class="prog-name">PROGRAM RESELLER</div><div class="prog-desc">Jual hewan qurban dengan dukungan penuh NusaQu.</div></div>
        </div></div>
        <div class="carousel-item"><div class="prog-slide">
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-bolt"></i></div><div class="prog-name">QURBAN PRAKTIS</div><div class="prog-desc">Pesan, bayar, kirim — semua diurus sampai beres.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-graduation-cap"></i></div><div class="prog-name">INTENSIVE LIVESTOCK BOOTCAMP</div><div class="prog-desc">Pelatihan intensif manajemen peternakan &amp; qurban.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-mosque"></i></div><div class="prog-name">MASQUDE</div><div class="prog-desc">Program qurban terpadu untuk masjid &amp; komunitas.</div></div>
        </div></div>
        <div class="carousel-item"><div class="prog-slide">
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-stethoscope"></i></div><div class="prog-name">LAYANAN KESEHATAN</div><div class="prog-desc">Pemeriksaan &amp; perawatan kesehatan hewan oleh ahlinya.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-seedling"></i></div><div class="prog-name">PAKAN TERNAK</div><div class="prog-desc">Pakan berkualitas untuk pertumbuhan optimal.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-leaf"></i></div><div class="prog-name">PUPUK ORGANIK</div><div class="prog-desc">Pupuk organik dari olahan limbah kandang.</div></div>
        </div></div>
      </div>
      <ol class="carousel-indicators">
        <li data-target="#progCar" data-slide-to="0" class="active"></li>
        <li data-target="#progCar" data-slide-to="1"></li>
        <li data-target="#progCar" data-slide-to="2"></li>
      </ol>
    </div>
  </section>

  <!-- ================= FAQ ================= -->
  <section class="area-faq panel">
    <div class="panel-head head-primary">PERTANYAAN YANG SERING DITANYAKAN</div>
    <div class="faq-wrap">
      <div id="faqCar" class="carousel slide" data-ride="carousel" data-interval="8000" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="faq-item"><span class="q-ic"><i class="fas fa-question"></i></span>
              <div><div class="faq-q">Apakah sapi bisa dicicil?</div><div class="faq-a">Bisa, melalui Program Tabungan Qurban dengan proses mudah dan amanah.</div></div>
            </div>
            <div class="faq-item"><span class="q-ic"><i class="fas fa-question"></i></span>
              <div><div class="faq-q">Apakah bisa memilih sendiri?</div><div class="faq-a">Bisa. Anda dapat memilih langsung di kandang dengan didampingi oleh tim Sales kami.</div></div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="faq-item"><span class="q-ic"><i class="fas fa-question"></i></span>
              <div><div class="faq-q">Apakah hewan dijamin sehat?</div><div class="faq-a">Ya. Seluruh hewan lolos pemeriksaan kesehatan dan bersertifikat.</div></div>
            </div>
            <div class="faq-item"><span class="q-ic"><i class="fas fa-question"></i></span>
              <div><div class="faq-q">Apakah melayani pengiriman luar kota?</div><div class="faq-a">Ya, gratis ongkir Jabodetabek. Luar kota sesuai kesepakatan dengan tim Sales.</div></div>
            </div>
          </div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#faqCar" data-slide-to="0" class="active"></li>
          <li data-target="#faqCar" data-slide-to="1"></li>
        </ol>
      </div>
    </div>
  </section>

  <!-- ================= BAWAH ================= -->
  <section class="area-bottom">
    <div class="testi-wrap">
      <div class="bottom-title">TESTIMONI PELANGGAN</div>
      <div id="testiCar" class="carousel slide" data-ride="carousel" data-interval="7000" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active"><div class="testi-card d-flex">
            <div class="testi-photo"><i class="fas fa-users"></i></div>
            <div><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p class="testi-text">“Pelayanan memuaskan, hewannya sehat dan sesuai syariah. Terima kasih nusaQu!”</p>
              <div class="testi-name">— Bpk. Ahmad F. <span class="d-block text-muted">Jakarta</span></div></div>
          </div></div>
          <div class="carousel-item"><div class="testi-card d-flex">
            <div class="testi-photo"><i class="fas fa-user"></i></div>
            <div><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p class="testi-text">“Timbangannya transparan, dokumen lengkap. Sangat recommended!”</p>
              <div class="testi-name">— Ibu Siti Rahma <span class="d-block text-muted">Bogor</span></div></div>
          </div></div>
          <div class="carousel-item"><div class="testi-card d-flex">
            <div class="testi-photo"><i class="fas fa-user"></i></div>
            <div><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p class="testi-text">“Pengiriman tepat waktu, sapi sampai dalam kondisi prima.”</p>
              <div class="testi-name">— Bpk. Dedi K. <span class="d-block text-muted">Depok</span></div></div>
          </div></div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#testiCar" data-slide-to="0" class="active"></li>
          <li data-target="#testiCar" data-slide-to="1"></li>
          <li data-target="#testiCar" data-slide-to="2"></li>
        </ol>
      </div>
    </div>

    <div class="gallery">
      <div id="galCar" class="carousel slide h-100" data-ride="carousel" data-interval="5000" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active"><div class="d-flex h-100">
            <div class="thumb" style="background-image:url('assets/img/fotoinfo1.png')"></div>
            <div class="thumb" style="background-image:url('assets/img/fotoinfo8.png')"></div>
            <div class="thumb" style="background-image:url('assets/img/fotoinfo3.jpg')"></div>
          </div></div>
          <div class="carousel-item"><div class="d-flex h-100">
            <div class="thumb" style="background-image:url('assets/img/fotoinfo7.png')"></div>
            <div class="thumb" style="background-image:url('assets/img/fotoinfo5.png')"></div>
            <div class="thumb" style="background-image:url('assets/img/fotoinfo6.png')"></div>
          </div></div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#galCar" data-slide-to="0" class="active"></li>
          <li data-target="#galCar" data-slide-to="1"></li>
        </ol>
      </div>
    </div>

    <div class="branch-wrap">
      <div class="bottom-title">KANDANG CABANG NUSAQU</div>
      <div id="cabangCar" class="carousel slide" data-ride="carousel" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active" data-interval="6000">
            <div class="branch-grid">
              <div class="branch-pill active"><i class="fas fa-location-dot"></i> Nusa Farm Tajurhalang</div>
              <div class="branch-pill"><i class="fas fa-location-dot"></i> Nusa Farm Ciseeng</div>
              <div class="branch-pill"><i class="fas fa-location-dot"></i> Nusa Farm Bekasi</div>
              <div class="branch-pill"><i class="fas fa-location-dot"></i> Nusa Farm Sasak Panjang</div>
              <div class="branch-pill"><i class="fas fa-location-dot"></i> Nusa Farm Jampang</div>
              <div class="branch-pill"><i class="fas fa-location-dot"></i> Nusa Farm Depok</div>
              <div class="branch-pill"><i class="fas fa-location-dot"></i> Nusa Farm Bandung</div>
              <div class="branch-pill"><i class="fas fa-location-dot"></i> Nusa Farm Klaten</div>
            </div>
          </div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-tajurhalang.jpg')">🐄</div>
            <div><div class="branch-name">NUSA FARM TAJURHALANG</div><div class="branch-desc">Kandang utama &amp; pusat pelayanan pelanggan NusaQu.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-ciseeng.jpg')">🐄</div>
            <div><div class="branch-name">NUSA FARM CISEENG</div><div class="branch-desc">Sentra sapi qurban berkualitas dengan perawatan terbaik.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-bekasi.jpg')">🐄</div>
            <div><div class="branch-name">NUSA FARM BEKASI</div><div class="branch-desc">Melayani kebutuhan qurban wilayah Bekasi &amp; sekitarnya.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bekasi</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-sasakpanjang.jpg')">🐑</div>
            <div><div class="branch-name">NUSA FARM SASAK PANJANG</div><div class="branch-desc">Kandang domba &amp; kambing unggulan.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-jampang.jpg')">🐄</div>
            <div><div class="branch-name">NUSA FARM JAMPANG</div><div class="branch-desc">Pusat penggemukan sapi dengan pakan organik.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-depok.jpg')">🐐</div>
            <div><div class="branch-name">NUSA FARM DEPOK</div><div class="branch-desc">Pilihan hewan qurban terdekat untuk warga Depok.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Depok</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-bandung.jpg')">🐄</div>
            <div><div class="branch-name">NUSA FARM BANDUNG</div><div class="branch-desc">Melayani qurban wilayah Bandung Raya.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bandung</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('images/cabang-klaten.jpg')">🐄</div>
            <div><div class="branch-name">NUSA FARM KLATEN</div><div class="branch-desc">Sentra sapi Jawa Tengah untuk qurban premium.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Klaten</span></div>
          </div></div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#cabangCar" data-slide-to="0" class="active"></li>
          <li data-target="#cabangCar" data-slide-to="1"></li>
          <li data-target="#cabangCar" data-slide-to="2"></li>
          <li data-target="#cabangCar" data-slide-to="3"></li>
          <li data-target="#cabangCar" data-slide-to="4"></li>
          <li data-target="#cabangCar" data-slide-to="5"></li>
          <li data-target="#cabangCar" data-slide-to="6"></li>
          <li data-target="#cabangCar" data-slide-to="7"></li>
          <li data-target="#cabangCar" data-slide-to="8"></li>
        </ol>
      </div>
    </div>
  </section>

  <!-- ================= FOOTER MARQUEE ================= -->
  <footer class="area-footer">
    <div class="foot-label"><i class="fas fa-bullhorn"></i> PENGUMUMAN</div>
    <div class="foot-marquee">
      <div class="marquee-track">
        <div class="marquee-content">Jaga kebersihan kandang <i>|</i> Dilarang memberi makan hewan tanpa izin <i>|</i> Utamakan keselamatan dan kenyamanan bersama <i>|</i></div>
        <div class="marquee-content" aria-hidden="true">Jaga kebersihan kandang <i>|</i> Dilarang memberi makan hewan tanpa izin <i>|</i> Utamakan keselamatan dan kenyamanan bersama <i>|</i></div>
      </div>
    </div>
    <div class="foot-soc">
      <span><i class="fab fa-instagram ig"></i> @nusaqu.id</span>
      <span><i class="fab fa-whatsapp wa"></i> 0811-1278-888</span>
    </div>
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* Jam & tanggal otomatis mengikuti waktu perangkat masing-masing cabang */
const hari  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const pad = n => n < 10 ? '0' + n : n;
function tick(){
  const d = new Date();
  document.getElementById('jam').textContent = pad(d.getHours()) + ':' + pad(d.getMinutes());
  document.getElementById('tanggal').textContent = hari[d.getDay()] + ', ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
}
tick(); setInterval(tick, 1000);
</script>
</body>
</html>