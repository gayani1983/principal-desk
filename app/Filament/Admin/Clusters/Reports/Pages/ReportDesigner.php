<?php

namespace App\Filament\Admin\Clusters\Reports\Pages;

use App\Filament\Admin\Clusters\Reports\Reports;
use App\Models\Report\ReportDefinition;
use App\Reports\Design\SchemaInspector;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section as FormSection;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\ActionSize;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use JsonException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportDesigner extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $cluster = Reports::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cube-transparent';

    protected static ?string $navigationLabel = 'Design';

    protected static ?string $title = 'Report Designer';

    protected string $view = 'filament.clusters.reports.pages.report-designer';

    public array $schemaOverview = [];

    public array $tableOptions = [];

    public array $columnOptions = [];

    public array $tableLabels = [];

    public array $columnCatalog = [];

    public ?array $designer = ['layout' => []];

    public function mount(SchemaInspector $inspector): void
    {
        $this->schemaOverview = $inspector->getSchemaOverview();

        $this->tableOptions = collect($this->schemaOverview)
            ->pluck('label', 'name')
            ->toArray();

        $this->tableLabels = $this->tableOptions;

        $this->columnOptions = collect($this->schemaOverview)
            ->mapWithKeys(function (array $table) {
                $options = collect($table['columns'] ?? [])
                    ->pluck('label', 'name')
                    ->map(fn ($label, $column) => sprintf('%s (%s)', $label, $column))
                    ->toArray();

                return [$table['name'] => $options];
            })
            ->toArray();

        $this->columnCatalog = collect($this->schemaOverview)
            ->flatMap(function (array $table) {
                return collect($table['columns'] ?? [])->mapWithKeys(function (array $column) use ($table) {
                    $key = $table['name'].'.'.$column['name'];
                    $label = $table['label'].' • '.$column['label'].' ('.$column['name'].')';

                    return [$key => $label];
                });
            })
            ->toArray();

        $this->form->fill($this->designer ?? ['layout' => []]);
    }

    protected function getForms(): array
    {
        return [
            'form' => $this->makeForm()
                ->schema($this->getFormSchema())
                ->statePath('designer'),
        ];
    }

    protected function getFormSchema(): array
    {
        return [
            FormSection::make('Layout')
                ->schema([
                    Forms\Components\Builder::make('layout')
                        ->label('Designer Blocks')
                        ->addActionLabel('Add block')
                        ->collapsible()
                        ->reorderable()
                        ->helperText('Drag blocks to reorder. Use the Schema Explorer "Add" buttons to append columns automatically.')
                        ->blocks([
                            Block::make('text')
                                ->label('Text Block')
                                ->icon('heroicon-o-pencil-square')
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Title')
                                        ->placeholder('Optional heading'),
                                    RichEditor::make('content')
                                        ->label('Content')
                                        ->toolbarButtons([
                                            'bold', 'italic', 'underline', 'strike', 'bulletList', 'orderedList',
                                            'link', 'blockquote', 'codeBlock', 'h2', 'h3', 'undo', 'redo',
                                        ])
                                        ->columnSpanFull(),
                                ]),
                            Block::make('table')
                                ->label('Table Block')
                                ->icon('heroicon-o-table-cells')
                                ->schema([
                                    TextInput::make('heading')
                                        ->label('Heading')
                                        ->default('Tabular Section'),
                                    Select::make('source_table')
                                        ->label('Source Table')
                                        ->options(fn () => $this->tableOptions)
                                        ->searchable()
                                        ->reactive()
                                        ->afterStateUpdated(fn (Set $set) => $set('columns', []))
                                        ->helperText('Select the primary table feeding this block.'),
                                    Repeater::make('columns')
                                        ->label('Columns')
                                        ->reorderable()
                                        ->columns(2)
                                        ->schema([
                                            Select::make('column')
                                                ->label('Column')
                                                ->searchable()
                                                ->options(function (Get $get) {
                                                    $options = $this->columnCatalog;
                                                    $value = $get('column');

                                                    if ($value && ! isset($options[$value])) {
                                                        $options[$value] = $value;
                                                    }

                                                    return $options;
                                                })
                                                ->reactive()
                                                ->afterStateUpdated(function (Set $set, Get $get, ?string $state) {
                                                    if (! $get('label') && $state) {
                                                        $set('label', Str::headline(Str::afterLast($state, '.')));
                                                    }
                                                })
                                                ->required(),
                                            TextInput::make('label')
                                                ->label('Display Label')
                                                ->placeholder('Automatic when left blank'),
                                            Select::make('format')
                                                ->label('Format')
                                                ->options([
                                                    'text' => 'Text',
                                                    'number' => 'Number',
                                                    'date' => 'Date',
                                                    'currency' => 'Currency',
                                                ])
                                                ->default('text'),
                                            TextInput::make('width')
                                                ->label('Width (mm)')
                                                ->numeric()
                                                ->minValue(0)
                                                ->maxValue(300),
                                        ]),
                                    Repeater::make('filters')
                                        ->label('Filters')
                                        ->collapsed()
                                        ->reorderable()
                                        ->schema([
                                            Select::make('field')
                                                ->label('Field')
                                                ->searchable()
                                                ->options(function (Get $get) {
                                                    $options = $this->columnCatalog;
                                                    $value = $get('field');

                                                    if ($value && ! isset($options[$value])) {
                                                        $options[$value] = $value;
                                                    }

                                                    return $options;
                                                }),
                                            Select::make('operator')
                                                ->label('Operator')
                                                ->options([
                                                    '=' => '=',
                                                    '!=' => '!=',
                                                    '>' => '>',
                                                    '>=' => '>=',
                                                    '<' => '<',
                                                    '<=' => '<=',
                                                    'in' => 'IN',
                                                    'like' => 'LIKE',
                                                ])
                                                ->default('='),
                                            TextInput::make('value')
                                                ->label('Value'),
                                        ])
                                        ->helperText('Optional filter hints that map to report parameters.'),
                                ]),
                            Block::make('metrics')
                                ->label('Metric Block')
                                ->icon('heroicon-o-chart-bar')
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Title')
                                        ->required(),
                                    Repeater::make('items')
                                        ->label('Metrics')
                                        ->reorderable()
                                        ->schema([
                                            TextInput::make('label')
                                                ->label('Label')
                                                ->required(),
                                            TextInput::make('value_expression')
                                                ->label('Value Expression')
                                                ->placeholder('e.g. sum(outputs_count)')
                                                ->required(),
                                            Textarea::make('description')
                                                ->label('Description')
                                                ->rows(2),
                                        ]),
                                ]),
                        ])
                        ->columnSpanFull(),
                ])
                ->columns(1),
        ];
    }

    /**
     * @return array<int, Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('loadDefinition')
                ->label('Load Definition')
                ->icon('heroicon-o-arrow-down-on-square-stack')
                ->size(ActionSize::Large)
                ->form([
                    Select::make('definition_id')
                        ->label('Report Definition')
                        ->options(fn () => ReportDefinition::query()
                            ->orderBy('name_en')
                            ->pluck('name_en', 'id')
                            ->toArray())
                        ->searchable()
                        ->required(),
                ])
                ->modalSubmitActionLabel('Load Layout')
                ->action(function (array $data) {
                    $definition = ReportDefinition::with(['columns', 'filters', 'template.sections'])
                        ->find($data['definition_id']);

                    if (! $definition) {
                        Notification::make()
                            ->title('Definition not found')
                            ->danger()
                            ->send();

                        return;
                    }

                    $layout = $this->buildLayoutFromDefinition($definition);

                    $this->designer['layout'] = $layout;

                    $this->form->fill($this->designer);

                    Notification::make()
                        ->title('Definition loaded into the designer')
                        ->success()
                        ->send();
                }),
            Actions\Action::make('importLayout')
                ->label('Import Layout JSON')
                ->icon('heroicon-o-arrow-up-tray')
                ->form([
                    Textarea::make('layout_json')
                        ->label('Layout JSON')
                        ->rows(12)
                        ->required(),
                ])
                ->modalSubmitActionLabel('Import')
                ->action(function (array $data) {
                    try {
                        $layout = json_decode($data['layout_json'], true, 512, JSON_THROW_ON_ERROR);

                        if (! is_array($layout)) {
                            throw new JsonException('Invalid layout payload.');
                        }

                        $this->designer['layout'] = $layout;
                        $this->form->fill($this->designer);

                        Notification::make()
                            ->title('Layout imported')
                            ->success()
                            ->send();
                    } catch (JsonException $exception) {
                        Notification::make()
                            ->title('Unable to parse layout JSON')
                            ->body($exception->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
            Actions\Action::make('exportLayout')
                ->label('Download Layout')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(function () {
                    $layout = $this->designer['layout'] ?? [];

                    return new StreamedResponse(function () use ($layout) {
                        echo json_encode($layout, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                    }, 200, [
                        'Content-Type' => 'application/json',
                        'Content-Disposition' => 'attachment; filename="report-designer-layout.json"',
                    ]);
                }),
        ];
    }

    public function getTableColumnLookup(string $table): array
    {
        return $this->columnOptions[$table] ?? [];
    }

    public function getLayoutJsonProperty(): string
    {
        $layout = $this->designer['layout'] ?? [];

        if ($layout instanceof Arrayable) {
            $layout = $layout->toArray();
        }

        return json_encode($layout, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) ?: '[]';
    }

    protected function buildLayoutFromDefinition(ReportDefinition $definition): array
    {
        $definition->loadMissing(['columns', 'filters', 'template.sections']);

        $blocks = [];

        if ($definition->template?->sections?->isNotEmpty()) {
            $headerContent = $definition->template->sections
                ->where('section_type', 'header')
                ->where('is_active', true)
                ->sortBy('order_no')
                ->map(fn ($section) => $section->content_html)
                ->filter()
                ->implode("\n\n");

            if ($headerContent) {
                $blocks[] = [
                    'type' => 'text',
                    'data' => [
                        'title' => 'Template Header',
                        'content' => $headerContent,
                    ],
                ];
            }
        }

        if ($definition->description_en) {
            $blocks[] = [
                'type' => 'text',
                'data' => [
                    'title' => 'Definition Description',
                    'content' => $definition->description_en,
                ],
            ];
        }

        if ($definition->columns->isNotEmpty()) {
            $blocks[] = [
                'type' => 'table',
                'data' => [
                    'heading' => $definition->name_en.' Columns',
                    'source_table' => null,
                    'columns' => $definition->columns
                        ->map(fn ($column) => [
                            'column' => $column->field_key,
                            'label' => $column->label_en ?? Str::headline($column->field_key),
                            'format' => $column->format ?? 'text',
                            'width' => $column->width_mm,
                        ])
                        ->values()
                        ->all(),
                    'filters' => $definition->filters
                        ->map(fn ($filter) => [
                            'field' => $filter->field_key,
                            'operator' => $filter->operator,
                            'value' => Arr::get($filter->value_json, 'default'),
                        ])
                        ->values()
                        ->all(),
                ],
            ];
        }

        return $blocks;
    }

    public function addColumnFromSchema(string $table, string $column): void
    {
        $table = trim($table);
        $column = trim($column);

        if ($table === '' || $column === '') {
            Notification::make()
                ->title('Unable to add column')
                ->body('Missing table or column reference.')
                ->danger()
                ->send();

            return;
        }

        $layout = $this->designer['layout'] ?? [];

        $tableBlockIndex = collect($layout)
            ->search(fn ($block) => ($block['type'] ?? null) === 'table' && ($block['data']['source_table'] ?? null) === $table);

        if ($tableBlockIndex === false) {
            $layout[] = [
                'type' => 'table',
                'data' => [
                    'heading' => ($this->tableLabels[$table] ?? Str::headline($table)).' Summary',
                    'source_table' => $table,
                    'columns' => [],
                    'filters' => [],
                ],
            ];

            $tableBlockIndex = count($layout) - 1;
        }

        $columnKey = $table.'.'.$column;
        $columnLabel = $this->columnCatalog[$columnKey] ?? Str::headline($column);

        $columns = $layout[$tableBlockIndex]['data']['columns'] ?? [];

        $alreadyExists = collect($columns)
            ->contains(fn ($item) => ($item['column'] ?? null) === $columnKey);

        if ($alreadyExists) {
            Notification::make()
                ->title('Column already added')
                ->body($columnLabel.' is already present in this table block.')
                ->warning()
                ->send();

            return;
        }

        $columns[] = [
            'column' => $columnKey,
            'label' => $columnLabel,
            'format' => 'text',
        ];

        $layout[$tableBlockIndex]['data']['columns'] = array_values($columns);

        $this->designer['layout'] = array_values($layout);
        $this->form->fill($this->designer);

        Notification::make()
            ->title('Column added to layout')
            ->body($columnLabel.' appended to the '.($this->tableLabels[$table] ?? Str::headline($table)).' block.')
            ->success()
            ->send();
    }
}
