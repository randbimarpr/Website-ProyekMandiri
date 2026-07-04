@extends('layouts.app')

@section('title', 'Atur Siswa Kelas ' . $classroom->name)

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.classrooms.index') }}" class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1 mb-2 font-semibold">
        <span class="material-symbols-outlined text-xs">arrow_back</span>
        <span>Kembali ke Kelas</span>
    </a>
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Daftarkan Murid ke Kelas</h1>
    <p class="text-slate-500 text-sm mt-1">
        Atur daftar murid aktif untuk <span class="font-bold text-slate-700">{{ $classroom->name }}</span> (TA: {{ $classroom->academic_year }}).
    </p>
</div>

<div class="glass-card rounded-2xl p-6">
    <form action="{{ route('admin.classrooms.students.update', $classroom->id) }}" method="POST">
        @csrf
        
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-800 text-sm">Daftar Semua Siswa Aktif</h3>
            <span class="text-xs text-slate-400">Pilih siswa yang ingin dimasukkan ke kelas ini.</span>
        </div>

        @if($allStudents->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
                @foreach($allStudents as $student)
                    @php
                        $isChecked = in_array($student->id, $currentStudents);
                    @endphp
                    <label class="p-4 bg-slate-50 border border-slate-100/50 hover:bg-emerald-50/20 rounded-xl flex items-center gap-3 cursor-pointer transition select-none">
                        <input type="checkbox" name="students[]" value="{{ $student->id }}"
                            {{ $isChecked ? 'checked' : '' }}
                            class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500 rounded">
                        <div>
                            <span class="font-bold text-slate-800 text-xs block">{{ $student->name }}</span>
                            <span class="text-[10px] text-slate-400">NIS: {{ $student->identity_number }}</span>
                        </div>
                    </label>
                @endforeach
            </div>
        @else
            <div class="py-12 text-center text-slate-400">
                <span class="material-symbols-outlined text-5xl mb-2">group</span>
                <p class="text-sm">Belum ada data siswa terdaftar di database.</p>
            </div>
        @endif

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('admin.classrooms.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition">
                Simpan Penyelarasan Siswa
            </button>
        </div>
    </form>
</div>
@endsection
