<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockResource\Pages;
use App\Filament\Admin\Clusters\ScienceLab\ScienceLab;
use App\Models\ScienceLab\ScienceLabItemDefinition;
use App\Models\ScienceLab\ScienceLabStock;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ScienceLabStockResource extends Resource
{
    protected static ?string $model = ScienceLabStock::class;

    protected static ?string $modelLabel = 'Lab Stock';

    protected static ?string $pluralModelLabel = 'Lab Stock';

    protected static ?string $cluster = ScienceLab::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cube-transparent';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Inventory Item')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('item_definition_id')
                            ->label('Item Definition')
                            ->relationship('itemDefinition', 'name_en')
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->required()
                            ->afterStateUpdated(static function ($state, callable $set): void {
                                $set('item_type_context', self::resolveItemType($state));
                            })
                            ->afterStateHydrated(static function ($state, callable $set): void {
                                $set('item_type_context', self::resolveItemType($state));
                            }),
                        Forms\Components\Hidden::make('item_type_context')
                            ->dehydrated(false),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'available' => 'Available',
                                'in_use' => 'In Use',
                                'under_repair' => 'Under Repair',
                                'damaged' => 'Damaged',
                                'discarded' => 'Discarded',
                                'for_sale' => 'For Sale',
                            ])
                            ->required()
                            ->default('available'),
                        Forms\Components\DatePicker::make('purchase_date')
                            ->label('Purchase Date')
                            ->native(false)
                            ->closeOnDateSelection()
                            ->required(),
                        Forms\Components\DatePicker::make('expiry_date')
                            ->label('Expiry Date')
                            ->native(false)
                            ->closeOnDateSelection()
                            ->visible(fn (callable $get): bool => $get('item_type_context') === 'consumable')
                            ->nullable(),
                    ]),
                Components\Section::make('Stock Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('serial_or_asset_tag')
                            ->label('Serial / Asset Tag')
                            ->visible(fn (callable $get): bool => $get('item_type_context') === 'equipment')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('current_quantity')
                            ->label('Current Quantity')
                            ->visible(fn (callable $get): bool => $get('item_type_context') === 'consumable')
                            ->numeric()
                            ->minValue(0)
                            ->step('0.01')
                            ->suffix(fn (callable $get): ?string => self::resolveMeasurementSuffix($get('item_definition_id'))),
                        Forms\Components\TextInput::make('location_en')
                            ->label('Location (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_ta_uni')
                            ->label('Location (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_si_uni')
                            ->label('Location (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_ta_ttf')
                            ->label('Location (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_si_ttf')
                            ->label('Location (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Notes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('notes_en')
                            ->label('Notes (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_uni')
                            ->label('Notes (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_uni')
                            ->label('Notes (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_ttf')
                            ->label('Notes (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_ttf')
                            ->label('Notes (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('itemDefinition.name_en')
                    ->label('Item')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('itemDefinition.item_type')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'consumable' => 'info',
                        'equipment' => 'success',
                    ])
                    ->formatStateUsing(static fn (string $state): string => ucfirst($state)),
                TextColumn::make('current_quantity')
                    ->label('Quantity')
                    ->suffix(fn (?ScienceLabStock $record): ?string => $record?->itemDefinition?->measurement_unit_en)
                    ->toggleable()
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('serial_or_asset_tag')
                    ->label('Serial / Tag')
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(static fn (string $state): string => match ($state) {
                        'available' => 'success',
                        'in_use' => 'info',
                        'under_repair' => 'warning',
                        'damaged' => 'danger',
                        'discarded' => 'secondary',
                        'for_sale' => 'primary',
                        default => 'secondary',
                    })
                    ->formatStateUsing(static fn (string $state): string => Str::headline($state))
                    ->sortable(),
                IconColumn::make('expiry_date')
                    ->label('Expires')
                    ->visible(fn (?ScienceLabStock $record): bool => $record?->itemDefinition?->item_type === 'consumable')
                    ->boolean()
                    ->tooltip(fn (?ScienceLabStock $record): ?string => $record?->expiry_date?->format('Y-m-d'))
                    ->state(fn (?ScienceLabStock $record): bool => $record?->expiry_date !== null),
                TextColumn::make('location_en')
                    ->label('Location')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'available' => 'Available',
                        'in_use' => 'In Use',
                        'under_repair' => 'Under Repair',
                        'damaged' => 'Damaged',
                        'discarded' => 'Discarded',
                        'for_sale' => 'For Sale',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete stock record')
                    ->modalDescription('This will soft-delete the stock entry and its history remains in the transaction log.')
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
            'index' => Pages\ListScienceLabStocks::route('/'),
            'create' => Pages\CreateScienceLabStock::route('/create'),
            'edit' => Pages\EditScienceLabStock::route('/{record}/edit'),
        ];
    }

    private static function resolveItemType(?int $itemDefinitionId): ?string
    {
        if (! $itemDefinitionId) {
            return null;
        }

        return ScienceLabItemDefinition::query()
            ->whereKey($itemDefinitionId)
            ->value('item_type');
    }

    private static function resolveMeasurementSuffix(?int $itemDefinitionId): ?string
    {
        if (! $itemDefinitionId) {
            return null;
        }

        return ScienceLabItemDefinition::query()
            ->whereKey($itemDefinitionId)
            ->value('measurement_unit_en');
    }
}
