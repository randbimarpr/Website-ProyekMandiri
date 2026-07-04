@extends('layouts.app')

@section('title', 'Pengumuman Sekolah')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Pengumuman Sekolah</h1>
        <p class="text-slate-500 text-sm mt-1">Daftar pengumuman, agenda, dan informasi akademik terbaru.</p>
    </div>
    
    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'guru')
        <div>
            <button onclick="document.getElementById('announcement-modal').classList.remove('hidden')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition flex items-center gap-1.5">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Buat Pengumuman</span>
            </button>
        </div>
    @endif
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($announcements as $ann)
        <div class="glass-card rounded-2xl p-6 flex flex-col justify-between relative border border-slate-100 hover:scale-102 transition">
            
            @if(Auth::user()->role === 'admin' || (Auth::user()->role === 'guru' && $ann->author_id === Auth::id()))
                <form action="{{ route('announcements.destroy', $ann->id) }}" method="POST" class="absolute right-4 top-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')" class="text-rose-500 hover:text-rose-700 p-1 bg-white hover:bg-rose-50 rounded-lg shadow-sm border border-slate-100 flex items-center justify-center transition focus:outline-none">
                        <span class="material-symbols-outlined text-sm">delete</span>
                    </button>
                </form>
            @endif

            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full 
                        {{ $ann->category === 'akademik' ? 'bg-blue-50 text-blue-700 border border-blue-200' : '' }}
                        {{ $ann->category === 'agenda' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                        {{ $ann->category === 'umum' ? 'bg-slate-100 text-slate-700 border border-slate-200' : '' }}
                    ">
                        {{ $ann->category }}
                    </span>
                    <span class="text-[10px] text-slate-400 font-semibold">{{ $ann->created_at->diffForHumans() }}</span>
                </div>
                
                <h3 class="font-extrabold text-slate-800 text-base leading-tight mb-2 hover:text-emerald-600 transition">
                    <a href="{{ route('announcements.show', $ann->id) }}">{{ $ann->title }}</a>
                </h3>
                
                <p class="text-xs text-slate-500 line-clamp-3 mb-6">{{ $ann->content }}</p>
            </div>
            
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <span class="font-semibold text-slate-600 flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">person</span>
                    <span>{{ $ann->author->name }}</span>
                </span>
                <a href="{{ route('announcements.show', $ann->id) }}" class="text-emerald-600 font-bold hover:underline flex items-center gap-0.5">
                    <span>Selengkapnya</span>
                    <span class="material-symbols-outlined text-xs">arrow_forward</span>
                </a>
            </div>
        </div>
    @empty
        <div class="col-span-full glass-card rounded-2xl p-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">notifications_off</span>
            <p class="text-sm">Belum ada pengumuman yang diterbitkan.</p>
        </div>
    @endforelse
</div>

@if(Auth::user()->role === 'admin' || Auth::user()->role === 'guru')
    <!-- Modal Create Announcement -->
    <div id="announcement-modal" class="fixed inset-0 z-50 overflow-y-auto hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg p-6 md:p-8 shadow-xl relative animate-scale-up">
            
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-extrabold text-slate-800 text-lg">Buat Pengumuman Baru</h3>
                <button onclick="document.getElementById('announcement-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 focus:outline-none">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <form action="{{ route('announcements.store') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label for="title" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Pengumuman</label>
                    <input type="text" name="title" id="title" required placeholder="Judul pengumuman..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500">
                </div>

                <div class="mb-4">
                    <label for="category" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                    <select name="category" id="category" required
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 bg-white">
                        <option value="akademik">Akademik</option>
                        <option value="agenda">Agenda Sekolah</option>
                        <option value="umum">Umum</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="content" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Isi Pengumuman</label>
                    <textarea name="content" id="content" rows="5" required placeholder="Tuliskan isi pengumuman secara rinci di sini..."
                        class="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <button type="button" onclick="document.getElementById('announcement-modal').classList.add('hidden')" class="px-4 py-2 text-xs font-bold text-slate-500 hover:bg-slate-50 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">Terbitkan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
