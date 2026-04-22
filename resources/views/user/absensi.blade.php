<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <title>Riwayat Absensi | Bogor Valley</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F1F5F9; }
        .map-container { border-radius: 1.5rem; overflow: hidden; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border: 4px solid white; }
        .modal-active { display: flex !important; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    </style>
</head>
<body class="pb-10">

    <div class="bg-blue-600 text-white pt-10 pb-16 px-6 rounded-b-[2.5rem] shadow-lg">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold">Riwayat Absensi</h1>
                <p class="text-blue-100 text-xs">Bogor Valley Hotel - Workforce</p>
            </div>
            <a href="/dashboard" class="bg-white/20 p-2 rounded-xl">
                <i data-lucide="home" class="w-5 h-5"></i>
            </a>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 -mt-10">
        @if(session('error'))
            <div class="bg-red-500 text-white p-4 rounded-2xl mb-4 text-sm font-bold shadow-lg">
                {{ session('error') }}
            </div>
        @endif

        <div class="map-container mb-6">
            <div id="map" style="height: 200px; z-index: 1;"></div>
        </div>

        <div class="space-y-4">
            @forelse($data as $d)
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-50 p-3 rounded-2xl text-center min-w-[50px]">
                            <span class="block font-bold text-blue-700 text-lg leading-none">{{ date('d', strtotime($d->tanggal)) }}</span>
                            <span class="text-[10px] font-bold text-blue-400 uppercase">{{ substr($d->hari, 0, 3) }}</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm">{{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('F Y') }}</h4>
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">{{ $d->departemen }}</p>
                        </div>
                    </div>
                    
                    <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $d->status_datang == 'hadir' ? 'bg-green-100 text-green-600' : 'bg-orange-100 text-orange-600' }}">
                        {{ $d->status_datang }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 py-3 border-t border-gray-50">
                    <div class="text-center">
                        <p class="text-[9px] font-bold text-gray-400 uppercase mb-1">Masuk</p>
                        <p class="font-bold text-gray-700 text-sm">{{ $d->jam_datang ?? '--:--' }}</p>
                    </div>
                    <div class="text-center border-x border-gray-100">
                        <p class="text-[9px] font-bold text-gray-400 uppercase mb-1">Pulang</p>
                        <p class="font-bold text-gray-700 text-sm">{{ $d->jam_pulang ?? '--:--' }}</p>
                    </div>
                    <div class="flex flex-col justify-center items-center">
                        @if(!$d->jam_pulang)
                            <button onclick="openModalPulang({{ $d->id }})" 
                                class="bg-blue-600 text-white px-4 py-1.5 rounded-lg text-[10px] font-bold hover:bg-blue-700 flex items-center gap-1">
                                Pulang <i data-lucide="log-out" class="w-3 h-3"></i>
                            </button>
                        @else
                            <p class="text-[9px] font-bold text-gray-400 uppercase mb-1">Status</p>
                            <p class="font-bold text-green-500 text-xs uppercase">Selesai</p>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white p-10 rounded-3xl text-center shadow-sm">
                <p class="text-gray-400 font-medium">Belum ada riwayat hari ini.</p>
            </div>
            @endforelse
        </div>
    </div>

    <div id="modalPulang" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black/60 backdrop-blur-sm px-6">
        <div class="bg-white w-full max-w-sm rounded-[2.5rem] p-8 text-center shadow-2xl">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="log-out" class="w-10 h-10 text-blue-600"></i>
            </div>
            <h3 class="text-xl font-800 text-gray-800 mb-1">Absensi Pulang</h3>
            <p class="text-gray-500 text-xs mb-6">Pastikan pekerjaan Anda selesai.</p>
            
            <div class="bg-gray-50 rounded-2xl p-4 mb-6 border border-gray-100">
                <p class="text-[10px] font-bold text-gray-400 uppercase">Jam Sekarang</p>
                <p id="realtimeClock" class="text-3xl font-bold text-gray-800">00:00:00</p>
            </div>

            <form id="form-pulang-post" method="POST" action="">
                @csrf
                <input type="hidden" name="lat" id="hidden_lat">
                <input type="hidden" name="lng" id="hidden_lng">
                
                <div class="flex flex-col gap-2">
                    <button type="submit" id="btnSubmitPulang" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold shadow-lg hover:bg-blue-700 transition-all">
                        Konfirmasi Pulang
                    </button>
                    <button type="button" onclick="closeModal()" class="w-full py-3 font-bold text-gray-400">Batal</button>
                </div>
            </form>
        </div>
    </div>

<script>
    lucide.createIcons();

    let userLat = null, userLng = null;
    const targetLat = -6.5652;
    const targetLng = 106.7893;
    const radius = 2000;

    const map = L.map('map').setView([targetLat, targetLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([targetLat, targetLng]).addTo(map).bindPopup("Bogor Valley").openPopup();
    L.circle([targetLat, targetLng], { color: '#3b82f6', weight: 2, fillOpacity: 0.1, radius: radius }).addTo(map);

    // Watch Location
    navigator.geolocation.watchPosition(
        (pos) => {
            userLat = pos.coords.latitude; 
            userLng = pos.coords.longitude;
            document.getElementById('hidden_lat').value = userLat;
            document.getElementById('hidden_lng').value = userLng;
        },
        (err) => { console.warn("GPS Error: " + err.message); },
        { enableHighAccuracy: true }
    );

    // Modal Logic
    function openModalPulang(id) {
        if (!userLat) {
            alert("Sedang mengunci GPS, mohon tunggu...");
            return;
        }
        
        // Cek Jarak sebelum buka modal
        const d = getDistance(userLat, userLng, targetLat, targetLng);
        if (d > radius) {
            alert("Gagal! Anda berada " + Math.round(d) + "m di luar radius hotel.");
            return;
        }

        document.getElementById('form-pulang-post').action = "/pulang/" + id;
        document.getElementById('modalPulang').classList.add('modal-active');
        
        // Jam Berjalan
        setInterval(() => {
            document.getElementById('realtimeClock').innerText = new Date().toLocaleTimeString('id-ID');
        }, 1000);
    }

    function closeModal() {
        document.getElementById('modalPulang').classList.remove('modal-active');
    }

    function getDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }
</script>
</body>
</html>