@extends('mobile.layouts.app')
@section('title', 'Post Announcement')
@section('main_pt', 'pt-0')

@section('header')
    <x-mobile.header title="New announcement" subtitle="Share news with the congregation" :back="route('mobile.staff')" />
@endsection

@section('content')
    <form method="POST" action="{{ route('mobile.staff.announcement.store') }}" class="-mt-10 rise space-y-4">
        @csrf
        <x-mobile.card>
            <label class="block text-xs font-bold text-slate-500 mb-1.5">Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required maxlength="255"
                   class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none focus:border-brand-500"
                   placeholder="e.g. Ramadan timetable released">
            @error('title') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror

            <label class="block text-xs font-bold text-slate-500 mb-1.5 mt-4">Message</label>
            <textarea name="body" rows="6" required
                      class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm outline-none focus:border-brand-500"
                      placeholder="Write your announcement…">{{ old('body') }}</textarea>
            @error('body') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror

            <label class="flex items-center gap-2.5 mt-4 text-sm text-slate-600 font-medium">
                <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                <span class="flex items-center gap-1.5"><svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 24 24"><path d="M11.4 1.6a2 2 0 0 1 2.8 0l8.2 8.2a2 2 0 0 1-2 3.3l-3-.7-3.2 3.2.5 3.7a1 1 0 0 1-1.7.9l-3.9-3.9-4.6 4.6a1 1 0 0 1-1.4-1.4l4.6-4.6L1.6 14a1 1 0 0 1 .9-1.7l3.7.5L9.4 9.6l-.7-3a2 2 0 0 1 .5-1.9z"/></svg>Pin to top</span>
            </label>
        </x-mobile.card>

        <button type="submit" class="tap w-full rounded-2xl bg-gradient-to-r from-brand-600 to-brand-700 text-white font-extrabold py-4 shadow-lg shadow-brand-600/30">
            Publish announcement
        </button>
    </form>
@endsection
