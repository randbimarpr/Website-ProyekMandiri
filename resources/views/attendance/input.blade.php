@extends('layouts.app')

@section('title', 'Input Absensi Kelas')

@section('content')
<div class="mb-8">
    <a href="{{ route('attendance.index') }}" class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1 mb-2 font-semibold">
        <span class="material-symbols-outlined text-xs">arrow_back</span>
        <span>Kembali</span>
    </a>
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Presensi Kehadiran Siswa</h1>
    <p class="text-slate-500 text-sm mt-1">
        Kelas: <span class="font-bold text-slate-700">{{ $classroom->name }}</span> | 
        Tanggal: <span class="font-bold text-slate-700">{{ Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</span>
    </p>
</div>

<div class="glass-card rounded-2xl p-6">
    <form action="{{ route('attendance.store', $classroom->id) }}" method="POST">
        @csrf
        <input type="hidden" name="date" value="{{ $date }}">

        <div class="overflow-x-auto mb-6">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Nama Siswa / NIS</th>
                        <th class="py-3 px-4 text-center">Hadir</th>
                        <th class="py-3 px-4 text-center">Sakit</th>
                        <th class="py-3 px-4 text-center">Izin</th>
                        <th class="py-3 px-4 text-center">Alpha</th>
                        <th class="py-3 px-4">Catatan Absensi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($students as $student)
                        @php
                            $att = $attendances->get($student->id);
                            $status = $att ? $att->status : 'hadir';
                        @endphp
                        <tr>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block">{{ $student->name }}</span>
                                <span class="text-xs text-slate-400">NIS: {{ $student->identity_number }}</span>
                            </td>
                            
                            <!-- Hadir -->
                            <td class="py-3 px-4 text-center">
                                <label class="cursor-pointer">
                                    <input type="radio" name="attendance[{{ $student->id }}]" value="hadir" 
                                        {{ $status === 'hadir' ? 'checked' : '' }}
                                        class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500">
                                </label>
                            </td>

                            <!-- Sakit -->
                            <td class="py-3 px-4 text-center">
                                <label class="cursor-pointer">
                                    <input type="radio" name="attendance[{{ $student->id }}]" value="sakit" 
                                        {{ $status === 'sakit' ? 'checked' : '' }}
                                        class="w-4 h-4 text-blue-600 border-slate-300 focus:ring-blue-500">
                                </label>
                            </td>

                            <!-- Izin -->
                            <td class="py-3 px-4 text-center">
                                <label class="cursor-pointer">
                                    <input type="radio" name="attendance[{{ $student->id }}]" value="izin" 
                                        {{ $status === 'izin' ? 'checked' : '' }}
                                        class="w-4 h-4 text-amber-600 border-slate-300 focus:ring-amber-500">
                                </label>
                            </td>

                            <!-- Alpha -->
                            <td class="py-3 px-4 text-center">
                                <label class="cursor-pointer">
                                    <input type="radio" name="attendance[{{ $student->id }}]" value="alpha" 
                                        {{ $status === 'alpha' ? 'checked' : '' }}
                                        class="w-4 h-4 text-rose-600 border-slate-300 focus:ring-rose-500">
                                </label>
                            </td>

                            <!-- Notes -->
                            <td class="py-3 px-4">
                                <input type="text" placeholder="keterangan sakit/izin/alpha..."
                                    name="notes[{{ $student->id }}]"
                                    value="{{ $att ? $att->notes : '' }}"
                                    class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-emerald-500 bg-white/70">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('attendance.index') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition">Simpan Kehadiran</button>
        </div>
    </form>
</div>
@endsection
