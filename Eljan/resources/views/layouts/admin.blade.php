<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - HMS Platform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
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
</head>
<body class="bg-jack-grey">
    @include('components.navbar')
    
    <div class="flex">
        @include('components.sidebar-admin')
        
        <main class="flex-1 ml-64 mt-16">
            @yield('content')
        </main>
    </div>
</body>
</html>