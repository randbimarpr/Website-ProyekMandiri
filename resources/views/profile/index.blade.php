@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Profil Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Kelola informasi data pribadi dan password akun Anda.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Left Column: Avatar & Profile Card -->
    <div class="space-y-6">
        <div class="glass-card rounded-2xl p-6 text-center">
            
            <div class="relative w-24 h-24 mx-auto mb-4 group">
                <div class="w-full h-full rounded-full bg-emerald-100 border-4 border-emerald-500 flex items-center justify-center text-emerald-800 font-extrabold text-3xl overflow-hidden shadow-md">
                    @if($user->avatar)
                        <img src="{{ asset($user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
            </div>

            <h3 class="font-extrabold text-slate-800 text-base leading-tight">{{ $user->name }}</h3>
            <p class="text-xs text-slate-400 mt-1">NIS/NIP: {{ $user->identity_number }}</p>
            
            <div class="mt-4 inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-100">
                {{ str_replace('_', ' ', $user->role) }}
            </div>
            
            <div class="mt-6 pt-6 border-t border-slate-100 text-left text-xs space-y-3 text-slate-500">
                <div class="flex justify-between">
                    <span class="font-bold text-slate-400">Email</span>
                    <span class="font-medium text-slate-700">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-bold text-slate-400">No. HP</span>
                    <span class="font-medium text-slate-700">{{ $user->phone ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="font-bold text-slate-400">Jenis Kelamin</span>
                    <span class="font-medium text-slate-700">{{ $user->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Edit Forms -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Form Update Biodata -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-6 text-sm">Perbarui Data Pribadi</h3>
            
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                    </div>
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Email</label>
                        <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">No. HP / WhatsApp</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" placeholder="08..."
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                    </div>
                    <div>
                        <label for="gender" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Jenis Kelamin</label>
                        <select name="gender" id="gender" required
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white bg-white/70">
                            <option value="L" {{ old('gender', $user->gender) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('gender', $user->gender) === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="address" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Lengkap</label>
                    <textarea name="address" id="address" rows="3" placeholder="Alamat rumah..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="mb-6">
                    <label for="avatar" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Ganti Foto Profil</label>
                    <input type="file" name="avatar" id="avatar" accept="image/*"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs text-slate-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Form Update Password -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-6 text-sm">Ganti Password Keamanan</h3>
            
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="current_password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Password Saat Ini</label>
                    <input type="password" name="current_password" id="current_password" required placeholder="••••••••"
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label for="new_password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Password Baru</label>
                        <input type="password" name="new_password" id="new_password" required placeholder="Minimal 8 karakter..."
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                    </div>
                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" required placeholder="Ulangi password..."
                            class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white/70">
                    </div>
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition shadow-sm">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
