<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources;

use App\Filament\Admin\Clusters\Attendance\Attendance as AttendanceCluster;
use App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource\Pages;
use App\Models\Attendance\LeaveApplication;
use App\Models\Attendance\StaffAttendance;
use App\Models\MasterStaff;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LeaveApplicationResource extends Resource
{
    protected static ?string $model = LeaveApplication::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function getCluster(): ?string
    {
        return AttendanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Leave Applications';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Application Information')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('staff_id')
                        ->label('Staff Member')
                        ->relationship('staff', 'first_name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (MasterStaff $record): string {
                            $name = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));
                            if ($name === '') {
                                return $record->emp_no ?? ('Staff #'.$record->getKey());
                            }

                            return $record->emp_no ? $name.' ['.$record->emp_no.']' : $name;
                        }),
                    Forms\Components\DatePicker::make('applied_date')
                        ->label('Applied Date')
                        ->required()
                        ->native(false)
                        ->default(now()),
                    Forms\Components\Select::make('leave_type_id')
                        ->label('Leave Type')
                        ->relationship('leaveType', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->native(false),
                    Forms\Components\Select::make('leave_reason_id')
                        ->label('Leave Reason')
                        ->relationship('leaveReason', 'reason_text_en')
                        ->searchable()
                        ->preload()
                        ->native(false)
                        ->helperText('Optional preset reason for reporting.')
                        ->placeholder('Select reason (optional)'),
                    Forms\Components\Toggle::make('is_form_submitted')
                        ->label('Form Submitted')
                        ->default(false),
                    Forms\Components\Select::make('payment_type')
                        ->label('Payment Type')
                        ->options([
                            'with_pay' => 'With Pay',
                            'no_pay' => 'No Pay',
                            'half_pay' => 'Half Pay',
                            'other' => 'Other',
                        ])
                        ->default('with_pay')
                        ->native(false)
                        ->required(),
                ]),
            Components\Section::make('Leave Window & Status')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('from_date')
                        ->label('From Date')
                        ->required()
                        ->native(false),
                    Forms\Components\DatePicker::make('to_date')
                        ->label('To Date')
                        ->required()
                        ->native(false)
                        ->rule('after_or_equal:from_date'),
                    Forms\Components\Select::make('application_status')
                        ->label('Status')
                        ->options([
                            'pending' => 'Pending',
                            'approved' => 'Approved',
                            'not_approved' => 'Not Approved',
                        ])
                        ->default('pending')
                        ->native(false)
                        ->required()
                        ->live(),
                    Forms\Components\Select::make('approved_by_staff_id')
                        ->label('Approved By')
                        ->relationship('approver', 'first_name_en')
                        ->searchable()
                        ->preload()
                        ->native(false)
                        ->getOptionLabelFromRecordUsing(static function (MasterStaff $record): string {
                            $name = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));
                            if ($name === '') {
                                return $record->emp_no ?? ('Staff #'.$record->getKey());
                            }

                            return $record->emp_no ? $name.' ['.$record->emp_no.']' : $name;
                        })
                        ->required(fn (Get $get): bool => $get('application_status') === 'approved')
                        ->helperText('Required once the application is approved.'),
                ]),
            Components\Section::make('Reason Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Textarea::make('reason_details_en')
                        ->label('Reason Details (EN)')
                        ->rows(3),
                    Forms\Components\Textarea::make('reason_details_ta_uni')
                        ->label('Reason Details (TA)')
                        ->rows(3),
                    Forms\Components\Textarea::make('reason_details_si_uni')
                        ->label('Reason Details (SI)')
                        ->rows(3),
                    Forms\Components\Textarea::make('reason_details_ta_ttf')
                        ->label('Reason Details (TA TTF)')
                        ->rows(3),
                    Forms\Components\Textarea::make('reason_details_si_ttf')
                        ->label('Reason Details (SI TTF)')
                        ->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('applied_date')
                    ->label('Applied')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff Member')
                    ->formatStateUsing(static function ($state, LeaveApplication $record): string {
                        $staff = $record->staff;
                        if (! $staff) {
                            return 'Staff #'.$record->staff_id;
                        }

                        $name = trim(($staff->first_name_en ?? '').' '.($staff->last_name_en ?? ''));
                        if ($name === '') {
                            return $staff->emp_no ?? ('Staff #'.$staff->getKey());
                        }

                        return $staff->emp_no ? $name.' ['.$staff->emp_no.']' : $name;
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('leaveType.name_en')
                    ->label('Leave Type')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('leaveReason.reason_text_en')
                    ->label('Reason')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                Tables\Columns\TextColumn::make('from_date')
                    ->label('From')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('to_date')
                    ->label('To')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('application_status')
                    ->label('Status')
                    ->badge()
                    ->color(static function (string $state): string {
                        return match ($state) {
                            'approved' => 'success',
                            'pending' => 'warning',
                            default => 'danger',
                        };
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_type')
                    ->label('Payment')
                    ->badge()
                    ->color(static function (string $state): string {
                        return match ($state) {
                            'with_pay' => 'success',
                            'half_pay' => 'warning',
                            default => 'gray',
                        };
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('reason_details_en')
                    ->label('Details')
                    ->formatStateUsing(static fn ($state): string => Str::of((string) $state)->limit(60))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_form_submitted')
                    ->label('Form Submitted')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('applied_date', 'desc')
            ->filters([
                SelectFilter::make('application_status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'not_approved' => 'Not Approved',
                    ]),
                SelectFilter::make('leave_type_id')
                    ->label('Leave Type')
                    ->relationship('leaveType', 'name_en'),
                Tables\Filters\Filter::make('date_range')
                    ->schema([
                        Forms\Components\DatePicker::make('from')->label('From')->native(false),
                        Forms\Components\DatePicker::make('until')->label('Until')->native(false),
                    ])
                    ->query(static function ($query, array $data) {
                        return $query
                            ->when($data['from'] ?? null, static fn ($q, $date) => $q->whereDate('from_date', '>=', $date))
                            ->when($data['until'] ?? null, static fn ($q, $date) => $q->whereDate('to_date', '<=', $date));
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (LeaveApplication $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->after(static function (LeaveApplication $record): void {
                        static::detachStaffAttendanceRecords($record);
                    })
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof LeaveApplication) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        })
                        ->after(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof LeaveApplication) {
                                    static::detachStaffAttendanceRecords($record);
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeaveApplications::route('/'),
            'create' => Pages\CreateLeaveApplication::route('/create'),
            'edit' => Pages\EditLeaveApplication::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Leave Application';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Leave Applications';
    }

    public static function syncStaffAttendanceRecords(LeaveApplication $record): void
    {
        $userId = Auth::id();

        if ($record->application_status !== 'approved') {
            $record->staffAttendances()
                ->get()
                ->each(static function (StaffAttendance $attendance) use ($userId): void {
                    if ($attendance->trashed()) {
                        if ($attendance->deleted_by === null && $userId) {
                            $attendance->deleted_by = $userId;
                            $attendance->saveQuietly();
                        }

                        return;
                    }

                    $attendance->deleted_by = $userId;
                    $attendance->saveQuietly();
                    $attendance->delete();
                });

            return;
        }

        if (! $record->from_date || ! $record->to_date || $record->from_date->gt($record->to_date)) {
            return;
        }

        $period = CarbonPeriod::create($record->from_date, $record->to_date);
        $dateStrings = collect($period)->map(static fn (Carbon $date): string => $date->format('Y-m-d'));

        foreach ($dateStrings as $dateString) {
            $attendance = StaffAttendance::withTrashed()
                ->firstOrNew([
                    'staff_id' => $record->staff_id,
                    'attendance_date' => $dateString,
                ]);

            if (! $attendance->exists) {
                $attendance->created_by = $userId;
            }

            if ($attendance->trashed()) {
                $attendance->restore();
            }

            $attendance->fill([
                'status' => 'absent',
                'leave_application_id' => $record->getKey(),
            ]);

            $attendance->updated_by = $userId;
            $attendance->deleted_by = null;

            $attendance->saveQuietly();
        }

        $record->staffAttendances()
            ->whereNotIn('attendance_date', $dateStrings)
            ->get()
            ->each(static function (StaffAttendance $attendance) use ($userId): void {
                if ($attendance->trashed()) {
                    return;
                }

                $attendance->deleted_by = $userId;
                $attendance->saveQuietly();
                $attendance->delete();
            });
    }

    protected static function detachStaffAttendanceRecords(LeaveApplication $record): void
    {
        $userId = Auth::id();

        $record->staffAttendances()
            ->withTrashed()
            ->get()
            ->each(static function (StaffAttendance $attendance) use ($userId): void {
                if (! $attendance->trashed()) {
                    $attendance->deleted_by = $userId;
                    $attendance->saveQuietly();
                    $attendance->delete();
                }

                if ($attendance->deleted_by === null && $userId) {
                    $attendance->deleted_by = $userId;
                }

                $attendance->leave_application_id = null;
                $attendance->saveQuietly();
            });
    }
}
