<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <title>Dashboard Siswa | Bogor Valley</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .btn-gradient-blue {
            background: linear-gradient(135deg, #2563eb 0%, #0891b2 100%);
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#1E293B]">

<div class="min-h-screen">

    <nav class="fixed top-0 left-0 w-full z-50 bg-white/30 backdrop-blur-lg border-b border-white/40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/logo-valley.png') }}" class="h-12 w-auto" alt="Logo">
                    <span class="hidden md:block font-extrabold text-xl tracking-tight text-blue-600 uppercase">Student Portal</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex flex-col text-right mr-2">
                        <span class="text-sm font-bold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="text-[10px] text-gray-500 font-black uppercase tracking-widest">Siswa Magang</span>
                    </div>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="flex items-center gap-2 bg-red-50 text-red-600 px-4 py-2 rounded-xl border border-red-100 hover:bg-red-600 hover:text-white transition-all duration-300 font-bold text-sm">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-28 pb-12 px-4 md:px-8 max-w-7xl mx-auto">
        
        <div class="mb-10">
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">
                Halo, {{ explode(' ', auth()->user()->name)[0] }}! 👋
            </h1>
            <p class="text-gray-500 font-medium">Sudah siap berkontribusi di Bogor Valley hari ini?</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            
            <div class="glass-card p-8 rounded-[3rem] shadow-xl shadow-blue-100/50 relative overflow-hidden group border border-white">
                <div class="relative z-10">
                    <div class="p-4 bg-blue-100 text-blue-600 rounded-2xl w-fit mb-6 shadow-sm">
                        <i data-lucide="map-pin" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-black mb-2 text-slate-800">Absen Datang</h3>
                    <p class="text-slate-500 mb-8 font-medium">Pastikan kamu sudah berada di area hotel sebelum menekan tombol.</p>
                    <a href="/absensi" class="inline-flex items-center gap-3 btn-gradient-blue text-white px-10 py-5 rounded-[1.5rem] font-bold shadow-lg shadow-blue-200 hover:scale-105 active:scale-95 transition-all">
                        Masuk Sekarang
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </a>
                </div>
                <i data-lucide="clock" class="absolute -right-10 -bottom-10 w-48 h-48 text-blue-500/5 group-hover:text-blue-500/10 transition-all duration-500 rotate-12"></i>
            </div>

            <div class="glass-card p-8 rounded-[3rem] shadow-xl shadow-gray-100 relative overflow-hidden group border border-white">
                <div class="relative z-10">
                    <div class="p-4 bg-emerald-100 text-emerald-600 rounded-2xl w-fit mb-6 shadow-sm">
                        <i data-lucide="log-out" class="w-8 h-8"></i>
                    </div>
                    <h3 class="text-2xl font-black mb-2 text-slate-800">Absen Pulang</h3>
                    <p class="text-slate-500 mb-8 font-medium">Selesaikan pekerjaanmu, dan jangan lupa absen sebelum pulang ya!</p>
                    <a href="/absensi-saya" class="inline-flex items-center gap-3 bg-slate-900 text-white px-10 py-5 rounded-[1.5rem] font-bold shadow-lg shadow-slate-200 hover:scale-105 active:scale-95 transition-all">
                        Lapor Pulang
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    </a>
                </div>
                <i data-lucide="home" class="absolute -right-10 -bottom-10 w-48 h-48 text-emerald-500/5 group-hover:text-emerald-500/10 transition-all duration-500 -rotate-12"></i>
            </div>

        </div>

        <div class="bg-white rounded-[3rem] shadow-2xl shadow-gray-200/40 border border-gray-50 overflow-hidden">
            <div class="p-8 md:p-10 border-b border-gray-50 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Riwayat Terbaru</h3>
                    <p class="text-sm text-gray-400 font-medium">5 Aktivitas terakhir kamu</p>
                </div>
                <a href="/absensi-saya" class="bg-blue-50 text-blue-600 px-6 py-3 rounded-2xl font-bold text-sm hover:bg-blue-600 hover:text-white transition-all">
                    Lihat Semua
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50/50 text-slate-400 uppercase text-[10px] font-black tracking-[0.2em]">
                            <th class="px-10 py-5">Tanggal</th>
                            <th class="px-10 py-5 text-center">Waktu Masuk</th>
                            <th class="px-10 py-5 text-center">Waktu Pulang</th>
                            <th class="px-10 py-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($data as $d)
                        <tr class="hover:bg-blue-50/20 transition-colors group">
                            <td class="px-10 py-7">
                                <div class="font-bold text-slate-700 group-hover:text-blue-600 transition-colors">
                                    {{ \Carbon\Carbon::parse($d->tanggal)->translatedFormat('d F Y') }}
                                </div>
                                <div class="text-xs text-slate-400">{{ $d->hari }}</div>
                            </td>
                            <td class="px-10 py-7 text-center">
                                <span class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl font-mono font-bold text-sm">
                                    {{ $d->jam_datang }}
                                </span>
                            </td>
                            <td class="px-10 py-7 text-center">
                                <span class="bg-slate-50 text-slate-400 px-4 py-2 rounded-xl font-mono font-bold text-sm">
                                    {{ $d->jam_pulang ?? '--:--' }}
                                </span>
                            </td>
                            <td class="px-10 py-7 text-right">
                                @if($d->status_datang == 'hadir')
                                    <span class="bg-emerald-100 text-emerald-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider italic">Tepat Waktu</span>
                                @else
                                    <span class="bg-rose-100 text-rose-600 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-wider italic">Terlambat</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="bg-gray-50 p-6 rounded-full mb-4">
                                        <i data-lucide="calendar-x" class="w-12 h-12 text-gray-200"></i>
                                    </div>
                                    <p class="text-gray-400 font-bold">Belum ada data absensi.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script>
    // Jalankan ikon lucide
    lucide.createIcons();
</script>
</body>
</html>