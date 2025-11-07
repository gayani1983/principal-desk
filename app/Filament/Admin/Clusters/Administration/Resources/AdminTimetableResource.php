<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource\Pages;
use App\Models\Admin\AdminTimetable;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AdminTimetableResource extends Resource
{
    protected static ?string $model = AdminTimetable::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Timetables';

    protected static ?int $navigationSort = 13;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Context')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('version')
                            ->numeric()
                            ->minValue(1)
                            ->default(1)
                            ->required(),
                        Forms\Components\Select::make('week_day')
                            ->label('Week Day')
                            ->options(static::getWeekdayOptions())
                            ->required(),
                        Forms\Components\Select::make('period_time_slot_id')
                            ->label('Period Slot')
                            ->relationship('periodTimeSlot', 'period_code')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ]),
                Components\Section::make('Assignments')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('class_allocation_id')
                            ->label('Class Allocation')
                            ->relationship('classAllocation', 'class_name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('subject_id')
                            ->label('Subject')
                            ->relationship('subject', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('staff_id')
                            ->label('Staff')
                            ->relationship('staff', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                            ),
                        Forms\Components\Select::make('room_id')
                            ->label('Room')
                            ->relationship('room', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('version')
                    ->badge()
                    ->label('Version')
                    ->sortable(),
                Tables\Columns\TextColumn::make('week_day')
                    ->label('Week Day')
                    ->formatStateUsing(fn (int $state): string => static::getWeekdayOptions()[$state] ?? (string) $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('periodTimeSlot.period_code')
                    ->label('Period')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('classAllocation.class_name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('staff')
                    ->label('Staff')
                    ->formatStateUsing(
                        static fn ($record): ?string => $record->staff
                            ? trim(($record->staff->first_name_en ?? '').' '.($record->staff->last_name_en ?? ''))
                            : null
                    )
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('room.name')
                    ->label('Room')
                    ->toggleable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('version')
                    ->label('Version')
                    ->options(fn () => AdminTimetable::query()
                        ->select('version')
                        ->distinct()
                        ->orderBy('version')
                        ->pluck('version', 'version')
                        ->toArray()),
                Tables\Filters\SelectFilter::make('week_day')
                    ->label('Week Day')
                    ->options(static::getWeekdayOptions()),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete timetable entry')
                    ->modalDescription('This will soft-delete the selected timetable slot.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                    Actions\ViewAction::make(),
                    Actions\ViewAction::make(),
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
            'index' => Pages\ListAdminTimetables::route('/'),
            'create' => Pages\CreateAdminTimetable::route('/create'),
            'view' => Pages\ViewAdminTimetable::route('/{record}'),
            'edit' => Pages\EditAdminTimetable::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([
            SoftDeletingScope::class,
        ]);
    }

    private static function getWeekdayOptions(): array
    {
        return [
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday',
        ];
    }
}
