@extends('layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Kelas</h1>
        <p class="text-slate-500 text-sm mt-1">Daftar kelas belajar, penetapan wali kelas, dan pendaftaran siswa.</p>
    </div>
    
    <div>
        <button onclick="document.getElementById('classroom-modal').classList.remove('hidden')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5">
            <span class="material-symbols-outlined text-sm">add</span>
            <span>Tambah Kelas Baru</span>
        </button>
    </div>
</div>

<!-- Classroom Grid List -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($classrooms as $cls)
        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between border border-slate-100 hover:scale-102 transition">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                        TA: {{ $cls->academic_year }}
                    </span>
                    
                    <div class="flex items-center gap-2">
                        <!-- Edit Button -->
                        <button onclick="openEditClassModal({{ json_encode($cls) }})" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                            <span class="material-symbols-outlined text-sm">edit</span>
                        </button>
                        
                        <!-- Delete Button -->
                        <form action="{{ route('admin.classrooms.destroy', $cls->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus kelas ini beserta seluruh asosiasi datanya?')" class="text-rose-500 hover:text-rose-700 flex items-center focus:outline-none">
                                <span class="material-symbols-outlined text-sm">delete</span>
                            </button>
                        </form>
                    </div>
                </div>

                <h3 class="font-extrabold text-slate-800 text-base leading-tight mb-1">{{ $cls->name }}</h3>
                
                <p class="text-xs text-slate-500 flex items-center gap-1 mt-2">
                    <span class="material-symbols-outlined text-sm text-slate-400">person</span>
                    <span>Wali Kelas: </span>
                    <strong class="text-slate-700">
                        {{ $cls->homeroomTeacher ? $cls->homeroomTeacher->name : 'Belum Ditentukan' }}
                    </strong>
                </p>
                
                <p class="text-xs text-slate-500 flex items-center gap-1 mt-1">
                    <span class="material-symbols-outlined text-sm text-slate-400">group</span>
                    <span>Jumlah Siswa: </span>
                    <strong class="text-slate-700">{{ $cls->students->count() }} Orang</strong>
                </p>
            </div>

            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-end">
                <a href="{{ route('admin.classrooms.students', $cls->id) }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[10px] font-bold transition flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">group_add</span>
                    <span>Atur Siswa</span>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full glass-card rounded-2xl p-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">meeting_room</span>
            <p class="text-sm">Belum ada kelas terdaftar.</p>
        </div>
    @endforelse
</div>

<!-- Modal Add Classroom -->
<div id="classroom-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
        
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-extrabold text-slate-800 text-lg">Tambah Kelas Baru</h3>
            <button onclick="document.getElementById('classroom-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('admin.classrooms.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kelas</label>
                <input type="text" name="name" id="name" required placeholder="Kelas VII A, VIII B..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="mb-4">
                <label for="academic_year" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tahun Ajaran</label>
                <input type="text" name="academic_year" id="academic_year" required value="2025/2026" placeholder="2025/2026..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="mb-6">
                <label for="homeroom_teacher_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Wali Kelas</label>
                <select name="homeroom_teacher_id" id="homeroom_teacher_id"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                    <option value="">-- Belum Ditentukan --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('classroom-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Simpan Kelas</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Classroom -->
<div id="edit-classroom-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
        
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-extrabold text-slate-800 text-lg">Edit Kelas</h3>
            <button onclick="document.getElementById('edit-classroom-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="edit-classroom-form" action="" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="edit_name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Kelas</label>
                <input type="text" name="name" id="edit_name" required
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="mb-4">
                <label for="edit_academic_year" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Tahun Ajaran</label>
                <input type="text" name="academic_year" id="edit_academic_year" required
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
            </div>

            <div class="mb-6">
                <label for="edit_homeroom_teacher_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Pilih Wali Kelas</label>
                <select name="homeroom_teacher_id" id="edit_homeroom_teacher_id"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                    <option value="">-- Belum Ditentukan --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('edit-classroom-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditClassModal(cls) {
        document.getElementById('edit_name').value = cls.name;
        document.getElementById('edit_academic_year').value = cls.academic_year;
        document.getElementById('edit_homeroom_teacher_id').value = cls.homeroom_teacher_id || '';
        
        // Update form action dynamically
        document.getElementById('edit-classroom-form').action = '/admin/classrooms/' + cls.id;
        
        document.getElementById('edit-classroom-modal').classList.remove('hidden');
    }
</script>
@endsection
