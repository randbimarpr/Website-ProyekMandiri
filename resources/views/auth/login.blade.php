<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Terpadu Akademik SMPN 2 Tawangsari</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Material Symbols Outlined -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #f8fafc 100%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px -15px rgba(22, 163, 74, 0.08);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        
        <!-- Brand logo and name -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-emerald-600 to-green-400 text-white shadow-lg shadow-emerald-200 mb-4">
                <span class="material-symbols-outlined text-3xl font-bold">school</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Sistem Terpadu Akademik</h1>
            <p class="text-emerald-700 font-semibold text-sm mt-1">Sistem Informasi Akademik SMPN 2 Tawangsari</p>
            

        <!-- Login Card -->
        <div class="glass-card rounded-3xl p-8 md:p-10">
            
            <h2 class="text-xl font-bold text-slate-800 mb-2">Selamat Datang</h2>
            <p class="text-slate-500 text-sm mb-6">Silakan login menggunakan Email, NIS, atau NIP Anda.</p>

            <!-- Notification Error -->
            @if($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl flex items-start gap-2">
                    <span class="material-symbols-outlined text-rose-600 text-sm">error</span>
                    <span class="text-rose-700 text-xs leading-tight">
                        {{ $errors->first('login_id') }}
                    </span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <!-- Login ID Input -->
                <div class="mb-5">
                    <label for="login_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email, NIS, atau NIP</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">person</span>
                        <input type="text" name="login_id" id="login_id" required value="{{ old('login_id') }}"
                            placeholder="nama@sendusari.sch.id / 24001 / NIP..."
                            class="w-full pl-11 pr-4 py-3 bg-white/70 border border-slate-200 rounded-2xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 text-sm transition">
                    </div>
                </div>

                <!-- Password Input -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Password</label>
                        <a href="#" class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold">Lupa Password?</a>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-lg">lock</span>
                        <input type="password" name="password" id="password" required placeholder="••••••••"
                            class="w-full pl-11 pr-4 py-3 bg-white/70 border border-slate-200 rounded-2xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 text-sm transition">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-emerald-600 border-slate-300 focus:ring-emerald-500">
                        <span class="text-xs text-slate-500">Ingat Saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-emerald-600 to-green-500 text-white rounded-2xl font-bold shadow-md shadow-emerald-200 hover:opacity-95 active:scale-98 transition text-sm flex items-center justify-center gap-2">
                    <span>Masuk</span>
                    <span class="material-symbols-outlined text-sm font-semibold">login</span>
                </button>
            </form>
        </div>

        <!-- Help Info -->
        <div class="mt-8 text-center text-xs text-slate-400">
            <p>Butuh bantuan login? Hubungi tim admin IT Sistem Terpadu Akademik</p>
        </div>
    </div>

</body>
</html>
