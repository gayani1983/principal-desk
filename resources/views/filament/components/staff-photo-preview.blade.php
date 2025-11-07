<div class="flex flex-col items-center justify-center p-4 space-y-2">
    @php
        // Support both contexts: either a $record variable or a callable $getRecord()
        $rec = $record ?? ((isset($getRecord) && is_callable($getRecord)) ? $getRecord() : null);
    // Allow caller to control size: xs, sm, md, lg, xl (defaults to sm for a compact UI)
    $size = $size ?? 'sm';
        $sizes = [
            'xs' => ['wh' => 'w-16 h-16', 'ring' => 'ring-1', 'border' => 'border-2', 'text' => 'text-xl'],
            'sm' => ['wh' => 'w-24 h-24', 'ring' => 'ring-2', 'border' => 'border-2', 'text' => 'text-2xl'],
            'md' => ['wh' => 'w-28 h-28', 'ring' => 'ring-2', 'border' => 'border-2', 'text' => 'text-3xl'],
            'lg' => ['wh' => 'w-36 h-36', 'ring' => 'ring-2', 'border' => 'border-2', 'text' => 'text-4xl'],
            'xl' => ['wh' => 'w-48 h-48', 'ring' => 'ring-4', 'border' => 'border-4', 'text' => 'text-5xl'],
        ];
        $conf = $sizes[$size] ?? $sizes['md'];

        $photoUrl = null;
        if ($rec && $rec->photo_url) {
            // Check if it's already a full URL
            if (str_starts_with($rec->photo_url, 'http')) {
                $photoUrl = $rec->photo_url;
            } else {
                // It's a storage path
                $photoUrl = asset('storage/' . $rec->photo_url);
            }
        }

    $fullName = $rec ? trim(($rec->first_name_en ?? '') . ' ' . ($rec->last_name_en ?? '')) : '';
    $firstInitial = strtoupper(substr($rec && isset($rec->first_name_en) ? $rec->first_name_en : 'U', 0, 1));
    $lastInitial = strtoupper(substr($rec && isset($rec->last_name_en) ? $rec->last_name_en : 'N', 0, 1));
        $fallbackUrl = 'https://ui-avatars.com/api/?name=' . urlencode($fullName) . '&size=200&background=0D8ABC&color=fff';
    @endphp

    @if($photoUrl)
        <img
            src="{{ $photoUrl }}"
            alt="Staff Photo"
            class="{{ $conf['wh'] }} rounded-full object-cover shadow-2xl {{ $conf['border'] }} border-primary-500 {{ $conf['ring'] }} ring-primary-100"
            onerror="this.onerror=null; this.src='{{ $fallbackUrl }}';"
        />
    @else
        <div class="{{ $conf['wh'] }} rounded-full flex items-center justify-center text-white {{ $conf['text'] }} font-bold shadow-2xl {{ $conf['ring'] }} ring-primary-100"
             style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            {{ $firstInitial . $lastInitial }}
        </div>
        <div class="text-xs text-gray-500">No photo uploaded</div>
    @endif
</div>
