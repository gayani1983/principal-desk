<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ColumnsRelationManager extends RelationManager
{
    protected static string $relationship = 'columns';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\TextInput::make('field_key')
                    ->label('Field Key')
                    ->required()
                    ->maxLength(150),
                Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('label_en')
                            ->label('Label (EN)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('label_ta')
                            ->label('Label (TA)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('label_si')
                            ->label('Label (SI)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('label_ta_ttf')
                            ->label('Label (TA TTF)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('label_si_ttf')
                            ->label('Label (SI TTF)')
                            ->maxLength(200),
                    ]),
                Forms\Components\Toggle::make('visible')
                    ->label('Visible')
                    ->default(true),
                Forms\Components\TextInput::make('order_no')
                    ->label('Order')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('width_mm')
                    ->label('Width (mm)')
                    ->numeric()
                    ->nullable()
                    ->step(0.01),
                Forms\Components\Select::make('align')
                    ->label('Alignment')
                    ->options([
                        'left' => 'Left',
                        'center' => 'Center',
                        'right' => 'Right',
                    ])
                    ->default('left')
                    ->native(false),
                Forms\Components\Select::make('format')
                    ->label('Format')
                    ->options([
                        'text' => 'Text',
                        'number' => 'Number',
                        'date' => 'Date',
                        'datetime' => 'Date & Time',
                        'currency' => 'Currency',
                        'boolean' => 'Boolean',
                        'html' => 'HTML',
                    ])
                    ->default('text')
                    ->native(false),
                Forms\Components\Textarea::make('options_json')
                    ->label('Options JSON')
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
                Tables\Columns\TextColumn::make('label_en')
                    ->label('Label (EN)')
                    ->wrap()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('format')
                    ->label('Format')
                    ->badge()
                    ->sortable(),
                Tables\Columns\IconColumn::make('visible')
                    ->label('Visible')
                    ->boolean(),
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
