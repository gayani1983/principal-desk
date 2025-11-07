<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource\Pages;
use App\Filament\Admin\Clusters\ScienceLab\ScienceLab;
use App\Models\ScienceLab\ScienceLabItemDefinition;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ScienceLabItemDefinitionResource extends Resource
{
    protected static ?string $model = ScienceLabItemDefinition::class;

    protected static ?string $modelLabel = 'Lab Item Definition';

    protected static ?string $pluralModelLabel = 'Lab Item Definitions';

    protected static ?string $cluster = ScienceLab::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Classification')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('item_type')
                            ->label('Item Type')
                            ->options([
                                'consumable' => 'Consumable',
                                'equipment' => 'Equipment',
                            ])
                            ->required()
                            ->reactive()
                            ->default('consumable'),
                        Forms\Components\Toggle::make('is_perishable')
                            ->label('Perishable')
                            ->helperText('Enable for chemicals or materials with expiry dates.')
                            ->default(false),
                        Forms\Components\TextInput::make('low_stock_threshold')
                            ->label('Low Stock Threshold')
                            ->numeric()
                            ->minValue(0)
                            ->step('0.01')
                            ->suffix(fn (callable $get): ?string => self::resolveMeasurementUnit($get)),
                    ]),
                Components\Section::make('Item Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(191)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('name_ta_uni')
                            ->label('Name (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_uni')
                            ->label('Name (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Measurement Units')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('measurement_unit_en')
                            ->label('Unit (EN)')
                            ->required()
                            ->maxLength(50),
                        Forms\Components\TextInput::make('measurement_unit_ta_uni')
                            ->label('Unit (TA Unicode)')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('measurement_unit_si_uni')
                            ->label('Unit (SI Unicode)')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('measurement_unit_ta_ttf')
                            ->label('Unit (TA TTF)')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('measurement_unit_si_ttf')
                            ->label('Unit (SI TTF)')
                            ->maxLength(50),
                    ]),
                Components\Section::make('Descriptions')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_ta_uni')
                            ->label('Description (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_si_uni')
                            ->label('Description (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_ta_ttf')
                            ->label('Description (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_si_ttf')
                            ->label('Description (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name_en')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('item_type')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'consumable' => 'info',
                        'equipment' => 'success',
                    ])
                    ->sortable()
                    ->formatStateUsing(static fn (string $state): string => ucfirst($state)),
                IconColumn::make('is_perishable')
                    ->label('Perishable')
                    ->boolean(),
                TextColumn::make('low_stock_threshold')
                    ->label('Low Stock Threshold')
                    ->sortable()
                    ->toggleable()
                    ->suffix(fn ($record): ?string => $record->measurement_unit_en),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('name_en')
            ->filters([])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete item definition')
                    ->modalDescription('This will remove the catalog entry and detach dependent stock records.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListScienceLabItemDefinitions::route('/'),
            'create' => Pages\CreateScienceLabItemDefinition::route('/create'),
            'edit' => Pages\EditScienceLabItemDefinition::route('/{record}/edit'),
        ];
    }

    private static function resolveMeasurementUnit(callable $get): ?string
    {
        $unit = $get('measurement_unit_en');

        return $unit ?: null;
    }
}
