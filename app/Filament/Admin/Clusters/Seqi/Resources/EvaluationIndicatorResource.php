<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationCriterion;
use App\Models\Seqi\EvaluationIndicator;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EvaluationIndicatorResource extends Resource
{
    protected static ?string $model = EvaluationIndicator::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-funnel';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Indicators';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Parent Criterion')
                ->columns(1)
                ->schema([
                    Forms\Components\Select::make('evaluation_criterion_id')
                        ->label('Evaluation Criterion')
                        ->relationship('criterion', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (EvaluationCriterion $record): string {
                            $requirement = $record->requirement;
                            $standard = $requirement?->standard;
                            $field = $standard?->field;

                            $parts = [];
                            if ($field) {
                                $parts[] = sprintf('Field %d', $field->field_number);
                            }
                            $parts[] = $record->criterion_code.' - '.$record->name_en;

                            return implode(' | ', array_filter($parts));
                        }),
                ]),
            Components\Section::make('Indicator Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('indicator_code')
                        ->label('Indicator Code')
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('max_marks')
                        ->label('Max Marks')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(6)
                        ->default(6),
                ]),
            Components\Section::make('Descriptions')
                ->columns(1)
                ->schema([
                    Forms\Components\RichEditor::make('description_en')
                        ->label('Description (EN)')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('description_si')
                        ->label('Description (SI)')
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('description_ta')
                        ->label('Description (TA)')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('criterion.criterion_code')
                    ->label('Criterion')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(static function ($state, EvaluationIndicator $record): string {
                        $criterion = $record->criterion;
                        if (! $criterion) {
                            return '—';
                        }

                        $parts = [$criterion->criterion_code, $criterion->name_en];

                        return implode(' - ', array_filter($parts));
                    }),
                Tables\Columns\TextColumn::make('indicator_code')
                    ->label('Indicator Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('description_en')
                    ->label('Description (EN)')
                    ->limit(80)
                    ->searchable(),
                Tables\Columns\TextColumn::make('max_marks')
                    ->label('Max Marks')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (EvaluationIndicator $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    }),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof EvaluationIndicator) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvaluationIndicators::route('/'),
            'create' => Pages\CreateEvaluationIndicator::route('/create'),
            'edit' => Pages\EditEvaluationIndicator::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Indicator';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Indicators';
    }
}
