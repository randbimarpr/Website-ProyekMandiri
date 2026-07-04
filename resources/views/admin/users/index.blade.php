@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Pengguna</h1>
        <p class="text-slate-500 text-sm mt-1">Daftar pengguna dan pengelolaan akses akun Sistem Terpadu Akademik.</p>
    </div>
    
    <div>
        <button onclick="document.getElementById('user-modal').classList.remove('hidden')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5">
            <span class="material-symbols-outlined text-sm">person_add</span>
            <span>Tambah Pengguna</span>
        </button>
    </div>
</div>

<!-- Tabs selector role -->
<div class="flex items-center gap-2 mb-6 border-b border-slate-200 pb-px">
    <a href="{{ route('admin.users.index', ['role' => 'siswa']) }}" class="px-4 py-2.5 font-bold text-xs uppercase tracking-wider border-b-2 hover:text-emerald-600 transition {{ $role === 'siswa' ? 'border-emerald-600 text-emerald-600' : 'border-transparent text-slate-400' }}">
        Siswa
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'guru']) }}" class="px-4 py-2.5 font-bold text-xs uppercase tracking-wider border-b-2 hover:text-emerald-600 transition {{ $role === 'guru' ? 'border-emerald-600 text-emerald-600' : 'border-transparent text-slate-400' }}">
        Guru
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'kepala_sekolah']) }}" class="px-4 py-2.5 font-bold text-xs uppercase tracking-wider border-b-2 hover:text-emerald-600 transition {{ $role === 'kepala_sekolah' ? 'border-emerald-600 text-emerald-600' : 'border-transparent text-slate-400' }}">
        Kepala Sekolah
    </a>
    <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="px-4 py-2.5 font-bold text-xs uppercase tracking-wider border-b-2 hover:text-emerald-600 transition {{ $role === 'admin' ? 'border-emerald-600 text-emerald-600' : 'border-transparent text-slate-400' }}">
        Admin
    </a>
</div>

<!-- User Table List -->
<div class="glass-card rounded-2xl p-6">
    @if($users->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-3 px-4">Nama Lengkap</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">NIS / NIP</th>
                        <th class="py-3 px-4 text-center">Jenis Kelamin</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach($users as $user)
                        <tr>
                            <td class="py-3.5 px-4 font-bold text-slate-800">{{ $user->name }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $user->email }}</td>
                            <td class="py-3.5 px-4 text-slate-500 font-semibold">{{ $user->identity_number }}</td>
                            <td class="py-3.5 px-4 text-center font-medium text-slate-500">
                                {{ $user->gender === 'L' ? 'L' : 'P' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <!-- Edit Trigger -->
                                    <button onclick="openEditModal({{ json_encode($user) }})" class="text-emerald-600 hover:text-emerald-800 font-bold text-xs hover:underline flex items-center gap-0.5">
                                        <span class="material-symbols-outlined text-sm">edit</span>
                                        <span>Edit</span>
                                    </button>
                                    
                                    <!-- Delete -->
                                    @if(Auth::id() !== $user->id)
                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')" class="text-rose-600 hover:text-rose-800 font-bold text-xs hover:underline flex items-center gap-0.5">
                                                <span class="material-symbols-outlined text-sm">delete</span>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="py-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">group</span>
            <p class="text-sm">Belum ada pengguna terdaftar untuk peran ini.</p>
        </div>
    @endif
</div>

<!-- Modal Add User -->
<div id="user-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
        
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-extrabold text-slate-800 text-lg">Tambah Pengguna Baru</h3>
            <button onclick="document.getElementById('user-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">
            
            <div class="mb-4">
                <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name" required placeholder="Nama lengkap..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
            </div>

            <div class="mb-4">
                <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email</label>
                <input type="email" name="email" id="email" required placeholder="name@sendusari.sch.id..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="identity_number" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">NIS / NIP</label>
                    <input type="text" name="identity_number" id="identity_number" required placeholder="24001 / NIP..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                </div>
                <div>
                    <label for="gender" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jenis Kelamin</label>
                    <select name="gender" id="gender" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white bg-white/70">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="col-span-2">
                    <label for="phone" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nomor HP</label>
                    <input type="text" name="phone" id="phone" placeholder="08..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                </div>
            </div>

            <div class="mb-6">
                <label for="address" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Rumah</label>
                <textarea name="address" id="address" rows="3" placeholder="Alamat lengkap..."
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('user-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit User -->
<div id="edit-user-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
        
        <div class="flex items-center justify-between mb-6">
            <h3 class="font-extrabold text-slate-800 text-lg">Edit Pengguna</h3>
            <button onclick="document.getElementById('edit-user-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form id="edit-user-form" action="" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label for="edit_name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="edit_name" required
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
            </div>

            <div class="mb-4">
                <label for="edit_email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email</label>
                <input type="email" name="email" id="edit_email" required
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="edit_identity_number" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">NIS / NIP</label>
                    <input type="text" name="identity_number" id="edit_identity_number" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                </div>
                <div>
                    <label for="edit_gender" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jenis Kelamin</label>
                    <select name="gender" id="edit_gender" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white bg-white/70">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div class="col-span-2">
                    <label for="edit_phone" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nomor HP</label>
                    <input type="text" name="phone" id="edit_phone"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                </div>
            </div>

            <div class="mb-6">
                <label for="edit_address" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Rumah</label>
                <textarea name="address" id="edit_address" rows="3"
                    class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="button" onclick="document.getElementById('edit-user-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(user) {
        document.getElementById('edit_name').value = user.name;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_identity_number').value = user.identity_number;
        document.getElementById('edit_gender').value = user.gender;
        document.getElementById('edit_phone').value = user.phone || '';
        document.getElementById('edit_address').value = user.address || '';
        
        // Update form action url dynamically
        document.getElementById('edit-user-form').action = '/admin/users/' + user.id;
        
        document.getElementById('edit-user-modal').classList.remove('hidden');
    }
</script>
@endsection
