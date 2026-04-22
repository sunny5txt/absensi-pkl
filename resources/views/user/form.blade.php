<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1e40af">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <title>Absensi PKL | Bogor Valley</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .form-input {
            border: 1.5px solid #E2E8F0;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #1e40af;
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.1);
            outline: none;
        }
        #map { z-index: 1; }
    </style>
</head>
<body class="bg-blue-50">

<div class="min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-[100] border-b border-gray-100">
        <div class="max-w-xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo-valley.png') }}" class="h-10 w-auto" alt="Logo">
                <div class="h-6 w-[1px] bg-gray-200"></div>
                <h1 class="text-sm font-bold text-blue-900 tracking-tight">E-ABSENSI</h1>
            </div>
            <div class="text-[10px] font-bold bg-blue-50 text-blue-700 px-3 py-1 rounded-full uppercase">
                Bogor Valley
            </div>
        </div>
    </nav>

    <div class="flex-1 px-4 py-6 max-w-xl mx-auto w-full">
        
        <div class="bg-white p-2 rounded-[2rem] shadow-xl shadow-blue-900/5 mb-6">
            <div id="map" class="h-48 w-full rounded-[1.8rem] bg-gray-100"></div>
        </div>

        <div class="glass-effect rounded-[2.5rem] shadow-2xl shadow-blue-900/10 p-8 border border-white">
            <div class="mb-8">
                <h2 class="text-2xl font-extrabold text-blue-950">Form Absensi</h2>
                <p class="text-sm text-gray-400 mt-1">Lengkapi data kehadiran Anda hari ini.</p>
            </div>

            @if(session('error'))
                <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-xs font-bold mb-6 border border-red-100 italic">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="/absensi" onsubmit="return validasiLokasi()" class="space-y-5">
                @csrf

                <input type="hidden" name="lat" id="lat">
                <input type="hidden" name="lng" id="lng">

                <div>
                    <label class="text-[11px] font-bold text-gray-400 ml-4 uppercase tracking-widest">Nama Siswa</label>
                    <div class="relative mt-1">
                        <input type="text" value="{{ auth()->user()->name }}" readonly
                            class="form-input w-full p-4 rounded-2xl text-sm font-bold bg-blue-50/50 text-blue-900 border-blue-100 cursor-not-allowed">
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-blue-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-gray-400 ml-4 uppercase tracking-widest">Asal Sekolah</label>
                    <select name="asal_sekolah" required class="form-input w-full p-4 mt-1 rounded-2xl text-sm font-medium bg-gray-50/50 appearance-none">
                        <option value="">Pilih Sekolah...</option>
                        <option>SMK Negeri 1 Bogor</option>
                        <option>SMK Negeri 2 Bogor</option>
                        <option>SMK Kosgoro</option>
                        <option>Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-gray-400 ml-4 uppercase tracking-widest">Departemen</label>
                    <select name="departemen" required class="form-input w-full p-4 mt-1 rounded-2xl text-sm font-medium bg-gray-50/50 appearance-none">
                        <option value="">Pilih Departemen...</option>
                        <option value="FB Service">FB Service</option>
                        <option value="FB Product">FB Product</option>
                        <option value="Housekeeping">Housekeeping</option>
                        <option value="Front Office">Front Office (FO)</option>
                        <option value="Engineering">Engineering</option>
                        <option value="Accounting">Accounting</option>
                        <option value="Sales and Marketing">Sales and Marketing</option>
                        <option value="HRD">HRD</option>
                    </select>
                </div>

                <div>
                    <label class="text-[11px] font-bold text-gray-400 ml-4 uppercase tracking-widest">Koordinat Lokasi</label>
                    <div class="relative">
                        <input type="text" id="lokasi" name="lokasi" readonly required
                            class="form-input w-full p-4 mt-1 rounded-2xl text-sm font-mono bg-gray-100 text-gray-500 border-dashed"
                            placeholder="Mencari GPS...">
                        <div id="status-gps" class="absolute right-4 top-1/2 -translate-y-1/2 text-[10px] font-bold text-amber-500">
                            GPS Loading...
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-800 hover:bg-blue-900 active:scale-[0.98] text-white py-5 rounded-2xl font-bold shadow-lg shadow-blue-900/20 transition-all flex items-center justify-center gap-3">
                        <span>Kirim Absensi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Konfigurasi Target
    const targetLat = -6.56193;
    const targetLng = 106.80034;
    const radius = 50; 

    let userLat = null;
    let userLng = null;
    let userMarker = null;

    // Inisialisasi Map
    const map = L.map('map', { zoomControl: false }).setView([targetLat, targetLng], 17);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    // Paksa Fix Peta Abu-abu
    setTimeout(() => { map.invalidateSize(); }, 500);

    // Area Hotel
    L.circle([targetLat, targetLng], {
        color: '#1e40af',
        fillColor: '#1e40af',
        fillOpacity: 0.1,
        radius: radius
    }).addTo(map);

    L.marker([targetLat, targetLng]).addTo(map).bindPopup("<b>Bogor Valley Hotel</b>").openPopup();

    // Fungsi Ambil GPS
    navigator.geolocation.watchPosition((pos) => {
        userLat = pos.coords.latitude;
        userLng = pos.coords.longitude;

        document.getElementById('lat').value = userLat;
        document.getElementById('lng').value = userLng;
        document.getElementById('lokasi').value = `${userLat.toFixed(6)}, ${userLng.toFixed(6)}`;
        
        const statusGps = document.getElementById('status-gps');
        statusGps.innerText = "GPS Aktif";
        statusGps.classList.replace('text-amber-500', 'text-emerald-500');

        // Update View & Marker
        map.setView([userLat, userLng], 18);
        map.invalidateSize();

        if (userMarker) map.removeLayer(userMarker);
        userMarker = L.marker([userLat, userLng]).addTo(map).bindPopup("Lokasi Kamu");

    }, (err) => {
        alert("Gagal ambil lokasi. Pastikan GPS HP aktif dan Izin Lokasi diizinkan!");
    }, { 
        enableHighAccuracy: true,
        timeout: 10000
    });

    // Validasi Sebelum Kirim
    function validasiLokasi() {
        if (!userLat) {
            alert("Lokasi belum terdeteksi. Tunggu sampai GPS aktif!");
            return false;
        }

        const distance = getDistance(userLat, userLng, targetLat, targetLng);
        if (distance > radius) {
            alert(`Gagal! Jarak Anda ${Math.round(distance)}m dari hotel. Maksimal radius adalah 50m.`);
            return false;
        }
        return true;
    }

    function getDistance(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon/2) * Math.sin(dLon/2);
        return R * (2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)));
    }
</script>
</body>
</html>