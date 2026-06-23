@extends('mobile.layouts.base')

@section('body')
    <div class="min-h-full flex flex-col max-w-md mx-auto w-full bg-slate-50 relative">
        @yield('header')

        <main class="flex-1 w-full px-4 pb-28 @yield('main_pt', 'pt-4') rise">
            @if (session('flash'))
                <div class="mb-4 flex items-start gap-3 rounded-2xl bg-brand-50 border border-brand-200 px-4 py-3 text-sm text-brand-800 shadow-sm">
                    <svg class="w-5 h-5 mt-0.5 shrink-0 text-brand-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    <span>{{ session('flash') }}</span>
                </div>
            @endif

            @yield('content')
        </main>

        @include('mobile.partials.nav', ['persona' => $persona ?? 'member'])
    </div>
@endsection
