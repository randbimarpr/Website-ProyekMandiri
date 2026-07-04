@extends('layouts.app')

@section('title', 'Kelola Nilai Akademik')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Nilai Akademik</h1>
    <p class="text-slate-500 text-sm mt-1">Pilih mata pelajaran dan kelas untuk mulai melakukan penginputan nilai siswa.</p>
</div>

@if($subjects->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($subjects as $subject)
            <div class="glass-card rounded-2xl p-6">
                <div class="flex items-center gap-3 mb-4 pb-3 border-b border-slate-100">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold text-xs">
                        {{ $subject->code }}
                    </div>
                    <div>
                        <h3 class="font-extrabold text-slate-800 text-sm">{{ $subject->name }}</h3>
                        <p class="text-xs text-slate-400">Semester Genap 2025/2026</p>
                    </div>
                </div>

                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Daftar Kelas Mengajar</h4>
                
                <div class="space-y-2">
                    @forelse($classrooms as $classroom)
                        <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100/50 hover:bg-emerald-50/20 transition">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-slate-400 text-sm">meeting_room</span>
                                <span class="text-sm font-semibold text-slate-700">{{ $classroom->name }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">({{ $classroom->students->count() }} Siswa)</span>
                            </div>
                            <a href="{{ route('academic.grades.input', ['classId' => $classroom->id, 'subjectId' => $subject->id]) }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs">edit</span>
                                <span>Input Nilai</span>
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-2">Tidak ada kelas terjadwal untuk mapel ini.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="glass-card rounded-2xl p-8 text-center text-slate-400">
        <span class="material-symbols-outlined text-5xl mb-2">import_contacts</span>
        <p class="text-sm">Anda belum ditugaskan untuk mengampu mata pelajaran apapun.</p>
    </div>
@endif
@endsection
