@extends('mobile.layouts.app')
@section('title', 'Me')
@section('main_pt', 'pt-0')

@section('header')
    <header class="relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-600 to-brand-800 text-white px-4 pt-12 pb-14 safe-top rounded-b-[32px] shadow-lg shadow-brand-900/20">
        <svg class="absolute -right-8 -top-6 w-44 h-44 text-white/10" fill="currentColor" viewBox="0 0 100 100"><path d="M50 5a45 45 0 1 0 32 76A37 37 0 1 1 50 5z"/></svg>
        <div class="relative flex flex-col items-center text-center">
            <div class="grid place-items-center w-20 h-20 rounded-full bg-white/15 border-2 border-white/30 text-2xl font-extrabold mb-2">
                {{ \Illuminate\Support\Str::of($user->name)->explode(' ')->map(fn($p) => mb_substr($p,0,1))->take(2)->implode('') }}
            </div>
            <h1 class="text-xl font-extrabold">{{ $user->name }}</h1>
            <p class="text-brand-50/80 text-sm">{{ $user->email }}</p>
        </div>
    </header>
@endsection

@section('content')
    <div class="-mt-8 rise space-y-4">
        {{-- roles --}}
        <x-mobile.card>
            <div class="flex items-center gap-3">
                <span class="grid place-items-center w-10 h-10 rounded-xl bg-brand-50 text-brand-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg></span>
                <div>
                    <p class="text-sm font-bold text-slate-800">{{ $mosque?->name }}</p>
                    <p class="text-xs text-slate-400">
                        @php $roles = $user->getRoleNames(); @endphp
                        {{ $roles->isNotEmpty() ? $roles->map(fn($r)=>ucwords(str_replace('-',' ',$r)))->implode(', ') : 'Congregant' }}
                    </p>
                </div>
            </div>
        </x-mobile.card>

        @if ($students->isNotEmpty())
            <x-mobile.card title="My Madrasa">
                @foreach ($students as $s)
                    <div class="flex items-center gap-3 py-2 {{ ! $loop->last ? 'border-b border-slate-50' : '' }}">
                        <span class="grid place-items-center w-9 h-9 rounded-lg bg-violet-50 text-violet-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg></span>
                        <div><p class="text-sm font-semibold text-slate-700">{{ $s->first_name }} {{ $s->last_name }}</p><p class="text-xs text-slate-400">{{ $s->madrasaClass?->name ?? 'Unassigned' }}</p></div>
                    </div>
                @endforeach
            </x-mobile.card>
        @endif

        @if ($certificates->isNotEmpty())
            <x-mobile.card title="My Certificates">
                @foreach ($certificates as $c)
                    <div class="flex items-center gap-3 py-2 {{ ! $loop->last ? 'border-b border-slate-50' : '' }}">
                        <span class="grid place-items-center w-9 h-9 rounded-lg bg-amber-50 text-amber-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span>
                        <div class="min-w-0"><p class="text-sm font-semibold text-slate-700 capitalize truncate">{{ $c->type }} certificate</p><p class="text-xs text-slate-400">{{ $c->issued_on?->format('j M Y') }}{{ $c->reference_no ? ' · '.$c->reference_no : '' }}</p></div>
                    </div>
                @endforeach
            </x-mobile.card>
        @endif

        @unless ($member)
            <p class="text-center text-xs text-slate-400 px-6">No congregation record is linked to your email yet. Ask the office to add you.</p>
        @endunless

        <form method="POST" action="{{ route('mobile.logout') }}">
            @csrf
            <button class="tap w-full rounded-2xl bg-white border border-rose-100 text-rose-600 font-bold py-3.5 flex items-center justify-center gap-2 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                Sign out
            </button>
        </form>
        <p class="text-center text-[11px] text-slate-300">{{ config('app.name') }} v{{ config('nativephp.version') }} · NativePHP</p>
    </div>
@endsection
