@extends('layouts.app')

@section('title', 'Laporan Akademik Sekolah')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Laporan Akademik Sekolah</h1>
    <p class="text-slate-500 text-sm mt-1">Daftar laporan perkembangan nilai akademik siswa per kelas.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach($classrooms as $classroom)
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-extrabold text-slate-800 text-base mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                <span>{{ $classroom->name }}</span>
                <span class="text-xs font-semibold text-slate-400">Total: {{ $classroom->students->count() }} Murid</span>
            </h3>

            @if($classroom->students->count() > 0)
                <div class="space-y-3">
                    @foreach($classroom->students as $student)
                        <div class="flex items-center justify-between p-3 bg-slate-50 border border-slate-100/50 rounded-xl">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-emerald-50 text-emerald-800 rounded-full flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-xs">{{ $student->name }}</h4>
                                    <p class="text-[10px] text-slate-400">NIS: {{ $student->identity_number }}</p>
                                </div>
                            </div>
                            
                            <a href="{{ route('academic.grades.view-student', $student->id) }}" class="px-3 py-1.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 rounded-lg text-[10px] font-bold transition flex items-center gap-1 shadow-sm">
                                <span class="material-symbols-outlined text-xs">visibility</span>
                                <span>Lihat Rapor</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-6 text-center text-slate-400">
                    <span class="material-symbols-outlined text-3xl mb-1">group</span>
                    <p class="text-xs">Belum ada murid terdaftar di kelas ini.</p>
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
