<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources;

use App\Filament\Admin\Clusters\ComputerLab\ComputerLab;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceTypeResource\Pages;
use App\Models\Lab\LabDeviceType;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class LabDeviceTypeResource extends Resource
{
    protected static ?string $model = LabDeviceType::class;

    protected static ?string $modelLabel = 'Device Type';

    protected static ?string $pluralModelLabel = 'Device Types';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $cluster = ComputerLab::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Type Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(150)
                            ->unique(table: 'lab_device_types', column: 'name_en', ignoreRecord: true),
                        Forms\Components\TextInput::make('name_ta_uni')
                            ->label('Name (TA Unicode)')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('name_si_uni')
                            ->label('Name (SI Unicode)')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(150),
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
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('devices_count')
                    ->counts('devices')
                    ->label('Devices')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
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
                    ->modalHeading('Delete device type')
                    ->modalDescription('This will remove the type and unassign it from devices.')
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
            'index' => Pages\ListLabDeviceTypes::route('/'),
            'create' => Pages\CreateLabDeviceType::route('/create'),
            'edit' => Pages\EditLabDeviceType::route('/{record}/edit'),
        ];
    }
}
