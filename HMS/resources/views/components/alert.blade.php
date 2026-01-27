@props(['type' => 'info', 'message'])

@php
    $classes = [
        'success' => 'bg-green-50 border-green-200 text-green-800',
        'error' => 'bg-red-50 border-red-200 text-red-800',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-800',
        'info' => 'bg-blue-50 border-blue-200 text-blue-800',
    ];
    
    $icons = [
        'success' => '✓',
        'error' => '✕',
        'warning' => '⚠',
        'info' => 'ℹ',
    ];
@endphp

<div class="border rounded-lg p-4 {{ $classes[$type] ?? $classes['info'] }}">
    <div class="flex items-start">
        <span class="text-lg mr-3">{{ $icons[$type] ?? $icons['info'] }}</span>
        <div class="flex-1">
            <p class="text-sm font-medium">{{ $message }}</p>
            {{ $slot }}
        </div>
    </div>
</div>