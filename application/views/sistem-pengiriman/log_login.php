<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - WA Center nusaQu</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(46, 125, 50, 0.15);
            overflow: hidden;
        }
        .login-header {
            background: #2e7d32;
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        .nusaqu-brand {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .nusaqu-brand span {
            color: #fdd835; /* Gold touch */
        }
        .btn-custom {
            background-color: #2e7d32;
            color: white;
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background-color: #1b5e20;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(27, 94, 32, 0.3);
        }
        .form-floating:focus-within label {
            color: #2e7d32;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= $this->session->flashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= $this->session->flashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card login-card">
                <div class="login-header">
                    <div class="nusaqu-brand mb-2"><i class="fab fa-whatsapp me-2"></i>nusa<span>Qu</span></div>
                    <p class="mb-0 text-white-50">Log Center Authentication</p>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">
                    <form action="<?= site_url('lognotifikasi/proses_login'); ?>" method="POST">
                        
                        <div class="form-floating mb-4">
                            <input type="text" class="form-control rounded-4" id="username" name="username" placeholder="Username" required autofocus>
                            <label for="username"><i class="fas fa-user text-muted me-2"></i>Username</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control rounded-4" id="password" name="password" placeholder="Password" required>
                            <label for="password"><i class="fas fa-lock text-muted me-2"></i>Password</label>
                        </div>

                        <button type="submit" class="btn btn-custom w-100 mt-2">
                            LOGIN SEKARANG <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-3 border-0">
                    <small class="text-muted">&copy; <?= date('Y'); ?> nusaQu Indonesia. All rights reserved.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>