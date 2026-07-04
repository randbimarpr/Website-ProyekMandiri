@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Halo, Admin Sistem Terpadu Akademik!</h1>
        <p class="text-slate-500 text-sm mt-1">Selamat datang di pusat kendali administrasi Sistem Terpadu Akademik SMPN 2 Tawangsari.</p>
    </div>
    
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5">
            <span class="material-symbols-outlined text-sm">person_add</span>
            <span>Tambah Siswa</span>
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    
    <!-- Total Students -->
    <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}" class="glass-card rounded-2xl p-6 flex items-center justify-between hover:scale-102 transition">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Siswa</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalSiswa }}</h3>
            <p class="text-[10px] text-emerald-600 font-semibold mt-1">Aktif terdaftar</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">group</span>
        </div>
    </a>

    <!-- Total Teachers -->
    <a href="{{ route('admin.users.index', ['role' => 'guru']) }}" class="glass-card rounded-2xl p-6 flex items-center justify-between hover:scale-102 transition">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Guru</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalGuru }}</h3>
            <p class="text-[10px] text-blue-600 font-semibold mt-1">Tenaga pendidik</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">badge</span>
        </div>
    </a>

    <!-- Total Classes -->
    <a href="{{ route('admin.classrooms.index') }}" class="glass-card rounded-2xl p-6 flex items-center justify-between hover:scale-102 transition">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kelas</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalKelas }}</h3>
            <p class="text-[10px] text-violet-600 font-semibold mt-1">Ruang belajar aktif</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">meeting_room</span>
        </div>
    </a>

    <!-- Total Subjects -->
    <a href="{{ route('academic.subjects') }}" class="glass-card rounded-2xl p-6 flex items-center justify-between hover:scale-102 transition">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Mapel</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalMapel }}</h3>
            <p class="text-[10px] text-amber-600 font-semibold mt-1">Mata pelajaran</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">import_contacts</span>
        </div>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Left Column: Activity log -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Recent Activities -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-4">Aktivitas Sistem Terbaru</h3>
            
            <div class="space-y-4">
                @forelse($activities as $act)
                    <div class="flex items-start gap-4 p-4 bg-slate-50/50 rounded-xl border border-slate-100">
                        <div class="p-2 rounded-xl {{ $act['color'] }} flex items-center justify-center mt-0.5">
                            <span class="material-symbols-outlined text-lg">{{ $act['icon'] }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-slate-800 text-sm leading-tight">{{ $act['title'] }}</h4>
                            <p class="text-xs text-slate-500 mt-1">{{ $act['desc'] }}</p>
                        </div>
                        <span class="text-[10px] text-slate-400 font-semibold whitespace-nowrap">{{ $act['time'] }}</span>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400">
                        <span class="material-symbols-outlined text-4xl mb-2">history</span>
                        <p class="text-sm">Belum ada aktivitas terbaru.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Quick Settings Card -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-4">Pintasan Cepat Admin</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <a href="{{ route('admin.classrooms.index') }}" class="p-4 bg-slate-50 rounded-xl hover:bg-emerald-50 hover:text-emerald-950 transition border border-slate-100 text-center flex flex-col items-center">
                    <span class="material-symbols-outlined text-2xl text-emerald-600 mb-2">meeting_room</span>
                    <h4 class="font-bold text-sm">Kelola Kelas</h4>
                    <p class="text-[10px] text-slate-400 mt-1">Atur kelas dan murid</p>
                </a>

                <a href="{{ route('academic.schedules') }}" class="p-4 bg-slate-50 rounded-xl hover:bg-emerald-50 hover:text-emerald-950 transition border border-slate-100 text-center flex flex-col items-center">
                    <span class="material-symbols-outlined text-2xl text-emerald-600 mb-2">schedule</span>
                    <h4 class="font-bold text-sm">Kelola Jadwal</h4>
                    <p class="text-[10px] text-slate-400 mt-1">Ubah jadwal pelajaran</p>
                </a>

                <a href="{{ route('academic.subjects') }}" class="p-4 bg-slate-50 rounded-xl hover:bg-emerald-50 hover:text-emerald-950 transition border border-slate-100 text-center flex flex-col items-center">
                    <span class="material-symbols-outlined text-2xl text-emerald-600 mb-2">import_contacts</span>
                    <h4 class="font-bold text-sm">Kelola Mapel</h4>
                    <p class="text-[10px] text-slate-400 mt-1">Atur mata pelajaran</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column: Announcements -->
    <div class="space-y-6">
        
        <!-- Announcements Widget -->
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800">Pengumuman Terbaru</h3>
                <a href="{{ route('announcements.index') }}" class="text-xs text-emerald-600 font-semibold hover:underline">Lihat Semua</a>
            </div>

            <div class="space-y-4">
                @forelse($announcements as $ann)
                    <div class="p-4 bg-slate-50/50 rounded-xl border border-slate-100">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full 
                                {{ $ann->category === 'akademik' ? 'bg-blue-50 text-blue-700 border border-blue-200' : '' }}
                                {{ $ann->category === 'agenda' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                                {{ $ann->category === 'umum' ? 'bg-slate-100 text-slate-700 border border-slate-200' : '' }}
                            ">
                                {{ $ann->category }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-semibold">{{ $ann->created_at->diffForHumans() }}</span>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm leading-tight hover:text-emerald-600 transition">
                            <a href="{{ route('announcements.show', $ann->id) }}">{{ $ann->title }}</a>
                        </h4>
                        <p class="text-xs text-slate-500 mt-2 line-clamp-2">{{ $ann->content }}</p>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400">
                        <span class="material-symbols-outlined text-4xl mb-2">notifications_off</span>
                        <p class="text-sm">Tidak ada pengumuman baru.</p>
                    </div>
                @endforelse
            </div>
            
            <button onclick="document.getElementById('announcement-modal').classList.remove('hidden')" class="w-full mt-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center justify-center gap-1">
                <span class="material-symbols-outlined text-xs">add</span>
                <span>Buat Pengumuman</span>
            </button>
        </div>
    </div>
</div>

<!-- Modal Create Announcement -->
<div id="announcement-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
        
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-extrabold text-slate-800 text-lg">Buat Pengumuman Baru</h3>
            <button onclick="document.getElementById('announcement-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('announcements.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="title" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Pengumuman</label>
                <input type="text" name="title" id="title" required placeholder="Judul pengumuman..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="mb-4">
                <label for="category" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                <select name="category" id="category" required
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                    <option value="akademik">Akademik</option>
                    <option value="agenda">Agenda Sekolah</option>
                    <option value="umum">Umum</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="content" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Isi Pengumuman</label>
                <textarea name="content" id="content" rows="5" required placeholder="Tuliskan isi pengumuman secara rinci di sini..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('announcement-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Terbitkan</button>
            </div>
        </form>
    </div>
</div>
@endsection
