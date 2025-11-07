<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\RelationManagers;

use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class TimetablesRelationManager extends RelationManager
{
    protected static string $relationship = 'timetables';

    protected static ?string $recordTitleAttribute = 'periodTimeSlot.period_code';

    protected static array $weekdays = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'name_en')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('staff_id')
                    ->label('Teacher')
                    ->relationship('staff', 'first_name_en')
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(
                        static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                    )
                    ->required(),
                Select::make('period_time_slot_id')
                    ->label('Period')
                    ->relationship('periodTimeSlot', 'period_code')
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(
                        static fn ($record): string => sprintf('%s (%s-%s)', $record->period_code, $record->start_time, $record->end_time)
                    )
                    ->required(),
                Select::make('room_id')
                    ->label('Room')
                    ->relationship('room', 'name_en')
                    ->searchable()
                    ->preload()
                    ->nullable(),
                Select::make('week_day')
                    ->label('Weekday')
                    ->options(self::$weekdays)
                    ->required(),
                TextInput::make('version')
                    ->label('Version')
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_day')
                    ->label('Day')
                    ->formatStateUsing(fn (int $state): string => self::$weekdays[$state] ?? 'Unknown')
                    ->sortable(),
                Tables\Columns\TextColumn::make('periodTimeSlot.period_code')
                    ->label('Period')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('version')
                    ->label('Version')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('periodTimeSlot.start_time')
                    ->label('Start')
                    ->time()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('staff')
                    ->label('Teacher')
                    ->formatStateUsing(
                        static fn ($record): ?string => $record->staff
                            ? trim(($record->staff->first_name_en ?? '').' '.($record->staff->last_name_en ?? ''))
                            : null
                    )
                    ->sortable(),
                Tables\Columns\TextColumn::make('room.name_en')
                    ->label('Room')
                    ->toggleable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('version')
                    ->label('Version')
                    ->options(fn () => $this->getOwnerRecord()
                        ? $this->getOwnerRecord()
                            ->timetables()
                            ->select('version')
                            ->distinct()
                            ->orderBy('version')
                            ->pluck('version')
                            ->mapWithKeys(fn ($version) => [$version => 'Version '.$version])
                            ->toArray()
                        : [])
                    ->placeholder('All versions'),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Remove timetable entry')
                    ->modalDescription('This will remove the scheduled period.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Tables\Actions::make([
                    Actions\ViewAction::make(),
                ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $owner = $this->getOwnerRecord();
        $userId = Auth::id();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;
        $data['version'] = $data['version'] ?? 1;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $owner = $this->getOwnerRecord();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['updated_by'] = Auth::id();
        $data['version'] = $data['version'] ?? 1;

        return $data;
    }
}
