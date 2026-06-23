@props(['title' => null, 'icon' => null])

<section {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-100 shadow-sm shadow-slate-900/5 p-4']) }}>
    @if ($title)
        <div class="flex items-center gap-2 mb-3">
            @if ($icon)
                <span class="text-brand-600">{!! $icon !!}</span>
            @endif
            <h2 class="text-sm font-bold text-slate-700 tracking-tight">{{ $title }}</h2>
            @isset($action)
                <span class="ml-auto text-xs font-semibold text-brand-600">{{ $action }}</span>
            @endisset
        </div>
    @endif
    {{ $slot }}
</section>
