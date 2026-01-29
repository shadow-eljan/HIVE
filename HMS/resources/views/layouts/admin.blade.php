<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - HMS Platform')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'crimson': '#DC142C',
                        'amber': '#FFC007',
                        'charcoal': '#333333',
                        'jack-grey': '#EFEFEF',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        html { font-size: 90%; }
        body { font-family: 'Inter', sans-serif; }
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
    @include('components.toast')
</body>
</html>