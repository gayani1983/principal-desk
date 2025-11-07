<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationField;
use App\Models\Seqi\EvaluationStandard;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EvaluationStandardResource extends Resource
{
    protected static ?string $model = EvaluationStandard::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Standards';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Parent Field')
                ->columns(1)
                ->schema([
                    Forms\Components\Select::make('evaluation_field_id')
                        ->label('Evaluation Field')
                        ->relationship('field', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (EvaluationField $record): string {
                            return sprintf('%d - %s', $record->field_number, $record->name_en);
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
                Tables\Columns\TextColumn::make('field.field_number')
                    ->label('Field #')
                    ->sortable()
                    ->formatStateUsing(static function ($state, EvaluationStandard $record): string {
                        $field = $record->field;

                        return $field ? sprintf('%d - %s', $field->field_number, $field->name_en) : '—';
                    }),
                Tables\Columns\TextColumn::make('description_en')
                    ->label('Description (EN)')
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
                    ->before(static function (EvaluationStandard $record): void {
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
                                if ($record instanceof EvaluationStandard) {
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
            'index' => Pages\ListEvaluationStandards::route('/'),
            'create' => Pages\CreateEvaluationStandard::route('/create'),
            'edit' => Pages\EditEvaluationStandard::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Standard';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Standards';
    }
}
