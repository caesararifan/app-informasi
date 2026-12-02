<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi Kolaborasi NusaQu x Bank BJB</title>

    <!-- Google Fonts & Bootstrap Icons -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            /* Warna NusaQu */
            --nq-orange: #f47b20;
            --nq-orange-dark: #d4640e;
            /* Warna BJB (Aksen Biru & Kuning) */
            --bjb-blue: #005A9C;
            --bjb-yellow: #FDB913;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #1a1a1a;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .form-container {
            background-color: var(--card-bg);
            width: 100%;
            max-width: 600px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            position: relative;
        }

        /* Garis Gradien Kolaborasi di atas Card */
        .form-container::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--bjb-blue) 0%, var(--bjb-yellow) 50%, var(--nq-orange) 100%);
        }

        .form-header {
            padding: 40px 40px 20px;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }

        .partner-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .partner-logos img {
            height: 36px;
            object-fit: contain;
        }

        .partner-divider {
            color: var(--border-color);
            font-size: 24px;
            font-weight: 300;
        }
        
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231a1a1a' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.5em;
        }

        .form-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .form-header p {
            font-size: 15px;
            color: var(--text-muted);
        }

        .form-body {
            padding: 32px 40px;
        }

        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--bjb-blue);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-section-title i {
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .form-group label span {
            color: #dc2626;
        }

        .form-control {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            font-family: inherit;
            color: var(--text-main);
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            background-color: #fff;
            border-color: var(--nq-orange);
            box-shadow: 0 0 0 4px rgba(244, 123, 32, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background-color: #25D366;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(37, 211, 102, 0.3);
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #128C7E;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
        }

        .btn-submit i {
            font-size: 20px;
        }
        
        .partner-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px; 
            margin-bottom: 24px;
        }

        .partner-logos img {
            height: 40px;
            max-width: 140px; 
            object-fit: contain;
        }

        .partner-divider {
            color: #9ca3af;
            font-size: 18px;
            font-weight: 500;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 600px) {
            .form-header, .form-body {
                padding: 24px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .form-header h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <div class="form-header">
            <div class="partner-logos">
                <img src="<?php echo base_url('assets/img/nusaqu.png'); ?>" alt="Logo NusaQu">
                
                <span class="partner-divider">✕</span>
                
                <img src="<?php echo base_url('assets/img/bjb.png'); ?>" alt="Logo Bank BJB">
            </div>
            <h2>Formulir Kolaborasi Qurban</h2>
            <p>Pendaftaran Program Tabungan Qurban 2026/2027</p>
        </div>

        <div class="form-body">
            <form id="qurbanForm">
                
                <div class="form-section-title">
                    <i class="bi bi-person-vcard"></i> Informasi Pendaftar
                </div>

                <div class="form-group">
                    <label for="sumberInfo">Info nusaQu Dari <span>*</span></label>
                    <input type="text" name="sumberInfo" id="sumberInfo" class="form-control" placeholder="Masukkan sumber info anda" required>
                </div>

                <div class="form-group">
                    <label for="namaLengkap">Nama Lengkap <span>*</span></label>
                    <input type="text" id="namaLengkap" name="namaLengkap" class="form-control" placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nik">NIK (No. KTP) <span>*</span></label>
                        <input type="text" id="nik" class="form-control" 
                               name="nik"
                               placeholder="Masukkan 16 digit NIK" 
                               pattern="\d{16}" 
                               title="NIK harus terdiri dari tepat 16 angka" 
                               minlength="16" 
                               maxlength="16" 
                               required>
                    </div>
                    <div class="form-group">
                        <label for="noWa">No. WhatsApp <span>*</span></label>
                        <input type="tel" id="noWa" class="form-control" 
                               name="noWa"
                               placeholder="Contoh: 08123456789" 
                               pattern="[0-9]{10,15}" 
                               title="Masukkan nomor telepon yang valid (10-15 angka)" 
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Aktif</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="email@contoh.com">
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap <span>*</span></label>
                    <textarea id="alamat" name="alamat" class="form-control" placeholder="Nama Jalan, RT/RW, Kelurahan, Kecamatan, Kota" required></textarea>
                </div>

                <hr style="border: 0; border-top: 1px dashed var(--border-color); margin: 32px 0 24px;">

                <div class="form-section-title" style="color: var(--nq-orange);">
                    <i class="bi bi-box2-heart"></i> Detail Tabungan Qurban
                </div>
                
                <div class="form-group">
                    <label for="layanan">Pilih Layanan <span>*</span></label>
                    <select id="layanan" name="layanan" class="form-control" required>
                        <option value="" disabled selected>-- Pilih Layanan --</option>
                        <option value="Kirim Hidup">Kirim Hidup</option>
                        <option value="Kirim Daging">Kirim Daging</option>
                        <option value="Kirim Daging 1/7">Kirim Daging 1/7</option>
                        <option value="Tebar Daging">Tebar Daging</option>
                        <option value="Tebar Daging 1/7">Tebar Daging 1/7</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="kebutuhan">Kebutuhan Qurban <span>*</span></label>
                    <textarea id="kebutuhan" name="kebutuhan" class="form-control" placeholder="Contoh: NQ123, Sapi Simental Malbor, Target Bobot 900kg, Kategori Premium" required></textarea>
                    <small style="color: var(--text-muted); font-size: 12px; margin-top: 6px; display: block;">
                        *Format anjuran: (Kode Hewan / Jenis Hewan / Target Bobot / Jumlah / Kategori)
                    </small>
                </div>

                <div class="form-group">
                    <label for="harga">Harga (Rp) <span>*</span></label>
                    <input type="text" name="harga" id="harga" class="form-control" placeholder="Contoh: Rp 30.000.000" required>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-whatsapp"></i> Kirim Registrasi ke WhatsApp
                </button>
            </form>
        </div>
    </div>
<script>
document.getElementById('qurbanForm').addEventListener('submit', function(e) {
    e.preventDefault(); 

    const form = this;
    const btn = form.querySelector('.btn-submit');
    const originalBtnText = btn.innerHTML;

    // 1. Loading state
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memproses Data & Mengirim Email...';
    btn.disabled = true;

    // 2. Kirim data ke server dulu (agar data masuk email admin)
    fetch("<?= base_url('formbjb/kirim_registrasi'); ?>", {
        method: 'POST',
        body: new FormData(form)
    })
    .then(response => response.json())
    .then(data => {
        // 3. Siapkan link WhatsApp
        const sumberInfo = document.getElementById('sumberInfo').value;
        const namaLengkap = document.getElementById('namaLengkap').value;
        const nik = document.getElementById('nik').value;
        const noWa = document.getElementById('noWa').value;
        const email = document.getElementById('email').value || '-';
        const alamat = document.getElementById('alamat').value;
        const layanan = document.getElementById('layanan').value;
        const kebutuhan = document.getElementById('kebutuhan').value;
        const harga = document.getElementById('harga').value;

        const message = `*FORM REGISTRASI KOLABORASI NUSAQU x BANK BJB*
_Tabungan Qurban 2026/2027_

*DATA DIRI*
• Info nusaQu Dari : ${sumberInfo}
• Nama Lengkap : ${namaLengkap}
• NIK : ${nik}
• Alamat : ${alamat}
• No WhatsApp : ${noWa}
• Email : ${email}

*LAYANAN & KEBUTUHAN*
• Layanan : ${layanan}
• Kebutuhan (Kode/Jenis/Bobot/Jumlah/Kategori) : 
${kebutuhan}

• Estimasi Harga : ${harga}

Mohon arahannya untuk proses selanjutnya. Terima kasih.`;

        const adminPhone = "6285810295575"; 
        const waLink = `https://wa.me/${adminPhone}?text=${encodeURIComponent(message)}`;
        
        // 4. Beri delay sebentar sebelum buka WA agar user tahu email sedang diproses
        setTimeout(() => {
            window.open(waLink, '_blank');
            
            // Reset form
            btn.innerHTML = originalBtnText;
            btn.disabled = false;
            form.reset();
            
            alert("✅ Registrasi BERHASIL!\nData sudah kami terima via Email.\nAnda akan diarahkan ke WhatsApp.");
        }, 800);
    })
    .catch(error => {
        console.error('Error:', error);
        alert("❌ Terjadi kesalahan koneksi. Silakan coba lagi atau hubungi admin langsung via WhatsApp.");
        btn.innerHTML = originalBtnText;
        btn.disabled = false;
    });
});
</script>
</body>
</html>