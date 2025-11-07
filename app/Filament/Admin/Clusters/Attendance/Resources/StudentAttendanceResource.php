<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources;

use App\Filament\Admin\Clusters\Attendance\Attendance as AttendanceCluster;
use App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource\Pages;
use App\Models\Attendance\StudentAttendance;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentAttendanceResource extends Resource
{
    protected static ?string $model = StudentAttendance::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user';

    public static function getCluster(): ?string
    {
        return AttendanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Student Attendance';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Attendance Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('student_id')
                        ->label('Student')
                        ->relationship('student', 'first_name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (MasterStudent $record): string {
                            $name = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));
                            $admission = $record->admission_no ? ' ['.$record->admission_no.']' : '';

                            return $name !== '' ? $name.$admission : 'Student #'.$record->getKey();
                        }),
                    Forms\Components\DatePicker::make('attendance_date')
                        ->label('Date')
                        ->required()
                        ->native(false)
                        ->default(now()),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'absent' => 'Absent',
                            'present' => 'Present (override)',
                        ])
                        ->default('absent')
                        ->native(false)
                        ->required(),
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
                Tables\Columns\TextColumn::make('student.first_name_en')
                    ->label('Student')
                    ->formatStateUsing(static function ($state, StudentAttendance $record): string {
                        $student = $record->student;
                        if (! $student) {
                            return 'Student #'.$record->student_id;
                        }

                        $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));
                        if ($name === '') {
                            return $student->admission_no ?? ('Student #'.$student->getKey());
                        }

                        return $student->admission_no ? $name.' ['.$student->admission_no.']' : $name;
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(static fn (string $state): string => $state === 'absent' ? 'danger' : 'success')
                    ->sortable(),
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
                Tables\Filters\Filter::make('date_range')
                    ->schema([
                        Forms\Components\DatePicker::make('from')->label('From')->native(false),
                        Forms\Components\DatePicker::make('until')->label('Until')->native(false),
                    ])
                    ->query(static function ($query, array $data) {
                        return $query
                            ->when($data['from'] ?? null, static fn ($q, $date) => $q->whereDate('attendance_date', '>=', $date))
                            ->when($data['until'] ?? null, static fn ($q, $date) => $q->whereDate('attendance_date', '<=', $date));
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentAttendance $record): void {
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
                                if ($record instanceof StudentAttendance) {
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
            'index' => Pages\ListStudentAttendance::route('/'),
            'create' => Pages\CreateStudentAttendance::route('/create'),
            'edit' => Pages\EditStudentAttendance::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Student Attendance';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Student Attendance';
    }
}
