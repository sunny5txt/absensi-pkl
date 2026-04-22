<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <title>Admin Dashboard | Bogor Valley</title>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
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
                    <span class="hidden md:block font-bold text-xl tracking-tight text-blue-600">Admin Panel</span>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex flex-col text-right mr-2">
                        <span class="text-sm font-bold">{{ auth()->user()->name }}</span>
                        <span class="text-xs text-gray-500 text-uppercase">Super Admin</span>
                    </div>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="flex items-center gap-2 bg-red-50 text-red-600 px-4 py-2 rounded-xl border border-red-100 hover:bg-red-600 hover:text-white transition-all duration-300 font-semibold text-sm">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-28 pb-12 px-4 md:px-8 max-w-7xl mx-auto">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight">Dashboard Overview</h1>
                <p class="text-gray-500">Monitoring data absensi siswa PKL hari ini.</p>
            </div>
            
            <form method="GET" action="/admin" class="flex flex-wrap gap-2">
                <div class="relative">
                    <i data-lucide="calendar" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i>
                    <input type="date" name="tanggal" value="{{ request('tanggal') ?? date('Y-m-d') }}" 
                           class="pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none text-sm font-medium transition-all">
                </div>
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i>
                    <input type="text" name="name" placeholder="Cari nama siswa..." value="{{ request('name') }}"
                           class="pl-10 pr-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none text-sm font-medium transition-all w-64">
                </div>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all">
                    Apply Filter
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center gap-5">
                <div class="p-4 bg-blue-100 text-blue-600 rounded-2xl">
                    <i data-lucide="users" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Absensi</p>
                    <h2 class="text-3xl font-black text-slate-800">{{ $data->count() }}</h2>
                </div>
            </div>

            <div class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center gap-5">
                <div class="p-4 bg-emerald-100 text-emerald-600 rounded-2xl">
                    <i data-lucide="user-check" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Tepat Waktu</p>
                    <h2 class="text-3xl font-black text-slate-800">{{ $data->where('status_datang','hadir')->count() }}</h2>
                </div>
            </div>

            <div class="glass-card p-6 rounded-[2rem] shadow-sm flex items-center gap-5">
                <div class="p-4 bg-rose-100 text-rose-600 rounded-2xl">
                    <i data-lucide="user-x" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Terlambat</p>
                    <h2 class="text-3xl font-black text-slate-800">{{ $data->where('status_datang','telat')->count() }}</h2>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
            <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                <h3 class="text-xl font-bold text-slate-800">Riwayat Kehadiran</h3>
                <a href="/export-absensi?tanggal={{ request('tanggal') }}" class="flex items-center gap-2 text-sm font-bold text-emerald-600 bg-emerald-50 px-4 py-2 rounded-xl hover:bg-emerald-600 hover:text-white transition-all">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    Export Excel
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 uppercase text-xs font-bold tracking-widest">
                            <th class="px-8 py-4">No</th>
                            <th class="px-8 py-4">Siswa</th>
                            <th class="px-8 py-4">Departemen</th>
                            <th class="px-8 py-4 text-center">Waktu Datang</th>
                            <th class="px-8 py-4 text-center">Waktu Pulang</th> <th class="px-8 py-4 text-center">Status</th>
                            <th class="px-8 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
    @forelse($data as $index => $d)
    <tr class="hover:bg-blue-50/30 transition-colors group">
        <td class="px-8 py-6 font-bold text-slate-400">{{ $index + 1 }}</td>
        <td class="px-8 py-6">
            <div class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors">{{ $d->user->name }}</div>
            <div class="text-xs text-gray-400">ID: PKL-{{ $d->user->id }}</div>
        </td>
        <td class="px-8 py-6">
            <span class="text-sm font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-lg">
                {{ $d->departemen ?? 'N/A' }}
            </span>
        </td>
        <td class="px-8 py-6 text-center">
            <span class="bg-slate-100 px-3 py-1 rounded-lg font-mono font-bold text-slate-700">
                {{ $d->jam_datang }}
            </span>
            <div class="text-[10px] text-gray-400 mt-1 uppercase">{{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</div>
        </td>
        
        <td class="px-8 py-6 text-center">
            @if($d->jam_pulang)
                <span class="bg-slate-100 px-3 py-1 rounded-lg font-mono font-bold text-slate-700">
                    {{ $d->jam_pulang }}
                </span>
                <div class="text-[10px] text-gray-400 mt-1 uppercase">{{ \Carbon\Carbon::parse($d->tanggal)->format('d M Y') }}</div>
            @else
                <span class="text-xs text-gray-400 italic">Belum Pulang</span>
            @endif
        </td>

        <td class="px-8 py-6 text-center">
            <div class="flex flex-col gap-1 items-center">
                @if($d->status_datang == 'hadir')
                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-[10px] font-black uppercase">Masuk: Hadir</span>
                @else
                    <span class="bg-rose-100 text-rose-700 px-3 py-1 rounded-full text-[10px] font-black uppercase">Masuk: Telat</span>
                @endif

                @if($d->jam_pulang)
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-[10px] font-black uppercase">Pulang: OK</span>
                @endif
            </div>
        </td>
        <td class="px-8 py-6 text-right">
            <div class="flex justify-end gap-2">
                <a href="/admin/edit/{{ $d->id }}" class="p-2 bg-amber-50 text-amber-600 rounded-xl hover:bg-amber-500 hover:text-white transition-all">
                    <i data-lucide="edit-3" class="w-5 h-5"></i>
                </a>
                <form action="/admin/delete/{{ $d->id }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')
                    <button class="p-2 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-500 hover:text-white transition-all">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7" class="px-8 py-20 text-center">
            <div class="flex flex-col items-center justify-center">
                <div class="bg-slate-50 p-6 rounded-full mb-4 border border-dashed border-slate-200">
                    <i data-lucide="clipboard-x" class="w-12 h-12 text-slate-300"></i>
                </div>
                <h4 class="text-xl font-bold text-slate-700">Belum ada absen nih!</h4>
                <p class="text-slate-400 text-sm max-w-xs mx-auto mt-2">
                    Sepertinya belum ada siswa yang melakukan absensi untuk kriteria atau tanggal ini.
                </p>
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
    // Inisialisasi Lucide Icons
    lucide.createIcons();

    // Notif auto-hide
    setTimeout(() => {
        const alert = document.getElementById('alertBox');
        if(alert) alert.style.display = 'none';
    }, 4000);
</script>
</body>
</html>