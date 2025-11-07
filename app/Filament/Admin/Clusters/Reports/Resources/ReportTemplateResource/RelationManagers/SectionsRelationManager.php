<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'sections';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('section_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50),
                        Forms\Components\Select::make('section_type')
                            ->label('Type')
                            ->options([
                                'header' => 'Header',
                                'footer' => 'Footer',
                                'watermark' => 'Watermark',
                                'cover' => 'Cover',
                                'appendix' => 'Appendix',
                                'custom' => 'Custom',
                            ])
                            ->required()
                            ->native(false),
                    ]),
                Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_ta')
                            ->label('Name (TA)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_si')
                            ->label('Name (SI)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(200),
                    ]),
                Forms\Components\Textarea::make('content_html')
                    ->label('Content HTML')
                    ->rows(6),
                Forms\Components\TextInput::make('view_path')
                    ->label('Partial View Path')
                    ->maxLength(255),
                Forms\Components\TextInput::make('order_no')
                    ->label('Order')
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
                Forms\Components\Textarea::make('options_json')
                    ->label('Options JSON')
                    ->rows(4),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('section_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('section_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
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
