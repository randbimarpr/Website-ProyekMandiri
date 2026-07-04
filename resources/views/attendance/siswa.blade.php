@extends('layouts.app')

@section('title', 'Kehadiran Saya')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Kehadiran Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Riwayat presensi kehadiran Anda di sekolah.</p>
</div>

<!-- Attendance Stats -->
<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    <div class="glass-card rounded-2xl p-4 text-center border-l-4 border-emerald-500">
        <span class="text-xs font-bold text-slate-400 block uppercase">Persentase</span>
        <span class="text-2xl font-extrabold text-emerald-600 mt-1 block">{{ $rate }}%</span>
    </div>
    <div class="glass-card rounded-2xl p-4 text-center border-l-4 border-emerald-500">
        <span class="text-xs font-bold text-slate-400 block uppercase">Hadir</span>
        <span class="text-2xl font-extrabold text-slate-700 mt-1 block">{{ $hadir }}</span>
    </div>
    <div class="glass-card rounded-2xl p-4 text-center border-l-4 border-blue-500">
        <span class="text-xs font-bold text-slate-400 block uppercase">Sakit</span>
        <span class="text-2xl font-extrabold text-slate-700 mt-1 block">{{ $sakit }}</span>
    </div>
    <div class="glass-card rounded-2xl p-4 text-center border-l-4 border-amber-500">
        <span class="text-xs font-bold text-slate-400 block uppercase">Izin</span>
        <span class="text-2xl font-extrabold text-slate-700 mt-1 block">{{ $izin }}</span>
    </div>
    <div class="glass-card rounded-2xl p-4 text-center border-l-4 border-rose-500">
        <span class="text-xs font-bold text-slate-400 block uppercase">Alpha</span>
        <span class="text-2xl font-extrabold text-slate-700 mt-1 block">{{ $alpha }}</span>
    </div>
</div>

<!-- Attendance Logs -->
<div class="glass-card rounded-2xl p-6">
    <h3 class="font-bold text-slate-800 mb-4">Riwayat Kehadiran Lengkap</h3>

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
                            <td class="py-3.5 px-4 font-semibold text-slate-700">
                                {{ Carbon\Carbon::parse($att->date)->translatedFormat('l, d F Y') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    {{ $att->status === 'hadir' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : '' }}
                                    {{ $att->status === 'sakit' ? 'bg-blue-50 text-blue-700 border border-blue-100' : '' }}
                                    {{ $att->status === 'izin' ? 'bg-amber-50 text-amber-700 border border-amber-100' : '' }}
                                    {{ $att->status === 'alpha' ? 'bg-rose-50 text-rose-700 border border-rose-100' : '' }}
                                ">
                                    {{ $att->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-slate-500 italic">{{ $att->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="py-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">assignment_turned_in</span>
            <p class="text-sm">Riwayat kehadiran belum tercatat.</p>
        </div>
    @endif
</div>
@endsection
