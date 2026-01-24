<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'HMS') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-slate-800 font-sans antialiased">
    <div class="relative min-h-screen flex flex-col justify-center overflow-hidden bg-gray-50 py-6 sm:py-12">
        <div class="absolute inset-0 bg-[url('https://play.tailwindcss.com/img/grid.svg')] bg-center [mask-image:linear-gradient(180deg,white,rgba(255,255,255,0))]"></div>
        <div class="relative bg-white px-6 pt-10 pb-8 shadow-xl ring-1 ring-gray-900/5 sm:mx-auto sm:max-w-lg sm:rounded-lg sm:px-10">
            <div class="mx-auto max-w-md">
                <div class="flex items-center space-x-3">
                    <h1 class="text-2xl font-bold text-indigo-600">HMS</h1>
                </div>
                <div class="divide-y divide-gray-300/50">
                    <div class="space-y-6 py-8 text-base leading-7 text-gray-600">
                        <p class="text-xl font-medium text-gray-900">Welcome to the Hostel Management System</p>
                        <p>Manage your stay, book resources, and connect with the community easily.</p>
                        
                        <div class="grid grid-cols-1 gap-4 pt-4">
                            @auth
                                <a href="{{ route('member.books.index') }}" class="group block rounded-lg bg-gray-50 p-6 hover:bg-gray-100 border border-gray-100 transition-colors">
                                    <h3 class="font-semibold text-gray-900 group-hover:text-indigo-600">Browse Books &rarr;</h3>
                                    <p class="mt-2 text-sm text-gray-500">Check out the library and borrow books.</p>
                                </a>
                                <a href="{{ route('member.seats.index') }}" class="group block rounded-lg bg-gray-50 p-6 hover:bg-gray-100 border border-gray-100 transition-colors">
                                    <h3 class="font-semibold text-gray-900 group-hover:text-indigo-600">Book a Seat &rarr;</h3>
                                    <p class="mt-2 text-sm text-gray-500">Reserve a spot in the coworking area.</p>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="flex items-center justify-center rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors">
                                    Log in to Continue
                                </a>
                                <p class="text-center text-xs text-gray-500 mt-2">Authentication required to access features.</p>
                            @endauth
                        </div>
                    </div>
                    <div class="pt-8 text-base font-semibold leading-7">
                        <p class="text-gray-900">Need help?</p>
                        <a href="#" class="text-indigo-600 hover:text-indigo-500 hover:underline">Contact Support &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
