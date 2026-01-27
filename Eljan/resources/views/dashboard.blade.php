@extends('layouts.app')

@section('title', 'Dashboard - HMS Platform')

@section('content')
<div class="min-h-screen flex items-center justify-center">
    <div class="text-center">
        <h1 class="text-4xl font-bold text-charcoal mb-4">HMS Platform</h1>
        <p class="text-gray-600 mb-8">Redirecting to your dashboard...</p>
        
        @auth
            @if(auth()->user()->isAdmin())
                <script>window.location.href = "{{ route('admin.dashboard') }}";</script>
                <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Click here if not redirected</a>
            @else
                <script>window.location.href = "{{ route('user.dashboard') }}";</script>
                <a href="{{ route('user.dashboard') }}" class="text-blue-600 hover:underline">Click here if not redirected</a>
            @endif
        @else
            <script>window.location.href = "{{ route('welcome') }}";</script>
            <a href="{{ route('welcome') }}" class="text-blue-600 hover:underline">Click here if not redirected</a>
        @endauth
    </div>
</div>
@endsection