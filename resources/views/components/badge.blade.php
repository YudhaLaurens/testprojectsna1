@props([
    'variant' => 'default',
    'size' => 'sm',
])

@php
    $baseClasses = 'inline-flex items-center font-medium rounded-full';
    
    $variantClasses = [
        'default' => 'bg-gray-100 text-gray-800',
        'success' => 'bg-green-100 text-green-800',
        'danger' => 'bg-red-100 text-red-800',
        'warning' => 'bg-amber-100 text-amber-800',
        'info' => 'bg-blue-100 text-blue-800',
        'active' => 'bg-green-100 text-green-800',
        'inactive' => 'bg-gray-100 text-gray-600',
        'suspended' => 'bg-red-100 text-red-800',
        'borrowed' => 'bg-blue-100 text-blue-800',
        'returned' => 'bg-green-100 text-green-800',
        'overdue' => 'bg-red-100 text-red-800',
        'paid' => 'bg-green-100 text-green-800',
        'unpaid' => 'bg-red-100 text-red-800',
        'waived' => 'bg-gray-100 text-gray-600',
        'pending' => 'bg-amber-100 text-amber-800',
        'ready' => 'bg-blue-100 text-blue-800',
        'collected' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-gray-100 text-gray-600',
        'expired' => 'bg-red-100 text-red-800',
    ];
    
    $sizeClasses = [
        'sm' => 'px-2.5 py-0.5 text-xs',
        'md' => 'px-3 py-1 text-xs',
        'lg' => 'px-3.5 py-1.5 text-sm',
    ];
    
    $classes = $baseClasses . ' ' . ($variantClasses[$variant] ?? $variantClasses['default']) . ' ' . ($sizeClasses[$size] ?? $sizeClasses['sm']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
