<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources;

use App\Filament\Admin\Clusters\ComputerLab\ComputerLab;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceStatusLogResource\Pages;
use App\Models\Lab\LabDevice;
use App\Models\Lab\LabDeviceStatusLog;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LabDeviceStatusLogResource extends Resource
{
    protected static ?string $model = LabDeviceStatusLog::class;

    protected static ?string $modelLabel = 'Device Status Log';

    protected static ?string $pluralModelLabel = 'Device Status Logs';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clock';

    protected static ?string $cluster = ComputerLab::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Status Update')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('device_id')
                            ->label('Device')
                            ->relationship('device', 'device_tag_id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (LabDevice $record): string => static::formatDeviceLabel($record)),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'working' => 'Working',
                                'not_working' => 'Not Working',
                                'in_repair' => 'In Repair',
                            ])
                            ->required(),
                        Forms\Components\Select::make('reported_by_staff_id')
                            ->label('Reported By')
                            ->relationship('reportedBy', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn (MasterStaff $record): string => trim(Arr::join([
                                $record->emp_no,
                                $record->first_name_en,
                                $record->last_name_en,
                            ], ' '))),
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
                    ->toggleable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reportedBy')
                    ->label('Reported By')
                    ->getStateUsing(fn (LabDeviceStatusLog $record): ?string => optional($record->reportedBy)->first_name_en ? trim(Arr::join([
                        $record->reportedBy?->emp_no,
                        $record->reportedBy?->first_name_en,
                        $record->reportedBy?->last_name_en,
                    ], ' ')) : null)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Logged At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'working' => 'Working',
                        'not_working' => 'Not Working',
                        'in_repair' => 'In Repair',
                    ]),
                Tables\Filters\SelectFilter::make('device_id')
                    ->label('Device')
                    ->relationship('device', 'device_tag_id'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete status log')
                    ->modalDescription('This will remove the historical record and related repair details.')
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
            'index' => Pages\ListLabDeviceStatusLogs::route('/'),
            'create' => Pages\CreateLabDeviceStatusLog::route('/create'),
            'edit' => Pages\EditLabDeviceStatusLog::route('/{record}/edit'),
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
