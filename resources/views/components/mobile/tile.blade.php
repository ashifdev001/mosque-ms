@props([
    'href' => '#',
    'label' => '',
    'sub' => null,
    'icon' => '',
    'tone' => 'brand', // brand|amber|sky|rose|violet
])

@php
    $tones = [
        'brand'  => 'from-brand-500 to-brand-600',
        'amber'  => 'from-amber-400 to-orange-500',
        'sky'    => 'from-sky-400 to-blue-500',
        'rose'   => 'from-rose-400 to-pink-500',
        'violet' => 'from-violet-400 to-purple-500',
    ];
    $grad = $tones[$tone] ?? $tones['brand'];
@endphp

<a href="{{ $href }}" wire:navigate
   class="tap flex flex-col gap-2 rounded-2xl bg-white border border-slate-100 p-3.5 shadow-sm shadow-slate-900/5">
    <span class="grid place-items-center w-11 h-11 rounded-xl bg-gradient-to-br {{ $grad }} text-white shadow-md shadow-slate-900/10">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
        </svg>
    </span>
    <span class="leading-tight">
        <span class="block text-sm font-bold text-slate-800">{{ $label }}</span>
        @if ($sub)<span class="block text-[11px] text-slate-400 font-medium">{{ $sub }}</span>@endif
    </span>
</a>
