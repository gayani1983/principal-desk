<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources;

use App\Filament\Admin\Clusters\Curriculum\Curriculum;
use App\Models\Curriculum\CurriculumExerciseBook;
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

class CurriculumExerciseBookResource extends Resource
{
    protected static ?string $model = CurriculumExerciseBook::class;

    protected static ?string $cluster = Curriculum::class;

    protected static ?string $navigationLabel = 'Exercise Books';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Exercise Book Entry')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('student_id')
                            ->label('Student')
                            ->relationship('student', 'admission_no')
                            ->getOptionLabelFromRecordUsing(static function ($record): string {
                                $fullName = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));
                                $admission = $record->admission_no ?? null;

                                if ($fullName !== '' && $admission) {
                                    return sprintf('%s (%s)', $fullName, $admission);
                                }

                                if ($fullName !== '') {
                                    return $fullName;
                                }

                                return (string) ($admission ?? 'Student');
                            })
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('subject_id')
                            ->label('Subject')
                            ->relationship('subject', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'year_code')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('note_date')
                            ->label('Note Date')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('class_record_id')
                            ->label('Class Record')
                            ->relationship('classRecord', 'id')
                            ->getOptionLabelFromRecordUsing(static function ($record): string {
                                $date = $record->record_date?->format('Y-m-d');
                                $className = $record->classAllocation?->class_name;

                                if ($date && $className) {
                                    return sprintf('%s - %s', $date, $className);
                                }

                                if ($date) {
                                    return $date;
                                }

                                return sprintf('Record #%s', $record->getKey());
                            })
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Textarea::make('note_details')
                            ->label('Note Details')
                            ->rows(6)
                            ->columnSpanFull()
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('note_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('student')
                    ->label('Student')
                    ->formatStateUsing(static function (CurriculumExerciseBook $record): string {
                        $student = $record->student;

                        if (! $student) {
                            return 'Unknown';
                        }

                        $fullName = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));
                        $admission = $student->admission_no ?? null;

                        if ($fullName !== '' && $admission) {
                            return sprintf('%s (%s)', $fullName, $admission);
                        }

                        if ($fullName !== '') {
                            return $fullName;
                        }

                        return $admission ?? 'Unknown';
                    })
                    ->searchable(query: static function (Builder $query, string $search): Builder {
                        return $query->whereHas('student', static function (Builder $studentQuery) use ($search): void {
                            $studentQuery->where('first_name_en', 'like', "%{$search}%")
                                ->orWhere('last_name_en', 'like', "%{$search}%")
                                ->orWhere('admission_no', 'like', "%{$search}%");
                        });
                    }),
                TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('academicYear.year_code')
                    ->label('Year')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('classRecord')
                    ->label('Class Record')
                    ->formatStateUsing(static function (CurriculumExerciseBook $record): string {
                        $classRecord = $record->classRecord;

                        if (! $classRecord) {
                            return 'Unlinked';
                        }

                        $date = $classRecord->record_date?->format('Y-m-d');
                        $className = $classRecord->classAllocation?->class_name;

                        if ($date && $className) {
                            return sprintf('%s - %s', $date, $className);
                        }

                        return $date ?? sprintf('Record #%s', $classRecord->getKey());
                    })
                    ->searchable(query: static function (Builder $query, string $search): Builder {
                        return $query->whereHas('classRecord', static function (Builder $recordQuery) use ($search): void {
                            $recordQuery->where('record_date', 'like', "%{$search}%")
                                ->orWhereHas('classAllocation', static function (Builder $classQuery) use ($search): void {
                                    $classQuery->where('class_name', 'like', "%{$search}%");
                                });
                        });
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('note_details')
                    ->label('Notes')
                    ->limit(40)
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('note_date', 'desc')
            ->filters([
                SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'year_code')
                    ->preload(),
                SelectFilter::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'name_en')
                    ->preload(),
                Filter::make('note_date_range')
                    ->label('Note Date Range')
                    ->schema([
                        Forms\Components\DatePicker::make('from')->label('From'),
                        Forms\Components\DatePicker::make('until')->label('Until'),
                    ])
                    ->query(static function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, static fn (Builder $builder, $date): Builder => $builder->whereDate('note_date', '>=', $date))
                            ->when($data['until'] ?? null, static fn (Builder $builder, $date): Builder => $builder->whereDate('note_date', '<=', $date));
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
            'index' => CurriculumExerciseBookResource\Pages\ListCurriculumExerciseBooks::route('/'),
            'create' => CurriculumExerciseBookResource\Pages\CreateCurriculumExerciseBook::route('/create'),
            'view' => CurriculumExerciseBookResource\Pages\ViewCurriculumExerciseBook::route('/{record}'),
            'edit' => CurriculumExerciseBookResource\Pages\EditCurriculumExerciseBook::route('/{record}/edit'),
        ];
    }
}
