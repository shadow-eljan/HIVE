<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - HMS Platform')</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        html { font-size: 81%; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-jack-grey" x-data="{ sidebarMinimized: localStorage.getItem('sidebarMinimized') === 'true' }" x-init="$watch('sidebarMinimized', value => localStorage.setItem('sidebarMinimized', value))">
    @include('components.navbar')
    
    <div class="flex">
        @include('components.sidebar-admin')
        
        <main class="flex-1 mt-16 transition-all duration-300 min-w-0" :class="sidebarMinimized ? 'ml-20' : 'ml-64'">
            @yield('content')
        </main>
    </div>
    @stack('scripts')
    @include('components.confirm-modal')
    @include('components.toast')
</body>
</html>