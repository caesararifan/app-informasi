<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Kedatangan - nusaQu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* =========================================
           Tema Warna & Tipografi
           ========================================= */
        :root {
            --primary-color: #d97706; /* Oranye Hangat */
            --dark-color: #78350f;    /* Cokelat Pekat */
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
        }

        h1, h2, h3, h4, h5, h6, .btn {
            font-family: 'Poppins', sans-serif;
        }

        /* =========================================
           Header Custom
           ========================================= */
        .scanner-header {
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            padding: 20px 0 50px;
            color: white;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            text-align: center;
            margin-bottom: -30px;
            position: relative;
        }

        .btn-back {
            position: absolute;
            left: 20px;
            top: 25px;
            color: white;
            font-size: 1.5rem;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        .btn-back:hover { opacity: 0.8; color: white; }

        .header-logo {
            background: white;
            padding: 8px 20px;
            border-radius: 12px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .header-logo img { height: 35px; }

        /* =========================================
           Scanner Card & Video Wrapper
           ========================================= */
        .scanner-container {
            max-width: 500px;
            margin: 0 auto 50px;
            padding: 0 15px;
            position: relative;
            z-index: 2;
        }

        .scanner-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 25px;
            text-align: center;
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            height: 350px;
            border-radius: 15px;
            overflow: hidden;
            background-color: #000;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
            margin-bottom: 20px;
            border: 3px solid var(--primary-color);
        }

        /* Memastikan video memenuhi area */
        #video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Overlay gelap & Garis Scan Animasi */
        .scanner-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            box-shadow: inset 0 0 0 40px rgba(0, 0, 0, 0.4);
            pointer-events: none;
            border-radius: 12px;
        }
        
        .scan-line {
            position: absolute;
            top: 0;
            left: 40px; /* Menyesuaikan batas overlay */
            right: 40px;
            height: 2px;
            background: #10b981; /* Hijau Scanner */
            box-shadow: 0 0 10px #10b981, 0 0 20px #10b981;
            animation: scan 2.5s infinite linear;
            z-index: 3;
        }

        @keyframes scan {
            0% { top: 40px; opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { top: calc(100% - 40px); opacity: 0; }
        }

        /* Custom Select Camera */
        .form-select {
            border-radius: 12px;
            padding: 12px 15px;
            border-color: #e2e8f0;
            font-weight: 600;
            color: var(--text-dark);
            cursor: pointer;
        }
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(217, 119, 6, 0.15);
        }
    </style>
</head>
<body>

    <div id="loading" style="display: none; position: fixed; width: 100%; height: 100%; background: rgba(255,255,255,0.9); z-index: 9999; justify-content: center; align-items: center;">
        <div class="spinner-border" style="color: var(--primary-color);" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <header class="scanner-header">
        <a href="<?= base_url('menu/app'); ?>" class="btn-back"><i class="fas fa-arrow-left"></i></a>
        <div class="container">
            <div class="header-logo">
                <img src="<?= base_url('assets/img/logo.png'); ?>" onerror="this.src='https://nusaqu.id/tema/img/ddd.png'" alt="Logo nusaQu">
            </div>
            <h3 class="fw-bold m-0"><?= isset($title) ? $title : 'Scan QR Tamu'; ?></h3>
            <p class="opacity-75 small mt-1 mb-0">Arahkan kamera ke QR Code tamu untuk memproses kehadiran</p>
        </div>
    </header>

    <main class="scanner-container">
        <div class="scanner-card">
            
            <h5 class="fw-bold mb-3 text-primary"><i class="fas fa-qrcode me-2"></i> Area Pemindaian</h5>

            <div id="sourceSelectPanel" class="mb-3 text-start" style="display:none;">
                <label for="sourceSelect" class="form-label small text-muted fw-bold mb-1">Pilih Kamera:</label>
                <select id="sourceSelect" class="form-select"></select>
            </div>

            <div class="video-wrapper">
                <video id="video"></video>
                <div class="scanner-overlay"></div>
                <div class="scan-line"></div>
            </div>

            <p class="small text-muted mb-0"><i class="fas fa-info-circle me-1"></i> Data akan diproses otomatis jika QR code terdeteksi.</p>

            <?php 
                $attributes = array('id' => 'form-scan');
                echo form_open('menu/tambah_tamu', $attributes);
            ?>
                <input type="hidden" name="id_tamu" id="result" readonly>
                <button type="submit" id="button" class="d-none">Submit</button>
            <?php echo form_close(); ?>

        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script type="text/javascript" src="<?= base_url('assets/plugin/zxing/zxing.min.js'); ?>"></script>
    
    <script type="text/javascript">
        window.addEventListener('load', function() {
            let selectedDeviceId;
            let audio = new Audio("<?= base_url('asset/audio/beep.mp3'); ?>");
            const codeReader = new ZXing.BrowserQRCodeReader();

            console.log('ZXing code reader initialized');

            codeReader.getVideoInputDevices().then((videoInputDevices) => {
                const sourceSelect = document.getElementById('sourceSelect');
                const sourceSelectPanel = document.getElementById('sourceSelectPanel');

                if (videoInputDevices.length >= 1) {
                    let backCameraId = null;

                    videoInputDevices.forEach((element, index) => {
                        const sourceOption = document.createElement('option');
                        // Beri nama yang rapi jika label kamera kosong
                        sourceOption.text = element.label || `Kamera ${index + 1}`;
                        sourceOption.value = element.deviceId;
                        sourceSelect.appendChild(sourceOption);

                        // LOGIKA CERDAS: Mencari kamera belakang secara otomatis
                        if (element.label.toLowerCase().includes('back') || element.label.toLowerCase().includes('environment') || element.label.toLowerCase().includes('belakang')) {
                            backCameraId = element.deviceId;
                        }
                    });

                    // Set default camera: utamakan kamera belakang, jika tidak ada, pakai kamera index ke-0
                    selectedDeviceId = backCameraId ? backCameraId : videoInputDevices[0].deviceId;
                    sourceSelect.value = selectedDeviceId;

                    // Tampilkan dropdown jika ada lebih dari 1 kamera
                    if (videoInputDevices.length > 1) {
                        sourceSelectPanel.style.display = 'block';
                    }
                }

                // Fungsi modular untuk memulai video
                function startScanning(deviceId) {
                    $('#loading').show(); // Tampilkan loading saat kamera disiapkan

                    codeReader.decodeFromInputVideoDevice(deviceId, 'video').then((result) => {
                        console.log(result);
                        document.getElementById('result').value = result.text;
                        
                        // Mainkan suara bip
                        if (result != null) {
                            audio.play().catch(e => console.log("Audio play prevented by browser policy", e));
                        }

                        // Submit form secara otomatis
                        document.getElementById('form-scan').submit();
                        
                    }).catch((err) => {
                        console.error(err);
                    });

                    // Hilangkan loading ketika video sudah siap
                    setTimeout(() => { $('#loading').fadeOut(); }, 800);
                }

                // Memulai scan pertama kali
                startScanning(selectedDeviceId);

                // EVENT: Jika User Mengganti Kamera Melalui Dropdown
                sourceSelect.onchange = () => {
                    selectedDeviceId = sourceSelect.value;
                    
                    // PERBAIKAN BUG: Hentikan proses kamera saat ini terlebih dahulu
                    codeReader.reset(); 
                    
                    // Mulai ulang scanning dengan kamera yang baru dipilih
                    startScanning(selectedDeviceId);
                };

            }).catch((err) => {
                console.error(err);
                alert("Tidak dapat mengakses kamera. Pastikan browser Anda memberikan izin akses kamera.");
            });
        });
    </script>

</body>
</html>