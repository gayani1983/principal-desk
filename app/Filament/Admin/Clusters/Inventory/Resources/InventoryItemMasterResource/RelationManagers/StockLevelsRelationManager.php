<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource\RelationManagers;

use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;

class StockLevelsRelationManager extends RelationManager
{
    protected static string $relationship = 'stockLevels';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Stock Information')
                ->columns(2)
                ->schema([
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

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('section.name_en')
                    ->label('Section')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('current_quantity')
                    ->label('Quantity')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('reorder_level')
                    ->label('Reorder Level')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Updated')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('needs_reorder')
                    ->label('Needs Reorder')
                    ->query(fn ($query) => $query->whereColumn('current_quantity', '<=', 'reorder_level')),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
