<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - HMS Platform')</title>
    {{-- Google Fonts ──────────────────────────────────────────────
    DM Sans → primary body font
    Cormorant Garamond → display/heading font
    Playfair Display → serif accent font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
                        '9999': '9999',
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }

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

        html {
            font-size: 90%;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--bg);
            color: var(--text-primary);
        }
    </style>
    <script>
        window.submitAjax = function (config) {
            const { url, method = 'POST', data = null, onSuccess = null, onError = null, confirmText = null, confirmType = 'warning' } = config;

            const execute = () => {
                let body = data;
                if (data && !(data instanceof FormData)) {
                    body = new FormData();
                    for (const key in data) body.append(key, data[key]);
                }

                fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: body
                })
                    .then(async response => {
                        const result = await response.json();
                        if (!response.ok) {
                            // Handle validation errors or server errors
                            let message = result.message || 'Something went wrong';
                            if (result.errors) {
                                message = Object.values(result.errors).flat().join(' ');
                            }
                            throw new Error(message);
                        }
                        return result;
                    })
                    .then(result => {
                        window.dispatchEvent(new CustomEvent('notify', {
                            detail: { message: result.message || 'Success!', type: 'success' }
                        }));
                        if (onSuccess) onSuccess(result);
                    })
                    .catch(err => {
                        window.dispatchEvent(new CustomEvent('notify', {
                            detail: { message: err.message || 'Something went wrong', type: 'error' }
                        }));
                        if (onError) onError(err);
                    });
            };

            if (confirmText) {
                window.dispatchEvent(new CustomEvent('confirm', {
                    detail: {
                        title: 'Are you sure?',
                        message: confirmText,
                        type: confirmType,
                        onConfirm: execute
                    }
                }));
            } else {
                execute();
            }
        };
    </script>
    <style>
        .no-transition * {
            transition: none !important;
        }

        html.sidebar-closed aside,
        html.sidebar-collapsed aside {
            width: 5rem !important;
        }

        html:not(.sidebar-collapsed) .logo-icon-only { 
            display: none !important; 
        }
        html.sidebar-collapsed .logo-full-only { 
            display: none !important; 
        }
        html.sidebar-collapsed .sidebar-expanded-only {
            display: none !important;
        }
    </style>
    <script>
        if (localStorage.getItem('sidebarExpanded') === 'false') {
            document.documentElement.classList.add('sidebar-closed');
        }
    </script>
    <script>
        (function(){
            try {
                if (localStorage.getItem('sidebarExpanded') === 'false') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch(e) {}
        })();
    </script>
</head>

<body class="bg-theme-bg overflow-hidden font-body no-transition"
    x-data="{ expanded: localStorage.getItem('sidebarExpanded') !== 'false' }"
    x-init="
        $watch('expanded', value =>{
            localStorage.setItem('sidebarExpanded', value);
            document.documentElement.classList.toggle('sidebar-collapsed', !value);
        });
        $el.classList.remove('no-transition');
        document.documentElement.classList.remove('sidebar-closed')
    "
    @toggle-sidebar.window="expanded = !expanded">
    <div class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        @include('components.sidebar-admin')

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0 relative">
            {{-- Navbar --}}
            @include('components.navbar')

            {{-- Content area --}}
            <main class="flex-1 overflow-y-auto relative z-10 transition-all duration-300">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
    @include('components.confirm-modal')
    @include('components.return-modal')
    @include('components.toast')
    @stack('modals')
</body>

</html>