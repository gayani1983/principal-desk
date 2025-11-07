<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources;

use App\Filament\Admin\Clusters\ComputerLab\ComputerLab;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabBookingResource\Pages;
use App\Models\Admin\AdminTimetable;
use App\Models\Lab\LabBooking;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LabBookingResource extends Resource
{
    protected static ?string $model = LabBooking::class;

    protected static ?string $modelLabel = 'Lab Booking';

    protected static ?string $pluralModelLabel = 'Lab Bookings';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $cluster = ComputerLab::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Booking Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('timetable_id')
                            ->label('Timetable Slot')
                            ->relationship('timetable', 'id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (AdminTimetable $record): string => static::formatTimetableLabel($record)),
                        Forms\Components\Select::make('booked_by_staff_id')
                            ->label('Booked By')
                            ->relationship('bookedBy', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->getOptionLabelFromRecordUsing(fn (MasterStaff $record): string => static::formatStaffLabel($record)),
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
                Tables\Columns\TextColumn::make('timetable_slot')
                    ->label('Timetable Slot')
                    ->getStateUsing(fn (LabBooking $record): ?string => $record->timetable ? static::formatTimetableLabel($record->timetable) : null)
                    ->wrap(),
                Tables\Columns\TextColumn::make('bookedBy')
                    ->label('Booked By')
                    ->getStateUsing(fn (LabBooking $record): ?string => $record->bookedBy ? static::formatStaffLabel($record->bookedBy) : null)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('booked_by_staff_id')
                    ->label('Booked By')
                    ->relationship('bookedBy', 'first_name_en')
                    ->getOptionLabelFromRecordUsing(fn (MasterStaff $record): string => static::formatStaffLabel($record)),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete booking')
                    ->modalDescription('This will free the timetable slot for other classes.')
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
            'index' => Pages\ListLabBookings::route('/'),
            'create' => Pages\CreateLabBooking::route('/create'),
            'edit' => Pages\EditLabBooking::route('/{record}/edit'),
        ];
    }

    protected static function formatTimetableLabel(AdminTimetable $timetable): string
    {
        $timetable->loadMissing('classAllocation', 'subject', 'staff', 'periodTimeSlot', 'academicYear');

        $className = $timetable->classAllocation?->class_name ?? $timetable->classAllocation?->id;
        $subject = $timetable->subject?->name_en;
        $staff = $timetable->staff ? static::formatStaffLabel($timetable->staff) : null;
        $slot = $timetable->periodTimeSlot;

        $start = null;
        $end = null;

        if ($slot) {
            $startValue = $slot->start_time;
            $endValue = $slot->end_time;

            $start = $startValue instanceof \DateTimeInterface ? $startValue->format('H:i') : ($startValue ?? null);
            $end = $endValue instanceof \DateTimeInterface ? $endValue->format('H:i') : ($endValue ?? null);
        }

        $period = $slot ? collect([$start, $end])->filter()->implode(' - ') : null;
        $day = $timetable->week_day !== null ? __('Day :day', ['day' => $timetable->week_day]) : null;

        return trim(collect([
            $className,
            $subject,
            $staff,
            $period,
            $day,
        ])->filter()->implode(' | '));
    }

    protected static function formatStaffLabel(MasterStaff $staff): string
    {
        return trim(Arr::join([
            $staff->emp_no,
            $staff->first_name_en,
            $staff->last_name_en,
        ], ' '));
    }
}
