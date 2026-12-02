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
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
:root{
  --primary:#ea580c;
  --primary-dark:#c2410c;
  --primary-deep:#7c2d12;
  --primary-soft:#fff4ec;
  --primary-tint:#ffedd5;
  --navy:#0f2942;
  --navy-soft:#eef4fa;
  --emerald:#15803d;
  --emerald-deep:#14532d;
  --emerald-soft:#ecfdf3;
  --gold:#f59e0b;
  --bg-canvas:#f4ece4;
  --surface:#ffffff;
  --ink:#1f1610;
  --muted:#6b5e54;
  --line:#eadccf;
  --shadow-sm:0 2px 8px rgba(31,22,16,.05);
  --shadow-md:0 6px 18px rgba(31,22,16,.07);
}

html{font-size:min(0.8333vw, 1.4815vh);} /* Auto-scale proporsional untuk layar TV 16:9 */
*{box-sizing:border-box}
body{
  font-family:'Plus Jakarta Sans','Segoe UI',sans-serif;
  background:radial-gradient(circle at top right,#fbf6f1 0%,var(--bg-canvas) 100%);
  color:var(--ink);
  margin:0;
  -webkit-font-smoothing:antialiased;
}
.q{color:var(--primary)}

/* ============ GRID UTAMA TV ============ */
.board{
  height:100vh;
  overflow:hidden;
  display:grid;
  gap:.625rem;
  padding:.625rem;
  grid-template-columns:repeat(24,1fr);
  grid-template-rows:auto minmax(0,1.08fr) minmax(0,1fr) minmax(0,1.04fr) auto auto;
}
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

.panel{
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:.75rem;
  box-shadow:var(--shadow-sm);
  overflow:hidden;
  display:flex;
  flex-direction:column;
  min-height:0;
}
.panel-head{
  padding:.48rem .85rem;
  color:#fff;
  font-weight:800;
  letter-spacing:.08em;
  font-size:.82rem;
  text-transform:uppercase;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:.45rem;
}
.head-primary{background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%)}
.head-navy{background:linear-gradient(135deg,#163859 0%,var(--navy) 100%)}
.head-emerald{background:linear-gradient(135deg,#16a34a 0%,var(--emerald-deep) 100%)}

.carousel,.carousel-inner,.carousel-item{height:100%}

/* Indikator carousel */
.carousel-indicators{margin-bottom:.38rem;z-index:6}
.carousel-indicators li{
  width:.48rem;height:.48rem;margin:0 .2rem;border-width:0;border-radius:50%;
  background:rgba(124,45,18,.25);opacity:1;transition:all .3s ease;
}
.carousel-indicators .active{
  background:var(--primary);width:1.15rem;border-radius:.5rem;
}
.area-hero .carousel-indicators li{background:rgba(255,255,255,.4)}
.area-hero .carousel-indicators .active{background:#fbbf24}

/* ============ HEADER ============ */
.area-header{
  background:var(--surface);
  border:1px solid var(--line);
  border-radius:.75rem;
  box-shadow:var(--shadow-sm);
  display:flex;
  align-items:stretch;
  overflow:hidden;
}
.h-cell{display:flex;align-items:center;padding:.55rem 1.15rem}
.divider{border-left:1px solid var(--line)}
.brand-box{display:flex;align-items:center;gap:.75rem}
.brand-logo{height:2.85rem;width:auto;object-fit:contain}
.title-cell{justify-content:center;text-align:center;position:relative}
.live-pill{
  display:inline-flex;align-items:center;gap:.38rem;
  background:var(--emerald-soft);color:var(--emerald-deep);
  border:1px solid #bbf7d0;border-radius:2rem;
  padding:.12rem .65rem;font-size:.66rem;font-weight:800;letter-spacing:.06em;
  margin-bottom:.15rem;
}
.live-dot{
  width:.48rem;height:.48rem;border-radius:50%;background:#16a34a;
  box-shadow:0 0 0 0 rgba(22,163,74,.6);animation:pulseDot 1.8s infinite;
}
@keyframes pulseDot{
  0%{box-shadow:0 0 0 0 rgba(22,163,74,.6)}
  70%{box-shadow:0 0 0 .45rem rgba(22,163,74,0)}
  100%{box-shadow:0 0 0 0 rgba(22,163,74,0)}
}
.title-main{
  font-family:'Oswald',sans-serif;
  font-size:1.85rem;font-weight:700;color:var(--navy);
  margin:0;letter-spacing:.03em;line-height:1.05;
}
.title-sub{font-size:.74rem;color:var(--muted);font-weight:600;margin-top:.1rem}

.clock-box{background:linear-gradient(180deg,#fff 0%,#fdf8f3 100%)}
.time-ic{
  width:2.5rem;height:2.5rem;border-radius:.6rem;
  background:var(--primary-soft);color:var(--primary);
  display:flex;align-items:center;justify-content:center;font-size:1.25rem;
}
.time{font-family:'Oswald',sans-serif;font-size:1.85rem;font-weight:700;color:var(--ink);line-height:1;letter-spacing:.02em}
.date-txt{font-size:.72rem;font-weight:700;color:var(--muted);margin-top:.15rem}

.qr-header-box{background:linear-gradient(135deg,var(--primary-soft) 0%,#fff 100%)}
.qr-frame-sm{
  background:#fff;padding:.25rem;border-radius:.45rem;
  border:1.5px solid #fed7aa;box-shadow:var(--shadow-sm);
}
.qr-sm{width:3.4rem;height:3.4rem;display:block}
.qr-tag{font-size:.62rem;font-weight:800;letter-spacing:.08em;color:var(--primary);text-transform:uppercase}
.qr-label{color:var(--navy);font-size:.86rem;font-weight:800;line-height:1.15}

/* ============ VIDEO KANDANG ============ */
.area-video{
  border-radius:.75rem;overflow:hidden;position:relative;color:#fff;
  background:linear-gradient(155deg,#1c120c 0%,#3a2212 60%,#1e130c 100%);
  border:1px solid #3c2618;box-shadow:var(--shadow-md);
  display:flex;flex-direction:column;
}
.badge-video{
  position:absolute;top:.7rem;left:.7rem;
  background:rgba(15,41,66,.88);backdrop-filter:blur(6px);
  border:1px solid rgba(255,255,255,.2);
  padding:.3rem .75rem;border-radius:2rem;
  font-weight:800;font-size:.7rem;letter-spacing:.07em;z-index:3;
  display:inline-flex;align-items:center;gap:.4rem;
}
.badge-video i{color:#fbbf24}
.video-frame{
  position:relative;width:100%;aspect-ratio:16/9;flex:0 0 auto;overflow:hidden;background:#000;
}
.video-frame iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.video-info{
  flex:1;padding:.75rem .95rem;
  display:flex;flex-direction:column;justify-content:center;
  background:linear-gradient(180deg,rgba(28,18,12,.95) 0%,#180f0a 100%);
}
.video-caption{font-size:.95rem;font-weight:800;color:#fff;line-height:1.25;margin-bottom:.45rem}
.video-caption span{color:#fbbf24}
.video-pills{display:flex;flex-wrap:wrap;gap:.35rem}
.v-pill{
  font-size:.68rem;font-weight:700;color:#fde68a;
  background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);
  border-radius:2rem;padding:.18rem .6rem;display:inline-flex;align-items:center;gap:.3rem;
}
.v-pill i{color:#4ade80;font-size:.65rem}

/* ============ HERO CAROUSEL ============ */
.area-hero{border-radius:.75rem;overflow:hidden;position:relative;color:#fff;box-shadow:var(--shadow-md)}
.hero-slide{background-size:cover,cover,cover;background-position:center}
.bg-a{background-image:linear-gradient(115deg,rgba(15,41,66,.92) 0%,rgba(124,45,18,.78) 60%,rgba(234,88,12,.68) 100%),url('<?= base_url("assets/img/fotoinfo1.png") ?>')}
.bg-b{background-image:linear-gradient(115deg,rgba(20,83,45,.92) 0%,rgba(15,41,66,.82) 100%),url('<?= base_url("assets/img/fotoinfo3.jpg") ?>')}
.bg-c{background-image:linear-gradient(115deg,rgba(154,52,18,.94) 0%,rgba(234,88,12,.82) 100%),url('<?= base_url("assets/img/fotoinfo5.png") ?>')}
.hero-title{font-family:'Oswald',sans-serif;font-weight:700;font-size:1.68rem;line-height:1.12;letter-spacing:.02em;margin:0}
.text-yellow{color:#fbbf24}
.hero-left{border-right:2px solid rgba(255,255,255,.25);flex:0 0 auto}
.hero-text{font-size:.86rem;line-height:1.35;color:rgba(255,255,255,.94)}
.hero-quote{font-size:.8rem;font-weight:700;color:#fef3c7}
.hero-quote .qmark{color:#fbbf24;font-weight:900}
.mini-logo{font-weight:900;color:#fff} .mini-logo .q{color:#fbbf24}
.hero-chip{
  display:inline-flex;align-items:center;gap:.35rem;
  background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.3);
  border-radius:2rem;padding:.2rem .65rem;margin:.15rem .2rem .15rem 0;
  font-size:.74rem;font-weight:700;
}
.hero-chip i{color:#4ade80}

/* ============ KATALOG PRODUK + JAM OPERASIONAL ============ */
.alur-v{flex:1;display:flex;flex-direction:column;padding:.65rem .65rem 0;min-height:0}
#productCarousel,#productCarousel .carousel-inner,#productCarousel .carousel-item{height:100%}
.product-fill{
  position:relative;height:100%;border-radius:.65rem;overflow:hidden;
  background:linear-gradient(150deg,#2b1c12 0%,#5c381e 100%);
  border:1px solid var(--line);
}
.product-foto{
  position:absolute;inset:0;width:100%;height:100%;object-fit:cover;
  transition:transform 6s ease;
}
.carousel-item.active .product-foto{transform:scale(1.05)}
.product-overlay{
  position:absolute;inset:0;
  display:flex;flex-direction:column;justify-content:space-between;
  padding:.75rem .75rem 1.65rem;
  background:linear-gradient(180deg,
    rgba(15,23,42,.82) 0%,
    rgba(15,23,42,.28) 38%,
    rgba(15,23,42,.12) 60%,
    rgba(15,23,42,.85) 100%);
}
.product-badge-cat{
  display:inline-block;background:rgba(255,255,255,.18);backdrop-filter:blur(4px);
  border:1px solid rgba(255,255,255,.28);color:#fff;
  font-size:.64rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;
  padding:.15rem .55rem;border-radius:2rem;margin-bottom:.3rem;
}
.product-nama{font-family:'Oswald',sans-serif;font-size:1.25rem;font-weight:700;color:#fff;line-height:1.15;text-shadow:0 2px 6px rgba(0,0,0,.5)}
.product-bobot{font-size:.8rem;font-weight:700;color:#fde68a;margin-top:.2rem}
.product-harga{
  display:inline-block;margin-top:.45rem;
  background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
  color:#fff;font-family:'Oswald',sans-serif;font-weight:700;font-size:1.1rem;letter-spacing:.02em;
  padding:.22rem .75rem;border-radius:.45rem;box-shadow:0 3px 10px rgba(0,0,0,.3);
}
.mitra-badge{
  display:inline-flex;align-items:center;gap:.4rem;
  padding:.25rem .6rem;background:rgba(255,255,255,.94);
  border-radius:2rem;font-size:.7rem;font-weight:800;color:var(--navy);
  box-shadow:0 2px 8px rgba(0,0,0,.25);max-width:100%;
}
.mitra-badge i{color:var(--primary)}

.ops{
  background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
  border-radius:.6rem;color:#fff;
  display:flex;align-items:center;justify-content:space-between;
  gap:.5rem;padding:.55rem .85rem;margin:.6rem .65rem .65rem;
  box-shadow:0 4px 12px rgba(234,88,12,.25);
}
.ops-left{display:flex;align-items:center;gap:.55rem}
.ops-left i{font-size:1.35rem;opacity:.95}
.ops-label{font-size:.62rem;letter-spacing:.12em;font-weight:800;opacity:.9;text-transform:uppercase}
.ops-time{font-family:'Oswald',sans-serif;font-size:1.12rem;font-weight:700;line-height:1.1}
.ops-status{
  font-size:.64rem;font-weight:800;letter-spacing:.06em;
  padding:.2rem .55rem;border-radius:2rem;
  background:#dcfce7;color:#14532d;text-transform:uppercase;white-space:nowrap;
}
.ops-status.closed{background:#fee2e2;color:#991b1b}

/* ============ STOK HARI INI ============ */
.stok-carousel{flex:1;min-height:0}
.stok-carousel .carousel-item.active,
.stok-carousel .carousel-item-next,
.stok-carousel .carousel-item-prev{display:flex;flex-direction:column}
.stok-slide-label{
  display:flex;align-items:center;gap:.5rem;padding:.55rem .95rem 0;
  font-weight:800;font-size:.82rem;letter-spacing:.06em;color:var(--navy);flex:0 0 auto;
}
.stok-slide-label i{color:var(--primary)}
.stok-slide-label .lbl-chip{
  margin-left:auto;background:var(--primary-soft);border:1px solid #fed7aa;
  border-radius:2rem;padding:.14rem .68rem;font-size:.64rem;font-weight:800;color:var(--primary-dark);
}
.stok-carousel .stok-grid{flex:1;min-height:0;padding:.55rem .85rem 1.45rem}
.stok-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:.625rem}

.stok-card{
  background:linear-gradient(180deg,#ffffff 0%,#fdf9f6 100%);
  border:1px solid var(--line);
  border-top:.32rem solid var(--primary);
  border-radius:.65rem;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:.5rem .35rem;min-height:0;
  box-shadow:var(--shadow-sm);
}
.stok-card.t-eko{border-top-color:#f59e0b}
.stok-card.t-med{border-top-color:#ea580c}
.stok-card.t-prem{border-top-color:#0f2942}
.stok-card.t-bali{border-top-color:#16a34a}
.stok-card.t-doka{border-top-color:#d97706}

.stok-label{font-size:.66rem;font-weight:800;letter-spacing:.1em;color:var(--muted);text-transform:uppercase}
.stok-num{
  font-family:'Oswald',sans-serif;font-size:3rem;font-weight:700;color:var(--ink);line-height:1;
  margin:.38rem 0 .28rem;display:flex;align-items:baseline;gap:.3rem;justify-content:center;
}
.stok-num .unit{font-size:.98rem;font-weight:700;color:var(--primary);letter-spacing:.03em}
.stok-range{
  font-size:.64rem;color:var(--primary-deep);font-weight:700;
  background:var(--primary-soft);border:1px solid #fed7aa;
  border-radius:2rem;padding:.12rem .55rem;
}

/* ============ SCAN QR + PROMO ============ */
.scan-panel{flex:0 0 47%} .promo-panel{flex:1}
.scan-carousel,.promo-carousel{flex:1;min-height:0}
.scan-body{
  height:100%;padding:.65rem 1rem 1.45rem;
  display:flex;align-items:center;justify-content:space-between;gap:.85rem;
}
.scan-info{text-align:left;flex:1}
.scan-badge{
  display:inline-flex;align-items:center;gap:.35rem;
  background:var(--primary-soft);color:var(--primary-dark);
  border-radius:2rem;padding:.15rem .6rem;font-size:.65rem;font-weight:800;margin-bottom:.3rem;
}
.scan-title{font-family:'Oswald',sans-serif;font-weight:700;font-size:1.25rem;color:var(--navy);line-height:1.15;margin-bottom:.25rem}
.scan-text{font-size:.78rem;color:var(--muted);line-height:1.35;margin:0}
.scan-qr-box{
  flex:0 0 auto;background:#fff;border:2px dashed var(--primary);
  border-radius:.65rem;padding:.38rem;box-shadow:var(--shadow-sm);
}
.scan-qr-box img{width:5.4rem;height:5.4rem;display:block}

.promo-card{
  border-radius:.65rem;padding:.85rem 1rem 1.45rem;height:100%;
  display:flex;flex-direction:column;justify-content:center;
}
.promo-ongkir{
  background:linear-gradient(135deg,#ecfdf5 0%,#d1fae5 100%);
  border:1px solid #a7f3d0;
}
.promo-header-tag{
  display:inline-flex;align-items:center;gap:.35rem;
  font-size:.66rem;font-weight:800;letter-spacing:.08em;color:var(--emerald-deep);
  text-transform:uppercase;margin-bottom:.45rem;
}
.ongkir-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:.5rem}
.ongkir-item{
  background:#fff;border:1px solid #a7f3d0;border-radius:.55rem;
  padding:.5rem .55rem;text-align:center;box-shadow:var(--shadow-sm);
}
.ongkir-city{font-family:'Oswald',sans-serif;font-weight:700;font-size:1.05rem;color:var(--emerald-deep);line-height:1.15}
.ongkir-sk{font-size:.64rem;font-weight:700;color:var(--muted);margin-top:.2rem}

.promo-tabungan{
  background:linear-gradient(135deg,#fff7ed 0%,#ffedd5 100%);
  border:1px solid #fed7aa;
}
.promo-sub{color:var(--primary-dark);font-weight:800;font-size:.78rem;letter-spacing:.08em}
.promo-price{font-family:'Oswald',sans-serif;color:var(--navy);font-weight:700;font-size:1.75rem;line-height:1.05}
.promo-price span{color:var(--primary);font-size:.95rem;font-weight:700}
.jar-badge{
  width:4.4rem;height:4.4rem;border-radius:1rem;
  background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
  color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;
  box-shadow:0 6px 14px rgba(234,88,12,.25);
}
.jar-badge i{font-size:1.6rem}
.jar-badge small{font-size:.58rem;font-weight:800;letter-spacing:.06em;margin-top:.2rem}

/* ============ PROGRAM / PRODUK ============ */
.prog-body{flex:1;min-height:0}
.prog-slide{display:flex;gap:.55rem;padding:.65rem .75rem 1.45rem;height:100%}
.prog-card{
  flex:1;background:linear-gradient(180deg,#fff 0%,var(--primary-soft) 100%);
  border:1px solid #f3d9c4;border-radius:.65rem;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;padding:.55rem .45rem;min-width:0;
}
.prog-ic{
  width:2.55rem;height:2.55rem;flex:0 0 2.55rem;border-radius:.65rem;
  background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
  color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.1rem;
  box-shadow:0 3px 8px rgba(234,88,12,.22);
}
.prog-name{font-weight:800;font-size:.78rem;color:var(--navy);margin-top:.45rem;line-height:1.18}
.prog-desc{font-size:.67rem;color:var(--muted);margin-top:.22rem;line-height:1.3}

/* ============ FAQ ============ */
.faq-wrap{
  flex:1;position:relative;min-height:0;
  background:linear-gradient(135deg,#ffffff 0%,#fdf8f3 100%);
}
.faq-list{padding:.6rem .95rem 1.45rem;display:flex;flex-direction:column;gap:.55rem;height:100%;justify-content:center}
.faq-item{
  display:flex;align-items:flex-start;
  background:#fff;border:1px solid var(--line);border-radius:.6rem;
  padding:.52rem .75rem;box-shadow:var(--shadow-sm);
}
.q-ic{
  width:1.65rem;height:1.65rem;flex:0 0 1.65rem;border-radius:.45rem;
  background:var(--primary-soft);color:var(--primary);border:1px solid #fed7aa;
  display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:800;
  margin-right:.65rem;margin-top:.08rem;
}
.faq-q{font-weight:800;font-size:.86rem;color:var(--navy);line-height:1.2}
.faq-a{font-size:.76rem;color:var(--muted);margin-top:.15rem;line-height:1.3}

/* ============ SECTION BAWAH ============ */
.area-bottom{
  background:var(--surface);border:1px solid var(--line);border-radius:.75rem;
  box-shadow:var(--shadow-sm);display:flex;gap:1rem;padding:.75rem 1rem;align-items:stretch;
}
.bottom-title{
  color:var(--navy);font-weight:800;font-size:.78rem;letter-spacing:.07em;
  margin-bottom:.45rem;display:flex;align-items:center;gap:.4rem;
}
.bottom-title i{color:var(--primary)}

.testi-wrap{flex:0 0 28%;display:flex;flex-direction:column}
.testi-wrap .carousel{flex:1}
.testi-card{
  background:var(--primary-soft);border:1px solid #fed7aa;border-radius:.6rem;
  padding:.55rem .7rem 1.35rem;gap:.7rem;height:100%;align-items:center;
}
.testi-photo{
  width:3.6rem;height:3.6rem;flex:0 0 3.6rem;border-radius:.6rem;
  background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
  display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.35rem;
}
.stars i{color:var(--gold);font-size:.76rem}
.testi-text{font-size:.76rem;font-weight:600;color:var(--ink);margin:.2rem 0;line-height:1.3}
.testi-name{font-size:.74rem;font-weight:800;color:var(--navy)}
.testi-name span{font-weight:600;color:var(--muted)}

.gallery{flex:1;min-width:0}
.thumb{
  flex:1;border-radius:.6rem;background:linear-gradient(140deg,#a9825a,#6d4c33) center/cover;
  overflow:hidden;margin-right:.6rem;border:1px solid var(--line);
}
.thumb:last-child{margin-right:0}

.branch-wrap{flex:0 0 34%;display:flex;flex-direction:column;min-width:0}
.branch-wrap .carousel{flex:1;min-height:0}
.branch-grid{display:grid;grid-template-columns:1fr 1fr;gap:.35rem .45rem;height:100%;align-content:center;padding:0 .15rem 1.2rem}
.branch-pill{
  display:flex;align-items:center;gap:.4rem;font-weight:700;font-size:.7rem;
  background:var(--navy-soft);color:var(--navy);
  border:1px solid #d6e4f2;border-radius:2rem;padding:.22rem .65rem;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.branch-pill i{color:var(--primary);font-size:.68rem}
.branch-pill.active{background:var(--navy);border-color:var(--navy);color:#fff}
.branch-pill.active i{color:#fbbf24}

.branch-slide{display:flex;gap:.7rem;height:100%;padding:0 .15rem 1.2rem;align-items:center}
.branch-photo{
  width:8.5rem;height:100%;min-height:5.2rem;flex:0 0 8.5rem;border-radius:.6rem;
  background:linear-gradient(140deg,#8a5a34,#4a2c16) center/cover;
  display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;
  border:1px solid var(--line);
}
.branch-name{font-family:'Oswald',sans-serif;font-weight:700;font-size:1.05rem;color:var(--navy);line-height:1.1}
.branch-desc{font-size:.74rem;color:var(--muted);margin-top:.2rem;line-height:1.3}
.branch-chip{
  display:inline-flex;align-items:center;gap:.3rem;
  background:var(--primary-soft);border:1px solid #fed7aa;color:var(--primary-dark);
  border-radius:2rem;padding:.12rem .6rem;font-size:.64rem;font-weight:800;margin-top:.32rem;
}

/* ============ FOOTER MARQUEE ============ */
.area-footer{
  background:var(--navy);color:#fff;border-radius:.75rem;
  display:flex;align-items:center;overflow:hidden;min-height:3rem;
  box-shadow:var(--shadow-sm);
}
.foot-label{
  background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);
  display:flex;align-items:center;gap:.55rem;
  padding:.75rem 2rem .75rem 1.1rem;font-weight:800;font-size:.82rem;letter-spacing:.08em;
  clip-path:polygon(0 0,calc(100% - .9rem) 0,100% 50%,calc(100% - .9rem) 100%,0 100%);
}
.foot-marquee{
  flex:1;overflow:hidden;display:flex;align-items:center;
  -webkit-mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent);
          mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent);
}
.marquee-track{display:flex;align-items:center;white-space:nowrap;animation:marquee 32s linear infinite;will-change:transform}
.marquee-content{font-size:.86rem;font-weight:600;color:#f8fafc}
.marquee-content i{font-style:normal;margin:0 1.25rem;color:#fbbf24;font-weight:800}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}

.foot-soc{display:flex;gap:.75rem;padding:0 1rem;font-weight:700;font-size:.82rem;white-space:nowrap}
.soc-pill{
  display:inline-flex;align-items:center;gap:.4rem;
  background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.16);
  border-radius:2rem;padding:.24rem .75rem;
}
.ig{color:#f9a8d4} .wa{color:#86efac}

/* ============ RESPONSIVE MOBILE / TABLET ============ */
@media (max-width:991.98px){
  html{font-size:16px}
  body{overflow:auto}
  .board{height:auto;overflow:visible;display:flex;flex-direction:column}
  .area-header{flex-wrap:wrap}
  .area-hero{min-height:13rem}
  .alur-v{min-height:22rem}
  .area-scanpromo,.area-bottom{flex-direction:column}
  .stok-grid{grid-template-columns:repeat(2,1fr)}
  .ongkir-grid{grid-template-columns:1fr}
  .prog-slide,.branch-slide,.scan-body{flex-direction:column;text-align:center}
  .scan-info{text-align:center}
  .branch-photo{width:100%;height:9rem}
  .branch-grid{grid-template-columns:1fr}
  .carousel,.carousel-inner,.carousel-item{height:auto}
  .stok-carousel .carousel-item{display:flex;flex-direction:column}
  .hero-compact{flex-direction:column;align-items:flex-start!important}
  .hero-left{border-right:0;margin-bottom:.5rem}
  .foot-soc{display:none}
}
@media (min-width:992px){ body{overflow:hidden} }
</style>
</head>
<body>
<div class="board">

  <!-- ================= HEADER ================= -->
  <header class="area-header">
    <div class="h-cell">
      <div class="brand-box">
        <img class="brand-logo" src="<?= base_url('assets/img/nusaqu.png') ?>" alt="Logo NusaQu">
      </div>
    </div>

    <div class="h-cell flex-fill title-cell">
      <div class="w-100">
        <div class="live-pill"><span class="live-dot"></span> LIVE KANDANG &amp; STOK</div>
        <h1 class="title-main">CUSTOMER INFORMATION CENTER</h1>
        <div class="title-sub">Selamat Datang di Kantor Pelayanan NusaQu — Amanah, Transparan &amp; Sesuai Syariah</div>
      </div>
    </div>

    <div class="h-cell divider clock-box">
      <div class="time-ic"><i class="far fa-clock"></i></div>
      <div class="ml-2">
        <div class="time" id="jam">09:00</div>
        <div class="date-txt" id="tanggal">Rabu, 2 Desember 2026</div>
      </div>
    </div>

    <div class="h-cell divider qr-header-box">
      <div class="qr-frame-sm">
        <img class="qr-sm" src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=https://nusaqu.id/katalog" alt="QR Katalog">
      </div>
      <div class="ml-2">
        <div class="qr-tag">Scan QR</div>
        <div class="qr-label">KATALOG<br>LENGKAP</div>
      </div>
    </div>
  </header>

  <!-- ================= VIDEO KANDANG ================= -->
  <section class="area-video">
    <span class="badge-video"><i class="fas fa-video"></i> VIDEO KANDANG NUSA FARM</span>

    <div class="video-frame">
      <iframe
        src="https://www.youtube.com/embed/-ZgSrq7QlEA?autoplay=1&mute=1&loop=1&playlist=-ZgSrq7QlEA&controls=0&rel=0&modestbranding=1&playsinline=1&iv_load_policy=3"
        title="Video Kandang NusaQu"
        allow="autoplay; encrypted-media; picture-in-picture"
        allowfullscreen>
      </iframe>
    </div>

    <div class="video-info">
      <div class="video-caption">Perawatan terbaik untuk <span>hewan qurban pilihan Anda</span></div>
      <div class="video-pills">
        <span class="v-pill"><i class="fas fa-check-circle"></i> 100% Sesuai Syariah</span>
        <span class="v-pill"><i class="fas fa-check-circle"></i> Pakan Bernutrisi</span>
        <span class="v-pill"><i class="fas fa-check-circle"></i> Bersertifikat Sehat</span>
      </div>
    </div>
  </section>

  <!-- ================= HERO CAROUSEL ================= -->
  <section class="area-hero">
    <div id="heroCar" class="carousel slide carousel-fade" data-ride="carousel" data-interval="6500" data-pause="false">
      <div class="carousel-inner">
        <div class="carousel-item active hero-slide bg-a">
          <div class="d-flex h-100 p-3 align-items-center hero-compact">
            <div class="hero-left pr-3 mr-3">
              <h2 class="hero-title">SELAMAT DATANG<br><span class="text-yellow">DI NUSA FARM</span></h2>
            </div>
            <div>
              <p class="hero-text m-0">Terima kasih telah berkunjung ke kantor kami. Tim Sales siap mendampingi Anda memilih hewan terbaik.</p>
              <div class="hero-quote mt-2"><span class="qmark">“</span>Qurban mudah, amanah &amp; berkesan bersama <span class="mini-logo">nusa<span class="q">Q</span>u</span></div>
            </div>
          </div>
        </div>

        <div class="carousel-item hero-slide bg-b">
          <div class="d-flex h-100 p-3 align-items-center hero-compact">
            <div class="hero-left pr-3 mr-3">
              <h2 class="hero-title">PILIH LANGSUNG<br><span class="text-yellow">DI KANDANG</span></h2>
            </div>
            <div>
              <span class="hero-chip"><i class="fas fa-check"></i> Sehat &amp; sesuai syariah</span>
              <span class="hero-chip"><i class="fas fa-check"></i> Timbangan digital akurat</span>
              <span class="hero-chip"><i class="fas fa-check"></i> Dokumen &amp; SKKH resmi</span>
            </div>
          </div>
        </div>

        <div class="carousel-item hero-slide bg-c">
          <div class="d-flex h-100 p-3 align-items-center hero-compact">
            <div class="hero-left pr-3 mr-3">
              <h2 class="hero-title">GRATIS ONGKIR<br><span class="text-yellow">JABODETABEK</span></h2>
            </div>
            <div>
              <p class="hero-text m-0">Hewan qurban dirawat hingga hari H dan diantar sampai lokasi tujuan dengan aman &amp; tepat waktu.</p>
            </div>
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

  <!-- ================= KATALOG + JAM OPERASIONAL ================= -->
  <section class="area-alur panel">
    <div class="panel-head head-navy"><i class="fas fa-tags"></i> KATALOG PILIHAN</div>
    <div class="alur-v">
      <div id="productCarousel" class="carousel slide" data-ride="carousel" data-interval="5500" data-pause="false">
        <div class="carousel-inner">
          <?php if (!empty($product)): ?>
            <?php foreach ($product as $idx => $p): ?>
              <?php
                $namaProduk = $p['nama_product'] ?? $p['nama_produk'] ?? $p['nama'] ?? 'Hewan Qurban NusaQu';
                $bobotProduk = $p['bobot'] ?? $p['berat'] ?? '';
                $hargaProduk = isset($p['harga']) ? (float) $p['harga'] : 0;
                $fotoFile    = $p['foto'] ?? $p['gambar'] ?? '';
                $fotoUrl     = !empty($fotoFile)
                  ? (preg_match('/^https?:\/\//i', $fotoFile) ? $fotoFile : base_url('assets/img/product/' . $fotoFile))
                  : base_url('assets/img/fotoinfo1.png');
                $mitraNama   = $p['nama_mitra'] ?? 'Nusa Farm Official';
              ?>
              <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                <div class="product-fill">
                  <img class="product-foto" src="<?= htmlspecialchars($fotoUrl) ?>" onerror="this.src='<?= base_url('assets/img/fotoinfo1.png') ?>'" alt="<?= htmlspecialchars($namaProduk) ?>">
                  <div class="product-overlay">
                    <div>
                      <span class="product-badge-cat">READY STOK</span>
                      <div class="product-nama"><?= htmlspecialchars($namaProduk) ?></div>
                      <?php if (!empty($bobotProduk)): ?>
                        <div class="product-bobot"><i class="fas fa-weight-hanging mr-1"></i> Bobot ± <?= htmlspecialchars($bobotProduk) ?> kg</div>
                      <?php endif; ?>
                      <?php if ($hargaProduk > 0): ?>
                        <div class="product-harga">Rp <?= number_format($hargaProduk, 0, ',', '.') ?></div>
                      <?php endif; ?>
                    </div>
                    <div>
                      <span class="mitra-badge"><i class="fas fa-shield-halved"></i> <?= htmlspecialchars($mitraNama) ?></span>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="carousel-item active">
              <div class="product-fill">
                <img class="product-foto" src="<?= base_url('assets/img/fotoinfo1.png') ?>" alt="Sapi Qurban NusaQu">
                <div class="product-overlay">
                  <div>
                    <span class="product-badge-cat">PILIHAN FAVORIT</span>
                    <div class="product-nama">Sapi Limousin &amp; Simental</div>
                    <div class="product-bobot"><i class="fas fa-weight-hanging mr-1"></i> Bobot 275 – 1.000++ kg</div>
                    <div class="product-harga">Tersedia di Semua Cabang</div>
                  </div>
                  <div>
                    <span class="mitra-badge"><i class="fas fa-qrcode"></i> Scan QR untuk detail harga</span>
                  </div>
                </div>
              </div>
            </div>
            <div class="carousel-item">
              <div class="product-fill">
                <img class="product-foto" src="<?= base_url('assets/img/fotoinfo8.png') ?>" alt="Domba & Kambing NusaQu">
                <div class="product-overlay">
                  <div>
                    <span class="product-badge-cat">DOKA UNGGULAN</span>
                    <div class="product-nama">Domba &amp; Kambing Qurban</div>
                    <div class="product-bobot"><i class="fas fa-check-circle mr-1"></i> Sehat, Gemuk &amp; Layak Qurban</div>
                    <div class="product-harga">Gratis Perawatan Hingga H-1</div>
                  </div>
                  <div>
                    <span class="mitra-badge"><i class="fas fa-shield-halved"></i> Garansi Sehat NusaQu</span>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <ol class="carousel-indicators">
          <?php $totalSlides = !empty($product) ? min(count($product), 8) : 2; ?>
          <?php for ($i = 0; $i < $totalSlides; $i++): ?>
            <li data-target="#productCarousel" data-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>"></li>
          <?php endfor; ?>
        </ol>
      </div>
    </div>

    <div class="ops">
      <div class="ops-left">
        <i class="far fa-clock"></i>
        <div>
          <span class="ops-label d-block">JAM PELAYANAN</span>
          <div class="ops-time">08.00 – 17.00 WIB</div>
        </div>
      </div>
      <span class="ops-status" id="opsBadge">BUKA</span>
    </div>
  </section>

  <!-- ================= STOK HARI INI ================= -->
  <section class="area-stok panel">
    <div class="panel-head head-primary"><i class="fas fa-chart-bar"></i> KETERSEDIAAN STOK HARI INI</div>
    <div id="stokCar" class="carousel slide stok-carousel" data-ride="carousel" data-pause="false">
      <div class="carousel-inner">
        <?php
          $daftarCabang = [
            ['key' => 'all',         'nama' => 'TOTAL SELURUH CABANG',     'icon' => 'fa-warehouse',    'chip' => 'LIVE UPDATE', 'interval' => 6500],
            ['key' => 'tajurhalang', 'nama' => 'NUSA FARM TAJURHALANG',    'icon' => 'fa-location-dot', 'chip' => 'CABANG BOGOR', 'interval' => 4500],
            ['key' => 'ciseeng',     'nama' => 'NUSA FARM CISEENG',        'icon' => 'fa-location-dot', 'chip' => 'CABANG BOGOR', 'interval' => 4500],
            ['key' => 'bekasi',      'nama' => 'NUSA FARM BEKASI',         'icon' => 'fa-location-dot', 'chip' => 'CABANG BEKASI', 'interval' => 4500],
            ['key' => 'sasak',       'nama' => 'NUSA FARM SASAK PANJANG',  'icon' => 'fa-location-dot', 'chip' => 'CABANG BOGOR', 'interval' => 4500],
            ['key' => 'jampang',     'nama' => 'NUSA FARM JAMPANG',        'icon' => 'fa-location-dot', 'chip' => 'CABANG BOGOR', 'interval' => 4500],
            ['key' => 'depok',       'nama' => 'NUSA FARM DEPOK',          'icon' => 'fa-location-dot', 'chip' => 'CABANG DEPOK', 'interval' => 4500],
            ['key' => 'bandung',     'nama' => 'NUSA FARM BANDUNG',        'icon' => 'fa-location-dot', 'chip' => 'CABANG BANDUNG', 'interval' => 4500],
            ['key' => 'klaten',      'nama' => 'NUSA FARM KLATEN',         'icon' => 'fa-location-dot', 'chip' => 'CABANG JATENG', 'interval' => 4500],
          ];
        ?>
        <?php foreach ($daftarCabang as $index => $cab): ?>
          <?php $s = $stok[$cab['key']] ?? []; ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" data-interval="<?= $cab['interval'] ?>">
            <div class="stok-slide-label">
              <i class="fas <?= $cab['icon'] ?>"></i> <?= $cab['nama'] ?>
              <span class="lbl-chip"><?= $cab['chip'] ?></span>
            </div>
            <div class="stok-grid">
              <div class="stok-card t-eko">
                <small class="stok-label">SAPI EKONOMIS</small>
                <div class="stok-num"><?= $s[3] ?? '-' ?><small class="unit">ekor</small></div>
                <span class="stok-range">275 – 500 kg</span>
              </div>
              <div class="stok-card t-med">
                <small class="stok-label">SAPI MEDIUM</small>
                <div class="stok-num"><?= $s[2] ?? '-' ?><small class="unit">ekor</small></div>
                <span class="stok-range">525 – 750 kg</span>
              </div>
              <div class="stok-card t-prem">
                <small class="stok-label">SAPI PREMIUM</small>
                <div class="stok-num"><?= $s[1] ?? '-' ?><small class="unit">ekor</small></div>
                <span class="stok-range">775 – 1000++ kg</span>
              </div>
              <div class="stok-card t-bali">
                <small class="stok-label">SAPI BALI</small>
                <div class="stok-num"><?= $s[5] ?? '-' ?><small class="unit">ekor</small></div>
                <span class="stok-range">275 – 500 kg</span>
              </div>
              <div class="stok-card t-doka">
                <small class="stok-label">DOKA</small>
                <div class="stok-num"><?= $s[4] ?? '-' ?><small class="unit">ekor</small></div>
                <span class="stok-range">Domba &amp; Kambing</span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <ol class="carousel-indicators">
        <?php foreach ($daftarCabang as $index => $cab): ?>
          <li data-target="#stokCar" data-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>"></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- ================= SCAN QR + PROMO ================= -->
  <div class="area-scanpromo">
    <section class="panel scan-panel">
      <div class="panel-head head-primary"><i class="fas fa-qrcode"></i> AKSES CEPAT PELANGGAN</div>
      <div id="scanCar" class="carousel slide scan-carousel" data-ride="carousel" data-interval="6000" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="scan-body">
              <div class="scan-info">
                <span class="scan-badge"><i class="fas fa-mobile-screen"></i> KATALOG DIGITAL</span>
                <div class="scan-title">SCAN QR KATALOG</div>
                <p class="scan-text">Arahkan kamera HP Anda untuk melihat daftar harga, bobot, dan video detail tiap hewan.</p>
              </div>
              <div class="scan-qr-box">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=https://nusaqu.id/katalog" alt="QR Katalog">
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="scan-body">
              <div class="scan-info">
                <span class="scan-badge"><i class="fas fa-gift"></i> SOUVENIR PENGUNJUNG</span>
                <div class="scan-title">HADIAH MENARIK MENANTI!</div>
                <p class="scan-text">Scan &amp; tunjukkan QR ini kepada tim Pelayanan Tamu kami untuk klaim souvenir kunjungan.</p>
              </div>
              <div class="scan-qr-box">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=https://nusaqu.id/hadiah" alt="QR Hadiah">
              </div>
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
      <div class="panel-head head-emerald"><i class="fas fa-sparkles"></i> PROMO &amp; PENAWARAN SPESIAL</div>
      <div id="promoCar" class="carousel slide promo-carousel" data-ride="carousel" data-interval="5500" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="promo-card promo-ongkir m-2">
              <div class="promo-header-tag"><i class="fas fa-truck-fast"></i> GRATIS BIAYA PENGIRIMAN WILAYAH</div>
              <div class="ongkir-grid">
                <div class="ongkir-item">
                  <div class="ongkir-city">JABODETABEK</div>
                  <div class="ongkir-sk">S&amp;K Berlaku</div>
                </div>
                <div class="ongkir-item">
                  <div class="ongkir-city">BANDUNG RAYA</div>
                  <div class="ongkir-sk">S&amp;K Berlaku</div>
                </div>
                <div class="ongkir-item">
                  <div class="ongkir-city">SOLO RAYA</div>
                  <div class="ongkir-sk">S&amp;K Berlaku</div>
                </div>
              </div>
            </div>
          </div>

          <div class="carousel-item">
            <div class="promo-card promo-tabungan m-2">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <div class="promo-sub">PROGRAM TABUNGAN QURBAN</div>
                  <div class="promo-price"><span>DP Mulai</span> Rp1.000.000</div>
                  <small class="text-muted font-weight-bold d-block mt-1">Cicilan ringan, amanah &amp; terencana bersama <b>nusa<span class="q">Q</span>u</b></small>
                </div>
                <div class="jar-badge">
                  <i class="fas fa-seedling"></i>
                  <small>AMANAH</small>
                </div>
              </div>
            </div>
          </div>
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
    <div class="panel-head head-navy"><i class="fas fa-grid-2"></i> PROGRAM &amp; LAYANAN NUSAQU</div>
    <div id="progCar" class="carousel slide prog-body" data-ride="carousel" data-interval="7000" data-pause="false">
      <div class="carousel-inner">
        <div class="carousel-item active"><div class="prog-slide">
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-piggy-bank"></i></div><div class="prog-name">TABUNGAN QURBAN</div><div class="prog-desc">Menabung ringan tiap bulan, ibadah qurban lebih terencana.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-handshake"></i></div><div class="prog-name">KEMITRAAN TERNAK</div><div class="prog-desc">Budidaya bersama dengan sistem bagi hasil yang adil.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-store"></i></div><div class="prog-name">PROGRAM RESELLER</div><div class="prog-desc">Peluang usaha qurban dengan dukungan penuh NusaQu.</div></div>
        </div></div>
        <div class="carousel-item"><div class="prog-slide">
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-bolt"></i></div><div class="prog-name">QURBAN PRAKTIS</div><div class="prog-desc">Pesan, bayar, kirim — semua diurus hingga ke lokasi tujuan.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-graduation-cap"></i></div><div class="prog-name">LIVESTOCK BOOTCAMP</div><div class="prog-desc">Pelatihan intensif manajemen peternakan &amp; qurban modern.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-mosque"></i></div><div class="prog-name">MASQUDE</div><div class="prog-desc">Program qurban terpadu khusus masjid &amp; komunitas.</div></div>
        </div></div>
        <div class="carousel-item"><div class="prog-slide">
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-stethoscope"></i></div><div class="prog-name">LAYANAN KESEHATAN</div><div class="prog-desc">Pemeriksaan &amp; perawatan rutin oleh dokter hewan ahli.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-seedling"></i></div><div class="prog-name">PAKAN TERNAK</div><div class="prog-desc">Formulasi pakan bernutrisi untuk pertumbuhan optimal.</div></div>
          <div class="prog-card"><div class="prog-ic"><i class="fas fa-leaf"></i></div><div class="prog-name">PUPUK ORGANIK</div><div class="prog-desc">Pupuk organik ramah lingkungan dari olahan kandang.</div></div>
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
    <div class="panel-head head-primary"><i class="fas fa-circle-question"></i> PERTANYAAN YANG SERING DITANYAKAN</div>
    <div class="faq-wrap">
      <div id="faqCar" class="carousel slide" data-ride="carousel" data-interval="8000" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="faq-list">
              <div class="faq-item">
                <span class="q-ic">Q1</span>
                <div><div class="faq-q">Apakah hewan qurban bisa dicicil?</div><div class="faq-a">Bisa, melalui Program Tabungan Qurban dengan DP ringan mulai Rp1 juta.</div></div>
              </div>
              <div class="faq-item">
                <span class="q-ic">Q2</span>
                <div><div class="faq-q">Apakah bisa memilih hewan langsung?</div><div class="faq-a">Bisa. Anda dapat melihat &amp; memilih langsung di kandang didampingi tim Sales.</div></div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="faq-list">
              <div class="faq-item">
                <span class="q-ic">Q3</span>
                <div><div class="faq-q">Apakah kesehatan hewan terjamin?</div><div class="faq-a">Ya. Seluruh hewan lolos pemeriksaan dokter hewan dan dilengkapi SKKH resmi.</div></div>
              </div>
              <div class="faq-item">
                <span class="q-ic">Q4</span>
                <div><div class="faq-q">Apakah melayani pengiriman luar kota?</div><div class="faq-a">Ya, gratis ongkir Jabodetabek, Bandung Raya &amp; Solo Raya (S&amp;K berlaku).</div></div>
              </div>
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

  <!-- ================= SECTION BAWAH ================= -->
  <section class="area-bottom">
    <div class="testi-wrap">
      <div class="bottom-title"><i class="fas fa-star"></i> TESTIMONI PELANGGAN</div>
      <div id="testiCar" class="carousel slide" data-ride="carousel" data-interval="7000" data-pause="false">
        <div class="carousel-inner">
          <div class="carousel-item active"><div class="testi-card d-flex">
            <div class="testi-photo"><i class="fas fa-user-check"></i></div>
            <div>
              <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p class="testi-text">“Pelayanan memuaskan, hewannya sehat dan sesuai syariah. Terima kasih nusaQu!”</p>
              <div class="testi-name">Bpk. Ahmad F. <span>• Jakarta</span></div>
            </div>
          </div></div>
          <div class="carousel-item"><div class="testi-card d-flex">
            <div class="testi-photo"><i class="fas fa-user-check"></i></div>
            <div>
              <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p class="testi-text">“Timbangannya transparan, dokumen lengkap. Sangat recommended untuk keluarga!”</p>
              <div class="testi-name">Ibu Siti Rahma <span>• Bogor</span></div>
            </div>
          </div></div>
          <div class="carousel-item"><div class="testi-card d-flex">
            <div class="testi-photo"><i class="fas fa-user-check"></i></div>
            <div>
              <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
              <p class="testi-text">“Pengiriman tepat waktu, sapi sampai dalam kondisi prima dan terawat.”</p>
              <div class="testi-name">Bpk. Dedi K. <span>• Depok</span></div>
            </div>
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
            <div class="thumb" style="background-image:url('<?= base_url("assets/img/fotoinfo1.png") ?>')"></div>
            <div class="thumb" style="background-image:url('<?= base_url("assets/img/fotoinfo8.png") ?>')"></div>
            <div class="thumb" style="background-image:url('<?= base_url("assets/img/fotoinfo3.jpg") ?>')"></div>
          </div></div>
          <div class="carousel-item"><div class="d-flex h-100">
            <div class="thumb" style="background-image:url('<?= base_url("assets/img/fotoinfo7.png") ?>')"></div>
            <div class="thumb" style="background-image:url('<?= base_url("assets/img/fotoinfo5.png") ?>')"></div>
            <div class="thumb" style="background-image:url('<?= base_url("assets/img/fotoinfo6.png") ?>')"></div>
          </div></div>
        </div>
        <ol class="carousel-indicators">
          <li data-target="#galCar" data-slide-to="0" class="active"></li>
          <li data-target="#galCar" data-slide-to="1"></li>
        </ol>
      </div>
    </div>

    <div class="branch-wrap">
      <div class="bottom-title"><i class="fas fa-map-location-dot"></i> JARINGAN KANDANG CABANG NUSAQU</div>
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
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo1.png") ?>')"></div>
            <div><div class="branch-name">NUSA FARM TAJURHALANG</div><div class="branch-desc">Kandang utama &amp; pusat pelayanan pelanggan NusaQu.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Kab. Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo3.jpg") ?>')"></div>
            <div><div class="branch-name">NUSA FARM CISEENG</div><div class="branch-desc">Sentra sapi qurban berkualitas dengan perawatan terbaik.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Kab. Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo5.png") ?>')"></div>
            <div><div class="branch-name">NUSA FARM BEKASI</div><div class="branch-desc">Melayani kebutuhan qurban wilayah Bekasi &amp; sekitarnya.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bekasi</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo8.png") ?>')"></div>
            <div><div class="branch-name">NUSA FARM SASAK PANJANG</div><div class="branch-desc">Sentra domba &amp; kambing qurban unggulan.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Kab. Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo6.png") ?>')"></div>
            <div><div class="branch-name">NUSA FARM JAMPANG</div><div class="branch-desc">Pusat penggemukan sapi dengan pakan bernutrisi.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Kab. Bogor</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo7.png") ?>')"></div>
            <div><div class="branch-name">NUSA FARM DEPOK</div><div class="branch-desc">Pilihan hewan qurban terdekat untuk warga Depok.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Kota Depok</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo1.png") ?>')"></div>
            <div><div class="branch-name">NUSA FARM BANDUNG</div><div class="branch-desc">Melayani kebutuhan qurban wilayah Bandung Raya.</div><span class="branch-chip"><i class="fas fa-location-dot"></i> Bandung</span></div>
          </div></div>
          <div class="carousel-item" data-interval="4500"><div class="branch-slide">
            <div class="branch-photo" style="background-image:url('<?= base_url("assets/img/fotoinfo3.jpg") ?>')"></div>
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
    <div class="foot-label"><i class="fas fa-bullhorn"></i> INFO PELAYANAN</div>
    <div class="foot-marquee">
      <div class="marquee-track">
        <div class="marquee-content">Selamat datang di kantor NusaQu — Silakan registrasi di meja Pelayanan Tamu <i>•</i> Jaga kebersihan area kantor &amp; kandang <i>•</i> Dilarang memberi makan hewan tanpa pendampingan petugas <i>•</i> Utamakan keselamatan dan kenyamanan bersama <i>•</i></div>
        <div class="marquee-content" aria-hidden="true">Selamat datang di kantor NusaQu — Silakan registrasi di meja Pelayanan Tamu <i>•</i> Jaga kebersihan area kantor &amp; kandang <i>•</i> Dilarang memberi makan hewan tanpa pendampingan petugas <i>•</i> Utamakan keselamatan dan kenyamanan bersama <i>•</i></div>
      </div>
    </div>
    <div class="foot-soc">
      <span class="soc-pill"><i class="fab fa-instagram ig"></i> @nusaqu.id</span>
      <span class="soc-pill"><i class="fab fa-whatsapp wa"></i> 0811-1278-888</span>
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
  const d = new Date();
  const h = d.getHours();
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