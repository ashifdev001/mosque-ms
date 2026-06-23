@extends('mobile.layouts.base')

@section('title', 'Sign in')

@section('body')
    <div class="min-h-full bg-gradient-to-b from-brand-700 via-brand-600 to-brand-800 text-white flex flex-col">
        {{ $slot }}
    </div>
@endsection
