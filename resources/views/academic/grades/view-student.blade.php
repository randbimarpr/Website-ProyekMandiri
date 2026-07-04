@extends('layouts.app')

@section('title', 'Lapor Nilai Siswa')

@section('content')
<div class="mb-8">
    <a href="{{ route('academic.grades') }}" class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1 mb-2 font-semibold">
        <span class="material-symbols-outlined text-xs">arrow_back</span>
        <span>Kembali ke Laporan</span>
    </a>
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Detail Rapor Nilai Akademik</h1>
    <p class="text-slate-500 text-sm mt-1">Laporan nilai lengkap untuk siswa bersangkutan.</p>
</div>

<!-- Student Info Card -->
<div class="glass-card rounded-2xl p-6 mb-8 grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="flex items-center gap-4">
        <div class="w-16 h-16 rounded-full bg-emerald-100 border-2 border-emerald-500 flex items-center justify-center text-emerald-800 font-extrabold text-xl">
            @if($student->avatar)
                <img src="{{ asset($student->avatar) }}" alt="{{ $student->name }}" class="w-full h-full object-cover">
            @else
                {{ strtoupper(substr($student->name, 0, 1)) }}
            @endif
        </div>
        <div>
            <h2 class="font-extrabold text-slate-800 text-lg leading-tight">{{ $student->name }}</h2>
            <p class="text-xs text-slate-400 mt-1">NIS: {{ $student->identity_number }}</p>
            <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-100">
                Kelas: {{ $classroom ? $classroom->name : 'Belum Ditentukan' }}
            </span>
        </div>
    </div>

    <div class="border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6 flex flex-col justify-between">
        <div class="grid grid-cols-2 gap-4 text-sm text-slate-500">
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">Jenis Kelamin</span>
                <span class="font-medium">{{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">No. Telepon</span>
                <span class="font-medium">{{ $student->phone ?? '-' }}</span>
            </div>
        </div>
        <div class="mt-4">
            <span class="text-xs font-bold text-slate-400 block uppercase">Alamat</span>
            <span class="text-xs font-medium text-slate-500">{{ $student->address ?? '-' }}</span>
        </div>
    </div>
</div>

<!-- Grades Table Card -->
<div class="glass-card rounded-2xl p-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-bold text-slate-800">Daftar Nilai Mata Pelajaran</h3>
        <button onclick="window.print()" class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-lg text-xs font-bold transition flex items-center gap-1 shadow-sm focus:outline-none">
            <span class="material-symbols-outlined text-xs">print</span>
            <span>Cetak Rapor</span>
        </button>
    </div>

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
                                <span class="font-bold text-slate-700 block">{{ $grade->subject->name }}</span>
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
            <p class="text-sm">Nilai belajar siswa belum diinput.</p>
        </div>
    @endif
</div>
@endsection
