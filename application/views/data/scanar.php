<!DOCTYPE html>
<html>
<head>
  <title>AR Sapi QR Scanner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      -webkit-touch-callout: none;
      -webkit-user-select: none;
      user-select: none;
    }
    
    body {
      font-family: Arial, sans-serif;
      background: #000;
      color: white;
      overflow: hidden;
      touch-action: manipulation;
    }
    
    /* Main container */
    #app {
      position: relative;
      width: 100vw;
      height: 100vh;
    }
    
    /* Camera view */
    #reader {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
    }
    
    /* AR Overlay */
    #ar-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 10;
      pointer-events: none;
    }
    
    /* QR Detection Box */
    .qr-scan-region {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 250px;
      height: 250px;
      border: 3px solid #FFD700;
      border-radius: 20px;
      z-index: 5;
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0%, 100% { 
        border-color: #FFD700;
        box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
      }
      50% { 
        border-color: #FFA500;
        box-shadow: 0 0 20px rgba(255, 215, 0, 0.8);
      }
    }
    
    /* Status HUD */
    #status-hud {
      position: absolute;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0,0,0,0.8);
      color: white;
      padding: 15px 25px;
      border-radius: 25px;
      font-size: 16px;
      font-weight: bold;
      text-align: center;
      z-index: 20;
      border: 2px solid #FFD700;
      backdrop-filter: blur(10px);
    }
    
    /* Instructions */
    #instructions {
      position: absolute;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%);
      background: rgba(0,0,0,0.8);
      color: white;
      padding: 15px 20px;
      border-radius: 15px;
      font-size: 14px;
      text-align: center;
      z-index: 20;
      border: 2px solid #4CAF50;
      max-width: 90vw;
    }
    
    /* AR Info Card - Fixed styling */
    .ar-info-card {
      position: absolute;
      background: linear-gradient(145deg, rgba(0,0,0,0.95), rgba(30,30,30,0.95));
      border: 3px solid #FFD700;
      border-radius: 20px;
      padding: 25px;
      min-width: 300px;
      max-width: 90vw;
      color: white;
      font-size: 15px;
      backdrop-filter: blur(15px);
      box-shadow: 0 10px 40px rgba(255, 215, 0, 0.4);
      z-index: 15;
      /* Remove problematic animations */
      animation: none;
      /* Ensure stable positioning */
      transform-origin: center;
      /* Prevent flickering */
      will-change: auto;
      -webkit-transform-style: preserve-3d;
      -webkit-backface-visibility: hidden;
    }
    
    /* Smooth entrance only */
    .ar-info-card.appearing {
      animation: smoothAppear 0.6s ease-out forwards;
    }
    
    @keyframes smoothAppear {
      0% {
        opacity: 0;
        transform: scale(0.9) translateY(30px);
      }
      100% {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }
    
    .ar-info-card .header {
      text-align: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 2px solid rgba(255, 215, 0, 0.3);
    }
    
    .ar-info-card .sapi-icon {
      font-size: 45px;
      margin-bottom: 12px;
      /* Remove bouncing animation */
      animation: none;
      display: block;
    }
    
    .ar-info-card h3 {
      color: #FFD700;
      font-size: 20px;
      font-weight: bold;
      margin: 0;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
      line-height: 1.2;
    }
    
    .ar-info-card .info-grid {
      display: grid;
      grid-template-columns: 100px 1fr;
      gap: 12px 15px;
      margin-top: 20px;
      align-items: center;
    }
    
    .ar-info-card .info-label {
      font-weight: bold;
      color: #FFD700;
      font-size: 14px;
      text-align: left;
    }
    
    .ar-info-card .info-value {
      font-size: 15px;
      font-weight: 500;
      color: #FFFFFF;
      text-align: left;
      border-bottom: 1px solid rgba(255,255,255,0.1);
      padding-bottom: 8px;
    }
    
    .ar-info-card .close-btn {
      position: absolute;
      top: 12px;
      right: 12px;
      background: #ff4444;
      color: white;
      border: none;
      border-radius: 50%;
      width: 35px;
      height: 35px;
      font-size: 20px;
      font-weight: bold;
      cursor: pointer;
      z-index: 25;
      box-shadow: 0 2px 8px rgba(255, 68, 68, 0.4);
      transition: transform 0.2s ease;
    }
    
    .ar-info-card .close-btn:active {
      transform: scale(0.9);
    }
    
    /* Controls */
    #controls {
      position: absolute;
      bottom: 100px;
      right: 20px;
      z-index: 20;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    
    .control-btn {
      background: rgba(76, 175, 80, 0.9);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      font-size: 16px;
      cursor: pointer;
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255,255,255,0.2);
    }
    
    .control-btn:active {
      transform: scale(0.9);
      background: rgba(76, 175, 80, 1);
    }
    
    /* Loading state */
    .loading {
      animation: loadingPulse 1.5s infinite;
    }
    
    @keyframes loadingPulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.6; }
    }
    
    /* Mobile responsive */
    @media screen and (max-width: 480px) {
      .qr-scan-region {
        width: 200px;
        height: 200px;
      }
      
      #status-hud {
        font-size: 14px;
        padding: 12px 20px;
      }
      
      .ar-info-card {
        min-width: 250px;
        padding: 15px;
        font-size: 13px;
      }
    }
    
    @media screen and (orientation: landscape) and (max-height: 500px) {
      .qr-scan-region {
        width: 150px;
        height: 150px;
      }
      
      #status-hud {
        top: 10px;
        font-size: 12px;
        padding: 8px 16px;
      }
      
      #instructions {
        bottom: 10px;
        font-size: 12px;
        padding: 8px 15px;
      }
    }
  </style>
