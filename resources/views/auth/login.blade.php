<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <title>Login | Bogor Valley</title>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden; 
        }
        
        /* SPLASH SCREEN STYLE */
        #splash-screen {
            position: fixed;
            inset: 0;
            background: #ffffff;
            z-index: 100;
            display: flex;
            align-items: center; /* Vertically center */
            justify-content: center; /* Horizontally center */
            transition: opacity 0.8s ease-out, visibility 0.8s;
        }

        .splash-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .splash-logo {
            height: 140px; /* Ukuran logo sedikit lebih besar agar dominan */
            width: auto;
            filter: drop-shadow(0 0 15px rgba(37, 99, 235, 0.1));
            animation: logoEntrance 1.2s cubic-bezier(0.23, 1, 0.32, 1) forwards;
        }

        .bg-text-splash {
            margin-top: 1.5rem;
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: 0.1em;
            opacity: 0;
            transform: translateY(10px);
            animation: textEntrance 0.8s ease-out 0.6s forwards;
        }

        @keyframes logoEntrance {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        @keyframes textEntrance {
            to { transform: translateY(0); opacity: 1; }
        }

        /* LOGIN FORM STYLE */
        .glass-login {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            transform: translateY(20px);
            opacity: 0;
            transition: all 1s ease-out;
        }

        .show-login {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] flex items-center justify-center min-h-screen relative">

    <div id="splash-screen">
        <div class="splash-container">
            <img src="{{ asset('img/logo-valley.png') }}" class="splash-logo" alt="Logo">
            <div class="bg-text-splash uppercase">
                Bogor <span class="text-blue-600">Valley</span>
            </div>
        </div>
    </div>

    <div class="w-full max-w-[450px] px-6 relative z-10">
        
        <div class="text-center mb-10">
            <div class="inline-block mb-6">
                <img src="{{ asset('img/logo-valley.png') }}" class="h-20 w-auto drop-shadow-md" alt="Logo">
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Welcome</h2>
            <p class="text-slate-500 font-medium mt-2">Silakan masuk dengan akun kamu</p>
        </div>

        <div id="login-card" class="glass-login p-10 rounded-[3rem] shadow-2xl shadow-blue-100/30">
            
            @if(session('error'))
                <div class="bg-red-50 text-red-600 p-4 rounded-2xl mb-6 text-sm font-bold flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-3 ml-1">Nama Lengkap</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="user" class="w-5 h-5 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="text" name="name" required
                            class="w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-2xl outline-none transition-all focus:ring-4 focus:ring-blue-500/10 font-semibold text-slate-700 placeholder:text-slate-300"
                            placeholder="Masukkan nama anda">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-3 ml-1">Password</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-5 h-5 text-slate-300 group-focus-within:text-blue-500 transition-colors"></i>
                        </div>
                        <input type="password" name="password" required
                            class="w-full pl-12 pr-4 py-4 bg-white border border-slate-100 rounded-2xl outline-none transition-all focus:ring-4 focus:ring-blue-500/10 font-semibold text-slate-700 placeholder:text-slate-300"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full bg-blue-600 text-white py-5 rounded-2xl font-black shadow-lg shadow-blue-200 hover:bg-blue-700 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3">
                    MASUK SEKARANG
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </button>
            </form>
        </div>

        <p class="text-center mt-10 text-slate-400 text-sm font-medium">
            &copy; 2026 <span class="text-blue-500 font-bold">Bogor Valley Hotel</span>
        </p>
    </div>

    <script>
        lucide.createIcons();

        window.addEventListener('load', () => {
            setTimeout(() => {
                const splash = document.getElementById('splash-screen');
                const loginCard = document.getElementById('login-card');
                
                splash.style.opacity = '0';
                splash.style.visibility = 'hidden';
                
                loginCard.classList.add('show-login');
                document.body.style.overflow = 'auto';
            }, 2500);
        });
    </script>
</body>
</html>