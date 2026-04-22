<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Absensi - Bogor Valley</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .success-gradient { background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); }
        .error-gradient { background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); }
    </style>
</head>
<body class="bg-blue-50 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-2xl shadow-blue-900/10 overflow-hidden border border-white">
        
        <div class="p-10 text-center {{ session('success') ? 'success-gradient' : 'error-gradient' }}">
            <div class="flex justify-center mb-6">
                @if(session('success'))
                    <div class="bg-green-500 p-4 rounded-full shadow-lg shadow-green-500/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                @else
                    <div class="bg-red-500 p-4 rounded-full shadow-lg shadow-red-500/30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                @endif
            </div>

            <h1 class="text-3xl font-extrabold {{ session('success') ? 'text-green-800' : 'text-red-800' }} tracking-tight">
                {{ session('success') ? 'Absensi Berhasil!' : 'Absensi Gagal!' }}
            </h1>
        </div>

        <div class="p-8 md:p-10 text-center">
            <p class="text-gray-500 font-medium mb-8 leading-relaxed">
                {{ session('success') ?? session('error') ?? 'Maaf, terjadi kesalahan pada sistem. Silakan coba kembali beberapa saat lagi.' }}
            </p>

            @if(session('success'))
            <div class="bg-gray-50 rounded-2xl p-4 mb-8 flex flex-col gap-2 border border-gray-100">
                <div class="flex justify-between text-xs">
                    <span class="text-gray-400 font-bold uppercase">Waktu</span>
                    <span class="text-blue-900 font-bold">{{ now()->format('H:i') }} WIB</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-400 font-bold uppercase">User</span>
                    <span class="text-blue-900 font-bold">{{ auth()->user()->name ?? 'Siswa Magang' }}</span>
                </div>
            </div>
            @endif

            <div class="space-y-3">
                @if(session('success'))
                    <a href="{{ url('/dashboard') }}" 
                       class="block w-full bg-blue-800 hover:bg-blue-900 text-white py-4 rounded-2xl font-bold transition-all active:scale-[0.98] shadow-lg shadow-blue-900/20">
                        Kembali ke Dashboard
                    </a>
                @else
                    <a href="{{ url('/absensi') }}" 
                       class="block w-full bg-red-600 hover:bg-red-700 text-white py-4 rounded-2xl font-bold transition-all active:scale-[0.98]">
                        Coba Lagi
                    </a>
                @endif
            </div>
        </div>

        <div class="bg-gray-50 border-t border-gray-100 py-4 text-center">
            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">
                Bogor Valley Hotel • E-Absensi v2.0
            </p>
        </div>
    </div>

</body>
</html>