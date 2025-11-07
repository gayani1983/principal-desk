@php
    $sizeClasses = match($size ?? 'normal') {
        'large' => 'text-2xl',
        'medium' => 'text-xl',
        'small' => 'text-sm',
        default => 'text-base'
    };

    $weightClasses = match($weight ?? 'normal') {
        'bold' => 'font-bold',
        'semibold' => 'font-semibold',
        'medium' => 'font-medium',
        default => 'font-normal'
    };
@endphp

<span class="{{ $sizeClasses }} {{ $weightClasses }} text-gray-900 dark:text-gray-100">
    {{ $value }}
</span>
