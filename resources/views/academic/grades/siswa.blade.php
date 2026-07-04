@extends('layouts.app')

@section('title', 'Nilai Akademik Saya')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Nilai Akademik Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Laporan nilai mata pelajaran semester ini.</p>
</div>

<!-- Average Grade Summary Card -->
<div class="glass-card rounded-2xl p-6 mb-8 flex flex-col md:flex-row items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <span class="material-symbols-outlined text-2xl font-bold">school</span>
        </div>
        <div>
            <h3 class="font-bold text-slate-800 text-base">Rata-rata Nilai Semester Ini</h3>
            <p class="text-xs text-slate-500">Tahun Ajaran 2025/2026 - Semester 2</p>
        </div>
    </div>
    
    <div class="text-center md:text-right">
        <span class="text-4xl font-extrabold text-emerald-600 block">{{ number_format($avgGrade, 2) }}</span>
        <span class="text-[10px] px-2 py-0.5 rounded-full inline-block font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-100">
            {{ $avgGrade >= 75 ? 'Lulus KKM' : 'Perlu Perbaikan' }}
        </span>
    </div>
</div>

<!-- Grades Table Card -->
<div class="glass-card rounded-2xl p-6">
    @if($grades->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Mata Pelajaran</th>
                        <th class="py-3 px-4 text-center">Harian (40%)</th>
                        <th class="py-3 px-4 text-center">UTS (30%)</th>
                        <th class="py-3 px-4 text-center">UAS (30%)</th>
                        <th class="py-3 px-4 text-center">Nilai Akhir</th>
                        <th class="py-3 px-4">Catatan Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($grades as $grade)
                        <tr>
                            <td class="py-4 px-4">
                                <span class="font-bold text-slate-800 block">{{ $grade->subject->name }}</span>
                                <span class="text-xs text-slate-400">Guru: {{ $grade->subject->teacher->name }}</span>
                            </td>
                            <td class="py-4 px-4 text-center font-medium text-slate-600">{{ $grade->daily_grade }}</td>
                            <td class="py-4 px-4 text-center font-medium text-slate-600">{{ $grade->uts }}</td>
                            <td class="py-4 px-4 text-center font-medium text-slate-600">{{ $grade->uas }}</td>
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $grade->final_grade >= 75 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $grade->final_grade }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-500 italic max-w-xs">{{ $grade->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="py-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">assignment</span>
            <p class="text-sm">Nilai belajar Anda belum diinput oleh guru mata pelajaran.</p>
        </div>
    @endif
</div>
@endsection
