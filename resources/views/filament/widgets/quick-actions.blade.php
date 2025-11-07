<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Quick Actions</h2>
                <p class="mt-1 text-sm text-slate-600">Jump straight into common master data tasks.</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($shortcuts as $shortcut)
                <a href="{{ $shortcut['url'] }}"
                   class="group relative flex w-full items-start gap-4 overflow-hidden rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white to-slate-50/50 p-5 shadow-sm transition-all duration-300 hover:border-rose-300 hover:shadow-lg hover:-translate-y-1">
                    <!-- Accent line -->
                    <div class="absolute left-0 top-0 h-full w-1 bg-gradient-to-b from-rose-400 to-rose-600 opacity-0 transition-opacity group-hover:opacity-100"></div>

                    <!-- Icon -->
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-rose-100 to-pink-100 text-rose-600 shadow-sm transition-all duration-300 group-hover:scale-110 group-hover:shadow-md group-hover:from-rose-500 group-hover:to-pink-500 group-hover:text-white">
                        <x-filament::icon :icon="$shortcut['icon']" class="h-6 w-6" />
                    </div>

                    <!-- Content -->
                    <div class="flex-1 space-y-2">
                        <h3 class="text-base font-bold text-slate-900 transition-colors group-hover:text-rose-600 leading-tight">
                            {{ $shortcut['label'] }}
                        </h3>
                        <p class="text-sm leading-loose text-slate-600">
                            {{ $shortcut['description'] }}
                        </p>
                    </div>

                    <!-- Arrow indicator -->
                    <div class="absolute bottom-4 right-4 opacity-0 transition-all duration-300 group-hover:opacity-100 group-hover:translate-x-1">
                        <svg class="h-5 w-5 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
