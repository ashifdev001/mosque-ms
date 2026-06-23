@props(['icon' => '', 'title' => 'Nothing here yet', 'text' => null])

<div class="text-center py-14 px-6">
    <span class="mx-auto grid place-items-center w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 mb-3">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
    </span>
    <p class="text-sm font-bold text-slate-600">{{ $title }}</p>
    @if ($text)<p class="text-xs text-slate-400 mt-1 max-w-[220px] mx-auto">{{ $text }}</p>@endif
</div>
