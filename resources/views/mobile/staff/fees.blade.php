@extends('mobile.layouts.app')
@section('title', 'Madrasa Fees')
@section('main_pt', 'pt-0')

@section('header')
    <x-mobile.header title="Madrasa fees" subtitle="Tap a pending fee to mark it paid" :back="route('mobile.staff')" />
@endsection

@section('content')
    <div class="-mt-10 rise space-y-2.5">
        @forelse ($fees as $fee)
            <div class="rounded-2xl bg-white border border-slate-100 shadow-sm p-3.5 flex items-center gap-3">
                <span class="grid place-items-center w-10 h-10 rounded-xl shrink-0
                    {{ $fee->status === 'paid' ? 'bg-brand-50 text-brand-600' : ($fee->status === 'overdue' ? 'bg-rose-50 text-rose-500' : 'bg-amber-50 text-amber-600') }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33"/></svg>
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-slate-800 truncate">{{ $fee->student?->first_name }} {{ $fee->student?->last_name }}</p>
                    <p class="text-xs text-slate-400">${{ number_format($fee->amount, 2) }} · {{ $fee->period }}{{ $fee->due_on ? ' · due '.$fee->due_on->format('j M') : '' }}</p>
                </div>
                @if ($fee->status === 'paid')
                    <span class="text-[11px] font-bold text-brand-600 bg-brand-50 px-2.5 py-1 rounded-full shrink-0">Paid</span>
                @else
                    <form method="POST" action="{{ route('mobile.staff.fees.paid', $fee) }}" class="shrink-0">
                        @csrf
                        <button class="tap text-[11px] font-bold text-white bg-brand-600 px-3 py-1.5 rounded-full shadow-sm">Mark paid</button>
                    </form>
                @endif
            </div>
        @empty
            <x-mobile.empty icon="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5" title="No fees recorded" />
        @endforelse
    </div>
@endsection
