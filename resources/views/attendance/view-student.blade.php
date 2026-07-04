@extends('layouts.app')

@section('title', 'Riwayat Absensi Siswa')

@section('content')
<div class="mb-8">
    <a href="{{ route('attendance.index') }}" class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1 mb-2 font-semibold">
        <span class="material-symbols-outlined text-xs">arrow_back</span>
        <span>Kembali ke Laporan</span>
    </a>
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Detail Riwayat Presensi Siswa</h1>
    <p class="text-slate-500 text-sm mt-1">Laporan riwayat presensi harian siswa bersangkutan.</p>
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

    <!-- Attendance Rates Summary -->
    <div class="border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6 grid grid-cols-5 gap-2 text-center items-center">
        <div class="p-2 bg-emerald-50 rounded-xl border border-emerald-100 col-span-2">
            <span class="text-xs font-bold text-slate-400 block uppercase">Persentase</span>
            <span class="text-lg font-bold text-emerald-700 block">{{ $rate }}%</span>
        </div>
        <div class="p-2 bg-emerald-50/50 rounded-xl border border-slate-100">
            <span class="text-[9px] text-slate-400 font-bold block uppercase">Hadir</span>
            <span class="text-sm font-bold text-slate-700 block">{{ $hadir }}</span>
        </div>
        <div class="p-2 bg-blue-50/50 rounded-xl border border-slate-100">
            <span class="text-[9px] text-slate-400 font-bold block uppercase">Sakit</span>
            <span class="text-sm font-bold text-slate-700 block">{{ $sakit }}</span>
        </div>
        <div class="p-2 bg-amber-50/50 rounded-xl border border-slate-100">
            <span class="text-[9px] text-slate-400 font-bold block uppercase">Izin</span>
            <span class="text-sm font-bold text-slate-700 block">{{ $izin }}</span>
        </div>
    </div>
</div>

<!-- History Log -->
<div class="glass-card rounded-2xl p-6">
    <h3 class="font-bold text-slate-800 mb-4">Riwayat Kehadiran</h3>

    @if($attendances->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($attendances as $att)
                        <tr>
                            <td class="py-3 px-4 font-semibold text-slate-700">
                                {{ Carbon\Carbon::parse($att->date)->translatedFormat('l, d F Y') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    {{ $att->status === 'hadir' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                                    {{ $att->status === 'sakit' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                                    {{ $att->status === 'izin' ? 'bg-amber-50 text-amber-700 border border-amber-100' : '' }}
                                    {{ $att->status === 'alpha' ? 'bg-rose-50 text-rose-700 border border-rose-100' : '' }}
                                ">
                                    {{ $att->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-500 italic">{{ $att->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="py-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">assignment_turned_in</span>
            <p class="text-sm">Riwayat presensi murid belum ada.</p>
        </div>
    @endif
</div>
@endsection
