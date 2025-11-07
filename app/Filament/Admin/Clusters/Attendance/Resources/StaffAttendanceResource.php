<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources;

use App\Filament\Admin\Clusters\Attendance\Attendance as AttendanceCluster;
use App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource\Pages;
use App\Models\Attendance\LeaveApplication;
use App\Models\Attendance\StaffAttendance;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffAttendanceResource extends Resource
{
    protected static ?string $model = StaffAttendance::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function getCluster(): ?string
    {
        return AttendanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Staff Attendance';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Attendance Details')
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
                    Forms\Components\DatePicker::make('attendance_date')
                        ->label('Date')
                        ->required()
                        ->native(false)
                        ->default(now()),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'full_day' => 'Full Day',
                            'half_day' => 'Half Day',
                            'absent' => 'Absent',
                        ])
                        ->default('half_day')
                        ->native(false)
                        ->required(),
                    Forms\Components\Select::make('leave_application_id')
                        ->label('Linked Leave Application')
                        ->relationship('leaveApplication', 'id', modifyQueryUsing: static function ($query, Get $get) {
                            $staffId = $get('staff_id');

                            return $query
                                ->when($staffId, static fn ($q) => $q->where('staff_id', $staffId))
                                ->where('application_status', 'approved');
                        })
                        ->searchable()
                        ->preload()
                        ->native(false)
                        ->getOptionLabelFromRecordUsing(static function (LeaveApplication $record): string {
                            $range = $record->from_date?->format('Y-m-d').' → '.$record->to_date?->format('Y-m-d');

                            return 'Leave #'.$record->getKey().' ('.$range.')';
                        })
                        ->required(fn (Get $get): bool => $get('status') === 'absent')
                        ->helperText('Required when marking as absent.'),
                ]),
            Components\Section::make('Remarks')
                ->columns(2)
                ->schema([
                    Forms\Components\Textarea::make('remarks_en')
                        ->label('Remarks (EN)')
                        ->rows(3),
                    Forms\Components\Textarea::make('remarks_ta_uni')
                        ->label('Remarks (TA)')
                        ->rows(3),
                    Forms\Components\Textarea::make('remarks_si_uni')
                        ->label('Remarks (SI)')
                        ->rows(3),
                    Forms\Components\Textarea::make('remarks_ta_ttf')
                        ->label('Remarks (TA TTF)')
                        ->rows(3),
                    Forms\Components\Textarea::make('remarks_si_ttf')
                        ->label('Remarks (SI TTF)')
                        ->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('attendance_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff Member')
                    ->formatStateUsing(static function ($state, StaffAttendance $record): string {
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
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(static function (string $state): string {
                        return match ($state) {
                            'full_day' => 'success',
                            'half_day' => 'warning',
                            default => 'danger',
                        };
                    })
                    ->sortable(),
                Tables\Columns\IconColumn::make('leave_application_id')
                    ->label('Leave Linked')
                    ->boolean()
                    ->tooltip(static function (StaffAttendance $record): ?string {
                        $leave = $record->leaveApplication;
                        if (! $leave) {
                            return null;
                        }

                        $range = $leave->from_date?->format('Y-m-d').' → '.$leave->to_date?->format('Y-m-d');

                        return 'Leave #'.$leave->getKey().' ('.$range.')';
                    }),
                Tables\Columns\TextColumn::make('remarks_en')
                    ->label('Remarks')
                    ->formatStateUsing(static fn ($state): string => Str::of((string) $state)->limit(60))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('attendance_date', 'desc')
            ->filters([
                Tables\Filters\Filter::make('status')
                    ->schema([
                        Forms\Components\Select::make('value')
                            ->label('Status')
                            ->options([
                                'full_day' => 'Full Day',
                                'half_day' => 'Half Day',
                                'absent' => 'Absent',
                            ])
                            ->native(false),
                    ])
                    ->query(static fn ($query, array $data) => $query->when($data['value'] ?? null, static fn ($q, $status) => $q->where('status', $status))),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StaffAttendance $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof StaffAttendance) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStaffAttendance::route('/'),
            'create' => Pages\CreateStaffAttendance::route('/create'),
            'edit' => Pages\EditStaffAttendance::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Staff Attendance';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Staff Attendance';
    }
}
