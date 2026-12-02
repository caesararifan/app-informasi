<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pelayanan Tamu - nusaQu</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #d97706; 
            --dark-color: #78350f;    
            --accent-color: #ea580c;  
            --bg-light: #ffffff;      
            --text-dark: #292524;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .btn {
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            padding: 15px 0;
        }

        .brand-logo { height: 42px; }

        @media (max-width: 991px) {
            .navbar { padding: 10px 0; }
            .brand-logo { height: 34px; margin-left: 15px; }
            .navbar > .container { padding-left: 0; padding-right: 0; }
            .navbar-toggler { margin-right: 15px !important; }
        }

        /* =========================================
           MOBILE NAV DRAWER — fade, bukan slide
           ========================================= */
        #navbarNav {
            /* Hapus transisi height bawaan Bootstrap */
            transition: none !important;
        }

        #navbarNav.nav-fading {
            display: block !important;
        }

        .nav-inner {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.07);
            border: 1px solid #f1f5f9;
            padding: 16px 20px;
            margin-top: 10px;
            /* Animasi masuk */
            opacity: 0;
            transform: translateY(-6px);
            transition:
                opacity  0.22s cubic-bezier(0.4, 0, 0.2, 1),
                transform 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #navbarNav.show .nav-inner,
        #navbarNav.nav-fading .nav-inner {
            opacity: 1;
            transform: translateY(0);
        }

        #navbarNav.nav-hiding .nav-inner {
            opacity: 0;
            transform: translateY(-6px);
        }

        @media (min-width: 992px) {
            .nav-inner {
                all: unset;
                display: contents;
            }
        }

        /* =========================================
           BURGER SVG — animasi rotate murni di dalam
           viewBox, 100% bebas clipping dari parent
           ========================================= */
        .navbar-toggler {
            border: none;
            background: transparent;
            padding: 8px 10px;
            box-shadow: none !important;
            cursor: pointer;
            line-height: 1;
        }

        .burger-svg {
            display: block;
            width: 26px;
            height: 20px;
            /* overflow visible agar stroke tidak terpotong saat rotate */
            overflow: visible;
        }

        .burger-svg line {
            stroke: var(--primary-color);
            stroke-width: 2;
            stroke-linecap: round;
            /*
              transform-box: view-box → transform-origin dihitung dari
              SUDUT KIRI ATAS viewBox (0,0), bukan dari bounding box masing-masing line.
              Dengan ini "12px 9px" adalah titik tengah viewBox 24×18 yang SAMA
              untuk ketiga line → rotasi bertemu di satu titik yang presisi.
            */
            transform-box: view-box;
            transform-origin: 12px 9px;
            transition:
                transform 0.35s cubic-bezier(0.4, 0, 0.2, 1),
                opacity   0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* State OPEN — bar atas turun ke y=9, bar bawah naik ke y=9, lalu rotate */
        .burger-svg.open line:nth-child(1) {
            /* y1=1 → geser +8px ke y=9 (pusat), lalu rotate 45° */
            transform: translateY(8px) rotate(45deg);
        }
        .burger-svg.open line:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }
        .burger-svg.open line:nth-child(3) {
            /* y1=17 → geser -8px ke y=9 (pusat), lalu rotate -45° */
            transform: translateY(-8px) rotate(-45deg);
        }

        /* =========================================
           Hero
           ========================================= */
        .hero-section {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            padding: 90px 0 180px;
            position: relative;
        }
        .hero-text { opacity: 0; animation: fadeInUp 1s ease forwards; }
        .hero-text h1 {
            font-weight: 800;
            font-size: clamp(2rem, 5vw, 3.5rem);
            line-height: 1.2;
            margin-bottom: 20px;
        }
        .btn-accent {
            background-color: var(--accent-color);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-accent:hover {
            background-color: #c2410c;
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(234,88,12,0.3);
        }
        .hero-img-wrapper { opacity: 0; animation: fadeInUp 1s ease 0.3s forwards; }
        .hero-img { max-width: 90%; animation: float 5s ease-in-out infinite; }

        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        .hero-wave-bottom { position: absolute; bottom: -2px; left: 0; width: 100%; overflow: hidden; line-height: 0; }
        .hero-wave-bottom svg { display: block; width: calc(100% + 1.3px); height: 90px; }
        .hero-wave-bottom .shape-fill { fill: #ffffff; }

        /* =========================================
           Footer
           ========================================= */
        .footer { background-color: #fff; color: var(--text-muted); padding-top: 10px; padding-bottom: 30px; }
        .footer h6 { color: var(--text-dark); font-weight: 700; margin-bottom: 20px; }
        .footer a { color: var(--text-muted); text-decoration: none; transition: all 0.3s ease; font-size: 0.95rem; }
        .footer a:hover { color: var(--primary-color); padding-left: 5px; }
        .social-icons a {
            display: flex; align-items: center; justify-content: center;
            width: 40px; height: 40px; border-radius: 50%;
            background-color: #f1f5f9; color: var(--text-dark); transition: all 0.3s ease;
        }
        .social-icons a:hover { background-color: var(--primary-color); color: white !important; transform: translateY(-4px); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img class="brand-logo" src="https://nusaqu.id/tema/img/ddd.png" alt="nusaQu Logo" />
            </a>

            <button id="burgerBtn" class="navbar-toggler" type="button"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <!-- SVG overflow:visible → garis bebas rotate tanpa terpotong parent -->
                <svg id="burgerSvg" class="burger-svg"
                     viewBox="0 0 24 18" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="1"  x2="24" y2="1"/>
                    <line x1="4" y1="9"  x2="20" y2="9"/>
                    <line x1="0" y1="17" x2="24" y2="17"/>
                </svg>
            </button>

            <div id="navbarNav" class="navbar-collapse" style="display:none;">
                <div class="nav-inner">
                    <ul class="navbar-nav ms-auto align-items-lg-center text-center text-lg-start">
                        <li class="nav-item">
                            <button class="btn btn-accent px-4 py-2 rounded-pill shadow-sm fw-bold w-100 w-lg-auto"
                                data-bs-toggle="modal" data-bs-target="#loginModal">
                                <i class="fas fa-user-circle me-2"></i>Login Petugas
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <main>
        <section id="home" class="hero-section text-white">
            <div class="container position-relative z-1">
                <div class="row align-items-center justify-content-between">
                    <div class="col-lg-6 text-center text-lg-start mb-5 mb-lg-0">
                        <div class="hero-text">
                            <span class="badge bg-white mb-3 px-3 py-2 rounded-pill fw-bold shadow-sm" style="color: var(--primary-color)!important;">
                                <i class="fas fa-handshake me-1"></i> Pelayanan Optimal
                            </span>
                            <h1>Aplikasi Pelayanan Tamu nusaQu</h1>
                            <p class="lead mb-4 fw-normal" style="color: #fed7aa; font-size: 1.1rem;">
                                Tingkatkan efisiensi penerimaan tamu, manajemen kunjungan, dan pastikan setiap mitra serta pelanggan merasa dihargai. Semua terkelola dalam satu genggaman.
                            </p>
                            <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                                <button class="btn btn-accent btn-lg rounded-pill px-5 shadow fw-bold"
                                    data-bs-toggle="modal" data-bs-target="#loginModal">
                                    Mulai Aplikasi
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center hero-img-wrapper pb-5 pb-lg-0">
                        <img src="https://illustrations.popsy.co/amber/freelancer.svg"
                            alt="Ilustrasi Pelayanan Tamu" class="hero-img img-fluid" />
                    </div>
                </div>
            </div>
            <div class="hero-wave-bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M1200,30V120H0V27.35a600.21,600.21,0,0,1,321.39,29.09C379.39,67.23,435.53,86.57,493.37,98.3c82.39,16.72,168.19,17.73,250.45-.39,80.61-17.74,163.5-58.74,241.84-78.64C1055.71,1.13,1132.19,14.09,1200,30Z" class="shape-fill"/>
                </svg>
            </div>
        </section>
    </main>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
                <div class="modal-header border-0 d-flex flex-column align-items-center pt-4 pb-0 bg-white">
                    <button type="button" class="btn-close shadow-none position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                    <div class="mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width:60px;height:60px;background-color:#ffedd5;">
                        <i class="fas fa-lock fs-4" style="color:var(--primary-color)!important;"></i>
                    </div>
                    <h4 class="modal-title fw-bold text-dark" id="loginModalLabel">Masuk Log In</h4>
                    <p class="text-muted small text-center px-3">Silakan masuk menggunakan kredensial nusaQu Anda.</p>
                </div>
                <div class="modal-body pt-2 bg-white">
                    <form method="post" action="<?= base_url('auth/login'); ?>" id="loginForm">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="no_customer" name="username" placeholder="Email / No Hp" style="border-color:#e2e8f0;" autocomplete="username">
                            <label for="no_customer" class="text-muted"><i class="fas fa-user me-2"></i>Email / No Handphone</label>
                            <?= form_error('no_customer', '<small class="text-danger mt-1 d-block fw-semibold">', '</small>'); ?>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control rounded-3" id="password" name="password" placeholder="Password" style="border-color:#e2e8f0;" autocomplete="current-password">
                            <label for="password" class="text-muted"><i class="fas fa-key me-2"></i>Password</label>
                            <?= form_error('password', '<small class="text-danger mt-1 d-block fw-semibold">', '</small>'); ?>
                        </div>
                        <div class="d-flex align-items-center mb-4 px-1">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input shadow-none" id="rememberMe" style="border-color:var(--primary-color);">
                                <label class="form-check-label text-muted small" for="rememberMe">Ingat saya</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-accent w-100 py-3 rounded-pill fw-bold fs-6">Masuk Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row g-5 justify-content-between">
                <div class="col-12 col-lg-4">
                    <img src="https://nusaqu.id/tema/img/ddd.png" alt="Logo Footer" height="45" class="mb-4">
                    <p class="lh-lg mb-4">
                        <strong>PT Nusa Sentosa Indonesia</strong><br>
                        Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang,<br>
                        Kec. Tajur Halang, Kab. Bogor, Jawa Barat 16320
                    </p>
                    <ul class="social-icons d-flex list-unstyled gap-3">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <h6>Ekosistem nusaQu</h6>
                    <ul class="nav flex-column gap-3">
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Nusa Farm</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Nusa Feed</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Nusa Meat</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Nusa Waste</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Nusa Shop</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Nusa Academy</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Nusa Rich</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <h6>Layanan Kami</h6>
                    <ul class="nav flex-column gap-3">
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Kemitraan Ternak</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Tabungan Qurban</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Kemitraan Bisnis</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Kemitraan Pakan</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Kalkulator Investasi</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Reseller</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small text-black-50"></i> Qurban Praktis</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="py-4 mt-5 border-top" style="border-color:#f1f5f9!important;">
            <div class="container text-center text-md-start d-md-flex justify-content-between align-items-center">
                <p class="mb-0 text-muted small">&copy; 2026 PT Nusa Sentosa Indonesia. All Rights Reserved.</p>
                <div class="mt-3 mt-md-0 small">
                    <a href="#" class="text-muted text-decoration-none me-4">Kebijakan Privasi</a>
                    <a href="#" class="text-muted text-decoration-none">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const btn      = document.getElementById('burgerBtn');
        const sqIcon   = document.getElementById('burgerSvg');
        const navEl    = document.getElementById('navbarNav');
        const FADE_OUT = 180; // ms
        let isOpen = false;

        btn.addEventListener('click', () => {
            if (!isOpen) openNav(); else closeNav();
        });

        function openNav() {
            isOpen = true;
            sqIcon.classList.add('open');
            btn.setAttribute('aria-expanded', 'true');

            navEl.style.display = 'block';
            // force reflow agar transition jalan dari state awal
            navEl.offsetHeight;
            navEl.classList.add('show');
        }

        function closeNav() {
            isOpen = false;
            sqIcon.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');

            // tambah kelas hiding untuk trigger CSS fade-out
            navEl.classList.add('nav-hiding');
            navEl.classList.remove('show');

            setTimeout(() => {
                navEl.classList.remove('nav-hiding');
                navEl.style.display = 'none';
            }, FADE_OUT);
        }

        // Tutup saat klik di luar
        document.addEventListener('click', (e) => {
            if (isOpen && !btn.contains(e.target) && !navEl.contains(e.target)) {
                closeNav();
            }
        });
    </script>

    <script>
        // ── Remember Me — simpan & restore username via localStorage ──
        const usernameInput = document.getElementById('no_customer');
        const rememberChk   = document.getElementById('rememberMe');
        const loginForm     = document.getElementById('loginForm');

        // Restore saat modal dibuka
        const loginModal = document.getElementById('loginModal');
        loginModal.addEventListener('show.bs.modal', () => {
            const saved = localStorage.getItem('nusaqu_username');
            if (saved) {
                usernameInput.value = saved;
                rememberChk.checked = true;
            }
        });

        // Simpan / hapus saat form disubmit
        loginForm.addEventListener('submit', () => {
            if (rememberChk.checked && usernameInput.value.trim()) {
                localStorage.setItem('nusaqu_username', usernameInput.value.trim());
            } else {
                localStorage.removeItem('nusaqu_username');
            }
        });
    </script>

</body>
</html>