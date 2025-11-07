@php
    $raw = (string) ($status ?? '');
    $normalized = strtolower(trim($raw));
    $isActive = in_array($normalized, ['active', '1', 'true', 'yes', 'enabled'], true);

    $color = $isActive
        ? 'bg-success-100 text-success-700 dark:bg-success-500/20 dark:text-success-400'
        : 'bg-danger-100 text-danger-700 dark:bg-danger-500/20 dark:text-danger-400';

    // Size mapping: controls padding, text size, and icon size
    $size = $size ?? 'sm';
    $sizes = [
        'xs' => ['badge' => 'px-2 py-0.5 text-xs', 'icon' => 'w-3 h-3', 'wh' => 12],
        'sm' => ['badge' => 'px-3 py-1 text-sm',   'icon' => 'w-4 h-4', 'wh' => 16],
        'md' => ['badge' => 'px-3.5 py-1.5 text-sm','icon' => 'w-5 h-5', 'wh' => 20],
        'lg' => ['badge' => 'px-4 py-2 text-base',  'icon' => 'w-5 h-5', 'wh' => 20],
    ];
    $conf = $sizes[$size] ?? $sizes['sm'];
@endphp

<span class="inline-flex items-center gap-1 rounded-md font-medium {{ $color }} {{ $conf['badge'] }}">
    @if($isActive)
        <svg class="{{ $conf['icon'] }}" width="{{ $conf['wh'] }}" height="{{ $conf['wh'] }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
    @else
        <svg class="{{ $conf['icon'] }}" width="{{ $conf['wh'] }}" height="{{ $conf['wh'] }}" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
        </svg>
    @endif
    {{ ucfirst($normalized ?: 'unknown') }}
</span>
