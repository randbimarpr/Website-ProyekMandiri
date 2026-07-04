@extends('layouts.app')

@section('title', 'Input Nilai Siswa')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <a href="{{ route('academic.grades') }}" class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1 mb-2 font-semibold">
            <span class="material-symbols-outlined text-xs">arrow_back</span>
            <span>Kembali</span>
        </a>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Input Nilai Siswa</h1>
        <p class="text-slate-500 text-sm mt-1">
            Mata Pelajaran: <span class="font-bold text-slate-700">{{ $subject->name }}</span> | 
            Kelas: <span class="font-bold text-slate-700">{{ $classroom->name }}</span>
        </p>
    </div>
</div>

<div class="glass-card rounded-2xl p-6">
    <form action="{{ route('academic.grades.store', ['classId' => $classroom->id, 'subjectId' => $subject->id]) }}" method="POST">
        @csrf
        
        <div class="overflow-x-auto mb-6">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Nama Siswa / NIS</th>
                        <th class="py-3 px-4 text-center w-24">Harian (40%)</th>
                        <th class="py-3 px-4 text-center w-24">UTS (30%)</th>
                        <th class="py-3 px-4 text-center w-24">UAS (30%)</th>
                        <th class="py-3 px-4 text-center w-24">Nilai Akhir</th>
                        <th class="py-3 px-4">Catatan / Komentar Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($students as $student)
                        @php
                            $grade = $grades->get($student->id);
                        @endphp
                        <tr>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-800 block">{{ $student->name }}</span>
                                <span class="text-xs text-slate-400">NIS: {{ $student->identity_number }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <input type="number" step="0.01" min="0" max="100" required
                                    name="grades[{{ $student->id }}][daily]" 
                                    id="daily-{{ $student->id }}"
                                    value="{{ $grade ? $grade->daily_grade : 0 }}"
                                    oninput="calculateFinal({{ $student->id }})"
                                    class="w-20 px-2 py-1.5 border border-slate-200 rounded-lg text-center text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                            </td>
                            <td class="py-3 px-4 text-center">
                                <input type="number" step="0.01" min="0" max="100" required
                                    name="grades[{{ $student->id }}][uts]" 
                                    id="uts-{{ $student->id }}"
                                    value="{{ $grade ? $grade->uts : 0 }}"
                                    oninput="calculateFinal({{ $student->id }})"
                                    class="w-20 px-2 py-1.5 border border-slate-200 rounded-lg text-center text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                            </td>
                            <td class="py-3 px-4 text-center">
                                <input type="number" step="0.01" min="0" max="100" required
                                    name="grades[{{ $student->id }}][uas]" 
                                    id="uas-{{ $student->id }}"
                                    value="{{ $grade ? $grade->uas : 0 }}"
                                    oninput="calculateFinal({{ $student->id }})"
                                    class="w-20 px-2 py-1.5 border border-slate-200 rounded-lg text-center text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span id="final-{{ $student->id }}" class="font-bold text-emerald-600">
                                    {{ $grade ? $grade->final_grade : '0.00' }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <input type="text" placeholder="Catatan perkembangan..."
                                    name="grades[{{ $student->id }}][notes]"
                                    value="{{ $grade ? $grade->notes : '' }}"
                                    class="w-full px-3 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none focus:border-emerald-500 bg-white/70">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('academic.grades') }}" class="px-5 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition">Simpan Semua Nilai</button>
        </div>
    </form>
</div>

<!-- Dynamic Grade Calculations in JavaScript -->
<script>
    function calculateFinal(studentId) {
        const daily = parseFloat(document.getElementById('daily-' + studentId).value) || 0;
        const uts = parseFloat(document.getElementById('uts-' + studentId).value) || 0;
        const uas = parseFloat(document.getElementById('uas-' + studentId).value) || 0;
        
        const final = (daily * 0.4) + (uts * 0.3) + (uas * 0.3);
        
        document.getElementById('final-' + studentId).innerText = final.toFixed(2);
    }
</script>
@endsection
