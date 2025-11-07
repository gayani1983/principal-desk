@php
    $icon = match($type ?? null) {
        'email' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'phone' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z',
        default => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'
    };
    $href = match($type ?? null) {
        'email' => 'mailto:' . $value,
        'phone' => 'tel:' . $value,
        default => '#'
    };
@endphp

<div class="flex items-center gap-2 py-1">
    <a href="{{ $href }}" class="inline-flex items-center gap-2 text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400 hover:underline">
        <span class="inline-flex items-center justify-center rounded-full bg-primary-100 w-7 h-7 shrink-0">
            <svg class="w-4 h-4 text-primary-600" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/>
            </svg>
        </span>
        <span class="font-medium break-all">{{ $value }}</span>
    </a>
    <button
        type="button"
        data-clipboard="{{ e($value) }}"
        onclick="const text=this.dataset.clipboard; const btn=this; const prev=btn.innerHTML; navigator.clipboard.writeText(text); btn.innerHTML='<span class=\'inline-flex items-center justify-center rounded-full bg-green-100 size-7\'><svg class=\'size-4 text-green-600\' fill=\'currentColor\' viewBox=\'0 0 20 20\'><path fill-rule=\'evenodd\' d=\'M16.707 5.293a1 1 0 00-1.414 0L9 11.586 6.707 9.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z\' clip-rule=\'evenodd\'/></svg></span>'; setTimeout(()=>{btn.innerHTML=prev},1500);"
        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition"
        title="Copy to clipboard"
        aria-label="Copy {{ $type ?? 'value' }} to clipboard"
    >
        <span class="inline-flex items-center justify-center rounded-full bg-gray-100 w-7 h-7 shrink-0">
            <svg class="w-4 h-4 text-gray-600" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
        </span>
    </button>
</div>
