@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Halo, {{ Auth::user()->name }}!</h1>
    <p class="text-slate-500 text-sm mt-1">Selamat datang kembali di panel akademik Sistem Terpadu Akademik SMPN 2 Tawangsari.</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    
    <!-- Classroom Card -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Kelas Aktif</span>
            <h3 class="text-xl font-bold text-slate-800 mt-1">
                {{ $classroom ? $classroom->name : 'Belum Ditentukan' }}
            </h3>
            <p class="text-xs text-slate-400 mt-1">Tahun Ajaran 2025/2026</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl font-semibold">meeting_room</span>
        </div>
    </div>

    <!-- Average Grade Card -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Rata-rata Nilai</span>
            <h3 class="text-xl font-bold text-slate-800 mt-1">
                {{ number_format($avgGrade, 1) }}
            </h3>
            <p class="text-xs text-slate-400 mt-1">Skala Nilai 0 - 100</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl font-semibold">grade</span>
        </div>
    </div>

    <!-- Attendance Card -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tingkat Kehadiran</span>
            <h3 class="text-xl font-bold text-slate-800 mt-1">
                {{ $attendanceRate }}%
            </h3>
            <p class="text-xs text-slate-400 mt-1">
                Hadir: {{ $attendanceHadir }} / {{ $attendanceTotal }} Hari
            </p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl font-semibold">assignment_turned_in</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Left Column: Schedules and Grades -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Schedule Today -->
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800">Jadwal Pelajaran Hari Ini</h3>
                <a href="{{ route('academic.schedules') }}" class="text-xs text-emerald-600 font-semibold flex items-center gap-1 hover:underline">
                    <span>Lihat Mingguan</span>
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
                                    <p class="text-xs text-slate-400">{{ $schedule->subject->teacher->name }}</p>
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
                    <p class="text-sm">Tidak ada jadwal pelajaran hari ini.</p>
                </div>
            @endif
        </div>

        <!-- Latest Grades -->
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800">Nilai Terbaru</h3>
                <a href="{{ route('academic.grades') }}" class="text-xs text-emerald-600 font-semibold flex items-center gap-1 hover:underline">
                    <span>Lihat Semua</span>
                    <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </a>
            </div>

            @if($latestGrades->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3">Mata Pelajaran</th>
                                <th class="py-3 text-center">Harian</th>
                                <th class="py-3 text-center">UTS</th>
                                <th class="py-3 text-center">UAS</th>
                                <th class="py-3 text-center">Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($latestGrades as $grade)
                                <tr>
                                    <td class="py-3 font-semibold text-slate-700">{{ $grade->subject->name }}</td>
                                    <td class="py-3 text-center text-slate-500">{{ $grade->daily_grade }}</td>
                                    <td class="py-3 text-center text-slate-500">{{ $grade->uts }}</td>
                                    <td class="py-3 text-center text-slate-500">{{ $grade->uas }}</td>
                                    <td class="py-3 text-center">
                                        <span class="px-2 py-1 rounded-lg text-xs font-bold {{ $grade->final_grade >= 75 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                            {{ $grade->final_grade }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-8 text-center text-slate-400">
                    <span class="material-symbols-outlined text-4xl mb-2">assignment</span>
                    <p class="text-sm">Belum ada nilai yang diinput.</p>
                </div>
            @endif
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
        </div>

        <!-- Attendance Stats Chart or Summary -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-4">Ringkasan Kehadiran</h3>
            
            <div class="grid grid-cols-4 gap-2 text-center">
                <div class="p-2 bg-emerald-50 rounded-xl border border-emerald-100">
                    <span class="text-lg font-bold text-emerald-700 block">{{ $attendanceHadir }}</span>
                    <span class="text-[9px] text-slate-400 font-bold uppercase">Hadir</span>
                </div>
                <div class="p-2 bg-blue-50 rounded-xl border border-blue-100">
                    <span class="text-lg font-bold text-blue-700 block">{{ $attendanceSakit }}</span>
                    <span class="text-[9px] text-slate-400 font-bold uppercase">Sakit</span>
                </div>
                <div class="p-2 bg-amber-50 rounded-xl border border-amber-100">
                    <span class="text-lg font-bold text-amber-700 block">{{ $attendanceIzin }}</span>
                    <span class="text-[9px] text-slate-400 font-bold uppercase">Izin</span>
                </div>
                <div class="p-2 bg-rose-50 rounded-xl border border-rose-100">
                    <span class="text-lg font-bold text-rose-700 block">{{ $attendanceAlpha }}</span>
                    <span class="text-[9px] text-slate-400 font-bold uppercase">Alpha</span>
                </div>
            </div>
            
            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Kehadiran wajib minimal</span>
                <span class="font-bold text-emerald-600">85%</span>
            </div>
        </div>
    </div>
</div>
@endsection
