@extends('mobile.layouts.app')
@section('title', 'Manage')
@section('main_pt', 'pt-0')

@section('header')
    <header class="relative overflow-hidden bg-gradient-to-br from-slate-800 via-slate-800 to-slate-900 text-white px-4 pt-12 pb-16 safe-top rounded-b-[32px] shadow-lg">
        <svg class="absolute -right-8 -top-6 w-44 h-44 text-white/5" fill="currentColor" viewBox="0 0 100 100"><path d="M50 5a45 45 0 1 0 32 76A37 37 0 1 1 50 5z"/></svg>
        <p class="relative text-brand-300 text-[13px] font-bold uppercase tracking-wide">Staff tools</p>
        <h1 class="relative text-2xl font-extrabold leading-tight">{{ $user->name }}</h1>
        <p class="relative text-slate-300 text-sm">{{ $user->getRoleNames()->map(fn($r)=>ucwords(str_replace('-',' ',$r)))->implode(', ') }}</p>
    </header>
@endsection

@section('content')
    {{-- Stats --}}
    <div class="-mt-10 rise grid grid-cols-3 gap-2.5">
        <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-3 text-center">
            <p class="text-lg font-extrabold text-slate-800 leading-none">${{ number_format($stats['donations_today'], 0) }}</p>
            <p class="text-[10.5px] text-slate-400 font-semibold mt-1">Today's gifts</p>
        </div>
        <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-3 text-center">
            <p class="text-lg font-extrabold text-slate-800 leading-none">{{ $stats['members'] }}</p>
            <p class="text-[10.5px] text-slate-400 font-semibold mt-1">Members</p>
        </div>
        <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-3 text-center">
            <p class="text-lg font-extrabold text-slate-800 leading-none">{{ $stats['fees_pending'] }}</p>
            <p class="text-[10.5px] text-slate-400 font-semibold mt-1">Fees due</p>
        </div>
    </div>

    <h2 class="text-xs font-bold uppercase tracking-wide text-slate-400 mt-6 mb-2 px-1">Quick actions</h2>
    <div class="grid grid-cols-2 gap-3">
        @if ($can['donations'])
            <x-mobile.tile :href="route('mobile.donate')" label="Record donation" sub="Log a gift" tone="brand"
                icon="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
        @endif
        @if ($can['announcements'])
            <x-mobile.tile :href="route('mobile.staff.announcement')" label="Post news" sub="New announcement" tone="violet"
                icon="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18a23.85 23.85 0 0 1 8.835 2.535M10.34 6.66a23.85 23.85 0 0 0 8.835-2.535" />
        @endif
        @if ($can['members'])
            <x-mobile.tile :href="route('mobile.staff.members')" label="Members" sub="Directory" tone="sky"
                icon="M15 19.128a9.4 9.4 0 0 0 2.625.372 9.3 9.3 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.3 12.3 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
        @endif
        @if ($can['madrasa'])
            <x-mobile.tile :href="route('mobile.staff.fees')" label="Madrasa fees" sub="Mark as paid" tone="amber"
                icon="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5" />
        @endif
    </div>

    <a href="{{ route('mobile.home') }}" wire:navigate class="tap mt-4 flex items-center justify-center gap-2 text-sm font-bold text-slate-500 py-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12 11.2 3.04a1.13 1.13 0 0 1 1.6 0L21.75 12"/></svg>
        Back to congregant view
    </a>
@endsection
