<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterResourceResource\Pages;
use App\Models\MasterResource;
use Filament\Actions;
use Filament\Components\Section;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MasterResourceResource extends Resource
{
    protected static ?string $model = MasterResource::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Resource';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-building-library';

    protected static ?int $navigationSort = 9;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Resource Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('resource_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('school_id')
                            ->label('School')
                            ->relationship('school', 'name_en')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('type')
                            ->options([
                                'room' => 'Room',
                                'lab' => 'Lab',
                                'hall' => 'Hall',
                                'equipment' => 'Equipment',
                                'vehicle' => 'Vehicle',
                                'other' => 'Other',
                            ])
                            ->default('room')
                            ->native(false),
                        Forms\Components\TextInput::make('capacity')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10000)
                            ->nullable(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'maintenance' => 'Maintenance',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                    ]),
                Section::make('Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta')
                            ->label('Name (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si')
                            ->label('Name (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(191),
                    ]),
                Section::make('Locations')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('location_en')
                            ->label('Location (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_ta')
                            ->label('Location (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_si')
                            ->label('Location (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_ta_ttf')
                            ->label('Location (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_si_ttf')
                            ->label('Location (SI TTF)')
                            ->maxLength(191),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('resource_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('school.name_en')
                    ->label('School')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('capacity')
                    ->label('Capacity')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'maintenance' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Type')
                    ->options([
                        'room' => 'Room',
                        'lab' => 'Lab',
                        'hall' => 'Hall',
                        'equipment' => 'Equipment',
                        'vehicle' => 'Vehicle',
                        'other' => 'Other',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'maintenance' => 'Maintenance',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete resource')
                    ->modalDescription('This will soft-delete the record.')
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
            'index' => Pages\ListMasterResources::route('/'),
            'create' => Pages\CreateMasterResource::route('/create'),
            'view' => Pages\ViewMasterResource::route('/{record}'),
            'edit' => Pages\EditMasterResource::route('/{record}/edit'),
        ];
    }
}
