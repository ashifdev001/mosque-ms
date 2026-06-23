@extends('mobile.layouts.app')
@section('title', 'Platform')
@section('main_pt', 'pt-0')

@section('header')
    <header class="relative overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 text-white px-4 pt-12 pb-16 safe-top rounded-b-[32px] shadow-lg">
        <svg class="absolute -right-8 -top-6 w-44 h-44 text-white/10" fill="currentColor" viewBox="0 0 100 100"><path d="M50 5a45 45 0 1 0 32 76A37 37 0 1 1 50 5z"/></svg>
        <div class="relative flex items-center gap-3">
            <div>
                <p class="text-indigo-200 text-[13px] font-bold uppercase tracking-wide">Platform admin</p>
                <h1 class="text-2xl font-extrabold leading-tight">{{ auth()->user()->name }}</h1>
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
    <div class="-mt-10 rise grid grid-cols-2 gap-3">
        @foreach ([
            ['Mosques', $stats['mosques'], 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-4h6v4'],
            ['Active', $stats['active'], 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
            ['Plans', $stats['plans'], 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z'],
            ['Active subs', $stats['subscriptions'], 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3'],
        ] as [$label, $value, $icon])
            <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-4">
                <span class="grid place-items-center w-9 h-9 rounded-lg bg-indigo-50 text-indigo-600 mb-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg></span>
                <p class="text-2xl font-extrabold text-slate-800 leading-none">{{ $value }}</p>
                <p class="text-xs text-slate-400 font-semibold mt-1">{{ $label }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="text-xs font-bold uppercase tracking-wide text-slate-400 mt-6 mb-2 px-1">Mosques</h2>
    <div class="rounded-2.5xl bg-white border border-slate-100 shadow-sm overflow-hidden">
        @forelse ($mosques as $m)
            <div class="flex items-center gap-3 px-4 py-3.5 {{ ! $loop->last ? 'border-b border-slate-50' : '' }}">
                <span class="grid place-items-center w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white text-sm font-bold shrink-0">
                    {{ mb_substr($m->name, 0, 1) }}
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-slate-800 truncate">{{ $m->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $m->subdomain }} · {{ $m->users_count }} users · {{ $m->plan?->name ?? 'No plan' }}</p>
                </div>
                <span class="ml-auto shrink-0 w-2.5 h-2.5 rounded-full {{ $m->is_active ? 'bg-brand-500' : 'bg-slate-300' }}" title="{{ $m->is_active ? 'Active' : 'Inactive' }}"></span>
            </div>
        @empty
            <x-mobile.empty icon="M3 21h18M5 21V7l7-4 7 4v14" title="No mosques yet" />
        @endforelse
    </div>
@endsection
