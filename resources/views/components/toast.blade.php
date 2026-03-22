
<style>
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes progressBar {
        from {
            width: 100%;
        }
        to {
            width: 0%;
        }
    }

    .toast {
        animation: slideInRight 400ms ease-out forwards;
    }

    .toast.success .toast-content {
        background: linear-gradient(135deg, #1a5f3d 0%, rgba(15, 61, 37, 1) 100%);
    }

    .toast.error .toast-content {
        background: linear-gradient(135deg, #6d1f2a 0%, rgba(61, 15, 26, 1) 100%);
    }

    .toast.success .toast-progress {
        background: linear-gradient(90deg, #22c55e 0%, #16a34a 100%);
    }

    .toast.error .toast-progress {
        background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
    }

    .toast.removing {
        display: none;
    }

    .toast-progress {
        animation: progressBar 5s linear forwards;
    }
</style>

<template x-teleport="body">
    <div x-data="{
        toasts: [],
        addToast(message, type = 'success', title = 'Notification') {
            const id = Date.now();
            this.toasts.push({ id, message, type, title });
            setTimeout(() => this.removeToast(id), 5000);
        },
        removeToast(id) {
            const toast = document.getElementById(`toast-${id}`);
            if (toast) {
                toast.classList.add('removing');
            }
            setTimeout(() => {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }, 50);
        }
    }"
    @notify.window="addToast($event.detail.message, $event.detail.type, $event.detail.title || 'Notification')"
    x-init="
        @if(session('success')) addToast('{{ session('success') }}', 'success', 'Success'); @endif
        @if(session('error')) addToast('{{ session('error') }}', 'error', 'Error'); @endif
        @if($errors->any()) addToast('{{ $errors->first() }}', 'error', 'Error'); @endif
    "
    class="fixed top-8 right-8 z-[99999] flex flex-col gap-4 pointer-events-none"
    style="z-index: 99999;">
    
        <template x-for="toast in toasts" :key="toast.id">
            <div :id="`toast-${toast.id}`" :class="`toast ${toast.type}`" class="pointer-events-auto rounded overflow-hidden min-w-[350px] max-w-[450px] shadow-lg">
                <div class="toast-content px-5 py-5 flex items-center gap-4 relative min-h-16">
                    <div :class="toast.type === 'success' ? 'bg-green-500' : 'bg-red-500'" class="w-6 h-6 rounded-full flex items-center justify-center text-white font-bold text-sm leading-none shrink-0">
                        <span x-text="toast.type === 'success' ? '✓' : '!'"></span>
                    </div>
                    <div class="flex-1 text-white">
                        <div class="font-semibold text-base mb-1" x-text="toast.title"></div>
                        <div class="text-sm opacity-90" x-text="toast.message"></div>
                    </div>
                    <button @click="removeToast(toast.id)" class="text-white opacity-70 hover:opacity-100 transition-opacity flex items-center justify-center w-6 h-6 text-2xl leading-none shrink-0">
                        ×
                    </button>
                </div>
                <div class="toast-progress h-1 w-full"></div>
            </div>
        </template>
    </div>
</template>