</head>
<body>

<div id="app">
  <!-- Camera Reader -->
  <div id="reader"></div>
  
  <!-- QR Scan Region Guide -->
  <div class="qr-scan-region"></div>
  
  <!-- Status HUD -->
  <div id="status-hud" class="loading">
    🐄 Memulai Scanner QR Sapi...
  </div>
  
  <!-- Instructions -->
  <div id="instructions">
    📱 Letakkan QR code di dalam kotak kuning<br>
    ✨ Data sapi akan muncul di atas QR code
  </div>
  
  <!-- AR Overlay -->
  <div id="ar-overlay"></div>
  
  <!-- Controls -->
  <div id="controls">
    <button class="control-btn" onclick="clearAR()" title="Clear AR">🗑️</button>
    <button class="control-btn" onclick="toggleDebug()" title="Debug">🔧</button>
  </div>
</div>

<script>
let scanner;
let isScanning = false;
let arCards = [];
let debugMode = false;

// Update status
function updateStatus(message, isLoading = false) {
  const statusEl = document.getElementById('status-hud');
  statusEl.innerHTML = message;
  statusEl.className = isLoading ? 'loading' : '';
}

// Start QR Scanner
async function startScanner() {
  try {
    updateStatus('🔄 Mengaktifkan kamera...', true);
    
    scanner = new Html5Qrcode("reader");
    
    // Config untuk mobile
    const config = {
      fps: 10,
      qrbox: function(viewfinderWidth, viewfinderHeight) {
        const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
        const qrboxSize = Math.floor(minEdge * 0.7);
        return { width: qrboxSize, height: qrboxSize };
      },
      aspectRatio: 1.0,
      disableFlip: false
    };
    
    await scanner.start(
      { facingMode: "environment" },
      config,
      onQRDetected,
      onQRScanFailure
    );
    
    isScanning = true;
    updateStatus('✅ Scanner Aktif - Arahkan ke QR Code');
    
    // Hapus guide box setelah 3 detik
    setTimeout(() => {
      const guide = document.querySelector('.qr-scan-region');
      if (guide) guide.style.display = 'none';
    }, 3000);
    
  } catch (error) {
    console.error('Error starting scanner:', error);
    handleCameraError(error);
  }
}

// Handle camera errors
function handleCameraError(error) {
  let message = '❌ Error Kamera: ';
  
  if (error.name === 'NotAllowedError') {
    message += 'Izin kamera ditolak';
  } else if (error.name === 'NotFoundError') {
    message += 'Kamera tidak ditemukan';
  } else if (error.name === 'NotReadableError') {
    message += 'Kamera sedang digunakan aplikasi lain';
  } else {
    message += 'Pastikan menggunakan HTTPS';
  }
  
  updateStatus(message);
}

// QR Code detected - with debouncing to prevent flickering
let lastDetectedQR = '';
let lastDetectionTime = 0;
let detectionCooldown = 2000; // 2 seconds cooldown

function onQRDetected(decodedText, decodedResult) {
  const currentTime = Date.now();
  
  // Debounce: prevent rapid re-detection of same QR
  if (decodedText === lastDetectedQR && (currentTime - lastDetectionTime) < detectionCooldown) {
    return; // Skip this detection
  }
  
  console.log(`QR Detected: ${decodedText}`);
  console.log('QR Result:', decodedResult);
  
  lastDetectedQR = decodedText;
  lastDetectionTime = currentTime;
  
  // Vibration feedback
  if ('vibrate' in navigator) {
    navigator.vibrate([150]);
  }
  
  // Update status
  updateStatus(`🎯 QR Terdeteksi: ${decodedText.substring(0, 25)}...`);
  
  // Calculate position based on QR location
  const position = calculateARPosition(decodedResult.location);
  console.log('AR Position:', position);
  
  // Create AR info card with slight delay for better UX
  setTimeout(() => {
    createARCard(decodedText, position);
  }, 300);
}

