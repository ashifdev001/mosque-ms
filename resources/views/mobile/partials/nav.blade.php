@php
    $icons = [
        'home'    => 'M2.25 12 11.2 3.04a1.13 1.13 0 0 1 1.6 0L21.75 12M4.5 9.75v9.75a.75.75 0 0 0 .75.75H9.75v-6h4.5v6h4.5a.75.75 0 0 0 .75-.75V9.75',
        'prayer'  => 'M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-3.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z',
        'donate'  => 'M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z',
        'events'  => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5',
        'me'      => 'M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'manage'  => 'M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085',
        'admin'   => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21',
    ];

    $tabs = match ($persona ?? 'member') {
        'super' => [
            ['Overview', 'admin', route('mobile.admin'), request()->routeIs('mobile.admin')],
        ],
        'staff' => [
            ['Home', 'home', route('mobile.home'), request()->routeIs('mobile.home')],
            ['Prayer', 'prayer', route('mobile.prayer-times'), request()->routeIs('mobile.prayer-times')],
            ['Manage', 'manage', route('mobile.staff'), request()->routeIs('mobile.staff*')],
            ['Events', 'events', route('mobile.events'), request()->routeIs('mobile.events') || request()->routeIs('mobile.announcements')],
            ['Me', 'me', route('mobile.me'), request()->routeIs('mobile.me')],
        ],
        default => [
            ['Home', 'home', route('mobile.home'), request()->routeIs('mobile.home')],
            ['Prayer', 'prayer', route('mobile.prayer-times'), request()->routeIs('mobile.prayer-times')],
            ['Give', 'donate', route('mobile.donate'), request()->routeIs('mobile.donate')],
            ['Events', 'events', route('mobile.events'), request()->routeIs('mobile.events') || request()->routeIs('mobile.announcements')],
            ['Me', 'me', route('mobile.me'), request()->routeIs('mobile.me')],
        ],
    };
@endphp

<nav class="fixed bottom-0 inset-x-0 z-30 max-w-md mx-auto safe-bottom">
    <div class="mx-3 mb-3 rounded-2xl bg-white/90 backdrop-blur border border-slate-200 shadow-lg shadow-slate-900/5
                grid grid-cols-{{ count($tabs) }} px-1 py-1.5">
        @foreach ($tabs as [$label, $icon, $url, $active])
            <a href="{{ $url }}" wire:navigate
               class="tap flex flex-col items-center gap-0.5 py-1.5 rounded-xl
                      {{ $active ? 'text-brand-600' : 'text-slate-400' }}">
                <span class="flex items-center justify-center {{ $active ? 'bg-brand-50' : '' }} w-11 h-7 rounded-full">
                    <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="{{ $active ? '2.2' : '1.8' }}" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$icon] }}"/>
                    </svg>
                </span>
                <span class="text-[10.5px] font-semibold tracking-tight">{{ $label }}</span>
            </a>
        @endforeach
    </div>
</nav>
