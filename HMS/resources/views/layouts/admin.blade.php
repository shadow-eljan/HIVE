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
    <script>
        window.submitAjax = function(config) {
            const { url, method = 'POST', data = null, onSuccess = null, onError = null, confirmText = null } = config;
            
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
                window.dispatchEvent(new CustomEvent('open-confirm-modal', {
                    detail: {
                        title: 'Are you sure?',
                        message: confirmText,
                        onConfirm: execute
                    }
                }));
            } else {
                execute();
            }
        };
    </script>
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