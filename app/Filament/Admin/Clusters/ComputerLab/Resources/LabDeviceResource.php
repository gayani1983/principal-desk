<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources;

use App\Filament\Admin\Clusters\ComputerLab\ComputerLab;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceResource\Pages;
use App\Models\Lab\LabDevice;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class LabDeviceResource extends Resource
{
    protected static ?string $model = LabDevice::class;

    protected static ?string $modelLabel = 'Lab Device';

    protected static ?string $pluralModelLabel = 'Lab Devices';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cpu-chip';

    protected static ?string $cluster = ComputerLab::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Device Identification')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('device_type_id')
                            ->label('Device Type')
                            ->relationship('type', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('device_tag_id')
                            ->label('Tag ID')
                            ->required()
                            ->maxLength(100)
                            ->unique(table: 'lab_devices', column: 'device_tag_id', ignoreRecord: true),
                        Forms\Components\TextInput::make('serial_number')
                            ->label('Serial Number')
                            ->maxLength(150)
                            ->unique(table: 'lab_devices', column: 'serial_number', ignoreRecord: true),
                        Forms\Components\DatePicker::make('purchase_date')
                            ->label('Purchase Date')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->nullable(),
                    ]),
                Components\Section::make('Model & Location')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('model_name_en')
                            ->label('Model (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('model_name_ta_uni')
                            ->label('Model (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('model_name_si_uni')
                            ->label('Model (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('model_name_ta_ttf')
                            ->label('Model (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('model_name_si_ttf')
                            ->label('Model (SI TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_en')
                            ->label('Location (EN)')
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
                Components\Section::make('Operational Status')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('current_status')
                            ->label('Status')
                            ->options([
                                'working' => 'Working',
                                'not_working' => 'Not Working',
                                'in_repair' => 'In Repair',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('specifications_en')
                            ->label('Specifications (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('specifications_ta_uni')
                            ->label('Specifications (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('specifications_si_uni')
                            ->label('Specifications (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('specifications_ta_ttf')
                            ->label('Specifications (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('specifications_si_ttf')
                            ->label('Specifications (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('device_tag_id')
                    ->label('Tag ID')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type.name_en')
                    ->label('Type')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('model_name_en')
                    ->label('Model')
                    ->toggleable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('location_en')
                    ->label('Location')
                    ->toggleable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('current_status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('purchase_date')
                    ->label('Purchased')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('device_tag_id')
            ->filters([
                Tables\Filters\SelectFilter::make('device_type_id')
                    ->label('Device Type')
                    ->relationship('type', 'name_en'),
                Tables\Filters\SelectFilter::make('current_status')
                    ->options([
                        'working' => 'Working',
                        'not_working' => 'Not Working',
                        'in_repair' => 'In Repair',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete device')
                    ->modalDescription('This will remove the device and related status history.')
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
            'index' => Pages\ListLabDevices::route('/'),
            'create' => Pages\CreateLabDevice::route('/create'),
            'edit' => Pages\EditLabDevice::route('/{record}/edit'),
        ];
    }
}
