<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationField;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EvaluationFieldResource extends Resource
{
    protected static ?string $model = EvaluationField::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-group';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Fields';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Field Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('field_number')
                        ->required()
                        ->numeric()
                        ->minValue(1)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('name_en')
                        ->label('Name (EN)')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_si')
                        ->label('Name (SI)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_ta')
                        ->label('Name (TA)')
                        ->maxLength(191),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('field_number')
                    ->label('Field #')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_si')
                    ->label('Name (SI)')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('name_ta')
                    ->label('Name (TA)')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (EvaluationField $record): void {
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
                                if ($record instanceof EvaluationField) {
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
            'index' => Pages\ListEvaluationFields::route('/'),
            'create' => Pages\CreateEvaluationField::route('/create'),
            'edit' => Pages\EditEvaluationField::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Field';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Fields';
    }
}