// Calculate AR position from QR bounds
function calculateARPosition(qrBounds) {
  // If qrBounds is available, use it
  if (qrBounds && qrBounds.topLeftCorner) {
    const centerX = (qrBounds.topLeftCorner.x + qrBounds.topRightCorner.x + 
                     qrBounds.bottomLeftCorner.x + qrBounds.bottomRightCorner.x) / 4;
    const centerY = (qrBounds.topLeftCorner.y + qrBounds.topRightCorner.y + 
                     qrBounds.bottomLeftCorner.y + qrBounds.bottomRightCorner.y) / 4;
    
    const reader = document.getElementById('reader');
    const rect = reader.getBoundingClientRect();
    
    const x = (centerX / reader.offsetWidth) * rect.width;
    const y = (centerY / reader.offsetHeight) * rect.height - 150;
    
    return { x, y };
  }
  
  // Fallback: center position above scan area
  const viewportWidth = window.innerWidth;
  const viewportHeight = window.innerHeight;
  
  return {
    x: viewportWidth / 2 - 140, // Center card (280px width / 2)
    y: viewportHeight / 2 - 200  // Above center
  };
}

// Create AR info card
function createARCard(qrContent, position) {
  console.log('Creating AR card for:', qrContent);
  console.log('Position:', position);
  
  // Parse QR data
  const sapiData = parseQRContent(qrContent);
  console.log('Parsed sapi data:', sapiData);
  
  // Remove existing card for same QR
  removeExistingCard(sapiData.kode_unik);
  
  // Ensure position is within viewport bounds
  const safeX = Math.max(10, Math.min(position.x, window.innerWidth - 300));
  const safeY = Math.max(80, Math.min(position.y, window.innerHeight - 250));
  
  // Create card element
  const card = document.createElement('div');
  card.className = 'ar-info-card';
  card.id = `ar-card-${sapiData.kode_unik}`;
  card.style.left = `${safeX}px`;
  card.style.top = `${safeY}px`;
  card.style.position = 'absolute';
  card.style.zIndex = '15';
  
  card.innerHTML = `
    <button class="close-btn" onclick="removeCard('${card.id}')">&times;</button>
    
    <div class="header">
      <div class="sapi-icon">🐄</div>
      <h3>${sapiData.nama_produk}</h3>
    </div>
    
    <div class="info-grid">
      <div class="info-label">Kode:</div>
      <div class="info-value">${sapiData.kode_unik}</div>
      
      <div class="info-label">Jenis:</div>
      <div class="info-value">${sapiData.jenis_produk}</div>
      
      <div class="info-label">Kategori:</div>
      <div class="info-value">${sapiData.kategori}</div>
      
      <div class="info-label">Bobot:</div>
      <div class="info-value">${sapiData.bobot} kg</div>
      
      <div class="info-label">Status:</div>
      <div class="info-value">${sapiData.status_kesehatan}</div>
      
      ${sapiData.harga ? `
      <div class="info-label">Harga:</div>
      <div class="info-value">${sapiData.harga}</div>
      ` : ''}
    </div>
  `;
  
  // Add to overlay
  const overlay = document.getElementById('ar-overlay');
  overlay.appendChild(card);
  arCards.push(card);
  
  console.log('AR card created and added to DOM');
  
  // Force reflow untuk memastikan card muncul
  card.offsetHeight;
  
  // Auto-remove after 15 seconds
  setTimeout(() => {
    removeCard(card.id);
  }, 15000);
  
  updateStatus(`📊 Data ${sapiData.nama_produk} ditampilkan dalam AR`);
  
  // Additional vibration for AR card appearance
  if ('vibrate' in navigator) {
    setTimeout(() => navigator.vibrate(200), 300);
  }
}

