@props([
    'title',
    'subtitle' => null,
    'back' => null,
])

<header {{ $attributes->merge(['class' => 'relative overflow-hidden bg-gradient-to-br from-brand-600 via-brand-600 to-brand-800 text-white px-4 pt-12 pb-6 safe-top rounded-b-[28px] shadow-lg shadow-brand-900/20']) }}>
    {{-- decorative crescent / pattern --}}
    <svg class="absolute -right-6 -top-4 w-40 h-40 text-white/10" fill="currentColor" viewBox="0 0 100 100">
        <path d="M50 5a45 45 0 1 0 32 76A37 37 0 1 1 50 5z"/>
    </svg>
    <div class="absolute -left-10 bottom-0 w-32 h-32 rounded-full bg-white/5"></div>

    <div class="relative flex items-center gap-3">
        @if ($back)
            <a href="{{ $back }}" wire:navigate class="tap -ml-1 grid place-items-center w-9 h-9 rounded-full bg-white/15">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
            </a>
        @endif
        <div class="min-w-0">
            <h1 class="text-xl font-extrabold leading-tight truncate">{{ $title }}</h1>
            @if ($subtitle)
                <p class="text-brand-50/80 text-[13px] font-medium truncate">{{ $subtitle }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="ml-auto">{{ $actions }}</div>
        @endisset
    </div>

    {{ $slot }}
</header>
