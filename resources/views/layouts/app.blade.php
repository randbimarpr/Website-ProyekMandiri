<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Sistem Terpadu Akademik SMPN 2 Tawangsari</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Material Symbols Outlined -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        /* Custom glassmorphism and shadow styles inspired by Wise Design System */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(148, 163, 184, 0.08);
        }
        .sidebar-active {
            background-color: #f0fdf4;
            color: #16a34a;
            font-weight: 600;
            border-right: 4px solid #16a34a;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col md:flex-row text-slate-800">

    <!-- Mobile Header -->
    <header class="md:hidden bg-white border-b border-slate-100 px-4 py-3 flex items-center justify-between sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold">S</div>
            <span class="font-bold text-lg text-emerald-800">Sistem Terpadu Akademik</span>
        </div>
        <button id="mobile-menu-toggle" class="text-slate-600 focus:outline-none">
            <span class="material-symbols-outlined text-2xl">menu</span>
        </button>
    </header>

    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="w-full md:w-64 bg-white border-r border-slate-100 flex flex-col fixed md:sticky top-0 h-screen z-40 transition-transform duration-300 transform -translate-x-full md:translate-x-0">
        
        <!-- Sidebar Brand / Logo -->
        <div class="p-6 border-b border-slate-50 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-green-400 flex items-center justify-center text-white shadow-sm shadow-emerald-200">
                <span class="material-symbols-outlined font-semibold">school</span>
            </div>
            <div>
                <h1 class="font-bold text-emerald-800 tracking-tight leading-none text-xs">Sistem Terpadu Akademik</h1>
                <span class="text-xs text-slate-400 font-medium">SMPN 2 Tawangsari</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('dashboard') ? 'sidebar-active' : '' }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="text-sm">Dashboard</span>
            </a>

            <!-- Siswa Sidebar Menu -->
            @if(Auth::user()->role === 'siswa')
                <div class="pt-4 pb-2 px-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Akademik</span>
                </div>
                <a href="{{ route('academic.schedules') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('academic.schedules*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">calendar_today</span>
                    <span class="text-sm">Jadwal Pelajaran</span>
                </a>
                <a href="{{ route('academic.grades') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('academic.grades*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">grade</span>
                    <span class="text-sm">Nilai Akademik</span>
                </a>
                <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('attendance.*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">assignment_turned_in</span>
                    <span class="text-sm">Kehadiran Saya</span>
                </a>
            @endif

            <!-- Guru Sidebar Menu -->
            @if(Auth::user()->role === 'guru')
                <div class="pt-4 pb-2 px-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Pengelolaan</span>
                </div>
                <a href="{{ route('academic.schedules') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('academic.schedules*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">calendar_today</span>
                    <span class="text-sm">Jadwal Mengajar</span>
                </a>
                <a href="{{ route('academic.grades') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('academic.grades*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">edit_square</span>
                    <span class="text-sm">Kelola Nilai</span>
                </a>
                <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('attendance.*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">co_present</span>
                    <span class="text-sm">Kelola Absensi</span>
                </a>
            @endif

            <!-- Admin Sidebar Menu -->
            @if(Auth::user()->role === 'admin')
                <div class="pt-4 pb-2 px-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Master Data</span>
                </div>
                <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ request('role') === 'siswa' && Route::is('admin.users.index') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">group</span>
                    <span class="text-sm">Data Siswa</span>
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'guru']) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ request('role') === 'guru' && Route::is('admin.users.index') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">badge</span>
                    <span class="text-sm">Data Guru</span>
                </a>
                <a href="{{ route('admin.classrooms.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('admin.classrooms.*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">meeting_room</span>
                    <span class="text-sm">Data Kelas</span>
                </a>
                <a href="{{ route('academic.subjects') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('academic.subjects*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">import_contacts</span>
                    <span class="text-sm">Mata Pelajaran</span>
                </a>
                <a href="{{ route('academic.schedules') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('academic.schedules*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">schedule</span>
                    <span class="text-sm">Jadwal Pelajaran</span>
                </a>
                <a href="{{ route('admin.users.index', ['role' => 'kepala_sekolah']) }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ request('role') === 'kepala_sekolah' && Route::is('admin.users.index') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">account_balance</span>
                    <span class="text-sm">Kepala Sekolah</span>
                </a>
            @endif

            <!-- Kepala Sekolah Sidebar Menu -->
            @if(Auth::user()->role === 'kepala_sekolah')
                <div class="pt-4 pb-2 px-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Laporan</span>
                </div>
                <a href="{{ route('academic.grades') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('academic.grades*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">analytics</span>
                    <span class="text-sm">Laporan Akademik</span>
                </a>
                <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('attendance.*') ? 'sidebar-active' : '' }}">
                    <span class="material-symbols-outlined">calendar_today</span>
                    <span class="text-sm">Laporan Absensi</span>
                </a>
            @endif

            <!-- General Menu for all roles -->
            <div class="pt-4 pb-2 px-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Umum</span>
            </div>
            <a href="{{ route('announcements.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('announcements.*') ? 'sidebar-active' : '' }}">
                <span class="material-symbols-outlined">campaign</span>
                <span class="text-sm">Pengumuman</span>
            </a>
            <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-slate-800 transition {{ Route::is('profile.*') ? 'sidebar-active' : '' }}">
                <span class="material-symbols-outlined">person</span>
                <span class="text-sm">Profil Saya</span>
            </a>
        </nav>

        <!-- Sidebar Footer (User Info & Logout) -->
        <div class="p-4 border-t border-slate-50 bg-slate-50/50">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-full bg-emerald-100 border-2 border-emerald-500 flex items-center justify-center text-emerald-800 font-bold overflow-hidden">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset(Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-700 truncate leading-tight">{{ Auth::user()->name }}</p>
                    <span class="text-[10px] px-2 py-0.5 rounded-full inline-block mt-1 font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                        {{ str_replace('_', ' ', Auth::user()->role) }}
                    </span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-sm font-semibold transition">
                    <span class="material-symbols-outlined text-sm">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Navbar -->
        <header class="hidden md:flex bg-white/80 backdrop-blur-md border-b border-slate-100 h-16 items-center justify-between px-8 sticky top-0 z-30">
            <div>
                <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider">Sistem Informasi Akademik</span>
                <h2 class="text-sm font-bold text-slate-700">Sistem Terpadu Akademik - SMPN 2 Tawangsari</h2>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <span class="text-xs text-slate-400 block">{{ Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                    <span class="text-[10px] text-emerald-600 font-semibold">Tahun Ajaran 2025/2026</span>
                </div>
                <div class="w-[1px] h-6 bg-slate-200"></div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-400 hover:text-slate-600 cursor-pointer">notifications</span>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        <div class="flex-grow p-6 md:p-8 max-w-7xl w-full mx-auto">
            
            <!-- Notification Success -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl flex items-start gap-3 shadow-sm shadow-emerald-50 animate-fade-in">
                    <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                    <div>
                        <h4 class="font-bold text-emerald-800 text-sm">Berhasil</h4>
                        <p class="text-emerald-700 text-xs mt-1">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Notification Error -->
            @if($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl flex items-start gap-3 shadow-sm shadow-rose-50 animate-fade-in">
                    <span class="material-symbols-outlined text-rose-600">error</span>
                    <div>
                        <h4 class="font-bold text-rose-800 text-sm">Terjadi Kesalahan</h4>
                        <ul class="list-disc list-inside text-rose-700 text-xs mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="bg-white border-t border-slate-100 py-4 px-8 text-center text-xs text-slate-400">
            <p>&copy; 2026 SMPN 2 Tawangsari. Built with Wise Design System guidelines.</p>
        </footer>
    </main>

    <!-- Mobile Sidebar Toggle JS -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');

        mobileMenuToggle.addEventListener('click', () => {
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (event) => {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickInsideToggle = mobileMenuToggle.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickInsideToggle && window.innerWidth < 768) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>
</html>
