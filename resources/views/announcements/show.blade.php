@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
<div class="mb-8">
    <a href="{{ route('announcements.index') }}" class="text-xs text-slate-400 hover:text-slate-600 flex items-center gap-1 mb-2 font-semibold">
        <span class="material-symbols-outlined text-xs">arrow_back</span>
        <span>Kembali ke Pengumuman</span>
    </a>
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Detail Pengumuman</h1>
    <p class="text-slate-500 text-sm mt-1">Informasi lengkap pengumuman resmi sekolah.</p>
</div>

<div class="glass-card rounded-2xl p-6 md:p-8">
    
    <!-- Meta Info -->
    <div class="flex items-center justify-between flex-wrap gap-4 border-b border-slate-100 pb-4 mb-6">
        <div class="flex items-center gap-2">
            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full 
                {{ $announcement->category === 'akademik' ? 'bg-blue-50 text-blue-700 border border-blue-200' : '' }}
                {{ $announcement->category === 'agenda' ? 'bg-amber-50 text-amber-700 border border-amber-200' : '' }}
                {{ $announcement->category === 'umum' ? 'bg-slate-100 text-slate-700 border border-slate-200' : '' }}
            ">
                {{ $announcement->category }}
            </span>
            <span class="text-xs text-slate-400 font-semibold">{{ $announcement->created_at->translatedFormat('l, d F Y - H:i') }} WIB</span>
        </div>
        
        <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
            <span class="material-symbols-outlined text-sm">person</span>
            <span>Penulis: <strong class="text-slate-700">{{ $announcement->author->name }}</strong></span>
        </div>
    </div>

    <!-- Title and Content -->
    <h2 class="text-xl md:text-2xl font-extrabold text-slate-800 leading-tight mb-4">{{ $announcement->title }}</h2>
    
    <div class="text-slate-600 text-sm md:text-base leading-relaxed space-y-4 whitespace-pre-line">
        {{ $announcement->content }}
    </div>

    <!-- Actions -->
    @if(Auth::user()->role === 'admin' || (Auth::user()->role === 'guru' && $announcement->author_id === Auth::id()))
        <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-end">
            <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus pengumuman ini?')" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-xs font-bold transition flex items-center gap-1 shadow-sm">
                    <span class="material-symbols-outlined text-xs">delete</span>
                    <span>Hapus Pengumuman</span>
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
