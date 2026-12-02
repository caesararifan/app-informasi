<!doctype html>
<html lang="en">
<head>
    <title><?= $title ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-orange: #ff7f0e;
            --primary-dark: #e66b00;
            --secondary-orange: #ff9a56;
            --light-bg: #fff9f5;
            --text-dark: #2c3e50;
            --text-gray: #6c757d;
        }
        
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        body {
            overflow-x: hidden;
            color: var(--text-dark);
        }
        
        /* Navbar Modern */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        
        .navbar-modern.scrolled {
            padding: 10px 0;
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
        }
        
        .navbar-brand img {
            height: 45px;
            transition: all 0.3s ease;
        }
        
        .btn-wa-nav {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
        }
        
        .btn-wa-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(37, 211, 102, 0.4);
            color: white;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #fff9f5 0%, #ffe8d6 100%);
            padding: 100px 0 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="%23ff7f0e" opacity="0.1"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-badge {
            display: inline-block;
            background: linear-gradient(135deg, rgba(255,127,14,0.1) 0%, rgba(255,154,86,0.1) 100%);
            color: var(--primary-orange);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
            border: 2px solid rgba(255,127,14,0.2);
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.2;
            margin-bottom: 20px;
        }
        
        .hero-title .highlight {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--text-gray);
            margin-bottom: 40px;
            line-height: 1.8;
        }
        
        .pain-point {
            background: white;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }
        
        .pain-point:hover {
            transform: translateX(10px);
            box-shadow: 0 6px 25px rgba(0,0,0,0.1);
        }
        
        .pain-point i {
            font-size: 24px;
            color: #e74c3c;
            flex-shrink: 0;
        }
        
        .pain-point p {
            margin: 0;
            color: var(--text-dark);
            font-weight: 500;
        }
        
        .solution-box {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-top: 40px;
            box-shadow: 0 10px 40px rgba(255,127,14,0.3);
        }
        
        .solution-box h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .solution-box p {
            font-size: 1.1rem;
            margin: 0;
            opacity: 0.95;
        }
        
        /* CTA Buttons */
        .btn-primary-modern {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 25px rgba(255,127,14,0.35);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary-modern:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(255,127,14,0.45);
            color: white;
        }
        
        .btn-secondary-modern {
            background: white;
            color: var(--primary-orange);
            border: 2px solid var(--primary-orange);
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-secondary-modern:hover {
            background: var(--primary-orange);
            color: white;
            transform: translateY(-3px);
        }
        
        /* Section Titles */
        .section-modern {
            padding: 80px 0;
        }
        
        .section-title-modern {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title-modern .badge-title {
            display: inline-block;
            background: linear-gradient(135deg, rgba(255,127,14,0.1) 0%, rgba(255,154,86,0.1) 100%);
            color: var(--primary-orange);
            padding: 8px 25px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .section-title-modern h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 15px;
        }
        
        .section-title-modern p {
            font-size: 1.1rem;
            color: var(--text-gray);
            max-width: 700px;
            margin: 0 auto;
        }
        
        /* Benefits Cards */
        .benefit-card {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .benefit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }
        
        .benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 45px rgba(255,127,14,0.15);
            border-color: var(--primary-orange);
        }
        
        .benefit-card:hover::before {
            transform: scaleX(1);
        }
        
        .benefit-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(255,127,14,0.1) 0%, rgba(255,154,86,0.1) 100%);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            transition: all 0.3s ease;
        }
        
        .benefit-card:hover .benefit-icon {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            transform: scale(1.1) rotate(5deg);
        }
        
        .benefit-icon i {
            font-size: 32px;
            color: var(--primary-orange);
            transition: all 0.3s ease;
        }
        
        .benefit-card:hover .benefit-icon i {
            color: white;
        }
        
        .benefit-card h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
        }
        
        .benefit-card p {
            color: var(--text-gray);
            line-height: 1.7;
            margin: 0;
        }
        
        /* Process Steps */
        .process-section {
            background: linear-gradient(135deg, #fff9f5 0%, white 100%);
        }
        
        .process-timeline {
            position: relative;
            padding: 40px 0;
        }
        
        .process-step {
            position: relative;
            margin-bottom: 40px;
        }
        
        .step-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
        }
        
        .step-number {
            position: absolute;
            top: -20px;
            left: 30px;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 20px;
            box-shadow: 0 5px 20px rgba(255,127,14,0.4);
        }
        
        .step-card h4 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
            margin-top: 15px;
        }
        
        .step-card p {
            color: var(--text-gray);
            margin: 0;
            line-height: 1.7;
        }
        
        .step-arrow {
            position: absolute;
            right: -40px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 30px;
            color: var(--primary-orange);
            opacity: 0.3;
        }
        
        /* Portfolio/Gallery */
        .portfolio-section {
            background: white;
        }
        
        .portfolio-filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 12px 30px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 50px;
            font-weight: 600;
            color: var(--text-gray);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
            border-color: var(--primary-orange);
            color: white;
            transform: translateY(-2px);
        }
        
        .portfolio-item {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: relative;
            margin-bottom: 30px;
        }
        
        .portfolio-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 45px rgba(0,0,0,0.15);
        }
        
        .portfolio-item img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: all 0.3s ease;
        }
        
        .portfolio-item:hover img {
            transform: scale(1.05);
        }
        
        .portfolio-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
            padding: 25px;
            transform: translateY(100%);
            transition: all 0.3s ease;
        }
        
        .portfolio-item:hover .portfolio-overlay {
            transform: translateY(0);
        }
        
        .portfolio-overlay h4 {
            color: white;
            font-weight: 700;
            margin: 0;
        }
        
        /* Testimonial */
        .testimonial-section {
            background: linear-gradient(135deg, var(--light-bg) 0%, white 100%);
        }
        
        .testimonial-card {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            position: relative;
            margin: 20px 0;
        }
        
        .quote-icon {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 60px;
            color: rgba(255,127,14,0.1);
        }
        
        .testimonial-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-dark);
            font-style: italic;
            margin-bottom: 25px;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .author-avatar {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 24px;
        }
        
        .author-info h5 {
            margin: 0;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .author-info p {
            margin: 0;
            color: var(--text-gray);
            font-size: 14px;
        }
        
        /* =============================================
           FAQ MODERN - 2 COLUMN GRID LAYOUT
           ============================================= */
        .faq-section {
            background: white;
            padding: 80px 0;
        }
        
        .faq-modern-item {
            margin-bottom: 20px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            background: white;
            transition: all 0.3s ease;
            /* Ensure items stretch full height within their column */
            display: flex;
            flex-direction: column;
        }
        
        .faq-modern-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        
        .faq-question {
            padding: 20px 25px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
        }
        
        .faq-icon-box {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .faq-icon-box i {
            font-size: 20px;
            color: white;
        }
        
        .faq-question h5 {
            margin: 0;
            color: white;
            font-weight: 600;
            flex-grow: 1;
            font-size: 15px;
            line-height: 1.4;
        }
        
        .faq-toggle {
            font-size: 18px;
            color: white;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }
        
        .faq-modern-item.active .faq-toggle {
            transform: rotate(180deg);
        }
        
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.4s ease;
            padding: 0 25px;
        }
        
        .faq-modern-item.active .faq-answer {
            max-height: 500px;
            padding: 20px 25px;
        }
        
        .faq-answer p {
            padding: 0;
            margin: 0;
            color: var(--text-gray);
            line-height: 1.8;
            font-size: 14px;
            border-top: 2px solid var(--light-bg);
            padding-top: 15px;
        }

        /* FAQ 2-column grid wrapper */
        .faq-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 24px;
            align-items: start;
        }

        @media (max-width: 768px) {
            .faq-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* CTA Final */
        .cta-final {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .cta-final::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .cta-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }
        
        .cta-content h2 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .cta-content p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            opacity: 0.95;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-white {
            background: white;
            color: var(--primary-orange);
            padding: 18px 45px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 18px;
            border: 3px solid transparent;
            transition: all 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 8px 30px rgba(255,255,255,0.35);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-white::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,127,14,0.12) 0%, rgba(255,255,255,0) 100%);
            opacity: 0;
            transition: opacity 0.35s ease;
            z-index: -1;
            border-radius: 50px;
        }

        .btn-white:hover {
            transform: translateY(-5px) scale(1.04);
            box-shadow: 0 18px 50px rgba(255,255,255,0.5), 0 0 0 4px rgba(255,255,255,0.25);
            color: var(--primary-dark);
            border-color: rgba(255,255,255,0.6);
        }

        .btn-white:hover::before {
            opacity: 1;
        }

        .btn-white:active {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 8px 25px rgba(255,255,255,0.35);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title-modern h2 {
                font-size: 2rem;
            }
            
            .benefit-card {
                margin-bottom: 20px;
            }
            
            .step-arrow {
                display: none;
            }
            
            .cta-content h2 {
                font-size: 2rem;
            }
            
            .navbar-brand img {
                height: 35px;
            }
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out;
        }
        
        /* Helper utility classes */
        .text-dark-custom { color: var(--text-dark) !important; }
        .text-orange      { color: var(--primary-orange) !important; }

        /* Daftar Sekarang Section */
        .daftar-section {
            background: linear-gradient(135deg, #fff9f5 0%, white 100%);
        }

        .daftar-img-wrap img {
            max-height: 480px;
            object-fit: cover;
            box-shadow: 0 15px 50px rgba(255,127,14,0.15);
        }

        .daftar-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 16px;
            margin-bottom: 10px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            font-weight: 500;
            color: var(--text-dark);
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .daftar-list li:hover {
            transform: translateX(6px);
            box-shadow: 0 5px 20px rgba(255,127,14,0.12);
        }

        .daftar-icon {
            flex-shrink: 0;
            color: var(--primary-orange);
            font-size: 20px;
            margin-top: 1px;
        }

        .daftar-highlight-box {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 18px 24px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 15px;
            line-height: 1.6;
            box-shadow: 0 8px 25px rgba(255,127,14,0.3);
        }

        .daftar-highlight-box i {
            font-size: 20px;
        }

        /* Stats Counter */
        .stats-section {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--primary-dark) 100%);
            padding: 60px 0;
            margin: 80px 0;
        }
        
        .stat-item {
            text-align: center;
            color: white;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-modern sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="<?= base_url('assets/img/nusaqu.png'); ?>" alt="NusaQu">
            </a>
            
            <?php
            $nomorhp = strip_tags(trim($nohp));     
            $nomorhp = str_replace([" ", "(", ")", ".", "-"], "", $nomorhp); 
            
            $nohp_dasar = $nomorhp;
            if (substr($nomorhp, 0, 3) == '+62') {
                $nohp_dasar = '0' . substr($nomorhp, 3);
            } elseif (substr($nomorhp, 0, 2) == '62') {
                $nohp_dasar = '0' . substr($nomorhp, 2);
            }

            $nohp_0 = $nohp_dasar;                  // format: 0812...
            $nohp_62 = '62' . substr($nohp_0, 1);   // format: 62812...
            $nohp_plus62 = '+' . $nohp_62;          // format: +62812...

            $this->db->where_in('no_reseller', [$nohp_0, $nohp_62, $nohp_plus62]);
            $rsl = $this->db->get('reseller')->row_array();

            $nama_reseller = isset($rsl['nama_reseller']) ? $rsl['nama_reseller'] : 'Kak';

            $userphonegsm = $nohp_62; 
            
            echo "<a class='btn btn-wa-nav' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $nama_reseller . " ..\n\nIngin Bertanya Tentang Tabungan Qurban Terima Kasih") . "'>
                <i class='fab fa-whatsapp'></i> Hubungi Kami
            </a>";
            ?>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content">
                    <span class="hero-badge">💰 Tabungan Qurban nusaQu</span>
                    <h1 class="hero-title">
                        Wujudkan Qurban <span class="highlight">Impian</span> dengan Cara yang Lebih <span class="highlight">Mudah</span>
                    </h1>
                    <p class="hero-subtitle">
                        Nabung qurban jadi lebih ringan, terencana dan berkualitas. Pilih hewan sekarang, bayar bertahap sampai Idul Adha!
                    </p>
                    
                    <div class="d-flex gap-3 flex-wrap mb-5">
                        <?php
                        echo "<a class='btn btn-primary-modern' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $rsl['nama_reseller'] . " ..\n\nIngin Bertanya Tentang Tabungan Qurban") . "'>
                            <i class='fab fa-whatsapp'></i> Mulai Nabung Sekarang
                        </a>";
                        ?>
                        <a href="https://youtu.be/L9h0cX5BCqU?si=C2xqIa6_2usUPjNe" class="btn btn-secondary-modern" target="_blank">
                            <i class="bi bi-play-circle"></i> Tonton Video
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="pain-points-wrapper">
                        <h4 class="fw-bold mb-4 text-dark-custom">
                            <i class="bi bi-emoji-frown text-orange"></i>
                            Pernah Gak Sih Ngalamin?
                        </h4>
                        
                        <div class="pain-point">
                            <i class="bi bi-x-circle-fill"></i>
                            <p>Mau beli hewan qurban tapi harganya mahal dan tidak ada garansi kualitas</p>
                        </div>
                        
                        <div class="pain-point">
                            <i class="bi bi-x-circle-fill"></i>
                            <p>Pengen banget berqurban tapi uangnya nggak bisa kumpul, selalu aja habis</p>
                        </div>
                        
                        <div class="pain-point">
                            <i class="bi bi-x-circle-fill"></i>
                            <p>Udah nabung tapi pas mau beli hewan qurban, harganya mahal karena sudah mepet Idul Adha</p>
                        </div>
                        
                        <div class="pain-point">
                            <i class="bi bi-x-circle-fill"></i>
                            <p>Udah nabung tapi uangnya tidak bisa langsung dibelikan qurban</p>
                        </div>
                        
                        <div class="solution-box">
                            <h3><i class="bi bi-check-circle"></i> Solusinya Ada!</h3>
                            <p>Cukup DP 1 juta, langsung pilih hewan Qurban dan nabung <strong>semampunya</strong> sampai Idul Adha</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="500" data-suffix="+">0</div>
                        <div class="stat-label">Mitra Qurban</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="5" data-suffix=" Tahun">0</div>
                        <div class="stat-label">Pengalaman</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="100" data-suffix="%">0</div>
                        <div class="stat-label">Bergaransi</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number" data-count="3100" data-suffix="+">0</div>
                        <div class="stat-label">Hewan Qurban</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="section-modern">
        <div class="container">
            <div class="section-title-modern">
                <span class="badge-title">Keuntungan</span>
                <h2>Mengapa Harus Pilih Tabungan Qurban nusaQu?</h2>
                <p>8 Keuntungan luar biasa yang akan Anda dapatkan dengan bergabung bersama kami</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-award"></i>
                        </div>
                        <h4>Hewan Lebih Berkualitas</h4>
                        <p>Hewan qurban rawatan lebih berkualitas dengan pakan terbaik dan dikontrol rutin oleh Dokter Hewan nusaQu dan Dinas Peternakan</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <h4>Jaminan Murah</h4>
                        <p>Harga hewan qurban dengan skema Tabungan Qurban lebih murah dibanding dengan pembelian saat mendekati Idul Adha</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-file-earmark-check"></i>
                        </div>
                        <h4>Kontrak Kepemilikan</h4>
                        <p>Setiap Tabungan Qurban nusaQu akan mendapatkan dokumen kontrak kepemilikan ternak dengan materai elektronik sesuai UU ITE</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h4>Laporan Transparan</h4>
                        <p>Laporan perkembangan transparan melalui member area di app.nusaqu.id dan bisa dipantau setiap saat di kandang</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-airplane"></i>
                        </div>
                        <h4>Berhadiah Umroh</h4>
                        <p>Setiap pembelian qurban di Nusa Sentosa Farm berkesempatan untuk mendapatkan hadiah umroh yang akan diundi setelah Idul Adha</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Bergaransi</h4>
                        <p>Garansi bobot sesuai dengan kontrak. Kami juga bertanggung jawab jika sakit/mati/cacat dengan memberikan pilihan hewan qurban lain dengan bobot sama</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <h4>Kartu Tabungan Digital</h4>
                        <p>Peserta tabungan qurban akan mendapatkan kartu tabungan qurban yang bisa dilihat lewat website untuk memudahkan dalam melakukan pembayaran</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="bi bi-hand-thumbs-up"></i>
                        </div>
                        <h4>Langsung Pilih</h4>
                        <p>Dengan DP cukup 1 Juta sudah bisa langsung memilih hewan qurban dan bisa memantau perkembangan hewan qurban setiap saat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="section-modern process-section">
        <div class="container">
            <div class="section-title-modern">
                <span class="badge-title">Proses</span>
                <h2>Cara Mudah Ikut Tabungan Qurban</h2>
                <p>Hanya 4 langkah sederhana untuk memiliki hewan qurban impian Anda</p>
            </div>
            
            <div class="process-timeline">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-card">
                            <div class="step-number">1</div>
                            <h4>Memilih Hewan</h4>
                            <p>Memilih hewan melalui katalog online di solusiqurban.com atau datang langsung ke kandang</p>
                        </div>
                        <div class="step-arrow d-none d-lg-block">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-card">
                            <div class="step-number">2</div>
                            <h4>Kontrak</h4>
                            <p>Membayar DP dan menandatangani kontrak perjanjian secara elektronik</p>
                        </div>
                        <div class="step-arrow d-none d-lg-block">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-card">
                            <div class="step-number">3</div>
                            <h4>Member Area</h4>
                            <p>Mendapatkan member area untuk memantau perkembangan dan pembayaran</p>
                        </div>
                        <div class="step-arrow d-none d-lg-block">
                            <i class="bi bi-arrow-right"></i>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-card">
                            <div class="step-number">4</div>
                            <h4>Selesai</h4>
                            <p>Hewan Qurban akan dikirim sesuai alamat pengiriman saat Idul Adha</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio/Gallery Section -->
    <section class="section-modern portfolio-section">
        <div class="container">
            <div class="section-title-modern">
                <span class="badge-title">Galeri</span>
                <h2>Dokumentasi Hewan Qurban Kami</h2>
                <p>Lihat kualitas hewan qurban yang kami rawat dengan penuh perhatian</p>
            </div>
            
            <div class="portfolio-filters">
                <button class="filter-btn active" data-filter="all">Semua</button>
                <button class="filter-btn" data-filter="sapi">Sapi</button>
                <button class="filter-btn" data-filter="domba">Domba</button>
            </div>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 portfolio-item" data-category="sapi">
                    <img src="<?= base_url('assets/img/port1.png');?>" alt="Sapi Qurban">
                    <div class="portfolio-overlay">
                        <h4>Sapi Berkualitas Premium</h4>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 portfolio-item" data-category="sapi">
                    <img src="<?= base_url('assets/img/port2.png');?>" alt="Sapi Qurban">
                    <div class="portfolio-overlay">
                        <h4>Perawatan Terbaik</h4>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 portfolio-item" data-category="sapi">
                    <img src="<?= base_url('assets/img/port3.png');?>" alt="Sapi Qurban">
                    <div class="portfolio-overlay">
                        <h4>Kandang Modern</h4>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 portfolio-item" data-category="domba">
                    <img src="<?= base_url('assets/img/port4.png');?>" alt="Domba Qurban">
                    <div class="portfolio-overlay">
                        <h4>Domba Sehat & Gemuk</h4>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 portfolio-item" data-category="domba">
                    <img src="<?= base_url('assets/img/port5.png');?>" alt="Domba Qurban">
                    <div class="portfolio-overlay">
                        <h4>Berbagai Pilihan</h4>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 portfolio-item" data-category="domba">
                    <img src="<?= base_url('assets/img/port6.png');?>" alt="Domba Qurban">
                    <div class="portfolio-overlay">
                        <h4>Terawat dengan Baik</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="section-modern testimonial-section">
        <div class="container">
            <div class="section-title-modern">
                <span class="badge-title">Testimoni</span>
                <h2>Apa Kata Mereka?</h2>
                <p>Kepercayaan pelanggan adalah kebanggaan kami</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="testimonial-card">
                        <i class="bi bi-quote quote-icon"></i>
                        <p class="testimonial-text">
                            "Saya setiap tahun mengikuti program Tabungan Qurban bersama nusaQu, Alhamdulillah tidak pernah dikecewakan, setiap tahun selalu mendapatkan sapi rawatan dengan kualitas terbaik. Alhamdulillah saya selalu merekomendasikan ke rekan yang lain untuk ikut Tabungan Qurban di nusaQu"
                        </p>
                        <div class="testimonial-author">
                            <div class="author-avatar">BE</div>
                            <div class="author-info">
                                <h5>Bu Ety</h5>
                                <p>Masjid Akmalia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Sekarang Section -->
    <section class="section-modern daftar-section">
        <div class="container">
            <div class="section-title-modern">
                <span class="badge-title">Yuk Daftar</span>
                <h2>Yuk Daftar Sekarang!</h2>
                <h3 class="fw-bold mb-4">Masih Belum Yakin?</h3>
            </div>

            <div class="row align-items-center g-5">
                <!-- Kolom Gambar -->
                <div class="col-lg-6 d-flex justify-content-center">
                    <div class="daftar-img-wrap">
                        <img src="<?= base_url('assets/img/TabunganQurban2026.png');?>" class="img-fluid rounded-4 shadow" alt="Tabungan Qurban 2026">
                    </div>
                </div>

                <!-- Kolom Konten -->
                <div class="col-lg-6">
                    <div class="daftar-content">
                        <ul class="daftar-list list-unstyled mb-1">
                            <li>
                                <span class="daftar-icon"><i class="bi bi-check-circle-fill"></i></span>
                                Harga lebih murah dibandingkan dengan harga saat Idul Adha
                            </li>
                            <li>
                                <span class="daftar-icon"><i class="bi bi-check-circle-fill"></i></span>
                                Hewan Qurban rawatan lebih berkualitas, layak dan sehat
                            </li>
                            <li>
                                <span class="daftar-icon"><i class="bi bi-check-circle-fill"></i></span>
                                Laporan perkembangan hewan qurban transparan melalui website
                            </li>
                            <li>
                                <span class="daftar-icon"><i class="bi bi-check-circle-fill"></i></span>
                                Bergaransi timbang real bobot akhir hewan Qurban
                            </li>
                            <li>
                                <span class="daftar-icon"><i class="bi bi-check-circle-fill"></i></span>
                                Free pengiriman Jabodetabek
                            </li>
                            <li>
                                <span class="daftar-icon"><i class="bi bi-check-circle-fill"></i></span>
                                Jika hewan sakit/mati, diganti hewan sejenis atau uang kembali 100%
                            </li>
                        </ul>

                        <div class="daftar-highlight-box mb-4">
                            <i class="bi bi-phone-fill me-2"></i>
                            Bisa menabung kapan aja dan darimana aja cukup dari HP sehingga mudah dan ringan
                        </div>

                        <?php
                        echo "<a class='btn btn-primary-modern' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $rsl['nama_reseller'] . " ..\n\nIngin Daftar Tabungan Qurban") . "'>
                            <i class='fab fa-whatsapp'></i> Daftar Sekarang
                        </a>";
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section — 2 Column Grid -->
    <section class="faq-section">
        <div class="container">
            <div class="section-title-modern">
                <span class="badge-title">FAQ</span>
                <h2>Pertanyaan yang Sering Ditanyakan</h2>
                <p>Temukan jawaban untuk pertanyaan umum tentang program Tabungan Qurban</p>
            </div>
            
            <div class="faq-grid">

                <!-- Kolom Kiri -->
                <div>
                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-question-circle"></i></div>
                            <h5>Apa itu program kemitraan tabungan qurban?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Program kemitraan tabungan qurban adalah program untuk membantu memudahkan berqurban. Qurban menjadi lebih ringan, terencana dan bermanfaat. Cukup pantau hewan dan pembayaran qurban melalui aplikasi.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-people"></i></div>
                            <h5>Siapa saja yang bisa mengikuti program tabungan qurban?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Program ini dapat diikuti siapa saja. Rata-rata pihak panitia atau DKM masjid atau mushola yang telah mempersiapkan qurban dari jauh-jauh hari agar qurban lebih ringan, lebih terencana dan lebih bermanfaat.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-calendar-check"></i></div>
                            <h5>Berapa lama proses tabungan qurban?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Tabungan qurban dilaksanakan sampai batas pelaksanaan qurban. Semakin lama waktu dari pelaksanaan qurban maka biayanya akan semakin hemat, karena harga sapi akan semakin naik mendekati hari raya Idul Adha.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-shield-check"></i></div>
                            <h5>Bagaimana jika bobot akhir tidak sesuai dengan kesepakatan?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Kami mengaransi bobot qurban sesuai dengan tipe yang sudah dipilih. Jika sampai hari H qurban bobot sapi tidak sesuai maka kami akan mengganti sapi dengan berat yang sesuai dengan tipe sapi yang dipilih.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-eye"></i></div>
                            <h5>Bagaimana cara mitra qurban mengontrol hewan qurbannya?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Para mitra akan mendapat laporan rutin di aplikasi nusaQu minimal 1 bulan sekali yang meliputi berat dan kondisi ternak. Mitra juga bisa datang ke kandang setiap saat untuk mengecek perkembangan ternak.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-truck"></i></div>
                            <h5>Berapa biaya pengiriman qurban?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Free Ongkir khusus Jabodetabek dan diluar Jabodetabek ada ongkir bergantung jarak. Untuk luar Jabodetabek tambahan biaya kirim dihitung per mobil sehingga jika pesan banyak hewan maka akan semakin murah.</p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div>
                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-patch-check"></i></div>
                            <h5>Apakah tabungan qurban nusaQu terpercaya?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Kami telah memiliki legalitas dibawah PT Nusa Sentosa Indonesia. Mitra Tabungan Qurban bisa melihat hewan yang telah dipilih di kandang setiap saat dan bisa memantau melalui aplikasi.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-heart-pulse"></i></div>
                            <h5>Bagaimana jika hewan yang sudah dipilih mati atau sakit?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Jika hewan mati atau sakit maka kami akan mengaransi dan mengganti dengan hewan sejenis atau pengembalian 100% biaya tabungan qurban.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-upc-scan"></i></div>
                            <h5>Bagaimana memastikan hewan tidak tertukar?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Setiap hewan memiliki kode unik yang dipasang di badan berupa (eartag/necktag). Kode unik tersebut juga akan tercantum dalam seluruh dokumen transaksi yang diberikan kepada pelanggan dan tercantum di akun pada aplikasi.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-hand-thumbs-up"></i></div>
                            <h5>Apakah boleh memilih hewannya secara langsung?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Sangat bisa, dengan DP bisa langsung dipilih hewan qurbannya. Jika hewan yang berada di kandang tidak ada yang sesuai dengan keinginan maka kami akan mencarikan dalam waktu 2 minggu hewan sesuai dengan keinginan.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-wallet2"></i></div>
                            <h5>Berapa minimal DP tabungan qurban?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Khusus untuk DKM atau Yayasan tidak ada minimal DP tabungan qurban. Sedang untuk perorangan minimal DP sebesar 30% dari harga tabungan qurban.</p>
                        </div>
                    </div>

                    <div class="faq-modern-item">
                        <div class="faq-question">
                            <div class="faq-icon-box"><i class="bi bi-calendar3"></i></div>
                            <h5>Pengiriman bisa dilakukan berapa hari sebelum hari H Idul Adha?</h5>
                            <i class="bi bi-chevron-down faq-toggle"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Pengiriman bisa dilakukan mulai H-4 hari sampai H+3.</p>
                        </div>
                    </div>
                </div>

            </div><!-- end .faq-grid -->
        </div>
    </section>

    <!-- Final CTA -->
    <section class="cta-final">
        <div class="container">
            <div class="cta-content">
                <h2>Segera Daftar dan Survei Sekarang!</h2>
                <p>Kuota Sangat <strong>Terbatas</strong> - Jangan Sampai Kehabisan!</p>
                <div class="cta-buttons">
                    <?php
                    echo "<a class='btn btn-white' href='https://api.whatsapp.com/send?phone=" . $userphonegsm . "&text=" . urlencode("Hallo " . $rsl['nama_reseller'] . " ..\n\nIngin Bertanya Tentang Tabungan Qurban Terima Kasih") . "'>
                        <i class='fab fa-whatsapp'></i> Hubungi Kami Sekarang
                    </a>";
                    ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-modern');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // FAQ Toggle
        document.querySelectorAll('.faq-modern-item').forEach(item => {
            const question = item.querySelector('.faq-question');
            
            question.addEventListener('click', () => {
                // Close all other items
                document.querySelectorAll('.faq-modern-item').forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
            });
        });
        
        // Portfolio Filter
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const filter = btn.getAttribute('data-filter');
                
                portfolioItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 10);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });
        
        // Smooth scroll for internal links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
        
        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.benefit-card, .step-card, .portfolio-item').forEach(el => {
            observer.observe(el);
        });

        // ── Counter Roll Animation ──────────────────────────────────────────
        function animateCounter(el) {
            const target   = parseInt(el.getAttribute('data-count'), 10);
            const suffix   = el.getAttribute('data-suffix') || '';
            const duration = 1800; // ms
            const startTime = performance.now();

            // Easing: easeOutExpo
            function ease(t) {
                return t === 1 ? 1 : 1 - Math.pow(2, -10 * t);
            }

            function tick(now) {
                const elapsed  = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const value    = Math.floor(ease(progress) * target);
                el.textContent = value.toLocaleString('id-ID') + suffix;
                if (progress < 1) requestAnimationFrame(tick);
                else el.textContent = target.toLocaleString('id-ID') + suffix;
            }

            requestAnimationFrame(tick);
        }

        // Trigger counters when stats section enters viewport (once)
        const statsSection = document.querySelector('.stats-section');
        let countersFired  = false;

        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !countersFired) {
                    countersFired = true;
                    document.querySelectorAll('.stat-number[data-count]').forEach(animateCounter);
                    statsObserver.disconnect();
                }
            });
        }, { threshold: 0.4 });

        if (statsSection) statsObserver.observe(statsSection);
    </script>
</body>
</html>