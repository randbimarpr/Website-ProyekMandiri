@extends('layouts.app')

@section('title', 'Dashboard Kepala Sekolah')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Halo, Drs. Bambang Sugeng, M.Pd.!</h1>
    <p class="text-slate-500 text-sm mt-1">Selamat datang kembali di panel monitoring Sistem Terpadu Akademik SMPN 2 Tawangsari.</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    
    <!-- Total Students -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Siswa</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalSiswa }}</h3>
            <p class="text-[10px] text-emerald-600 font-semibold mt-1">Aktif terdaftar</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">group</span>
        </div>
    </div>

    <!-- Total Teachers -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Guru</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalGuru }}</h3>
            <p class="text-[10px] text-blue-600 font-semibold mt-1">Tenaga pendidik</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">badge</span>
        </div>
    </div>

    <!-- Avg Grade -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Rerata Nilai Akhir</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $overallAvgGrade }}</h3>
            <p class="text-[10px] text-violet-600 font-semibold mt-1">Nilai kumulatif sekolah</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">grade</span>
        </div>
    </div>

    <!-- Kehadiran Rate -->
    <div class="glass-card rounded-2xl p-6 flex items-center justify-between">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Kehadiran Hari Ini</span>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ $attendanceRateToday }}%</h3>
            <p class="text-[10px] text-amber-600 font-semibold mt-1">Siswa hadir sekolah</p>
        </div>
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-xl">assignment_turned_in</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    
    <!-- Left Column: Chart performance -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Academic Chart -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-4">Grafik Nilai Rata-rata per Mata Pelajaran</h3>
            <div class="h-64 relative">
                <canvas id="academicPerformanceChart"></canvas>
            </div>
        </div>

        <!-- Classroom attendance table -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-4">Statistik Kehadiran per Kelas</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                            <th class="py-3">Nama Kelas</th>
                            <th class="py-3 text-center">Jumlah Murid</th>
                            <th class="py-3 text-center">Persentase Kehadiran</th>
                            <th class="py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($classroomAttendance as $class)
                            <tr>
                                <td class="py-3 font-semibold text-slate-700">{{ $class['name'] }}</td>
                                <td class="py-3 text-center text-slate-500">{{ $class['total_students'] }} Siswa</td>
                                <td class="py-3 text-center font-bold text-slate-700">{{ $class['rate'] }}%</td>
                                <td class="py-3 text-right">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider 
                                        {{ $class['rate'] >= 90 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}
                                    ">
                                        {{ $class['rate'] >= 90 ? 'Sangat Baik' : 'Cukup' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
        </div>
    </div>
</div>

<!-- Initialize Chart.js -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('academicPerformanceChart').getContext('2d');
        
        const labels = {!! json_encode($subjectPerformance->pluck('name')) !!};
        const dataValues = {!! json_encode($subjectPerformance->pluck('average_grade')) !!};

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Rata-rata Nilai Akhir',
                    data: dataValues,
                    backgroundColor: 'rgba(16, 185, 129, 0.75)', // emerald colors
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 1.5,
                    borderRadius: 8,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            color: '#94a3b8'
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#94a3b8',
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endsection
