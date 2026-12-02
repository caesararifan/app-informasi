<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undian nusaQu</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nusaqu: {
                            gold: '#fbb600',
                            brown: '#c15b2f',
                            cyan: '#00C68D',
                            blue: '#0055DA',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { 
            background: radial-gradient(circle at top right, #ffffff 0%, #f1f5f9 100%);
            color: #1e293b; 
            overflow-y: auto; 
            overflow-x: hidden;
        }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(251, 182, 0, 0.4);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        
        #active-name {
            color: #c15b2f; 
            text-shadow: 0 0 10px rgba(251, 182, 0, 0.1);
            transition: all 0.1s ease;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #fbb600; border-radius: 10px; }

        .title-safe {
            line-height: 1.3 !important;
            padding-bottom: 5px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans antialiased py-6 px-4 md:px-8">

    <div class="text-center mb-6 shrink-0 z-10">
        <h1 class="text-3xl md:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-nusaqu-gold to-nusaqu-brown tracking-wide title-safe inline-block">
            Undian Umroh nusaQu
        </h1>
        </div>

    <div class="flex flex-col lg:flex-row w-full max-w-6xl mx-auto gap-12 lg:gap-10 items-center justify-center flex-1">
        
        <div class="flex flex-col items-center justify-center w-full lg:w-2/3 relative">
            
            <div class="relative flex items-center justify-center w-[280px] h-[280px] min-w-[280px] min-h-[280px] md:w-[380px] md:h-[380px] md:min-w-[380px] md:min-h-[380px] shrink-0 my-4">
                
                <canvas id="wheel" class="absolute inset-0 w-full h-full rounded-full shadow-[0_20px_40px_rgba(193,91,47,0.2)] transition-transform z-10 bg-white border-[6px] border-nusaqu-gold"></canvas>
        
                <div class="absolute right-[-6%] md:right-[-5%] top-1/2 -translate-y-1/2 z-20">
                    <svg class="w-12 h-12 md:w-16 md:h-16 text-nusaqu-brown drop-shadow-[0_4px_8px_rgba(193,91,47,0.4)] translate-x-2" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H6a1 1 0 100 2h4.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd" fill-rule="evenodd" style="transform: rotate(180deg); transform-origin: center;"></path>
                    </svg>
                </div>
        
                <div class="absolute w-12 h-12 md:w-14 md:h-14 bg-white rounded-full border-4 border-nusaqu-gold z-20 shadow-md"></div>
        
                <div class="absolute z-30 pointer-events-none glass-panel px-4 py-3 md:py-4 rounded-2xl text-center shadow-lg w-[70%] max-w-[220px]">
                    <p class="text-[10px] md:text-sm text-nusaqu-brown font-bold mb-1 tracking-widest uppercase">Pointer</p>
                    <h2 id="active-name" class="text-lg md:text-2xl font-extrabold truncate w-full text-nusaqu-gold">
                        Memuat...
                    </h2>
                </div>
            </div>
            
            <button id="spin-btn" class="mt-8 px-12 py-4 md:px-14 md:py-4 bg-gradient-to-r from-nusaqu-gold to-nusaqu-brown hover:from-[#e6a600] hover:to-[#a34b25] text-white font-bold rounded-full text-xl shadow-[0_8px_20px_rgba(251,182,0,0.3)] hover:shadow-[0_12px_25px_rgba(251,182,0,0.5)] transition-all transform hover:scale-105 active:scale-95 disabled:opacity-50 z-30 border border-nusaqu-gold/50 relative">
                PUTAR SEKARANG
            </button>
        </div>

        <div class="w-full lg:w-1/3 h-[400px] lg:h-[60vh] min-h-[400px] bg-white rounded-3xl flex flex-col shrink-0 overflow-hidden shadow-xl border border-slate-200 z-10">
            <div class="p-6 bg-slate-50 border-b border-slate-200 shrink-0 flex items-center justify-center gap-3">
                <span class="text-4xl drop-shadow-sm">🕋</span>
                <h3 class="text-2xl font-extrabold text-nusaqu-brown tracking-wide">Daftar Pemenang</h3>
            </div>
            
            <div class="p-5 flex-1 overflow-y-auto custom-scrollbar bg-slate-50/30">
                <ul id="winners-list" class="space-y-4">
                    <li id="empty-winner" class="text-center text-slate-400 font-medium italic mt-10">Belum ada pemenang...</li>
                </ul>
            </div>
        </div>

    </div>

    <div id="winner-modal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 hidden opacity-0 transition-opacity duration-500 p-4">
        <div class="bg-white border-t-8 border-nusaqu-gold p-10 rounded-3xl text-center max-w-lg w-full transform scale-90 transition-transform duration-500 shadow-2xl" id="winner-content">
            <h3 class="text-xl md:text-2xl text-slate-600 mb-4 font-semibold">Alhamdulillah, Selamat kepada:</h3>
            
            <div id="winner-name" class="mb-6 w-full flex flex-col items-center justify-center gap-1 overflow-hidden"></div>
            
            <p id="winner-rank" class="text-lg font-bold text-nusaqu-gold uppercase tracking-widest bg-amber-50 inline-block px-6 pt-2 pb-1 rounded-t-lg border-x border-t border-amber-200"></p>
            <p id="winner-prize" class="text-base font-semibold text-slate-700 bg-amber-100/50 inline-block px-6 pb-2 pt-1 rounded-b-lg border-x border-b border-amber-200 mb-8 w-max max-w-full mx-auto"></p>
            
            <br>
            <button onclick="closeModal()" class="px-10 py-3 bg-gradient-to-r from-nusaqu-gold to-nusaqu-brown rounded-full text-white font-bold transition-all hover:scale-105 shadow-lg">
                Tutup & Lanjut Undi
            </button>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('wheel');
        const ctx = canvas.getContext('2d');
        const spinBtn = document.getElementById('spin-btn');
        const activeNameEl = document.getElementById('active-name');
        
        let allParticipants = []; // Data mentah asli (backup) dari DB
        let participants = []; // Data aktif setelah filter pemenang
        let sliceAngle = 0;
        let currentRotation = 0;
        let isSpinning = false;
        
        let winners = [null, null, null, null, null, null]; 

        const prizes = [
            "Voucher TabQur 500 Ribu",      
            "Voucher TabQur 1 Juta Rupiah",     
            "Voucher TabQur 1,5 Juta Rupiah",  
            "1 Ekor Kambing dari nusaQu",  
            "Voucher TabQur 5 Juta Rupiah", 
            "Paket Umroh dari nusaQu"    
        ];

        function resizeCanvas() {
            const size = 800; 
            canvas.width = size;
            canvas.height = size;
        }

        // FUNGSI NORMALISASI NAMA (Cerdas)
        // Berfungsi menyamakan format nama variasi misal "Dkm Asy-syakiriin Fix" dengan "DKM Asy-Syakiriin"
        function getCleanCustomerName(fullText) {
            const parts = fullText.split(' - ');
            let name = parts.length > 1 ? parts[1] : fullText;
            
            name = name.toLowerCase(); // kecilkan semua huruf
            name = name.replace(/ fix/g, ''); // buang label " fix" jika admin tidak sengaja mengetiknya
            name = name.replace(/\s+/g, ' ').trim(); // bersihkan double spasi
            return name;
        }

        async function fetchData() {
            try {
                const response = await fetch('<?php echo base_url("undian/get_data"); ?>');
                allParticipants = await response.json();
                
                if(allParticipants.length === 0 || !allParticipants) {
                    allParticipants = [];
                    for(let i=1; i<=700; i++) allParticipants.push({ name: "NQ" + i + " 2026 - Jamaah Dummy" });
                    for(let i=1; i<=300; i++) allParticipants.push({ name: "DQ" + i + " 2026 - Jamaah Dummy" });
                    for(let i=1; i<=50; i++) allParticipants.push({ name: "Biaya Pengulitan - Admin" });
                }

                // Inisialisasi data ke dalam roda
                refreshWheelData();
                
                activeNameEl.innerText = "Segera Dimulai";
            } catch (error) {
                console.error("Gagal", error);
                activeNameEl.innerText = "Error API";
            }
        }

        // FUNGSI PENGUNCIAN PEMENANG
        function refreshWheelData() {
            // Ambil semua nama yang saat ini ada di daftar pemenang
            const winningNames = winners
                .filter(w => w !== null)
                .map(w => getCleanCustomerName(w.name));

            // Saring AllParticipants. Hanya sisakan peserta yang namanya belum menang
            participants = allParticipants.filter(p => {
                const currentName = getCleanCustomerName(p.name);
                return !winningNames.includes(currentName);
            });

            // Update DOM Total Data (Disembunyikan aman dengan try-catch if exist)
            const totalDataEl = document.getElementById('total-data');
            if(totalDataEl) totalDataEl.innerText = participants.length;
            
            if(participants.length > 0) {
                sliceAngle = (2 * Math.PI) / participants.length;
            } else {
                sliceAngle = 0;
            }
            
            resizeCanvas();
            drawWheel();
        }

        function drawWheel() {
            const centerX = canvas.width / 2;
            const centerY = canvas.height / 2;
            const radius = canvas.width / 2;

            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.save();
            ctx.translate(centerX, centerY);
            ctx.rotate(currentRotation);

            if(participants.length === 0) {
                ctx.restore();
                return;
            }

            const visualSlices = 60; 
            const visualAngle = (2 * Math.PI) / visualSlices;

            for (let i = 0; i < visualSlices; i++) {
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.arc(0, 0, radius, i * visualAngle, (i + 1) * visualAngle);
                ctx.fillStyle = i % 2 === 0 ? '#ffffff' : '#fffbeb'; 
                ctx.fill();
                
                ctx.lineWidth = 1.5;
                ctx.strokeStyle = '#fde68a'; 
                ctx.stroke();
            }

            ctx.restore();
        }

        function updateActiveName() {
            if (participants.length === 0) {
                if(activeNameEl.innerText !== "Segera Dimulai") {
                    activeNameEl.innerText = "Tidak Ada Tiket";
                }
                return;
            }
            let rotationMod = currentRotation % (2 * Math.PI);
            if (rotationMod < 0) rotationMod += 2 * Math.PI;
            
            let pointerAngle = (2 * Math.PI) - rotationMod;
            let activeIndex = Math.floor(pointerAngle / sliceAngle);
            if (activeIndex >= participants.length) activeIndex = 0;
            
            activeNameEl.innerText = participants[activeIndex].name;
        }

        function getNextAvailableRankIndex() {
            for(let i=0; i<6; i++) {
                if(winners[i] === null) return i;
            }
            return -1; 
        }

        function spinWheel() {
            if (isSpinning) return;

            if (participants.length === 0) {
                alert("Tidak ada tiket tersisa untuk diundi!");
                return;
            }
            
            const nextRankIndex = getNextAvailableRankIndex();
            if (nextRankIndex === -1) {
                alert("Alhamdulillah, 6 Pemenang telah terpilih semua!");
                return;
            }

            const nqIndices = [];
            const dqIndices = [];
            
            // Mencari di array 'participants' yang tiketnya sudah disaring (Lock mechanism aktif)
            participants.forEach((p, index) => {
                const upperName = p.name.toUpperCase();
                if (upperName.startsWith('NQ')) {
                    nqIndices.push(index);
                } else if (upperName.startsWith('DQ')) {
                    dqIndices.push(index);
                }
            });

            let targetIndex = -1;
            const randomChance = Math.random() * 100; 

            if (randomChance <= 70 && nqIndices.length > 0) {
                const rand = Math.floor(Math.random() * nqIndices.length);
                targetIndex = nqIndices[rand];
            } else if (dqIndices.length > 0) {
                const rand = Math.floor(Math.random() * dqIndices.length);
                targetIndex = dqIndices[rand];
            } else if (nqIndices.length > 0) {
                const rand = Math.floor(Math.random() * nqIndices.length);
                targetIndex = nqIndices[rand];
            } else {
                targetIndex = Math.floor(Math.random() * participants.length);
            }

            const randomOffsetInsideSlice = (Math.random() * 0.8 + 0.1) * sliceAngle; 
            const targetPointerAngle = (targetIndex * sliceAngle) + randomOffsetInsideSlice;
            
            let targetRotationMod = (2 * Math.PI) - targetPointerAngle;
            let currentMod = currentRotation % (2 * Math.PI);
            if (currentMod < 0) currentMod += 2 * Math.PI;

            let extraRotation = targetRotationMod - currentMod;
            if (extraRotation < 0) extraRotation += 2 * Math.PI;

            isSpinning = true;
            spinBtn.disabled = true;
            spinBtn.innerText = "MENGUNDI...";
            
            const spins = Math.floor(Math.random() * 5) + 12; 
            const targetRotation = currentRotation + extraRotation + (spins * 2 * Math.PI);
            
            const duration = 7500;
            const startRotation = currentRotation;
            const startTime = performance.now();

            function animate(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const easeOut = 1 - Math.pow(1 - progress, 4);

                currentRotation = startRotation + ((targetRotation - startRotation) * easeOut);
                
                drawWheel();
                updateActiveName();

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    isSpinning = false;
                    spinBtn.disabled = false;
                    spinBtn.innerText = "PUTAR SEKARANG";
                    showWinner(targetIndex, nextRankIndex);
                }
            }

            requestAnimationFrame(animate);
        }

        // Modifikasi showWinner menerima parameter slot juara yang harus diisi
        function showWinner(targetIndexInWheel, rankSlotIndex) {
            const winnerFullText = activeNameEl.innerText;
            
            const modal = document.getElementById('winner-modal');
            const content = document.getElementById('winner-content');
            const nameEl = document.getElementById('winner-name');
            const rankEl = document.getElementById('winner-rank');
            const prizeEl = document.getElementById('winner-prize');
            
            const actualRank = 6 - rankSlotIndex;
            let rankText = actualRank === 1 ? "🌟 PEMENANG UTAMA (Ke-1) 🌟" : `🏆 Pemenang Ke-${actualRank}`;
            let prizeText = prizes[rankSlotIndex];

            const parts = winnerFullText.split(' - ');
            const kodeHewan = parts[0]; 
            const namaCustomer = parts.length > 1 ? parts[1] : '';

            nameEl.innerHTML = `
                <span class="block text-4xl md:text-5xl font-extrabold text-nusaqu-brown truncate w-full">${kodeHewan}</span>
                <span class="block text-xl md:text-2xl font-medium text-slate-500 truncate w-full px-4 mt-1">${namaCustomer}</span>
            `;

            rankEl.innerText = rankText;
            prizeEl.innerText = `${prizeText}`;
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-90');
                content.classList.add('scale-100');
            }, 50);

            // Simpan Pemenang ke Array
            winners[rankSlotIndex] = { 
                name: winnerFullText, 
                rank: actualRank, 
                prize: prizeText,
                arrayIndex: rankSlotIndex 
            };
            
            // HAPUS PEMENANG DARI RODA (Lock mechanism aktif)
            refreshWheelData();
            renderWinnerList();

            if(getNextAvailableRankIndex() === -1) {
                spinBtn.innerText = "UNDIAN SELESAI";
                spinBtn.disabled = true;
            }
        }

        window.removeWinner = function(indexToRemove) {
            if(confirm("Batalkan pemenang ini? Posisi juara ini akan kembali kosong dan SEMUA tiket milik pelanggan ini akan dikembalikan ke dalam roda.")) {
                winners[indexToRemove] = null; 
                
                // KEMBALIKAN TIKET KE DALAM RODA
                refreshWheelData(); 
                renderWinnerList(); 
                
                spinBtn.innerText = "PUTAR SEKARANG";
                spinBtn.disabled = false;
            }
        };

        function renderWinnerList() {
            const list = document.getElementById('winners-list');
            list.innerHTML = ''; 
            
            const isAllEmpty = winners.every(w => w === null);
            if (isAllEmpty) {
                list.innerHTML = '<li id="empty-winner" class="text-center text-slate-400 font-medium italic mt-10">Belum ada pemenang...</li>';
                return;
            }

            for(let i = 5; i >= 0; i--) {
                const winner = winners[i];
                if(winner !== null) {
                    
                    const parts = winner.name.split(' - ');
                    const kodeHewan = parts[0];
                    const namaCustomer = parts.length > 1 ? parts[1] : '';

                    const li = document.createElement('li');
                    
                    let cardClass = 'p-4 bg-white border border-slate-200 rounded-xl flex items-center justify-between shadow-sm hover:shadow-md transition-all group relative';
                    
                    // MEMPERTAHANKAN KUSTOMISASI DESAIN CARD MILIK ANDA
                    if(winner.rank === 1) {
                        cardClass = 'p-5 bg-gradient-to-r from-amber-50 to-white border-l-4 border-nusaqu-gold rounded-xl flex items-center justify-between shadow-md group relative';
                    } else if(winner.rank === 2) {
                        cardClass = 'p-5 bg-gradient-to-r from-amber-50 to-white border-l-4 border-nusaqu-cyan rounded-xl flex items-center justify-between shadow-md group relative';
                    } else if (winner.rank === 3) {
                        cardClass = 'p-5 bg-gradient-to-r from-amber-50 to-white border-l-4 border-nusaqu-blue rounded-xl flex items-center justify-between shadow-md group relative';
                    } else {
                        cardClass = 'p-4 bg-white border border-slate-200 rounded-xl flex items-center justify-between shadow-sm hover:shadow-md transition-all group relative';
                    }

                    li.className = cardClass;
                    
                    li.innerHTML = `
                        <div class="flex items-center gap-4 w-[85%]">
                            <div class="w-12 h-12 rounded-full bg-slate-100 border border-nusaqu-brown text-nusaqu-brown font-extrabold flex items-center justify-center shrink-0 shadow-inner text-lg flex-col leading-none">
                                <span class="text-xs font-normal">#</span>
                                ${winner.rank}
                            </div>
                            <div class="flex flex-col flex-1 min-w-0">
                                <span class="font-extrabold text-slate-800 text-lg md:text-xl truncate">${kodeHewan}</span>
                                <span class="text-sm md:text-base text-slate-500 font-medium truncate leading-tight">${namaCustomer}</span>
                                <span class="text-xs md:text-sm text-nusaqu-gold font-bold truncate mt-1 bg-amber-50 w-max px-2 py-0.5 rounded border border-amber-200">🎁 ${winner.prize}</span>
                            </div>
                        </div>
                        
                        <button onclick="removeWinner(${winner.arrayIndex})" title="Batalkan Pemenang Ini" class="w-10 h-10 rounded-full bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-colors opacity-100 lg:opacity-0 lg:group-hover:opacity-100 shrink-0 shadow-sm border border-red-100 hover:border-red-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    `;
                    list.appendChild(li);
                }
            }
        }

        function closeModal() {
            const modal = document.getElementById('winner-modal');
            const content = document.getElementById('winner-content');
            
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-90');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 500);
        }

        spinBtn.addEventListener('click', spinWheel);
        fetchData();
    </script>
</body>
</html>