// Parse QR content
function parseQRContent(qrContent) {
  console.log('Parsing QR content:', qrContent);
  
  try {
    // Extract from URL if it's a URL
    if (qrContent.includes('app.nus') || qrContent.includes('detailar/')) {
      // Extract ID from URL path
      const urlParts = qrContent.split('/');
      const id = urlParts[urlParts.length - 1] || urlParts[urlParts.length - 2];
      console.log('Extracted ID from URL:', id);
      
      return {
        kode_unik: id || 'NUSAGU001',
        nama_produk: 'Sapi Nusantara Premium',
        jenis_produk: 'Sapi Potong',
        kategori: 'Grade A+',
        bobot: '470',
        status_kesehatan: 'Sehat Prima',
        harga: 'Rp 27.500.000'
      };
    }
    
    // Try JSON format
    if (qrContent.trim().startsWith('{')) {
      const data = JSON.parse(qrContent);
      return {
        kode_unik: data.kode_unik || data.kode || data.id || 'Unknown',
        nama_produk: data.nama_produk || data.nama || 'Sapi Premium',
        jenis_produk: data.jenis_produk || data.jenis || 'Sapi Potong',
        kategori: data.kategori || data.grade || 'Grade A',
        bobot: data.bobot || data.weight || '400',
        status_kesehatan: data.status_kesehatan || data.status || 'Sehat',
        harga: data.harga || data.price
      };
    }
    
    // Try URL with parameters
    if (qrContent.includes('?')) {
      const url = new URL(qrContent);
      const params = new URLSearchParams(url.search);
      return {
        kode_unik: params.get('kode') || params.get('id') || 'QR001',
        nama_produk: params.get('nama') || 'Sapi Premium',
        jenis_produk: params.get('jenis') || 'Sapi Potong',
        kategori: params.get('kategori') || 'Grade A',
        bobot: params.get('bobot') || '400',
        status_kesehatan: params.get('status') || 'Sehat',
        harga: params.get('harga')
      };
    }
    
    // Pipe separated
    if (qrContent.includes('|')) {
      const parts = qrContent.split('|');
      return {
        kode_unik: parts[0] || 'QR001',
        nama_produk: parts[1] || 'Sapi Premium',
        jenis_produk: parts[2] || 'Sapi Potong',
        kategori: parts[3] || 'Grade A',
        bobot: parts[4] || '400',
        status_kesehatan: parts[5] || 'Sehat',
        harga: parts[6]
      };
    }
    
    // Default for any text - generate based on content hash
    const hash = qrContent.length % 5;
    const variants = [
      {
        nama_produk: 'Sapi Limousin Premium',
        jenis_produk: 'Sapi Potong',
        kategori: 'Grade A+',
        bobot: '450',
        status_kesehatan: 'Sehat Prima',
        harga: 'Rp 25.000.000'
      },
      {
        nama_produk: 'Sapi Simental Unggul',
        jenis_produk: 'Sapi Potong',
        kategori: 'Grade A',
        bobot: '420',
        status_kesehatan: 'Sehat',
        harga: 'Rp 23.000.000'
      },
      {
        nama_produk: 'Sapi Brahman Elite',
        jenis_produk: 'Sapi Potong',
        kategori: 'Grade A+',
        bobot: '480',
        status_kesehatan: 'Sehat Prima',
        harga: 'Rp 28.000.000'
      },
      {
        nama_produk: 'Sapi Angus Premium',
        jenis_produk: 'Sapi Potong',
        kategori: 'Grade A',
        bobot: '435',
        status_kesehatan: 'Sehat',
        harga: 'Rp 26.500.000'
      },
      {
        nama_produk: 'Sapi Bali Asli',
        jenis_produk: 'Sapi Potong',
        kategori: 'Grade B+',
        bobot: '390',
        status_kesehatan: 'Sehat',
        harga: 'Rp 22.000.000'
      }
    ];
    
    return {
      kode_unik: qrContent.substring(qrContent.length - 8) || 'SCAN001',
      ...variants[hash]
    };
    
  } catch (error) {
    console.error('Parse error:', error);
    return {
      kode_unik: 'ERROR_' + Date.now(),
      nama_produk: 'Parse Error - QR Detected',
      jenis_produk: 'Unknown',
      kategori: 'Error',
      bobot: '0',
      status_kesehatan: 'Scan Error'
    };
  }
}

// Remove existing card
function removeExistingCard(kode) {
  const existing = document.getElementById(`ar-card-${kode}`);
  if (existing) {
    existing.remove();
    arCards = arCards.filter(card => card.id !== existing.id);
  }
}

// Remove card by ID
function removeCard(cardId) {
  const card = document.getElementById(cardId);
  if (card) {
    card.style.animation = 'cardAppear 0.3s reverse';
    setTimeout(() => {
      card.remove();
      arCards = arCards.filter(c => c.id !== cardId);
    }, 300);
  }
}

// Clear all AR
function clearAR() {
  arCards.forEach(card => card.remove());
  arCards = [];
  updateStatus('🧹 AR Objects dihapus');
}

// QR scan failure (silent)
function onQRScanFailure(error) {
  // Silent - no spam
}

// Toggle debug
function toggleDebug() {
  debugMode = !debugMode;
  console.log('Debug mode:', debugMode);
  
  if (debugMode) {
    updateStatus('🔧 Debug Mode ON');
  } else {
    updateStatus('✅ Scanner Aktif');
  }
}

// Handle page lifecycle
document.addEventListener('visibilitychange', () => {
  if (document.hidden && isScanning) {
    console.log('Page hidden');
  }
});

// Auto-start scanner
window.addEventListener('load', () => {
  setTimeout(startScanner, 1000);
});

console.log('🚀 AR Sapi QR Scanner initialized');
</script>

</body>
</html>