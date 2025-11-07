<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource\Pages;
use App\Models\Admin\AdminClassAllocation;
use App\Models\Admin\AdminEvent;
use App\Models\Admin\AdminResourceAllocation;
use App\Models\MasterClub;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminResourceAllocationResource extends Resource
{
    protected static ?string $model = AdminResourceAllocation::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Resource Allocations';

    protected static ?int $navigationSort = 11;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Allocation Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('resource_id')
                            ->label('Resource')
                            ->relationship('resource', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(static fn (callable $set) => $set('allocated_to_id', null)),
                        Forms\Components\Select::make('allocated_to_type')
                            ->label('Allocated To')
                            ->options([
                                'class' => 'Class',
                                'staff' => 'Staff',
                                'club' => 'Club',
                                'event' => 'Event',
                            ])
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(static fn (callable $set) => $set('allocated_to_id', null)),
                        Forms\Components\Select::make('allocated_to_id')
                            ->label('Target')
                            ->required()
                            ->searchable()
                            ->options(function (callable $get): array {
                                $type = $get('allocated_to_type');
                                $year = $get('academic_year_id');

                                return match ($type) {
                                    'class' => AdminClassAllocation::query()
                                        ->when($year, static fn ($query, $yearId) => $query->where('academic_year_id', $yearId))
                                        ->orderBy('class_name')
                                        ->get()
                                        ->mapWithKeys(
                                            static function ($class): array {
                                                $name = $class->class_name ?: ($class->class_code ?? 'Class');
                                                $code = $class->class_code ? ' ('.$class->class_code.')' : '';

                                                return [
                                                    $class->id => $name.$code,
                                                ];
                                            }
                                        )
                                        ->toArray(),
                                    'staff' => MasterStaff::query()
                                        ->orderBy('first_name_en')
                                        ->get()
                                        ->mapWithKeys(
                                            static fn ($staff): array => [
                                                $staff->id => trim(($staff->first_name_en ?? '').' '.($staff->last_name_en ?? '')) ?: ($staff->emp_no ?? 'Staff #'.$staff->id),
                                            ]
                                        )
                                        ->toArray(),
                                    'club' => MasterClub::query()
                                        ->orderBy('name_en')
                                        ->pluck('name_en', 'id')
                                        ->toArray(),
                                    'event' => AdminEvent::query()
                                        ->when($year, static fn ($query, $yearId) => $query->where('academic_year_id', $yearId))
                                        ->orderByDesc('event_date')
                                        ->get()
                                        ->mapWithKeys(
                                            static function ($event): array {
                                                $date = $event->event_date ? $event->event_date->format('Y-m-d') : null;
                                                $title = $event->title ?? 'Event';

                                                return [
                                                    $event->id => $date ? sprintf('%s (%s)', $title, $date) : $title,
                                                ];
                                            }
                                        )
                                        ->toArray(),
                                    default => [],
                                };
                            }),
                        Forms\Components\DatePicker::make('allocated_from')
                            ->label('From Date')
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->closeOnDateSelection(),
                        Forms\Components\DatePicker::make('allocated_to')
                            ->label('To Date')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->closeOnDateSelection()
                            ->nullable()
                            ->rule('after_or_equal:allocated_from'),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'allocated' => 'Allocated',
                                'returned' => 'Returned',
                                'overdue' => 'Overdue',
                            ])
                            ->default('allocated')
                            ->native(false),
                        Forms\Components\Textarea::make('purpose')
                            ->label('Purpose')
                            ->rows(4)
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('resource.name_en')
                    ->label('Resource')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('allocated_to_type')
                    ->label('Type')
                    ->formatStateUsing(static fn (string $state): string => ucfirst($state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('allocated_to_id')
                    ->label('Allocated To')
                    ->formatStateUsing(static fn (AdminResourceAllocation $record): string => $record->allocationLabel() ?? 'Unknown')
                    ->wrap(),
                Tables\Columns\TextColumn::make('allocated_from')
                    ->label('From')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('allocated_to')
                    ->label('To')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'allocated' => 'info',
                        'returned' => 'success',
                        'overdue' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('resource_id')
                    ->label('Resource')
                    ->relationship('resource', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('allocated_to_type')
                    ->label('Type')
                    ->options([
                        'class' => 'Class',
                        'staff' => 'Staff',
                        'club' => 'Club',
                        'event' => 'Event',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'allocated' => 'Allocated',
                        'returned' => 'Returned',
                        'overdue' => 'Overdue',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete resource allocation')
                    ->modalDescription('This will remove the resource allocation record.')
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
            'index' => Pages\ListAdminResourceAllocations::route('/'),
            'create' => Pages\CreateAdminResourceAllocation::route('/create'),
            'view' => Pages\ViewAdminResourceAllocation::route('/{record}'),
            'edit' => Pages\EditAdminResourceAllocation::route('/{record}/edit'),
        ];
    }
}
