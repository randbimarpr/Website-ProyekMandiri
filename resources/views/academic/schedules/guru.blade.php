@extends('layouts.app')

@section('title', 'Jadwal Mengajar')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Jadwal Mengajar Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Daftar jadwal dan kelas mengaktifan Anda sebagai Guru.</p>
</div>

<div class="glass-card rounded-2xl p-6">
    @if($schedules->count() > 0)
        <!-- Group by Day -->
        @php
            $daysOrder = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            $groupedSchedules = $schedules->groupBy('day');
        @endphp

        <div class="space-y-6">
            @foreach($daysOrder as $day)
                @if(isset($groupedSchedules[$day]))
                    <div>
                        <h4 class="font-bold text-emerald-800 text-sm border-b border-emerald-100 pb-2 mb-3 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">calendar_view_day</span>
                            <span>Hari {{ $day }}</span>
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($groupedSchedules[$day]->sortBy('start_time') as $sch)
                                <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-lg flex items-center justify-center font-bold text-xs">
                                            {{ $sch->subject->code }}
                                        </div>
                                        <div>
                                            <h5 class="font-bold text-slate-800 text-sm">{{ $sch->subject->name }}</h5>
                                            <p class="text-xs text-slate-400">Kelas: <span class="font-bold text-slate-600">{{ $sch->classroom->name }}</span></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-slate-700 block">{{ substr($sch->start_time, 0, 5) }} - {{ substr($sch->end_time, 0, 5) }}</span>
                                        <span class="text-[10px] bg-slate-200/50 px-2.5 py-0.5 rounded-full text-slate-500 font-semibold inline-block mt-1">{{ $sch->room }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="py-12 text-center text-slate-400">
            <span class="material-symbols-outlined text-5xl mb-2">calendar_today</span>
            <p class="text-sm">Anda belum memiliki jadwal mengajar terdaftar.</p>
        </div>
    @endif
</div>
@endsection
