<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources;

use App\Filament\Admin\Clusters\ComputerLab\ComputerLab;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabRepairLogResource\Pages;
use App\Models\Lab\LabDevice;
use App\Models\Lab\LabDeviceStatusLog;
use App\Models\Lab\LabRepairLog;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LabRepairLogResource extends Resource
{
    protected static ?string $model = LabRepairLog::class;

    protected static ?string $modelLabel = 'Repair Log';

    protected static ?string $pluralModelLabel = 'Repair Logs';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $cluster = ComputerLab::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Repair Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('status_log_id')
                            ->label('Status Log')
                            ->relationship('statusLog', 'id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (LabDeviceStatusLog $record): string => sprintf('%s · %s',
                                $record->created_at?->format('Y-m-d H:i') ?? 'Log',
                                $record->device ? static::formatDeviceLabel($record->device) : 'Device'
                            )),
                        Forms\Components\Select::make('device_id')
                            ->label('Device')
                            ->relationship('device', 'device_tag_id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (LabDevice $record): string => static::formatDeviceLabel($record)),
                        Forms\Components\TextInput::make('sent_to_vendor_en')
                            ->label('Vendor (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('sent_to_vendor_ta_uni')
                            ->label('Vendor (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('sent_to_vendor_si_uni')
                            ->label('Vendor (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('sent_to_vendor_ta_ttf')
                            ->label('Vendor (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('sent_to_vendor_si_ttf')
                            ->label('Vendor (SI TTF)')
                            ->maxLength(191),
                        Forms\Components\DatePicker::make('sent_date')
                            ->label('Sent Date')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->required(),
                        Forms\Components\DatePicker::make('expected_return_date')
                            ->label('Expected Return')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->nullable(),
                        Forms\Components\DatePicker::make('actual_return_date')
                            ->label('Actual Return')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->nullable(),
                        Forms\Components\TextInput::make('repair_cost')
                            ->label('Repair Cost')
                            ->numeric()
                            ->rule('decimal:0,2')
                            ->nullable(),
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
                Tables\Columns\TextColumn::make('device.device_tag_id')
                    ->label('Device')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('device.type.name_en')
                    ->label('Type')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('sent_to_vendor_en')
                    ->label('Vendor')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('sent_date')
                    ->label('Sent')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('actual_return_date')
                    ->label('Returned')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('repair_cost')
                    ->label('Cost')
                    ->money('LKR')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Logged')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('sent_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('device_id')
                    ->label('Device')
                    ->relationship('device', 'device_tag_id'),
                Tables\Filters\TernaryFilter::make('returned')
                    ->label('Return Status')
                    ->trueLabel('Returned')
                    ->falseLabel('Awaiting return')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('actual_return_date'),
                        false: fn ($query) => $query->whereNull('actual_return_date'),
                        blank: fn ($query) => $query,
                    ),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete repair log')
                    ->modalDescription('This will remove the repair record and associated notes.')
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
            'index' => Pages\ListLabRepairLogs::route('/'),
            'create' => Pages\CreateLabRepairLog::route('/create'),
            'edit' => Pages\EditLabRepairLog::route('/{record}/edit'),
        ];
    }

    protected static function formatDeviceLabel(LabDevice $device): string
    {
        return trim(Arr::join([
            $device->device_tag_id,
            $device->type?->name_en,
            $device->model_name_en,
        ], ' · '));
    }
}
