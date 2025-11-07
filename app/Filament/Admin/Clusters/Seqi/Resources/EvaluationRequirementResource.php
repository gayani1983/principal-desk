<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationRequirement;
use App\Models\Seqi\EvaluationStandard;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EvaluationRequirementResource extends Resource
{
    protected static ?string $model = EvaluationRequirement::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Requirements';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Parent Standard')
                ->columns(1)
                ->schema([
                    Forms\Components\Select::make('evaluation_standard_id')
                        ->label('Evaluation Standard')
                        ->relationship('standard', 'description_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (EvaluationStandard $record): string {
                            $field = $record->field;
                            $fieldTitle = $field ? sprintf('%d - %s', $field->field_number, $field->name_en) : 'Field —';

                            return $fieldTitle.' | '.Str::of((string) $record->description_en)->limit(80);
                        }),
                ]),
            Components\Section::make('Description')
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
                Tables\Columns\TextColumn::make('standard.field.field_number')
                    ->label('Field #')
                    ->sortable()
                    ->formatStateUsing(static function ($state, EvaluationRequirement $record): string {
                        $standard = $record->standard;
                        $field = $standard?->field;

                        if ($field) {
                            return sprintf('%d - %s', $field->field_number, $field->name_en);
                        }

                        return '—';
                    }),
                Tables\Columns\TextColumn::make('standard.description_en')
                    ->label('Standard')
                    ->limit(60)
                    ->searchable(),
                Tables\Columns\TextColumn::make('description_en')
                    ->label('Requirement (EN)')
                    ->limit(80)
                    ->searchable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (EvaluationRequirement $record): void {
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
                                if ($record instanceof EvaluationRequirement) {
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
            'index' => Pages\ListEvaluationRequirements::route('/'),
            'create' => Pages\CreateEvaluationRequirement::route('/create'),
            'edit' => Pages\EditEvaluationRequirement::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Requirement';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Requirements';
    }
}
