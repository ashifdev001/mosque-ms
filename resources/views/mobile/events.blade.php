@extends('mobile.layouts.app')
@section('title', 'Events')
@section('main_pt', 'pt-0')

@section('header')
    <x-mobile.header title="Events" subtitle="What's happening at the mosque" />
@endsection

@section('content')
    <div class="-mt-10 rise space-y-5">
        @forelse (['Upcoming', 'Past'] as $group)
            @if (($events[$group] ?? collect())->isNotEmpty())
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wide text-slate-400 mb-2 px-1">{{ $group }}</h2>
                    <div class="space-y-2.5">
                        @foreach ($events[$group] as $e)
                            <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-3.5 flex gap-3.5 {{ $group === 'Past' ? 'opacity-60' : '' }}">
                                <div class="grid place-items-center w-14 h-14 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shrink-0">
                                    <span class="text-[10px] font-bold uppercase leading-none">{{ $e->starts_at->format('M') }}</span>
                                    <span class="text-xl font-extrabold leading-none mt-0.5">{{ $e->starts_at->format('d') }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="text-[15px] font-bold text-slate-800 truncate">{{ $e->title }}</p>
                                        <span class="ml-auto shrink-0 text-[10px] font-bold uppercase px-2 py-0.5 rounded-full bg-brand-50 text-brand-600">{{ $e->type }}</span>
                                    </div>
                                    <p class="text-xs text-slate-400 font-medium mt-0.5">{{ $e->starts_at->format('D · g:i A') }}</p>
                                    @if ($e->location)
                                        <p class="text-xs text-slate-400 flex items-center gap-1 mt-0.5"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>{{ $e->location }}</p>
                                    @endif
                                    @if ($e->description)
                                        <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">{{ $e->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @empty
        @endforelse

        @if ($events->isEmpty())
            <x-mobile.empty icon="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25"
                title="No events yet" text="Events posted by the mosque will appear here." />
        @endif
    </div>
@endsection
