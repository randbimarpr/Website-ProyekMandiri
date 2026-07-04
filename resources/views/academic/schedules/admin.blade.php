@extends('layouts.app')

@section('title', 'Kelola Jadwal Pelajaran')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Jadwal Pelajaran</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola dan jadwalkan mata pelajaran siswa per kelas.</p>
    </div>
    
    @if(Auth::user()->role === 'admin')
        <div>
            <button onclick="document.getElementById('schedule-modal').classList.remove('hidden')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Tambah Jadwal</span>
            </button>
        </div>
    @endif
</div>

<div class="space-y-8">
    @foreach($classrooms as $classroom)
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-extrabold text-slate-800 text-base mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                <span>{{ $classroom->name }} (TA: {{ $classroom->academic_year }})</span>
                <span class="text-xs font-normal text-slate-400">Total: {{ $classroom->schedules->count() }} Jadwal</span>
            </h3>

            @if($classroom->schedules->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($classroom->schedules->sortBy('day') as $sch)
                        <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl relative flex flex-col justify-between">
                            
                            @if(Auth::user()->role === 'admin')
                                <form action="{{ route('academic.schedules.delete', $sch->id) }}" method="POST" class="absolute right-3 top-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')" class="text-rose-500 hover:text-rose-700 p-1 bg-white hover:bg-rose-50 rounded-lg shadow-sm border border-slate-100 flex items-center justify-center transition focus:outline-none">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </form>
                            @endif

                            <div>
                                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full inline-block mb-2">{{ $sch->day }}</span>
                                <h4 class="font-bold text-slate-800 text-sm">{{ $sch->subject->name }} ({{ $sch->subject->code }})</h4>
                                <p class="text-xs text-slate-400 mt-1">Guru: {{ $sch->subject->teacher->name }}</p>
                            </div>
                            
                            <div class="mt-4 pt-3 border-t border-slate-100/50 flex items-center justify-between text-xs text-slate-500">
                                <span class="font-bold text-slate-600">{{ substr($sch->start_time, 0, 5) }} - {{ substr($sch->end_time, 0, 5) }}</span>
                                <span>{{ $sch->room }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-6 text-center text-slate-400">
                    <span class="material-symbols-outlined text-3xl mb-1">calendar_today</span>
                    <p class="text-xs">Belum ada jadwal terdaftar untuk kelas ini.</p>
                </div>
            @endif
        </div>
    @endforeach
</div>

@if(Auth::user()->role === 'admin')
    <!-- Modal Add Schedule -->
    <div id="schedule-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
            
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-extrabold text-slate-800 text-lg">Tambah Jadwal Pelajaran</h3>
                <button onclick="document.getElementById('schedule-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('academic.schedules.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="classroom_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Kelas</label>
                    <select name="classroom_id" id="classroom_id" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="subject_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Mata Pelajaran & Pengampu</label>
                    <select name="subject_id" id="subject_id" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                        @foreach($subjects as $sb)
                            <option value="{{ $sb->id }}">{{ $sb->name }} ({{ $sb->code }}) - {{ $sb->teacher->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="day" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Hari</label>
                        <select name="day" id="day" required
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                        </select>
                    </div>
                    <div>
                        <label for="room" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Ruangan</label>
                        <input type="text" name="room" id="room" required placeholder="Ruang VII A, Lab..."
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="start_time" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jam Mulai</label>
                        <input type="time" name="start_time" id="start_time" required
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label for="end_time" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jam Selesai</label>
                        <input type="time" name="end_time" id="end_time" required
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('schedule-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
