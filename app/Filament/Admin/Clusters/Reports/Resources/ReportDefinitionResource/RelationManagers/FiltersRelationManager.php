<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class FiltersRelationManager extends RelationManager
{
    protected static string $relationship = 'filters';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('field_key')
                    ->label('Field Key')
                    ->required()
                    ->maxLength(150),
                Forms\Components\Select::make('operator')
                    ->label('Operator')
                    ->options([
                        '=' => '=',
                        '!=' => '!=',
                        '>' => '>',
                        '>=' => '>=',
                        '<' => '<',
                        '<=' => '<=',
                        'between' => 'Between',
                        'in' => 'In',
                        'not_in' => 'Not In',
                        'like' => 'Like',
                        'ilike' => 'iLike',
                        'starts_with' => 'Starts With',
                        'ends_with' => 'Ends With',
                        'is_null' => 'Is Null',
                        'is_not_null' => 'Is Not Null',
                    ])
                    ->required()
                    ->native(false),
                Forms\Components\TextInput::make('logic_group')
                    ->label('Logic Group')
                    ->maxLength(50),
                Forms\Components\TextInput::make('order_no')
                    ->label('Order')
                    ->numeric()
                    ->default(0),
                Forms\Components\Textarea::make('value_json')
                    ->label('Value JSON')
                    ->rows(4),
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
                Tables\Columns\TextColumn::make('operator')
                    ->label('Operator')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('logic_group')
                    ->label('Group')
                    ->sortable()
                    ->toggleable(),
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
