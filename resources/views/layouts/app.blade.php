<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HMS Platform')</title>
    <link rel="icon" type="image" href="/images/hive_favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    {{-- Google Fonts ──────────────────────────────────────────────
         DM Sans → primary body font
         Cormorant Garamond → display/heading font
         Playfair Display → serif accent font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['DM Sans', 'ui-sans-serif', 'system-ui'],
                        display: ['Cormorant Garamond', 'Georgia', 'serif'],
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                    },
                    colors: {
                        'crimson': '#DC143C',
                        'amber': '#FFC107',
                        'amber-dark': '#F59E0B',
                        'charcoal': '#1a1a1a',
                        'theme-bg': '#FFFEF9',
                        'theme-surface': '#FFFFFF',
                        'theme-border': '#F5E6C3',
                        'theme-text-primary': '#1a1a1a',
                        'theme-text-secondary': '#5C4A1F',
                        'theme-text-muted': '#8B7355',
                        'theme-accent-bg': '#FFF3DC',
                        'theme-accent-subtle': '#FFF9E6',
                        'theme-accent-text': '#D97706',
                    },
                    backgroundImage: {
                        'header-gradient': 'linear-gradient(135deg, #FFF9E6 0%, #FFF5D6 100%)',
                        'accent-gradient': 'linear-gradient(135deg, #FFC107 0%, #FFB300 100%)',
                    },
                    boxShadow: {
                        'btn-primary': '0 2px 8px rgba(255, 193, 7, 0.25)',
                        'btn-primary-hover': '0 4px 12px rgba(255, 193, 7, 0.35)',
                    },
                    zIndex: {
                        '100': '100',
                        '9999': '9999',
                        '10000': '10000',
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        :root {
            --bg: #FFFEF9;
            --surface: #FFFFFF;
            --border: #F5E6C3;
            --text-primary: #1a1a1a;
            --text-secondary: #5C4A1F;
            --text-muted: #8B7355;
            --accent: #FFC107;
            --accent-dark: #F59E0B;
            --accent-gradient: linear-gradient(135deg, #FFC107 0%, #FFB300 100%);
        }
        html { }
        body { 
            font-family: 'DM Sans', sans-serif; 
            background-color: var(--bg);
            color: var(--text-primary);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-theme-bg">
    @yield('content')
    @include('components.toast')
    @stack('scripts')
</body>
</html>
