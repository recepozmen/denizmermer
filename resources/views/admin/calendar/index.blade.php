@extends('layouts.admin')

@section('title', 'İş Takvimi')
@section('page_title', 'İş Takvimi, Ölçü ve Montaj Randevuları')

@section('content')
<div class="space-y-6">
    @if($overdueAppointments->isNotEmpty())
    <div class="bg-red-50 border border-red-200 p-4 rounded-sm text-xs text-red-800">
        <strong>Geciken {{ $overdueAppointments->count() }} İşlem Var:</strong>
        {{ $overdueAppointments->pluck('title')->join(', ') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Calendar Views -->
        <div class="lg:col-span-8 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex gap-2 text-xs">
                    <a href="{{ route('admin.calendar.index', ['view' => 'month', 'date' => $date->toDateString()]) }}" class="px-3 py-1.5 rounded-sm border {{ $view==='month' ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] border-[#E5E3DC]' }}">Aylık</a>
                    <a href="{{ route('admin.calendar.index', ['view' => 'week', 'date' => $date->toDateString()]) }}" class="px-3 py-1.5 rounded-sm border {{ $view==='week' ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] border-[#E5E3DC]' }}">Haftalık</a>
                    <a href="{{ route('admin.calendar.index', ['view' => 'day', 'date' => $date->toDateString()]) }}" class="px-3 py-1.5 rounded-sm border {{ $view==='day' ? 'bg-[#C49A22] text-white border-[#C49A22]' : 'bg-[#F5F4F0] border-[#E5E3DC]' }}">Günlük</a>
                </div>
                <div class="flex items-center gap-2 text-xs font-bold">
                    @php
                        $prevDate = $view === 'day' ? $date->copy()->subDay() : ($view === 'week' ? $date->copy()->subWeek() : $date->copy()->subMonthNoOverflow());
                        $nextDate = $view === 'day' ? $date->copy()->addDay() : ($view === 'week' ? $date->copy()->addWeek() : $date->copy()->addMonthNoOverflow());
                    @endphp
                    <a href="{{ route('admin.calendar.index', ['view' => $view, 'date' => $prevDate->toDateString()]) }}" class="px-2.5 py-1 border border-[#E5E3DC] rounded-sm">&larr;</a>
                    <span>{{ $date->translatedFormat($view === 'month' ? 'F Y' : 'd F Y') }}</span>
                    <a href="{{ route('admin.calendar.index', ['view' => $view, 'date' => $nextDate->toDateString()]) }}" class="px-2.5 py-1 border border-[#E5E3DC] rounded-sm">&rarr;</a>
                </div>
            </div>

            <a class="text-xs font-semibold text-[#A68118]" href="{{ route('admin.calendar.index', ['view'=>$view]) }}">Bugüne dön</a>
@if($view !== 'day')
@php $byDay = $appointments->groupBy(fn($a) => $a->start_at->toDateString()); @endphp
<div class="overflow-x-auto"><div class="grid grid-cols-7 gap-px bg-[#E5E3DC] border border-[#E5E3DC] min-w-[560px] text-xs">
@foreach(['Pzt','Sal','Çar','Per','Cum','Cmt','Paz'] as $weekday)<div class="bg-[#F5F4F0] font-bold text-center p-2">{{ $weekday }}</div>@endforeach
@for($day = $rangeStart->copy()->startOfDay(); $day->lte($rangeEnd); $day->addDay())<div class="min-h-24 p-1.5 {{ $day->isToday() ? 'bg-amber-50' : ($day->month === $date->month ? 'bg-white' : 'bg-[#F5F4F0] text-gray-500') }}"><a href="{{ route('admin.calendar.index', ['view'=>'day','date'=>$day->toDateString()]) }}" class="block font-bold hover:underline mb-1">{{ $day->day }}</a>@foreach($byDay->get($day->toDateString(), collect())->take(3) as $event)<a href="#appointment-{{ $event->id }}" title="{{ $event->title }}" class="block truncate rounded-sm p-1 mb-1 {{ $event->isOverdue() ? 'bg-red-100 text-red-800' : ($event->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900') }}">{{ $event->start_at->format('H:i') }} {{ $event->title }}</a>@endforeach @if($byDay->get($day->toDateString(), collect())->count() > 3)<a href="{{ route('admin.calendar.index', ['view'=>'day','date'=>$day->toDateString()]) }}" class="block font-semibold">+ diğerleri</a>@endif</div>@endfor</div></div>@endif
<div class="space-y-2.5">
                @forelse($appointments as $app)
                <div id="appointment-{{ $app->id }}" class="scroll-mt-24 p-3.5 border border-[#E5E3DC] rounded-sm flex flex-wrap items-center justify-between gap-3 {{ $app->status === 'completed' ? 'bg-emerald-50/40' : ($app->isOverdue() ? 'bg-red-50/40' : 'bg-[#F5F4F0]/50') }}">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 text-[10px] font-bold uppercase bg-white border border-[#E5E3DC] rounded-sm text-[#C49A22]">{{ $app->type_label }}</span>
                            <span class="text-xs font-bold text-[#222222]">{{ $app->start_at->format('d.m.Y H:i') }}</span>
                        </div>
                        <p class="font-bold text-sm text-[#222222] mt-1">{{ $app->title }}</p>
                        <p class="text-xs text-[#666666]">{{ $app->customer?->full_name }} {{ $app->description ? '• '.$app->description : '' }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($app->status === 'pending')
                        <form action="{{ route('admin.calendar.update', $app) }}" method="POST">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="px-2.5 py-1 bg-emerald-700 text-white text-xs rounded-sm">Tamamlandı</button>
                        </form>
                        @else
                            <span class="text-xs font-semibold text-emerald-700">{{ $app->status === 'completed' ? 'Tamamlandı' : 'İptal' }}</span>
                        @endif
                        <form action="{{ route('admin.calendar.destroy', $app) }}" method="POST" onsubmit="return confirm('Randevuyu silmek istiyor musunuz?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 px-2 py-1">Sil</button>
                        </form>
                    </div>
                </div>
                @empty
                <p class="text-sm text-center text-[#666666] py-10">Bu tarih aralığında randevu veya hatırlatma bulunmuyor.</p>
                @endforelse
            </div>
        </div>

        <!-- Add Appointment -->
        <form id="new-appointment" action="{{ route('admin.calendar.store') }}" method="POST" class="lg:col-span-4 bg-white border border-[#E5E3DC] p-5 rounded-sm space-y-3 h-fit">
            @csrf
            <h3 class="text-xs font-bold uppercase tracking-wider">Yeni Randevu / Hatırlatma</h3>
            <div>
                <label class="block text-xs font-bold mb-1">Başlık *</label>
                <input type="text" name="title" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tür</label>
                <select name="type" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                    @foreach($types as $tk => $tlbl)
                        <option value="{{ $tk }}">{{ $tlbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Müşteri</label>
                <select name="customer_id" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-xs">
                    <option value="">Seçiniz (Opsiyonel)</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Başlangıç Tarih & Saat *</label>
                <input type="datetime-local" name="start_at" value="{{ old('start_at', $date->format('Y-m-d').'T09:00') }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Açıklama</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-xs"></textarea>
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Takvime Ekle</button>
        </form>
    </div>
</div>
@endsection
