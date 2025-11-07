<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources;

use App\Filament\Admin\Clusters\Curriculum\Curriculum;
use App\Models\Curriculum\CurriculumClassRecord;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CurriculumClassRecordResource extends Resource
{
    protected static ?string $model = CurriculumClassRecord::class;

    protected static ?string $cluster = Curriculum::class;

    protected static ?string $navigationLabel = 'Class Records';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 30;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Class Session Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('class_allocation_id')
                            ->label('Class')
                            ->relationship('classAllocation', 'class_name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('period_time_slot_id')
                            ->label('Period')
                            ->relationship('periodTimeSlot', 'period_code')
                            ->getOptionLabelFromRecordUsing(static function ($record): string {
                                $range = null;

                                if ($record->start_time && $record->end_time) {
                                    $range = sprintf('%s - %s', $record->start_time->format('H:i'), $record->end_time->format('H:i'));
                                }

                                return $range
                                    ? sprintf('%s (%s)', $record->period_code, $range)
                                    : (string) $record->period_code;
                            })
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('record_date')
                            ->label('Date')
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'year_code')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('subject_id')
                            ->label('Subject')
                            ->relationship('subject', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('scheduled_teacher_id')
                            ->label('Scheduled Teacher')
                            ->relationship('scheduledTeacher', 'emp_no')
                            ->getOptionLabelFromRecordUsing(static function ($record): string {
                                $fullName = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));

                                if ($fullName !== '') {
                                    return $fullName;
                                }

                                return (string) ($record->emp_no ?? 'Staff Member');
                            })
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('actual_teacher_id')
                            ->label('Actual Teacher')
                            ->relationship('actualTeacher', 'emp_no')
                            ->getOptionLabelFromRecordUsing(static function ($record): string {
                                $fullName = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));

                                if ($fullName !== '') {
                                    return $fullName;
                                }

                                return (string) ($record->emp_no ?? 'Staff Member');
                            })
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'conducted' => 'Conducted',
                                'substituted' => 'Substituted',
                                'cancelled' => 'Cancelled',
                                'pending' => 'Pending',
                            ])
                            ->native(false)
                            ->required(),
                        Forms\Components\Textarea::make('remarks')
                            ->label('Remarks')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('record_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('classAllocation.class_name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('periodTimeSlot.period_code')
                    ->label('Period')
                    ->formatStateUsing(static function ($state, CurriculumClassRecord $record): string {
                        $periodCode = (string) $record->periodTimeSlot?->period_code;

                        $start = $record->periodTimeSlot?->start_time;
                        $end = $record->periodTimeSlot?->end_time;

                        if ($start && $end) {
                            return sprintf('%s (%s-%s)', $periodCode, $start->format('H:i'), $end->format('H:i'));
                        }

                        return $periodCode;
                    })
                    ->sortable(),
                TextColumn::make('scheduledTeacher')
                    ->label('Scheduled')
                    ->formatStateUsing(static function (CurriculumClassRecord $record): ?string {
                        $teacher = $record->scheduledTeacher;

                        if (! $teacher) {
                            return null;
                        }

                        $fullName = trim(($teacher->first_name_en ?? '').' '.($teacher->last_name_en ?? ''));

                        if ($fullName !== '') {
                            return $fullName;
                        }

                        return $teacher->emp_no ?? null;
                    })
                    ->searchable(query: static function (Builder $query, string $search): Builder {
                        return $query->whereHas('scheduledTeacher', static function (Builder $teacherQuery) use ($search): void {
                            $teacherQuery->where('first_name_en', 'like', "%{$search}%")
                                ->orWhere('last_name_en', 'like', "%{$search}%")
                                ->orWhere('emp_no', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('actualTeacher')
                    ->label('Actual')
                    ->formatStateUsing(static function (CurriculumClassRecord $record): string {
                        $teacher = $record->actualTeacher;

                        if (! $teacher) {
                            return 'N/A';
                        }

                        $fullName = trim(($teacher->first_name_en ?? '').' '.($teacher->last_name_en ?? ''));

                        if ($fullName !== '') {
                            return $fullName;
                        }

                        return $teacher->emp_no ?? 'N/A';
                    })
                    ->searchable(query: static function (Builder $query, string $search): Builder {
                        return $query->whereHas('actualTeacher', static function (Builder $teacherQuery) use ($search): void {
                            $teacherQuery->where('first_name_en', 'like', "%{$search}%")
                                ->orWhere('last_name_en', 'like', "%{$search}%")
                                ->orWhere('emp_no', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(static fn (?string $state): string => match ($state) {
                        'conducted' => 'success',
                        'substituted' => 'warning',
                        'cancelled' => 'danger',
                        'pending' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('academicYear.year_code')
                    ->label('Year')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('remarks')
                    ->label('Remarks')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('record_date', 'desc')
            ->filters([
                SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'year_code')
                    ->preload(),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'conducted' => 'Conducted',
                        'substituted' => 'Substituted',
                        'cancelled' => 'Cancelled',
                        'pending' => 'Pending',
                    ]),
                Filter::make('recorded_between')
                    ->label('Recorded Between')
                    ->schema([
                        Forms\Components\DatePicker::make('from')->label('From'),
                        Forms\Components\DatePicker::make('until')->label('Until'),
                    ])
                    ->query(static function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, static fn (Builder $builder, $date): Builder => $builder->whereDate('record_date', '>=', $date))
                            ->when($data['until'] ?? null, static fn (Builder $builder, $date): Builder => $builder->whereDate('record_date', '<=', $date));
                    }),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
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
            'index' => CurriculumClassRecordResource\Pages\ListCurriculumClassRecords::route('/'),
            'create' => CurriculumClassRecordResource\Pages\CreateCurriculumClassRecord::route('/create'),
            'view' => CurriculumClassRecordResource\Pages\ViewCurriculumClassRecord::route('/{record}'),
            'edit' => CurriculumClassRecordResource\Pages\EditCurriculumClassRecord::route('/{record}/edit'),
        ];
    }
}
