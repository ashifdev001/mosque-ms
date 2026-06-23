@extends('mobile.layouts.app')
@section('title', $mosque?->name ?? 'Home')
@section('main_pt', 'pt-0')

@section('header')
    @php $hour = now()->hour; $greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening'); @endphp
    <header class="relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-600 to-brand-800 text-white px-4 pt-12 pb-16 safe-top rounded-b-[32px] shadow-lg shadow-brand-900/20">
        <svg class="absolute -right-8 -top-6 w-48 h-48 text-white/10" fill="currentColor" viewBox="0 0 100 100"><path d="M50 5a45 45 0 1 0 32 76A37 37 0 1 1 50 5z"/></svg>
        <div class="relative flex items-center gap-3">
            <div class="min-w-0">
                <p class="text-brand-50/80 text-[13px] font-medium">السلام عليكم · {{ $greet }}</p>
                <h1 class="text-2xl font-extrabold leading-tight truncate">{{ auth()->user()->name }}</h1>
                <p class="text-brand-50/70 text-xs font-medium mt-0.5 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    {{ $mosque?->name }}
                </p>
            </div>
            <form method="POST" action="{{ route('mobile.logout') }}" class="ml-auto">
                @csrf
                <button class="tap grid place-items-center w-9 h-9 rounded-full bg-white/15" aria-label="Sign out">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                </button>
            </form>
        </div>
    </header>
@endsection

@section('content')
    {{-- Next prayer hero (overlaps header) --}}
    <div class="-mt-10 rise">
        <div class="rounded-2.5xl bg-white shadow-xl shadow-brand-900/10 border border-slate-100 p-4 flex items-center gap-4">
            <div class="grid place-items-center w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-brand-600 text-white shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] uppercase tracking-wide font-bold text-brand-600">Next prayer</p>
                @if ($nextPrayer)
                    <p class="text-xl font-extrabold text-slate-800 leading-tight">{{ $nextPrayer['name'] }}</p>
                    <p class="text-sm text-slate-400 font-semibold">{{ $nextPrayer['time'] }}</p>
                @else
                    <p class="text-base font-bold text-slate-700">No timetable today</p>
                    <p class="text-xs text-slate-400">Check back soon</p>
                @endif
            </div>
            <a href="{{ route('mobile.prayer-times') }}" wire:navigate class="tap ml-auto text-xs font-bold text-brand-600 shrink-0">All&nbsp;times →</a>
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="mt-5 grid grid-cols-4 gap-3">
        <x-mobile.tile :href="route('mobile.donate')" label="Give" tone="brand"
            icon="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
        <x-mobile.tile :href="route('mobile.prayer-times')" label="Prayer" tone="sky"
            icon="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25M12 18.75V21m-4.773-3.227-1.591 1.591M5.25 12H3M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
        <x-mobile.tile :href="route('mobile.events')" label="Events" tone="amber"
            icon="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75" />
        <x-mobile.tile :href="route('mobile.announcements')" label="News" tone="violet"
            icon="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.8 20.8 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.85 23.85 0 0 1 8.835 2.535M10.34 6.66a23.85 23.85 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.3 24.3 0 0 1 0 3.46" />
    </div>

    @if ($persona === 'staff')
        <a href="{{ route('mobile.staff') }}" wire:navigate class="tap mt-3 flex items-center gap-3 rounded-2xl bg-slate-900 text-white px-4 py-3 shadow-md">
            <svg class="w-5 h-5 text-brand-300" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7 7 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.5 6.5 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.282c-.062-.374-.312-.686-.644-.87a6.5 6.5 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a7 7 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
            <span class="text-sm font-bold">Staff tools</span>
            <span class="ml-auto text-brand-300 text-sm">→</span>
        </a>
    @endif

    {{-- Announcements --}}
    <x-mobile.card class="mt-5" title="Announcements">
        <x-slot:action><a href="{{ route('mobile.announcements') }}" wire:navigate>See all</a></x-slot:action>
        @forelse ($announcements as $a)
            <a href="{{ route('mobile.announcements') }}" wire:navigate class="tap flex gap-3 py-2.5 {{ ! $loop->last ? 'border-b border-slate-100' : '' }}">
                <span class="mt-1 w-2 h-2 rounded-full {{ $a->is_pinned ? 'bg-amber-400' : 'bg-brand-400' }} shrink-0"></span>
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-slate-800 truncate">{{ $a->title }}</span>
                    <span class="block text-xs text-slate-400 truncate">{{ \Illuminate\Support\Str::limit(strip_tags($a->body), 60) }}</span>
                </span>
            </a>
        @empty
            <p class="text-sm text-slate-400 py-2">No announcements yet.</p>
        @endforelse
    </x-mobile.card>

    {{-- Upcoming events --}}
    <x-mobile.card class="mt-4" title="Upcoming events">
        <x-slot:action><a href="{{ route('mobile.events') }}" wire:navigate>See all</a></x-slot:action>
        @forelse ($events as $e)
            <div class="flex items-center gap-3 py-2.5 {{ ! $loop->last ? 'border-b border-slate-100' : '' }}">
                <div class="grid place-items-center w-12 h-12 rounded-xl bg-amber-50 text-amber-600 shrink-0">
                    <span class="text-[10px] font-bold uppercase leading-none">{{ $e->starts_at->format('M') }}</span>
                    <span class="text-lg font-extrabold leading-none">{{ $e->starts_at->format('d') }}</span>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $e->title }}</p>
                    <p class="text-xs text-slate-400">{{ $e->starts_at->format('D · g:i A') }}{{ $e->location ? ' · '.$e->location : '' }}</p>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-400 py-2">No upcoming events.</p>
        @endforelse
    </x-mobile.card>
@endsection
