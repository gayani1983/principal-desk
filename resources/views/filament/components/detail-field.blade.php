@props(['label' => '', 'value' => '—'])

<div class="flex flex-col gap-1">
    <span class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
        {{ $label }}
    </span>
    <span class="text-sm font-semibold text-gray-900 dark:text-gray-100">
        {{ $value }}
    </span>
</div>
