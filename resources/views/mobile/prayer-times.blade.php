@extends('mobile.layouts.app')
@section('title', 'Prayer Times')
@section('main_pt', 'pt-0')

@section('header')
    <x-mobile.header title="Prayer Times" subtitle="{{ now()->format('l, j F Y') }}" />
@endsection

@section('content')
    @php
        $slots = [
            ['Fajr', $today?->fajr, 'M12 3v2.25M5.636 5.636 7.05 7.05M3 12h2.25'],
            ['Dhuhr', $today?->dhuhr, 'M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z'],
            ['Asr', $today?->asr, 'M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25'],
            ['Maghrib', $today?->maghrib, 'M3 18.75h18M12 3v6m-3-3 3 3 3-3'],
            ['Isha', $today?->isha, 'M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z'],
        ];
    @endphp

    <div class="-mt-10 rise space-y-2.5">
        @if ($today?->jumuah)
            <div class="rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 text-white p-4 shadow-lg flex items-center gap-3">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                <div><p class="text-xs font-semibold uppercase tracking-wide text-white/80">Jumu'ah</p><p class="text-lg font-extrabold leading-tight">{{ \Illuminate\Support\Carbon::parse($today->jumuah)->format('g:i A') }}</p></div>
            </div>
        @endif

        <div class="rounded-2.5xl bg-white border border-slate-100 shadow-sm overflow-hidden">
            @forelse ($slots as [$name, $time, $icon])
                <div class="flex items-center gap-3.5 px-4 py-3.5 {{ ! $loop->last ? 'border-b border-slate-50' : '' }}">
                    <span class="grid place-items-center w-10 h-10 rounded-xl bg-brand-50 text-brand-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    </span>
                    <span class="text-[15px] font-bold text-slate-700">{{ $name }}</span>
                    <span class="ml-auto text-[15px] font-extrabold text-slate-800 tabular-nums">
                        {{ $time ? \Illuminate\Support\Carbon::parse($time)->format('g:i A') : '—' }}
                    </span>
                </div>
            @empty
            @endforelse
            @unless ($today)
                <p class="text-center text-sm text-slate-400 py-8">No timetable published for today.</p>
            @endunless
        </div>
    </div>

    @if ($upcoming->count() > 1)
        <x-mobile.card class="mt-4" title="This week">
            @foreach ($upcoming as $day)
                <div class="flex items-center gap-3 py-2 text-sm {{ ! $loop->last ? 'border-b border-slate-50' : '' }}">
                    <span class="font-semibold text-slate-600 w-24">{{ $day->date->isToday() ? 'Today' : $day->date->format('D, M j') }}</span>
                    <span class="ml-auto flex gap-2 text-xs text-slate-400 font-medium tabular-nums">
                        <span title="Fajr">{{ $day->fajr ? \Illuminate\Support\Carbon::parse($day->fajr)->format('g:i') : '—' }}</span>·
                        <span title="Maghrib">{{ $day->maghrib ? \Illuminate\Support\Carbon::parse($day->maghrib)->format('g:i') : '—' }}</span>
                    </span>
                </div>
            @endforeach
        </x-mobile.card>
    @endif
@endsection
