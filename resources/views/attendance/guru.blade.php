@extends('layouts.app')

@section('title', 'Kelola Kehadiran Siswa')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Kehadiran Siswa</h1>
    <p class="text-slate-500 text-sm mt-1">Pilih kelas yang diampu untuk melakukan input absensi harian.</p>
</div>

<!-- Homeroom Class Highlight -->
@if($classroom)
    <div class="glass-card rounded-2xl p-6 border-l-4 border-emerald-500 mb-8">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Kelas Wali Anda</span>
        <h3 class="text-xl font-bold text-slate-800 mt-1">{{ $classroom->name }}</h3>
        <p class="text-xs text-slate-500 mt-1">Tahun Ajaran: 2025/2026 | Murid: {{ $classroom->students->count() }} Orang</p>

        <form action="{{ route('attendance.input', $classroom->id) }}" method="GET" class="mt-6 flex flex-wrap items-center gap-4">
            <div>
                <label for="date-homeroom" class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Pilih Tanggal</label>
                <input type="date" name="date" id="date-homeroom" value="{{ date('Y-m-d') }}" required
                    class="px-3 py-2 border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 bg-white">
            </div>
            
            <div class="pt-4">
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition flex items-center gap-1 shadow-sm">
                    <span class="material-symbols-outlined text-xs">edit_calendar</span>
                    <span>Input Absensi</span>
                </button>
            </div>
        </form>
    </div>
@endif

<!-- Other Classrooms Selection -->
<div class="glass-card rounded-2xl p-6">
    <h3 class="font-bold text-slate-800 mb-4 text-base">Semua Kelas</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($classrooms as $cls)
            @if(!$classroom || $cls->id !== $classroom->id)
                <div class="p-4 bg-slate-50 border border-slate-100/50 rounded-xl flex items-center justify-between hover:bg-slate-100/30 transition">
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm">{{ $cls->name }}</h4>
                        <p class="text-[10px] text-slate-400 mt-1">Murid: {{ $cls->students->count() }} Orang</p>
                    </div>
                    
                    <form action="{{ route('attendance.input', $cls->id) }}" method="GET" class="flex items-center gap-2">
                        <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                            class="px-2 py-1.5 border border-slate-200 rounded-lg text-[10px] focus:outline-none focus:border-emerald-500 bg-white">
                        <button type="submit" class="px-3 py-1.5 bg-slate-100 hover:bg-emerald-600 hover:text-white rounded-lg text-[10px] font-bold text-slate-700 transition flex items-center gap-0.5 border border-slate-200">
                            <span>Absen</span>
                        </button>
                    </form>
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection
