<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HMS') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 text-slate-800">
    <div class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <a href="{{ url('/') }}" class="text-2xl font-black tracking-tighter text-indigo-600 flex items-center gap-2">
                                <div class="w-8 h-8 bg-indigo-600 rounded-lg"></div>
                                HMS
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 sm:-my-px sm:ml-12 sm:flex">
                            <a href="{{ route('member.books.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('member.books.*') ? 'border-indigo-500 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }} text-sm font-semibold leading-5 transition duration-150 ease-in-out h-20">
                                Library
                            </a>
                            <a href="{{ route('member.seats.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('member.seats.*') ? 'border-indigo-500 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }} text-sm font-semibold leading-5 transition duration-150 ease-in-out h-20">
                                Workspace
                            </a>
                        </div>
                    </div>

                    <!-- Settings Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        @auth
                            <div class="ml-3 relative flex items-center gap-4">
                                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-slate-600 bg-slate-100 px-3 py-1 rounded-full hover:bg-slate-200 transition">Dashboard</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="text-sm font-bold text-red-500 hover:text-red-700 transition">Logout</button>
                                </form>
                            </div>
                        @else
                            <div class="flex items-center gap-4">
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Log in</a>
                                <a href="{{ route('login') }}" class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">Join Now</a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>
        
        <footer class="bg-slate-900 text-slate-400 py-12">
             <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 bg-indigo-500 rounded-md"></div>
                        <span class="text-xl font-bold text-white tracking-tighter">HMS</span>
                    </div>
                    <div class="flex gap-8 text-sm font-medium">
                        <a href="#" class="hover:text-white transition">About</a>
                        <a href="#" class="hover:text-white transition">Privacy</a>
                        <a href="#" class="hover:text-white transition">Contact</a>
                    </div>
                    <p class="text-sm">&copy; {{ date('Y') }} HMS. Crafted for excellence.</p>
                </div>
             </div>
        </footer>
    </div>
</body>
</html>
