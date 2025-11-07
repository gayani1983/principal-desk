<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources;

use App\Filament\Admin\Clusters\Inventory\Inventory as InventoryCluster;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource\Pages;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource\RelationManagers\StockLevelsRelationManager;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource\RelationManagers\TransactionsRelationManager;
use App\Models\Inventory\InventoryItemMaster;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class InventoryItemMasterResource extends Resource
{
    protected static ?string $model = InventoryItemMaster::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function getCluster(): ?string
    {
        return InventoryCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Items';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Item Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('inventory_item_category_id')
                        ->label('Category')
                        ->relationship('category', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\TextInput::make('item_code')
                        ->label('Item Code')
                        ->required()
                        ->maxLength(100)
                        ->unique(
                            table: 'inventory_item_masters',
                            column: 'item_code',
                            ignorable: fn (?InventoryItemMaster $record) => $record
                        ),
                    Forms\Components\TextInput::make('name_en')
                        ->label('Name (English)')
                        ->required()
                        ->maxLength(191)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('unit_of_measure')
                        ->label('Unit of Measure')
                        ->maxLength(50),
                ]),
            Components\Section::make('Translations')
                ->columns(2)
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('name_ta_uni')
                        ->label('Name (Tamil - Unicode)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_si_uni')
                        ->label('Name (Sinhala - Unicode)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_ta_ttf')
                        ->label('Name (Tamil - TTF)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_si_ttf')
                        ->label('Name (Sinhala - TTF)')
                        ->maxLength(191),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category.name_en')
                    ->label('Category')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('item_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('unit_of_measure')
                    ->label('Unit')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('item_code')
            ->filters([
                Tables\Filters\SelectFilter::make('inventory_item_category_id')
                    ->label('Category')
                    ->relationship('category', 'name_en'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('category.name_en')
                            ->label('Category'),
                        InfolistComponents\TextEntry::make('item_code')
                            ->label('Item Code'),
                        InfolistComponents\TextEntry::make('name_en')
                            ->label('Name (English)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('unit_of_measure')
                            ->label('Unit of Measure'),
                        InfolistComponents\TextEntry::make('name_ta_uni')
                            ->label('Name (Tamil - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_si_uni')
                            ->label('Name (Sinhala - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_ta_ttf')
                            ->label('Name (Tamil - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_si_ttf')
                            ->label('Name (Sinhala - TTF)')
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (InventoryItemMaster $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
                Actions\RestoreAction::make(),
                Actions\ForceDeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof InventoryItemMaster) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                    Actions\RestoreBulkAction::make(),
                    Actions\ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            StockLevelsRelationManager::class,
            TransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInventoryItemMasters::route('/'),
            'create' => Pages\CreateInventoryItemMaster::route('/create'),
            'edit' => Pages\EditInventoryItemMaster::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
