@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Halo, {{ Auth::user()->name }}!</h1>
    <p class="text-slate-500 text-sm mt-1">Selamat datang kembali di panel pendidik Sistem Terpadu Akademik SMPN 2 Tawangsari.</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <!-- Subjects Taught -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Mata Pelajaran diampu</span>
            <h3 class="text-xl font-bold text-slate-800 mt-1">
                {{ $subjects->count() }} Mapel
            </h3>
            <p class="text-xs text-slate-400 mt-1">
                @foreach($subjects as $sub)
                    <span class="inline-block bg-slate-100 text-slate-600 rounded px-1.5 py-0.5 text-[10px] font-bold mr-1">{{ $sub->code }}</span>
                @endforeach
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl font-semibold">import_contacts</span>
        </div>
    </div>

    <!-- Homeroom Class -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Wali Kelas</span>
            <h3 class="text-xl font-bold text-slate-800 mt-1">
                {{ $homeroomClass ? $homeroomClass->name : 'Bukan Wali Kelas' }}
            </h3>
            <p class="text-xs text-slate-400 mt-1">
                {{ $homeroomClass ? "Siswa di Kelas: {$totalHomeroomStudents} Anak" : 'Tahun Ajaran 2025/2026' }}
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl font-semibold">room_preferences</span>
        </div>
    </div>

    <!-- Total Schedule -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Jadwal Mengajar</span>
            <h3 class="text-xl font-bold text-slate-800 mt-1">
                {{ $totalSchedulesCount }} Kali Seminggu
            </h3>
            <p class="text-xs text-slate-400 mt-1">Hari ini: {{ $todaySchedules->count() }} Sesi Mengajar</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl font-semibold">calendar_today</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Left Column: Today's schedules & Quick Links -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Today's Schedule -->
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800">Jadwal Mengajar Hari Ini</h3>
                <a href="{{ route('academic.schedules') }}" class="text-xs text-emerald-600 font-semibold flex items-center gap-1 hover:underline">
                    <span>Semua Jadwal</span>
                    <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </a>
            </div>

            @if($todaySchedules->count() > 0)
                <div class="space-y-4">
                    @foreach($todaySchedules as $schedule)
                        <div class="flex items-center justify-between p-4 bg-slate-50/50 rounded-xl border border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-emerald-100 text-emerald-800 rounded-lg flex items-center justify-center font-bold text-sm">
                                    {{ $schedule->subject->code }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-sm">{{ $schedule->subject->name }}</h4>
                                    <p class="text-xs text-slate-400">Kelas: {{ $schedule->classroom->name }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-slate-600 block">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</span>
                                <span class="text-[10px] bg-slate-200/50 px-2 py-0.5 rounded-full text-slate-500 font-medium">{{ $schedule->room }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-slate-400">
                    <span class="material-symbols-outlined text-4xl mb-2">hotel</span>
                    <p class="text-sm">Tidak ada jadwal mengajar hari ini.</p>
                </div>
            @endif
        </div>

        <!-- Quick Access panel for Wali Kelas -->
        @if($homeroomClass)
            <div class="glass-card rounded-2xl p-6">
                <h3 class="font-bold text-slate-800 mb-4">Pengelolaan Kelas ({{ $homeroomClass->name }})</h3>
                <p class="text-xs text-slate-500 mb-6">Sebagai wali kelas, Anda memiliki akses cepat untuk mengelola kehadiran siswa dan melihat daftar perkembangan nilai akademik kelas.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Absensi Quick Access -->
                    <div class="p-4 bg-emerald-50/50 rounded-xl border border-emerald-100 flex items-start gap-3">
                        <div class="p-2 bg-emerald-500 rounded-xl text-white">
                            <span class="material-symbols-outlined text-lg block">edit_calendar</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-emerald-900 text-sm">Input Kehadiran Siswa</h4>
                            <p class="text-xs text-emerald-700 mt-1">Input/edit tingkat kehadiran siswa kelas {{ $homeroomClass->name }} hari ini.</p>
                            
                            <div class="mt-3 flex items-center gap-2">
                                <a href="{{ route('attendance.input', $homeroomClass->id) }}" class="inline-block text-xs bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-3 py-1.5 rounded-lg transition">
                                    Mulai Absen
                                </a>
                                @if($todayAttendanceCount > 0)
                                    <span class="text-[10px] text-emerald-800 font-bold flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-xs">check</span> Sudah Terisi
                                    </span>
                                @else
                                    <span class="text-[10px] text-amber-700 font-bold flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-xs">pending</span> Belum Terisi
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Grades Quick Access -->
                    <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100 flex items-start gap-3">
                        <div class="p-2 bg-blue-500 rounded-xl text-white">
                            <span class="material-symbols-outlined text-lg block">grade</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-blue-900 text-sm">Daftar Nilai Kelas</h4>
                            <p class="text-xs text-blue-700 mt-1">Lihat dan cetak perkembangan nilai rapor siswa kelas wali Anda.</p>
                            <div class="mt-3">
                                <a href="{{ route('academic.grades') }}" class="inline-block text-xs bg-blue-600 hover:bg-blue-700 text-white font-bold px-3 py-1.5 rounded-lg transition">
                                    Buka Nilai
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column: Announcements & Subjects -->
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
