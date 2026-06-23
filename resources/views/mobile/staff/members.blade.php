@extends('mobile.layouts.app')
@section('title', 'Members')
@section('main_pt', 'pt-0')

@section('header')
    <x-mobile.header title="Members" subtitle="{{ $members->count() }} in the directory" :back="route('mobile.staff')" />
@endsection

@section('content')
    <div class="-mt-10 rise rounded-2.5xl bg-white border border-slate-100 shadow-sm overflow-hidden"
         x-data="{ q: '' }">
        <div class="p-3 border-b border-slate-50">
            <div class="flex items-center gap-2 rounded-xl bg-slate-50 px-3">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                <input x-model="q" placeholder="Search members" class="flex-1 py-2.5 bg-transparent text-sm outline-none">
            </div>
        </div>
        @forelse ($members as $m)
            <div class="flex items-center gap-3 px-4 py-3 {{ ! $loop->last ? 'border-b border-slate-50' : '' }}"
                 x-show="q === '' || '{{ \Illuminate\Support\Str::lower($m->first_name.' '.$m->last_name) }}'.includes(q.toLowerCase())">
                <span class="grid place-items-center w-10 h-10 rounded-full bg-brand-50 text-brand-700 text-sm font-bold shrink-0">
                    {{ mb_substr($m->first_name,0,1) }}{{ mb_substr($m->last_name ?? '',0,1) }}
                </span>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $m->first_name }} {{ $m->last_name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ $m->family?->name ?? ucfirst($m->membership_type) }}{{ $m->phone ? ' · '.$m->phone : '' }}</p>
                </div>
                @unless ($m->is_active)
                    <span class="ml-auto text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">Inactive</span>
                @endunless
            </div>
        @empty
            <x-mobile.empty icon="M15 19.128a9.4 9.4 0 0 0 2.625.372 9.3 9.3 0 0 0 4.121-.952" title="No members" />
        @endforelse
    </div>
@endsection
