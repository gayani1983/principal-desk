<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SortsRelationManager extends RelationManager
{
    protected static string $relationship = 'sorts';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('field_key')
                    ->label('Field Key')
                    ->required()
                    ->maxLength(150),
                Forms\Components\Select::make('direction')
                    ->label('Direction')
                    ->options([
                        'asc' => 'Ascending',
                        'desc' => 'Descending',
                    ])
                    ->default('asc')
                    ->native(false),
                Forms\Components\TextInput::make('order_no')
                    ->label('Order')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('field_key')
                    ->label('Field')
                    ->wrap()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('direction')
                    ->label('Direction')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_no')
                    ->label('Order')
                    ->sortable(),
            ])
            ->defaultSort('order_no')
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\ViewAction::make(),
            ]);
    }
}
