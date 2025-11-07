<x-filament-panels::page>
    <div class="grid gap-6 xl:grid-cols-12">
        <div class="xl:col-span-5 space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Schema Explorer</h2>
                    <span class="text-sm text-gray-500">{{ count($schemaOverview) }} tables</span>
                </div>
                <p class="mt-3 text-sm text-gray-600 dark:text-gray-300">
                    Use the <strong>Add</strong> buttons to push columns into the active layout. Blocks within the designer remain fully draggable for quick reordering.
                </p>
                <div class="mt-4 space-y-4 max-h-[32rem] overflow-y-auto pr-2">
                    @foreach ($schemaOverview as $table)
                        <div class="rounded-lg border border-gray-100 p-4 dark:border-gray-800">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ $table['name'] }}</h3>
                                    <p class="text-xs text-gray-500">{{ $table['label'] }}</p>
                                </div>
                                <span class="rounded bg-sky-100 px-2 py-0.5 text-xs font-semibold text-sky-600 dark:bg-sky-400/10 dark:text-sky-300">{{ $table['type'] }}</span>
                            </div>
                            <dl class="mt-3 space-y-1">
                                @foreach ($table['columns'] as $column)
                                    <div class="flex items-center gap-3">
                                        <div class="flex flex-1 items-center justify-between gap-3">
                                            <dt class="flex items-center gap-2 text-sm text-gray-800 dark:text-gray-200">
                                                <span class="font-medium">{{ $column['name'] }}</span>
                                                @if ($column['is_primary'])
                                                    <span class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-emerald-600 dark:bg-emerald-400/10 dark:text-emerald-300">PK</span>
                                                @endif
                                                @if ($column['is_foreign_key'])
                                                    <span class="rounded bg-amber-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-amber-600 dark:bg-amber-400/10 dark:text-amber-300">FK</span>
                                                @endif
                                            </dt>
                                            <dd class="text-xs text-gray-500 dark:text-gray-400">{{ $column['type'] }}</dd>
                                        </div>
                                        <button
                                            type="button"
                                            wire:click="addColumnFromSchema('{{ $table['name'] }}', '{{ $column['name'] }}')"
                                            class="flex-shrink-0 rounded-full border border-sky-200 bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-600 transition hover:bg-sky-100 dark:border-sky-400/30 dark:bg-sky-400/10 dark:text-sky-300 dark:hover:bg-sky-400/20"
                                        >
                                            Add
                                        </button>
                                    </div>
                                @endforeach
                            </dl>
                            @if (! empty($table['foreign_keys']))
                                <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                    <p class="font-semibold text-gray-600 dark:text-gray-300">References:</p>
                                    <ul class="mt-1 space-y-1">
                                        @foreach ($table['foreign_keys'] as $fk)
                                            <li>{{ $fk['column'] }} → {{ $fk['referenced_table'] }}.{{ $fk['referenced_column'] }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (! empty($table['referenced_by']))
                                <div class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                                    <p class="font-semibold text-gray-600 dark:text-gray-300">Referenced by:</p>
                                    <ul class="mt-1 space-y-1">
                                        @foreach ($table['referenced_by'] as $fk)
                                            <li>{{ $fk['table'] }}.{{ $fk['column'] }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Designer Output</h2>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                    Copy or download the generated layout JSON to persist your design alongside report definitions, seeders, or custom automation.
                </p>
                <pre class="mt-4 max-h-64 overflow-y-auto rounded-lg bg-gray-900 p-4 text-xs text-emerald-200">{{ $this->layoutJson }}</pre>
            </div>
        </div>

        <div class="xl:col-span-7 space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                {{ $this->form }}
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Tips</h2>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-gray-600 dark:text-gray-300">
                    <li>Use the <strong>Load Definition</strong> action to bootstrap a layout from an existing report and fine-tune columns, filters, or copy blocks.</li>
                    <li>Drag-and-drop blocks or repeater rows to control ordering. Each table block can describe filters and formats to guide developers implementing data sources.</li>
                    <li>Import JSON exported from another environment to maintain parity between staging and production design presets.</li>
                </ul>
            </div>
        </div>
    </div>
</x-filament-panels::page>
