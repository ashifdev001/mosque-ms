@extends('mobile.layouts.app')
@section('title', 'Give')
@section('main_pt', 'pt-0')

@section('header')
    <x-mobile.header title="Give a donation" subtitle="Sadaqah jariyah — ongoing charity" :back="route('mobile.home')" />
@endsection

@section('content')
    <form method="POST" action="{{ route('mobile.donate.store') }}" class="-mt-10 rise space-y-4"
          x-data="{ amount: '{{ old('amount', 50) }}' }">
        @csrf

        {{-- Amount --}}
        <x-mobile.card>
            <p class="text-xs font-bold text-slate-500 mb-2">Amount (USD)</p>
            <div class="flex items-center gap-1 border-b-2 border-brand-100 pb-2">
                <span class="text-2xl font-extrabold text-slate-400">$</span>
                <input type="number" name="amount" min="1" step="0.01" required x-model="amount"
                       class="flex-1 text-4xl font-extrabold text-slate-800 bg-transparent outline-none w-full" placeholder="0">
            </div>
            <div class="flex flex-wrap gap-2 mt-3">
                @foreach ($suggested as $s)
                    <button type="button" @click="amount = '{{ $s }}'"
                            class="tap px-4 py-2 rounded-full text-sm font-bold border-2 transition"
                            :class="amount == '{{ $s }}' ? 'bg-brand-600 border-brand-600 text-white' : 'bg-white border-slate-200 text-slate-600'">
                        ${{ $s }}
                    </button>
                @endforeach
            </div>
            @error('amount') <p class="text-xs text-rose-500 mt-2 font-medium">{{ $message }}</p> @enderror
        </x-mobile.card>

        {{-- Fund --}}
        <x-mobile.card title="Fund">
            <select name="donation_category_id" class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm bg-white outline-none focus:border-brand-500">
                <option value="">General — where most needed</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </x-mobile.card>

        {{-- Method --}}
        <x-mobile.card title="Payment method">
            <div class="grid grid-cols-2 gap-2" x-data="{ method: 'card' }">
                @foreach (['card' => 'Card', 'cash' => 'Cash', 'bank' => 'Bank', 'online' => 'Online'] as $val => $lbl)
                    <label class="tap cursor-pointer">
                        <input type="radio" name="method" value="{{ $val }}" class="hidden" x-model="method" @if($val==='card') checked @endif>
                        <span class="block text-center text-sm font-bold rounded-xl border-2 py-2.5"
                              :class="method === '{{ $val }}' ? 'border-brand-600 bg-brand-50 text-brand-700' : 'border-slate-200 text-slate-500'">{{ $lbl }}</span>
                    </label>
                @endforeach
            </div>
        </x-mobile.card>

        <button type="submit"
                class="tap w-full rounded-2xl bg-gradient-to-r from-brand-600 to-brand-700 text-white font-extrabold py-4 shadow-lg shadow-brand-600/30 flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
            Donate <span x-text="'$' + (parseFloat(amount||0)).toFixed(2)"></span>
        </button>
        <p class="text-center text-xs text-slate-400">Your gift is recorded against your account.</p>
    </form>
@endsection
