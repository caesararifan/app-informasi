<!doctype html>
<html lang="id">
<head>
    <title>Web Replika Reseller</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Playfair Display (heading) + Lato (body) -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800;900&family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">

    <style>
        /* ─── CSS VARIABLES ─────────────────────────────────── */
        :root {
            --orange:       #ff6b00;
            --orange-dark:  #cc5500;
            --orange-light: #ff9a4d;
            --orange-glow:  rgba(255,107,0,0.18);
            --cream:        #fffaf5;
            --cream-deep:   #fff0e0;
            --ink:          #1a1208;
            --ink-muted:    #5a4a35;
            --white:        #ffffff;
            --shadow-card:  0 8px 40px rgba(0,0,0,0.08);
            --shadow-hover: 0 20px 60px rgba(255,107,0,0.18);
            --radius-lg:    24px;
            --radius-md:    16px;
            --radius-sm:    10px;
            --radius-pill:  999px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'Lato', sans-serif;
            background: var(--cream);
            color: var(--ink);
            overflow-x: hidden;
        }

        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }

        .section-pad { padding: 90px 0; }

        body::after {
            content: '';
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            z-index: 9999;
            opacity: 0.4;
        }

        /* ─── NAVBAR ────────────────────────────────────────── */
        .navbar-main {
            background: rgba(255,250,245,0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255,107,0,0.1);
            padding: 14px 0;
            transition: padding 0.3s ease, box-shadow 0.3s ease;
        }
        .navbar-main.scrolled {
            padding: 10px 0;
            box-shadow: 0 4px 30px rgba(0,0,0,0.08);
        }
        .navbar-main .brand-logo { height: 42px; }
        .navbar-main .brand-secondary { height: 36px; }

        .btn-wa-pill {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: #fff;
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 14px;
            padding: 10px 22px;
            border-radius: var(--radius-pill);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            box-shadow: 0 4px 18px rgba(37,211,102,0.3);
            text-decoration: none;
        }
        .btn-wa-pill:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(37,211,102,0.4);
            color: #fff;
        }

        /* ─── HERO — CENTERED ───────────────────────────────── */
        .hero {
            min-height: 82vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 70px 0 90px;
            text-align: center;
        }

        /* radial warm gradient bg */
        .hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 70% at 50% 0%, rgba(255,107,0,0.13) 0%, transparent 70%),
                linear-gradient(180deg, var(--cream) 0%, var(--cream-deep) 100%);
        }

        /* decorative arcs */
        .hero-arc-l, .hero-arc-r {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            border: 1.5px dashed rgba(255,107,0,0.15);
            pointer-events: none;
        }
        .hero-arc-l { top: -180px; left: -200px; }
        .hero-arc-r { bottom: -220px; right: -180px; }

        .hero-inner { position: relative; z-index: 2; }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,107,0,0.1);
            border: 1.5px solid rgba(255,107,0,0.28);
            color: var(--orange);
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 8px 22px;
            border-radius: var(--radius-pill);
            margin-bottom: 28px;
        }

        .hero-title {
            font-size: clamp(2.8rem, 5.5vw, 4.4rem);
            font-weight: 900;
            line-height: 1.15;
            color: var(--ink);
            margin-bottom: 24px;
            letter-spacing: -0.01em;
        }

        .hero-title .fill-text {
            color: var(--orange);
        }

        /* underline accent on keyword */
        .hero-title .underline-accent {
            position: relative;
            display: inline-block;
        }
        .hero-title .underline-accent::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--orange), var(--orange-light));
            border-radius: 4px;
            opacity: 0.4;
            z-index: -1;
        }

        .hero-sub {
            font-size: 1.15rem;
            color: var(--ink-muted);
            line-height: 1.8;
            max-width: 560px;
            margin: 0 auto 40px;
            font-weight: 400;
        }

        .hero-cta-group {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 56px;
        }

        /* trust badges row below CTA */
        .hero-trust-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }
        .trust-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            border: 1.5px solid rgba(255,107,0,0.15);
            border-radius: var(--radius-pill);
            padding: 10px 20px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--ink);
            box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        }
        .trust-badge i { color: var(--orange); font-size: 16px; }

        /* ─── BUTTONS ───────────────────────────────────────── */
        .btn-orange {
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            color: white;
            font-family: 'Lato', sans-serif;
            font-weight: 900;
            font-size: 16px;
            padding: 15px 38px;
            border-radius: var(--radius-pill);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            transition: transform 0.25s cubic-bezier(.175,.885,.32,1.275), box-shadow 0.25s ease;
            box-shadow: 0 6px 24px rgba(255,107,0,0.35);
            letter-spacing: 0.02em;
        }
        .btn-orange:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 14px 40px rgba(255,107,0,0.45);
            color: white;
        }
        .btn-orange:active { transform: translateY(-1px) scale(1); }

        .btn-outline-orange {
            background: transparent;
            color: var(--orange);
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 16px;
            padding: 14px 34px;
            border-radius: var(--radius-pill);
            border: 2px solid var(--orange);
            display: inline-flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
            transition: all 0.25s ease;
        }
        .btn-outline-orange:hover {
            background: var(--orange);
            color: white;
            transform: translateY(-3px);
        }

        /* ─── SECTION TITLE ─────────────────────────────────── */
        .sec-label {
            display: inline-block;
            background: rgba(255,107,0,0.1);
            color: var(--orange);
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 6px 18px;
            border-radius: var(--radius-pill);
            margin-bottom: 14px;
        }
        .sec-title {
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 800;
            color: var(--ink);
            line-height: 1.2;
            margin-bottom: 14px;
        }
        .sec-sub {
            font-size: 1.05rem;
            color: var(--ink-muted);
            max-width: 600px;
            margin: 0 auto;
        }
        .sec-head { text-align: center; margin-bottom: 56px; }

        /* ─── STATS STRIP ───────────────────────────────────── */
        .stats-strip {
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            padding: 56px 0;
            position: relative;
            overflow: hidden;
        }
        .stats-strip::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.07);
        }
        .stats-strip::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .stat-box { text-align: center; color: white; position: relative; z-index: 2; }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 3.2rem;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 8px;
        }
        .stat-lbl { font-size: 1rem; opacity: 0.88; font-weight: 600; }

        /* ─── BENEFIT CARDS ─────────────────────────────────── */
        .benefits-section { background: white; }

        .benefit-card {
            background: var(--cream);
            border: 2px solid transparent;
            border-radius: var(--radius-lg);
            padding: 32px 28px;
            height: 100%;
            transition: all 0.35s cubic-bezier(.175,.885,.32,1.275);
            position: relative;
            overflow: hidden;
        }
        .benefit-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 4px;
            background: linear-gradient(90deg, var(--orange), var(--orange-light));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.35s ease;
        }
        .benefit-card:hover {
            transform: translateY(-10px);
            border-color: rgba(255,107,0,0.2);
            box-shadow: var(--shadow-hover);
            background: white;
        }
        .benefit-card:hover::after { transform: scaleX(1); }

        .benefit-icon-wrap {
            width: 64px; height: 64px;
            background: rgba(255,107,0,0.1);
            border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            font-size: 28px;
            color: var(--orange);
        }
        .benefit-card:hover .benefit-icon-wrap {
            background: linear-gradient(135deg, var(--orange), var(--orange-light));
            color: white;
            transform: rotate(6deg) scale(1.1);
        }
        .benefit-card h5 {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--ink);
        }
        .benefit-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.7; margin: 0; }

        /* ─── DAFTAR SECTION ────────────────────────────────── */
        .daftar-section { background: var(--cream); }

        .daftar-list-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 18px;
            background: white;
            border-radius: var(--radius-md);
            margin-bottom: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            transition: all 0.25s ease;
        }
        .daftar-list-item:hover {
            transform: translateX(8px);
            box-shadow: 0 6px 24px rgba(255,107,0,0.1);
        }
        .daftar-list-item .icon-check {
            flex-shrink: 0;
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--orange), var(--orange-light));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 16px;
        }
        .daftar-list-item .item-text { font-size: 14.5px; font-weight: 600; color: var(--ink); padding-top: 6px; }

        .highlight-pill {
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            color: white;
            padding: 18px 24px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 15px;
            line-height: 1.6;
            box-shadow: 0 8px 28px rgba(255,107,0,0.3);
            margin-top: 10px;
        }

        /* ─── PROCESS ───────────────────────────────────────── */
        .process-section { background: white; }

        .step-card {
            background: white;
            border: 2px solid rgba(255,107,0,0.1);
            border-radius: var(--radius-lg);
            padding: 36px 26px 28px;
            text-align: center;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-card);
        }
        .step-card:hover {
            transform: translateY(-8px);
            border-color: var(--orange);
            box-shadow: var(--shadow-hover);
        }
        .step-num {
            position: absolute;
            top: -22px;
            left: 50%;
            transform: translateX(-50%);
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(255,107,0,0.4);
        }
        .step-card h5 {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            margin: 16px 0 10px;
            color: var(--ink);
        }
        .step-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.7; margin: 0; }
        .step-arrow {
            color: var(--orange);
            opacity: 0.35;
            font-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
        }

        /* ─── GALLERY ───────────────────────────────────────── */
        .gallery-section { background: var(--cream); }

        .gallery-filter-wrap {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 44px;
        }
        .gal-filter-btn {
            padding: 10px 26px;
            border: 2px solid rgba(255,107,0,0.25);
            background: white;
            border-radius: var(--radius-pill);
            font-family: 'Lato', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: var(--ink-muted);
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .gal-filter-btn.active,
        .gal-filter-btn:hover {
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            border-color: var(--orange);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(255,107,0,0.3);
        }

        .gal-item {
            border-radius: var(--radius-lg);
            overflow: hidden;
            position: relative;
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
            transition: all 0.3s ease;
        }
        .gal-item:hover { transform: translateY(-8px); box-shadow: var(--shadow-hover); }
        .gal-item img { width: 100%; height: 280px; object-fit: cover; transition: transform 0.4s ease; display: block; }
        .gal-item:hover img { transform: scale(1.06); }
        .gal-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(26,18,8,0.75) 0%, transparent 55%);
            display: flex;
            align-items: flex-end;
            padding: 22px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .gal-item:hover .gal-overlay { opacity: 1; }
        .gal-overlay span { color: white; font-weight: 700; font-size: 15px; }

        /* ─── TESTIMONI ──────────────────────────────────────── */
        .testi-section { background: white; }

        .testi-card {
            background: var(--cream);
            border-radius: var(--radius-lg);
            padding: 40px 40px 36px;
            position: relative;
            border-left: 5px solid var(--orange);
            box-shadow: var(--shadow-card);
        }
        .testi-quote {
            position: absolute;
            top: 20px; right: 28px;
            font-size: 80px;
            color: rgba(255,107,0,0.07);
            line-height: 1;
            font-family: 'Playfair Display', serif;
        }
        .testi-text {
            font-size: 1.05rem;
            line-height: 1.82;
            color: var(--ink-muted);
            font-style: italic;
            margin-bottom: 28px;
        }
        .testi-author { display: flex; align-items: center; gap: 14px; }
        .testi-avatar {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--orange), var(--orange-light));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 18px;
            flex-shrink: 0;
        }
        .testi-name { font-weight: 700; color: var(--ink); margin: 0; }
        .testi-loc  { font-size: 13px; color: var(--ink-muted); margin: 0; }

        /* ─── FAQ ───────────────────────────────────────────── */
        .faq-section { background: var(--cream); }

        .faq-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 28px;
            align-items: start;
        }
        @media (max-width: 768px) { .faq-grid { grid-template-columns: 1fr; } }

        .faq-item {
            background: white;
            border-radius: var(--radius-md);
            margin-bottom: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .faq-item:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(255,107,0,0.1); }

        .faq-q {
            padding: 18px 22px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
        }
        .faq-q-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.2);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: white;
            font-size: 17px;
        }
        .faq-q h6 { margin: 0; color: white; font-weight: 600; flex-grow: 1; font-size: 14.5px; line-height: 1.4; font-family: 'Lato', sans-serif; }
        .faq-chevron { color: white; font-size: 16px; flex-shrink: 0; transition: transform 0.3s ease; }
        .faq-item.open .faq-chevron { transform: rotate(180deg); }

        .faq-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.4s ease;
            padding: 0 22px;
        }
        .faq-item.open .faq-body { max-height: 400px; padding: 18px 22px; }
        .faq-body p {
            margin: 0;
            font-size: 14px;
            color: var(--ink-muted);
            line-height: 1.8;
            border-top: 2px solid var(--cream);
            padding-top: 14px;
        }

        /* ─── CTA FINAL ──────────────────────────────────────── */
        .cta-section {
            background: linear-gradient(135deg, var(--orange), var(--orange-dark));
            padding: 90px 0;
            position: relative;
            overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            top: -100px; right: -100px;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
        }
        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -80px; left: -80px;
            width: 380px; height: 380px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        }
        .cta-inner { position: relative; z-index: 2; text-align: center; color: white; }
        .cta-inner h2 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; margin-bottom: 14px; }
        .cta-inner p  { font-size: 1.2rem; opacity: 0.93; margin-bottom: 36px; }

        .btn-cta-white {
            background: white;
            color: var(--orange);
            font-family: 'Lato', sans-serif;
            font-weight: 900;
            font-size: 17px;
            padding: 17px 48px;
            border-radius: var(--radius-pill);
            border: 3px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.35s cubic-bezier(.175,.885,.32,1.275);
            box-shadow: 0 8px 36px rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
        }
        .btn-cta-white:hover {
            transform: translateY(-6px) scale(1.05);
            box-shadow: 0 20px 55px rgba(255,255,255,0.45), 0 0 0 5px rgba(255,255,255,0.2);
            color: var(--orange-dark);
            border-color: rgba(255,255,255,0.5);
        }
        .btn-cta-white:active { transform: translateY(-2px) scale(1.01); }

        /* ─── RESPONSIVE ─────────────────────────────────────── */
        @media (max-width: 575px) {
            .hero-cta-group { flex-direction: column; align-items: center; }
            .btn-orange, .btn-outline-orange { justify-content: center; width: 100%; max-width: 300px; }
            .hero-trust-row { gap: 12px; }
        }

        /* ─── FADE-IN ANIMATION ──────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.65s ease-out both; }

        @keyframes heroFadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .hero-eyebrow  { animation: heroFadeIn 0.6s 0.1s ease-out both; }
        .hero-title    { animation: heroFadeIn 0.7s 0.25s ease-out both; }
        .hero-sub      { animation: heroFadeIn 0.7s 0.4s ease-out both; }
        .hero-cta-group{ animation: heroFadeIn 0.7s 0.55s ease-out both; }
        .hero-trust-row{ animation: heroFadeIn 0.7s 0.7s ease-out both; }
    </style>
</head>

<body>

    <!-- ░░ NAVBAR ░░ -->
    <nav class="navbar-main sticky-top">
        <div class="container d-flex justify-content-between align-items-center">
            <?php
            // 1. Bersihkan nomor HP dari spasi atau karakter aneh
            $nomorhp = strip_tags(trim($nohp));
            $nomorhp = str_replace([" ", "(", ")", ".", "-"], "", $nomorhp);

            // 2. Normalisasi nomor HP menjadi awalan '0'
            $nohp_dasar = $nomorhp;
            if (substr($nomorhp, 0, 3) == '+62') {
                $nohp_dasar = '0' . substr($nomorhp, 3);
            } elseif (substr($nomorhp, 0, 2) == '62') {
                $nohp_dasar = '0' . substr($nomorhp, 2);
            }

            // 3. Buat variasi format nomor untuk pencarian database
            $nohp_0 = $nohp_dasar;                  // Format: 081...
            $nohp_62 = '62' . substr($nohp_0, 1);   // Format: 6281...
            $nohp_plus62 = '+' . $nohp_62;          // Format: +6281...

            // 4. Cari data reseller menggunakan ke-3 variasi nomor tersebut
            $this->db->where_in('no_reseller', [$nohp_0, $nohp_62, $nohp_plus62]);
            $rsl = $this->db->get('reseller')->row_array();

            // 5. Fallback nama agar tidak error "null offset" jika data tidak ditemukan
            $nama_reseller = isset($rsl['nama_reseller']) ? $rsl['nama_reseller'] : 'Kak';

            // 6. Format untuk link WhatsApp (harus 62...)
            $userphonegsm = $nohp_62;
            
            // Nomor HP khusus untuk menampilkan logo sekunder (format 08...)
            $hp_khusus = '081383516449';
            ?>

            <div class="d-flex align-items-center gap-3">
                <img src="<?= base_url('assets/img/nusaqu.png'); ?>" class="brand-logo" alt="NusaQu">
                
                <?php 
                // Gunakan $nohp_0 yang sudah dinormalisasi agar pengecekan logo akurat
                if($nohp_0 == $hp_khusus): 
                ?>
                    <img src="<?= base_url('assets/img/gemilang.png'); ?>" class="brand-secondary" alt="">
                <?php endif; ?>
            </div>

            <?php echo "<a class='btn-wa-pill' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $nama_reseller . " ..\n\nIngin Bertanya Tentang Qurban Terima Kasih") . "'>
                <i class='fab fa-whatsapp'></i> Hubungi Kami
            </a>"; ?>
        </div>
    </nav>
    <!-- ░░ HERO — CENTERED ░░ -->
    <section class="hero">
        <div class="hero-arc-l"></div>
        <div class="hero-arc-r"></div>

        <div class="container hero-inner">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">

                    <span class="hero-eyebrow">
                        <i class="bi bi-moon-stars-fill"></i> Qurban nusaQu
                    </span>

                    <h1 class="hero-title">
                        Siapkan Qurban <span class="fill-text">Terbaik</span><br>
                        untuk Ibadah yang <span class="fill-text">Sempurna</span>
                    </h1>

                    <p class="hero-sub">
                        Mau Qurban tapi belum ada hewan yang sesuai? Kami siap membantu — hewan berkualitas, harga terjangkau, terkirim tepat waktu.
                    </p>

                    <div class="hero-cta-group">
                        <?php echo "<a class='btn-orange' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $rsl['nama_reseller'] . " ..\n\nIngin Bertanya Tentang Qurban") . "'>
                            <i class='fab fa-whatsapp'></i> Tanya &amp; Pesan Sekarang
                        </a>"; ?>
                        <a href="https://youtu.be/QjwEf095glw?si=62svckjTgphi9MYy" class="btn-outline-orange" target="_blank">
                            <i class="bi bi-play-circle-fill"></i> Lihat Testimoni
                        </a>
                    </div>

                    <!-- Trust badges -->
                    <div class="hero-trust-row">
                        <div class="trust-badge">
                            <i class="bi bi-shield-fill-check"></i> Bergaransi 100%
                        </div>
                        <div class="trust-badge">
                            <i class="bi bi-truck-front-fill"></i> Free Kirim Jabodetabek
                        </div>
                        <div class="trust-badge">
                            <i class="bi bi-airplane-fill"></i> Berhadiah Umroh
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ░░ STATS ░░ -->
    <section class="stats-strip">
        <div class="container">
            <div class="row align-items-center text-center g-4">
                <div class="col-6 col-md-3">
                    <div class="stat-box">
                        <div class="stat-num" data-count="500" data-suffix="+">0</div>
                        <div class="stat-lbl">Mitra Qurban</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box">
                        <div class="stat-num" data-count="5" data-suffix=" Tahun">0</div>
                        <div class="stat-lbl">Pengalaman</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box">
                        <div class="stat-num" data-count="100" data-suffix="%">0</div>
                        <div class="stat-lbl">Bergaransi</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-box">
                        <div class="stat-num" data-count="3100" data-suffix="+">0</div>
                        <div class="stat-lbl">Hewan Qurban</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ BENEFITS ░░ -->
    <section class="benefits-section section-pad">
        <div class="container">
            <div class="sec-head">
                <span class="sec-label">Mengapa Memilih Kami</span>
                <h2 class="sec-title">8 Keunggulan nusaQu<br>yang Tidak Bisa Diabaikan</h2>
                <p class="sec-sub">Kami memastikan setiap detail qurban Anda terpenuhi dengan standar terbaik</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-award-fill"></i></div>
                        <h5>Hewan Lebih Berkualitas</h5>
                        <p>Proses penggemukan profesional, pakan terbaik, dikontrol rutin oleh Dinas Peternakan dan Dokter Hewan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-cash-coin"></i></div>
                        <h5>Jaminan Harga Murah</h5>
                        <p>Harga sudah termasuk biaya pengiriman Jabodetabek, kesehatan, perawatan, dan sertifikat hewan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-fingerprint"></i></div>
                        <h5>Jaminan Tidak Tertukar</h5>
                        <p>Setiap hewan memiliki kode unik (eartag/necktag) yang tercantum di member area, menjamin identitas hewan.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-graph-up-arrow"></i></div>
                        <h5>Laporan Transparan</h5>
                        <p>Pantau perkembangan hewan secara real time lewat member area di app.nusaqu.id kapan pun Anda mau.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-airplane-fill"></i></div>
                        <h5>Berhadiah Umroh</h5>
                        <p>Setiap pembelian berkesempatan mendapat hadiah umroh yang diundi 3 hari setelah Idul Adha.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-shield-fill-check"></i></div>
                        <h5>Bergaransi Penuh</h5>
                        <p>Jika hewan sakit/mati/cacat sebelum H-Qurban, kami ganti hewan lain dengan harga sama atau cashback 100%.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-display"></i></div>
                        <h5>Sistem Member Area</h5>
                        <p>Monitoring perkembangan, pembayaran hingga pengiriman secara real time cukup dari website.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon-wrap"><i class="bi bi-collection-fill"></i></div>
                        <h5>Pilihan Beragam</h5>
                        <p>Sapi Simental, Limousin, Pegon, PO, Brangus, Brahman, Kambing, dan Domba. Ada banyak pilihan untuk Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ ALUR ░░ -->
    <section class="process-section section-pad">
        <div class="container">
            <div class="sec-head">
                <span class="sec-label">Cara Pesan</span>
                <h2 class="sec-title">Alur Qurban nusaQu<br>Cukup 4 Langkah</h2>
                <p class="sec-sub">Proses mudah, cepat, dan transparan dari awal hingga hewan tiba di lokasi Anda</p>
            </div>

            <div class="row align-items-center g-3">
                <div class="col-lg-2 col-md-6">
                    <div class="step-card">
                        <div class="step-num">1</div>
                        <h5>Pilih Hewan</h5>
                        <p>Lihat katalog online di solusiqurban.com atau kunjungi langsung ke kandang kami.</p>
                    </div>
                </div>
                <div class="col-lg-auto d-none d-lg-flex">
                    <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <div class="step-card">
                        <div class="step-num">2</div>
                        <h5>Bayar DP</h5>
                        <p>Membayar DP dan mendapatkan kuitansi sebagai bukti kepemilikan hewan qurban.</p>
                    </div>
                </div>
                <div class="col-lg-auto d-none d-lg-flex">
                    <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-num">3</div>
                        <h5>Dapat Member Area</h5>
                        <p>Akses member area untuk memantau perkembangan dan melakukan pembayaran lanjutan.</p>
                    </div>
                </div>
                <div class="col-lg-auto d-none d-lg-flex">
                    <div class="step-arrow"><i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-num">4</div>
                        <h5>Hewan Dikirim</h5>
                        <p>Hewan qurban dikirim ke alamat Anda saat Idul Adha tiba, tepat waktu dan sehat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ GALERI ░░ -->
    <section class="gallery-section section-pad">
        <div class="container">
            <div class="sec-head">
                <span class="sec-label">Dokumentasi</span>
                <h2 class="sec-title">Lihat Langsung Kualitas<br>Hewan Qurban Kami</h2>
                <p class="sec-sub">Dirawat profesional setiap hari di kandang modern yang bersih dan nyaman</p>
            </div>

            <div class="gallery-filter-wrap">
                <button class="gal-filter-btn active" data-gfilter="all">Semua</button>
                <button class="gal-filter-btn" data-gfilter="sapi">Sapi</button>
                <button class="gal-filter-btn" data-gfilter="domba">Domba</button>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 gal-item" data-gcat="sapi">
                    <img src="<?= base_url('assets/img/port1.png');?>" alt="Sapi Qurban">
                    <div class="gal-overlay"><span>Sapi Berkualitas Premium</span></div>
                </div>
                <div class="col-lg-4 col-md-6 gal-item" data-gcat="sapi">
                    <img src="<?= base_url('assets/img/port2.png');?>" alt="Sapi Qurban">
                    <div class="gal-overlay"><span>Perawatan Profesional</span></div>
                </div>
                <div class="col-lg-4 col-md-6 gal-item" data-gcat="sapi">
                    <img src="<?= base_url('assets/img/port3.png');?>" alt="Sapi Qurban">
                    <div class="gal-overlay"><span>Kandang Modern & Bersih</span></div>
                </div>
                <div class="col-lg-4 col-md-6 gal-item" data-gcat="domba">
                    <img src="<?= base_url('assets/img/port4.png');?>" alt="Domba Qurban">
                    <div class="gal-overlay"><span>Domba Sehat & Gemuk</span></div>
                </div>
                <div class="col-lg-4 col-md-6 gal-item" data-gcat="domba">
                    <img src="<?= base_url('assets/img/port5.png');?>" alt="Domba Qurban">
                    <div class="gal-overlay"><span>Berbagai Pilihan Hewan</span></div>
                </div>
                <div class="col-lg-4 col-md-6 gal-item" data-gcat="domba">
                    <img src="<?= base_url('assets/img/port6.png');?>" alt="Domba Qurban">
                    <div class="gal-overlay"><span>Terawat dengan Penuh Kasih</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ YUK DAFTAR ░░ -->
    <section class="daftar-section section-pad">
        <div class="container">
            <div class="sec-head">
                <span class="sec-label">Yuk Daftar</span>
                <h2 class="sec-title">Masih Belum Yakin?<br>Ini Alasannya!</h2>
            </div>

            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Sistem penggemukan aktif berjalan sepanjang tahun</span>
                            </div>
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Dokter hewan & lulusan S1 Peternakan terlibat langsung</span>
                            </div>
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Pakan berkualitas, vitamin, & vaksin lengkap</span>
                            </div>
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Kandang modern, bersih 2x sehari</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Pembayaran fleksibel, DP langsung pilih hewan</span>
                            </div>
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Gratis pengiriman Jabodetabek</span>
                            </div>
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Garansi hewan sakit/mati — ganti atau cashback</span>
                            </div>
                            <div class="daftar-list-item">
                                <span class="icon-check"><i class="bi bi-check-lg"></i></span>
                                <span class="item-text">Bonus souvenir setiap pembelian hewan qurban</span>
                            </div>
                        </div>
                    </div>

                    <div class="highlight-pill d-flex align-items-center gap-3 mt-4">
                        <i class="bi bi-phone-fill fs-4 flex-shrink-0"></i>
                        <span>Bisa order & pantau hewan kapan saja dari HP — mudah, ringan, dan transparan</span>
                    </div>

                    <div class="mt-4">
                        <?php echo "<a class='btn-orange' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $rsl['nama_reseller'] . " ..\n\nIngin Pesan Hewan Qurban") . "'>
                            <i class='fab fa-whatsapp'></i> Pesan Sekarang
                        </a>"; ?>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div style="background:white;border-radius:var(--radius-lg);padding:36px;box-shadow:var(--shadow-card);border-top:5px solid var(--orange);">
                        <h4 style="font-size:1.3rem;font-weight:800;margin-bottom:24px;color:var(--ink);">
                            Info Harga &amp; Layanan
                        </h4>

                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div style="width:42px;height:42px;background:rgba(255,107,0,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:20px;color:var(--orange);">
                                <i class="bi bi-tag-fill"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;color:var(--ink);margin-bottom:4px;">Harga Mulai</div>
                                <div style="font-size:13.5px;color:var(--ink-muted);">Domba &amp; Kambing mulai <strong>Rp 2.500.000</strong><br>Sapi mulai <strong>Rp 17.000.000</strong> (termasuk ongkir Jabodetabek)</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div style="width:42px;height:42px;background:rgba(255,107,0,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:20px;color:var(--orange);">
                                <i class="bi bi-scissors"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;color:var(--ink);margin-bottom:4px;">Pemotongan di Kandang</div>
                                <div style="font-size:13.5px;color:var(--ink-muted);">Kami menyediakan fasilitas pemotongan sesuai syariat (Sertifikat Halal <em>Jasa Penyembelihan</em>).</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3 mb-4">
                            <div style="width:42px;height:42px;background:rgba(255,107,0,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:20px;color:var(--orange);">
                                <i class="bi bi-gift-fill"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;color:var(--ink);margin-bottom:4px;">Undian Umroh</div>
                                <div style="font-size:13.5px;color:var(--ink-muted);">Kode unik setiap hewan diundi 3 hari setelah Idul Adha. Hadiah dari anggaran marketing — bukan dari kontribusi peserta (halal, bukan judi).</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div style="width:42px;height:42px;background:rgba(255,107,0,0.1);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:20px;color:var(--orange);">
                                <i class="bi bi-truck-front-fill"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;color:var(--ink);margin-bottom:4px;">Pengiriman Fleksibel</div>
                                <div style="font-size:13.5px;color:var(--ink-muted);">Mulai H-4 sampai H+3 Idul Adha. Luar Jabodetabek ada ongkir per mobil — semakin banyak, semakin hemat.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ TESTIMONI ░░ -->
    <section class="testi-section section-pad">
        <div class="container">
            <div class="sec-head">
                <span class="sec-label">Testimoni</span>
                <h2 class="sec-title">Kata Mereka yang Sudah<br>Qurban Bersama Kami</h2>
                <p class="sec-sub">Kepercayaan ribuan mitra adalah motivasi terbesar kami</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="testi-card">
                        <div class="testi-quote">"</div>
                        <p class="testi-text">
                            "Saya setiap tahun Qurban bersama nusaQu, Alhamdulillah tidak pernah dikecewakan. Setiap tahun selalu mendapatkan sapi rawatan dengan kualitas terbaik. Alhamdulillah saya selalu merekomendasikan ke rekan yang lain untuk ikut Qurban di nusaQu."
                        </p>
                        <div class="testi-author">
                            <div class="testi-avatar">BE</div>
                            <div>
                                <p class="testi-name">Bu Ety</p>
                                <p class="testi-loc">Masjid Akmalia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ FAQ ░░ -->
    <section class="faq-section section-pad">
        <div class="container">
            <div class="sec-head">
                <span class="sec-label">FAQ</span>
                <h2 class="sec-title">Pertanyaan yang Sering<br>Ditanyakan</h2>
                <p class="sec-sub">Temukan jawaban atas pertanyaan umum seputar pembelian hewan qurban di nusaQu</p>
            </div>

            <div class="faq-grid">
                <div>
                    <div class="faq-item">
                        <div class="faq-q">
                            <div class="faq-q-icon"><i class="bi bi-receipt"></i></div>
                            <h6>Harga Sudah Termasuk Apa Saja?</h6>
                            <i class="bi bi-chevron-down faq-chevron"></i>
                        </div>
                        <div class="faq-body">
                            <p>Harga sudah termasuk biaya perawatan, kesehatan, sertifikat dan gratis ongkir se-Jabodetabek.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q">
                            <div class="faq-q-icon"><i class="bi bi-shield-fill-check"></i></div>
                            <h6>Apakah Ada Garansi Pembelian Hewan?</h6>
                            <i class="bi bi-chevron-down faq-chevron"></i>
                        </div>
                        <div class="faq-body">
                            <p>Kami bertanggung jawab penuh jika sapi sakit/mati/cacat dengan memberikan pilihan hewan lain dengan harga sama atau cashback 100%.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q">
                            <div class="faq-q-icon"><i class="bi bi-currency-dollar"></i></div>
                            <h6>Berapa Harga Qurban yang Tersedia?</h6>
                            <i class="bi bi-chevron-down faq-chevron"></i>
                        </div>
                        <div class="faq-body">
                            <p>Tersedia berbagai jenis dan ukuran: domba dan kambing mulai Rp 2.500.000, serta sapi mulai Rp 17.000.000.</p>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="faq-item">
                        <div class="faq-q">
                            <div class="faq-q-icon"><i class="bi bi-airplane-fill"></i></div>
                            <h6>Bagaimana Ketentuan Hadiah Umrah?</h6>
                            <i class="bi bi-chevron-down faq-chevron"></i>
                        </div>
                        <div class="faq-body">
                            <p>Setiap hewan qurban memiliki kode unik yang diundi 3 hari setelah Idul Adha. Hadiah dari anggaran marketing, bukan dari uang peserta.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q">
                            <div class="faq-q-icon"><i class="bi bi-question-circle-fill"></i></div>
                            <h6>Apakah Undian Umrah Termasuk Judi?</h6>
                            <i class="bi bi-chevron-down faq-chevron"></i>
                        </div>
                        <div class="faq-body">
                            <p>Tidak. Hadiah umroh berasal dari anggaran marketing PT Nusa Sentosa Indonesia, bukan dari kontribusi para peserta sehingga tidak termasuk judi.</p>
                        </div>
                    </div>
                    <div class="faq-item">
                        <div class="faq-q">
                            <div class="faq-q-icon"><i class="bi bi-scissors"></i></div>
                            <h6>Apakah Bisa Pemotongan di Kandang?</h6>
                            <i class="bi bi-chevron-down faq-chevron"></i>
                        </div>
                        <div class="faq-body">
                            <p>Bisa. Kami menyediakan fasilitas pemotongan di kandang sesuai syariat Islam (Sertifikat Halal Jasa Penyembelihan No. ID32110003211870423).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ CTA FINAL ░░ -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-inner">
                <h2>Segera Daftar & Survei Sekarang!</h2>
                <p>Kuota Sangat <strong>Terbatas</strong> — Jangan Sampai Kehabisan!</p>
                <div>
                    <?php echo "<a class='btn-cta-white' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $rsl['nama_reseller'] . " ..\n\nIngin Bertanya Tentang Qurban Terima Kasih") . "'>
                        <i class='fab fa-whatsapp fs-5'></i> Hubungi Kami Sekarang
                    </a>"; ?>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const navbar = document.querySelector('.navbar-main');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        document.querySelectorAll('.faq-q').forEach(q => {
            q.addEventListener('click', () => {
                const item = q.closest('.faq-item');
                const isOpen = item.classList.contains('open');
                document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
                if (!isOpen) item.classList.add('open');
            });
        });

        document.querySelectorAll('.gal-filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.gal-filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const cat = btn.dataset.gfilter;
                document.querySelectorAll('.gal-item').forEach(item => {
                    if (cat === 'all' || item.dataset.gcat === cat) {
                        item.style.opacity = '0';
                        item.style.display = 'block';
                        setTimeout(() => { item.style.opacity = '1'; item.style.transition = 'opacity 0.3s'; }, 20);
                    } else {
                        item.style.opacity = '0';
                        setTimeout(() => { item.style.display = 'none'; }, 300);
                    }
                });
            });
        });

        function animateCounter(el) {
            const target = parseInt(el.dataset.count, 10);
            const suffix = el.dataset.suffix || '';
            const dur = 1800;
            const start = performance.now();
            const ease = t => t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
            const tick = now => {
                const p = Math.min((now - start) / dur, 1);
                el.textContent = Math.floor(ease(p) * target).toLocaleString('id-ID') + suffix;
                if (p < 1) requestAnimationFrame(tick);
                else el.textContent = target.toLocaleString('id-ID') + suffix;
            };
            requestAnimationFrame(tick);
        }

        const statsEl = document.querySelector('.stats-strip');
        let fired = false;
        new IntersectionObserver(entries => {
            if (entries[0].isIntersecting && !fired) {
                fired = true;
                document.querySelectorAll('.stat-num[data-count]').forEach(animateCounter);
            }
        }, { threshold: 0.4 }).observe(statsEl);

        const io = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('fade-up'); io.unobserve(e.target); }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.benefit-card, .step-card, .gal-item, .testi-card, .daftar-list-item').forEach(el => io.observe(el));
    </script>
</body>
</html>