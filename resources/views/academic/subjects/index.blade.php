@extends('layouts.app')

@section('title', 'Kelola Mata Pelajaran')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Mata Pelajaran</h1>
        <p class="text-slate-500 text-sm mt-1">Daftar mata pelajaran dan alokasi guru pengampu.</p>
    </div>
    
    @if(Auth::user()->role === 'admin')
        <div>
            <button onclick="document.getElementById('subject-modal').classList.remove('hidden')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Tambah Mata Pelajaran</span>
            </button>
        </div>
    @endif
</div>

<!-- List of subjects -->
<div class="glass-card rounded-2xl p-6">
    @if($subjects->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Kode Mapel</th>
                        <th class="py-3 px-4">Nama Mata Pelajaran</th>
                        <th class="py-3 px-4">Guru Pengampu</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($subjects as $subject)
                        <tr>
                            <td class="py-4 px-4 font-bold text-slate-800">{{ $subject->code }}</td>
                            <td class="py-4 px-4 text-slate-700 font-semibold">{{ $subject->name }}</td>
                            <td class="py-4 px-4 text-slate-500">
                                @if($subject->teacher)
                                    {{ $subject->teacher->name }}
                                @else
                                    <span class="text-xs text-rose-500 italic">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if(Auth::user()->role === 'admin')
                                    <form action="{{ route('academic.subjects.delete', $subject->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')" class="text-rose-600 hover:text-rose-800 font-bold text-xs hover:underline flex items-center gap-0.5">
                                            <span class="material-symbols-outlined text-sm">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="py-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">import_contacts</span>
            <p class="text-sm">Belum ada mata pelajaran terdaftar.</p>
        </div>
    @endif
</div>

@if(Auth::user()->role === 'admin')
    <!-- Modal Add Subject -->
    <div id="subject-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
            
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-extrabold text-slate-800 text-lg">Tambah Mata Pelajaran</h3>
                <button onclick="document.getElementById('subject-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('academic.subjects.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Mata Pelajaran</label>
                    <input type="text" name="name" id="name" required placeholder="Bahasa Inggris, Fisika..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div class="mb-4">
                    <label for="code" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kode Mapel</label>
                    <input type="text" name="code" id="code" required placeholder="BIG, FIS, BIN..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div class="mb-6">
                    <label for="teacher_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Guru Pengampu</label>
                    <select name="teacher_id" id="teacher_id" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('subject-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Simpan Mapel</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
