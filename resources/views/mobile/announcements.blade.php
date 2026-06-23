@extends('mobile.layouts.app')
@section('title', 'Announcements')
@section('main_pt', 'pt-0')

@section('header')
    <x-mobile.header title="Announcements" subtitle="News from your mosque">
        @if (auth()->user()->can('manage announcements'))
            <x-slot:actions>
                <a href="{{ route('mobile.staff.announcement') }}" wire:navigate class="tap grid place-items-center w-9 h-9 rounded-full bg-white/15">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </a>
            </x-slot:actions>
        @endif
    </x-mobile.header>
@endsection

@section('content')
    <div class="-mt-10 rise space-y-2.5">
        @forelse ($announcements as $a)
            <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-4 {{ $a->is_pinned ? 'ring-1 ring-amber-200' : '' }}">
                <div class="flex items-start gap-2">
                    @if ($a->is_pinned)
                        <svg class="w-4 h-4 text-amber-500 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M11.4 1.6a2 2 0 0 1 2.8 0l8.2 8.2a2 2 0 0 1-2 3.3l-3-.7-3.2 3.2.5 3.7a1 1 0 0 1-1.7.9l-3.9-3.9-4.6 4.6a1 1 0 0 1-1.4-1.4l4.6-4.6L1.6 14a1 1 0 0 1 .9-1.7l3.7.5L9.4 9.6l-.7-3a2 2 0 0 1 .5-1.9z"/></svg>
                    @endif
                    <h3 class="text-[15px] font-bold text-slate-800 leading-snug">{{ $a->title }}</h3>
                </div>
                <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">{{ $a->body }}</p>
                <p class="text-[11px] text-slate-400 font-medium mt-2.5">{{ optional($a->published_at)->diffForHumans() ?? $a->created_at->diffForHumans() }}</p>
            </div>
        @empty
            <x-mobile.empty icon="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18a23.85 23.85 0 0 1 8.835 2.535"
                title="No announcements" text="When your mosque posts news, it'll show up here." />
        @endforelse
    </div>
@endsection
