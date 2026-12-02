<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengiriman Logistik - nusaQu</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Poppins:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #d97706; 
            --dark-color: #78350f;    
            --accent-color: #ea580c;  
            --bg-light: #f8fafc;     
            --text-dark: #0f172a;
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

        /* =========================================
           NAVBAR MODERN GLASSMORPHISM
           ========================================= */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 12px 0;
            border-bottom: 1px solid rgba(0,0,0,0.03);
            transition: all 0.3s ease;
        }
        .brand-logo { height: 45px; transition: transform 0.3s ease; }
        .brand-logo:hover { transform: scale(1.05); }

        .btn-outline-custom {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            background: transparent;
            transition: all 0.3s ease;
        }
        .btn-outline-custom:hover {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 8px 20px rgba(217, 119, 6, 0.2);
            transform: translateY(-2px);
        }

        /* =========================================
           HERO SECTION PREMIUM
           ========================================= */
        .hero-section {
            background: linear-gradient(135deg, var(--dark-color) 0%, #9a3412 40%, var(--primary-color) 100%);
            padding: 120px 0 160px; /* Default Desktop */
            position: relative;
            overflow: hidden;
        }
        
        /* Dekorasi Lingkaran Cahaya (Glow) di Background */
        .hero-section::before {
            content: '';
            position: absolute;
            top: -30%; left: -20%;
            width: 80%; height: 140%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 60%);
            z-index: 0;
            border-radius: 50%;
        }

        .hero-text { 
            opacity: 0; 
            animation: fadeInUp 1s ease forwards; 
            position: relative; 
            z-index: 2; 
        }
        
        /* Badge Modern */
        .hero-badge {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .hero-text h1 {
            font-weight: 900;
            font-size: clamp(2.2rem, 5vw, 4.2rem);
            line-height: 1.15;
            margin-bottom: 20px;
            color: #ffffff;
            letter-spacing: -1px;
        }
        .hero-text h1 span { 
            color: #fde68a; 
            background: linear-gradient(90deg, #fde68a, #fcd34d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-accent {
            background: linear-gradient(45deg, var(--accent-color), #c2410c);
            color: #fff;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(234, 88, 12, 0.4);
            position: relative;
            overflow: hidden;
        }
        .btn-accent:hover {
            color: #fff;
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 15px 35px rgba(234, 88, 12, 0.5);
        }
        /* Efek kilap pada tombol */
        .btn-accent::after {
            content: ''; position: absolute; top: 0; left: -100%; width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: 0.5s;
        }
        .btn-accent:hover::after { left: 100%; }

        .hero-lottie-wrapper { 
            opacity: 0; 
            animation: zoomIn 1s ease 0.3s forwards; 
            position: relative;
            z-index: 2;
        }
        
        .floating-lottie {
            animation: float 6s ease-in-out infinite;
            filter: drop-shadow(0 25px 35px rgba(0,0,0,0.25));
        }

        /* SVG Wavy Bottom */
        .hero-wave-bottom { position: absolute; bottom: -2px; left: 0; width: 100%; overflow: hidden; line-height: 0; z-index: 1;}
        .hero-wave-bottom svg { display: block; width: calc(100% + 1.3px); height: 100px; }
        .hero-wave-bottom .shape-fill { fill: var(--bg-light); }

        /* =========================================
           RESPONSIVE MOBILE TWEAKS (PENTING!)
           ========================================= */
        @media (max-width: 991px) {
            .hero-section {
                padding: 60px 0 100px; /* Padding lebih kecil di HP */
                text-align: center;
            }
            .hero-text h1 { margin-top: 15px; }
            .hero-lottie-wrapper { margin-top: 30px; }
            .floating-lottie {
                max-width: 85%; /* Mengecilkan Lottie di HP agar proporsional */
                margin: 0 auto;
            }
            .hero-wave-bottom svg { height: 60px; } /* Gelombang lebih pendek di HP */
        }

        /* MODAL LOGIN */
        .modal-content { border-radius: 24px; border: none; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.3); }
        .form-floating > label { color: var(--text-muted); font-size: 0.95rem; }
        .form-control:focus { border-color: var(--primary-color); box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.15); }
        .input-group-text { background: transparent; border-right: none; color: var(--primary-color); }
        .form-control.border-start-0 { border-left: none; }
        .form-control.border-start-0:focus { box-shadow: none; border-color: #dee2e6; }
        .input-group:focus-within { box-shadow: 0 0 0 4px rgba(217, 119, 6, 0.15); border-radius: 0.375rem; }
        .input-group:focus-within .input-group-text, .input-group:focus-within .form-control { border-color: var(--primary-color); }

        /* FOOTER MODERN */
        .footer { background-color: #ffffff; color: var(--text-muted); padding-top: 60px; padding-bottom: 20px; position: relative; margin-top: 40px; }
        .footer::before { content: ''; position: absolute; top: 0; left: 10%; right: 10%; height: 1px; background: linear-gradient(90deg, transparent, #e2e8f0, transparent); }
        .footer h6 { color: var(--text-dark); font-weight: 800; margin-bottom: 20px; font-size: 1.1rem; }
        .footer a { color: var(--text-muted); text-decoration: none; transition: all 0.3s ease; font-weight: 500; }
        .footer a:hover { color: var(--primary-color); padding-left: 8px; }
        .footer li { margin-bottom: 12px; }
        
        .social-icons a { display: flex; align-items: center; justify-content: center; width: 45px; height: 45px; border-radius: 12px; background-color: #f1f5f9; color: var(--text-dark); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); font-size: 1.1rem; }
        .social-icons a:hover { background-color: var(--primary-color); color: white !important; transform: translateY(-5px) rotate(8deg); box-shadow: 0 10px 15px rgba(217,119,6,0.2); }
        .footer-bottom { border-top: 1px solid #f1f5f9; margin-top: 40px; padding-top: 25px; }

        /* KEYFRAMES */
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes zoomIn { from { opacity: 0; transform: scale(0.9); } to { opacity: 1; transform: scale(1); } }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img class="brand-logo" src="https://nusaqu.id/tema/img/ddd.png" alt="nusaQu Logo" />
            </a>
            
            <div class="ms-auto d-flex align-items-center">
                <button class="btn btn-outline-custom px-4 py-2 rounded-pill fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i class="fas fa-sign-in-alt me-2"></i> Masuk Sistem
                </button>
            </div>
        </div>
    </nav>

    <main>
        <section id="home" class="hero-section text-white">
            <div class="container position-relative z-1">
                <div class="row align-items-center justify-content-between">
                    
                    <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0 order-2 order-lg-1">
                        <div class="hero-text">
                            <span class="badge hero-badge mb-3 px-4 py-2 rounded-pill fw-bolder" style="font-size: 0.85rem;">
                                <i class="fas fa-truck-fast me-2 text-warning"></i> Pengiriman Logistik Cerdas
                            </span>
                            
                            <h1>Kelola Pengiriman <br><span>Lebih Cepat & Tepat</span></h1>
                            
                            <p class="lead mb-4 fw-normal" style="color: #ffedd5; font-size: 1.1rem; line-height: 1.6;">
                                Hubungkan armada, pantau rute surat jalan, dan kelola muatan hewan qurban nusaQu dalam satu dasbor yang efisien dan <i>real-time</i>.
                            </p>
                            
                            <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3 mt-3">
                                <button class="btn btn-accent btn-lg rounded-pill px-5 py-3 shadow fw-bold text-uppercase" style="letter-spacing: 1px;" data-bs-toggle="modal" data-bs-target="#loginModal">
                                    Mulai Kelola <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 text-center hero-lottie-wrapper order-1 order-lg-2 mb-4 mb-lg-0">
                        <div class="floating-lottie" id="lottie-delivery" style="width: 100%; max-width: 550px; margin: 0 auto;"></div>
                    </div>

                </div>
            </div>
            
            <div class="hero-wave-bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985,91.91c82.39,20.89,168.19,17.73,250.45-.39V120H0V0C104.53,30.34,213.39,70.52,321.39,56.44Z" class="shape-fill"></path>
                </svg>
            </div>
        </section>
    </main>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content overflow-hidden">
                <div class="bg-light text-center pt-4 pb-3 position-relative" style="border-bottom: 2px solid #f1f5f9;">
                    <button type="button" class="btn-close shadow-none position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                    <div class="mx-auto mb-2 rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width:70px;height:70px;background: linear-gradient(135deg, #fef3c7, #ffedd5);">
                        <i class="fas fa-user-shield fs-3" style="color:var(--primary-color)!important;"></i>
                    </div>
                    <h4 class="modal-title fw-bolder text-dark" id="loginModalLabel">Masuk ke Sistem</h4>
                    <p class="text-muted small mb-0 px-4">Masukkan kredensial Anda untuk mengelola pengiriman.</p>
                </div>
                
                <div class="modal-body p-4 bg-white">
                    <form method="post" action="<?= base_url('auth/login_pengiriman'); ?>" id="loginForm">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-dark mb-1">Username / No HP</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0 py-2" id="no_customer" name="username" placeholder="Ketik username Anda..." autocomplete="username" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small text-dark mb-1">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0 py-2" id="password" name="password" placeholder="Ketik password Anda..." autocomplete="current-password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input shadow-none cursor-pointer" id="rememberMe">
                                <label class="form-check-label text-muted small cursor-pointer" for="rememberMe">Ingat Saya</label>
                            </div>
                            <a href="#" class="small text-decoration-none fw-bold" style="color: var(--primary-color);">Lupa Password?</a>
                        </div>
                        
                        <button type="submit" class="btn btn-accent w-100 py-3 rounded-pill fw-bold fs-6 shadow-sm"><i class="fas fa-sign-in-alt me-2"></i> Log In Dashboard</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="row g-5 justify-content-between">
                <div class="col-12 col-lg-4 text-center text-lg-start">
                    <img src="https://nusaqu.id/tema/img/ddd.png" alt="Logo Footer" height="50" class="mb-4">
                    <p class="lh-lg mb-4 text-muted">
                        <strong class="text-dark">PT Nusa Sentosa Indonesia</strong><br>
                        Pusat pengelolaan dan pendistribusian hewan qurban terpercaya dengan sistem logistik terpadu dan real-time.
                    </p>
                    <p class="small"><i class="fas fa-map-marker-alt me-2 text-danger"></i> Jalan Kandang Sapi, RT.02/RW.08, Sasak Panjang, Kec. Tajur Halang, Kab. Bogor 16320</p>
                    
                    <ul class="social-icons d-flex justify-content-center justify-content-lg-start list-unstyled gap-3 mt-4">
                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>
                
                <div class="col-6 col-md-4 col-lg-3">
                    <h6>Ekosistem nusaQu</h6>
                    <ul class="nav flex-column">
                        <li><a href="#"><i class="fas fa-leaf me-2 small text-success"></i> Nusa Farm</a></li>
                        <li><a href="#"><i class="fas fa-seedling me-2 small text-success"></i> Nusa Feed</a></li>
                        <li><a href="#"><i class="fas fa-drumstick-bite me-2 small text-danger"></i> Nusa Meat</a></li>
                        <li><a href="#"><i class="fas fa-recycle me-2 small text-warning"></i> Nusa Waste</a></li>
                        <li><a href="#"><i class="fas fa-store me-2 small text-primary"></i> Nusa Shop</a></li>
                        <li><a href="#"><i class="fas fa-graduation-cap me-2 small text-info"></i> Nusa Academy</a></li>
                    </ul>
                </div>
                
                <div class="col-6 col-md-4 col-lg-3">
                    <h6>Layanan Cepat</h6>
                    <ul class="nav flex-column">
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small" style="color: var(--primary-color);"></i> Kemitraan Ternak</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small" style="color: var(--primary-color);"></i> Tabungan Qurban</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small" style="color: var(--primary-color);"></i> Kemitraan Pakan</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small" style="color: var(--primary-color);"></i> Kalkulator Investasi</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right me-2 small" style="color: var(--primary-color);"></i> Reseller Area</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="d-md-flex justify-content-between align-items-center text-center text-md-start">
                    <p class="mb-0 text-muted small">&copy; 2026 PT Nusa Sentosa Indonesia. All Rights Reserved.</p>
                    <div class="mt-3 mt-md-0 small fw-bold">
                        <a href="#" class="me-4 text-muted">Kebijakan Privasi</a>
                        <a href="#" class="text-muted">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.10.2/lottie.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <?php if ($this->session->flashdata('success')): ?>
    <script> $(document).ready(function() { toastr.success("<?= $this->session->flashdata('success'); ?>"); }); </script>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <script> $(document).ready(function() { toastr.error("<?= $this->session->flashdata('error'); ?>"); }); </script>
    <?php endif; ?>

    <script>
        $(document).ready(function() {
            // 1. RENDER LOTTIE ANIMATION
            lottie.loadAnimation({
                container: document.getElementById('lottie-delivery'), 
                renderer: 'svg',
                loop: true,
                autoplay: true,
                path: '<?= base_url("assets/delivery.json") ?>' 
            });

            // 2. FUNGSI REMEMBER ME
            const usernameInput = document.getElementById('no_customer');
            const rememberChk   = document.getElementById('rememberMe');
            const loginForm     = document.getElementById('loginForm');

            const loginModal = document.getElementById('loginModal');
            loginModal.addEventListener('show.bs.modal', () => {
                const saved = localStorage.getItem('nusaqu_pengiriman_user');
                if (saved) {
                    usernameInput.value = saved;
                    rememberChk.checked = true;
                }
            });

            loginForm.addEventListener('submit', () => {
                if (rememberChk.checked && usernameInput.value.trim()) {
                    localStorage.setItem('nusaqu_pengiriman_user', usernameInput.value.trim());
                } else {
                    localStorage.removeItem('nusaqu_pengiriman_user');
                }
            });
        });
    </script>
</body>
</html>