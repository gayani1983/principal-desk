<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources;

use App\Filament\Admin\Clusters\Inventory\Inventory as InventoryCluster;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryStockLevelResource\Pages;
use App\Models\Inventory\InventoryStockLevel;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class InventoryStockLevelResource extends Resource
{
    protected static ?string $model = InventoryStockLevel::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar';

    public static function getCluster(): ?string
    {
        return InventoryCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Stock Levels';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Inventory Stock Level')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('item_master_id')
                        ->label('Item')
                        ->relationship('item', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\Select::make('section_id')
                        ->label('Section')
                        ->relationship('section', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\TextInput::make('current_quantity')
                        ->label('Current Quantity')
                        ->numeric()
                        ->minValue(0)
                        ->required(),
                    Forms\Components\TextInput::make('reorder_level')
                        ->label('Reorder Level')
                        ->numeric()
                        ->minValue(0)
                        ->nullable(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item.item_code')
                    ->label('Item Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('item.name_en')
                    ->label('Item')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('section.name_en')
                    ->label('Section')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('current_quantity')
                    ->label('Quantity')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('reorder_level')
                    ->label('Reorder Level')
                    ->numeric(2)
                    ->sortable(),
            ])
            ->defaultSort('item.item_code')
            ->filters([
                Tables\Filters\Filter::make('needs_reorder')
                    ->label('Needs Reorder')
                    ->query(fn ($query) => $query
                        ->whereNotNull('reorder_level')
                        ->whereColumn('current_quantity', '<=', 'reorder_level')),
                Tables\Filters\SelectFilter::make('section_id')
                    ->label('Section')
                    ->relationship('section', 'name_en'),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInventoryStockLevels::route('/'),
            'create' => Pages\CreateInventoryStockLevel::route('/create'),
            'edit' => Pages\EditInventoryStockLevel::route('/{record}/edit'),
        ];
    }
}
