<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HMS Platform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'ui-sans-serif', 'system-ui'],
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
        html { font-size: 90%; }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-jack-grey">
    @yield('content')
    @include('components.toast')
</body>
</html>
