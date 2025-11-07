<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources;

use App\Filament\Admin\Clusters\Evaluation\Evaluation;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource\Pages;
use App\Models\Evaluation\EvaluationMark;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EvaluationMarkResource extends Resource
{
    protected static ?string $model = EvaluationMark::class;

    protected static ?string $cluster = Evaluation::class;

    protected static ?string $navigationLabel = 'Exam Marks';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Mark Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('exam_schedule_id')
                            ->label('Exam Schedule')
                            ->relationship('schedule', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => sprintf('%s | %s | %s', $record->exam->name ?? 'Exam', $record->classAllocation->class_name ?? 'Class', $record->subject->name_en ?? 'Subject'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('student_id')
                            ->label('Student')
                            ->relationship('student', 'admission_no')
                            ->getOptionLabelFromRecordUsing(fn ($record) => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: $record->admission_no)
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('marks')
                            ->label('Marks')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->required(),
                        Forms\Components\Toggle::make('is_absent')
                            ->label('Absent')
                            ->inline(false),
                        Forms\Components\Textarea::make('remarks')
                            ->label('Remarks')
                            ->columnSpanFull()
                            ->maxLength(65535),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('schedule.exam.name')
                    ->label('Exam')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('schedule.subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('schedule.classAllocation.class_name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('student.admission_no')
                    ->label('Student')
                    ->formatStateUsing(function ($state, EvaluationMark $record) {
                        $student = $record->student;

                        if (! $student) {
                            return '—';
                        }

                        $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));

                        return $name !== '' ? $name : ($state ?? $student->admission_no);
                    })
                    ->searchable([
                        'student.admission_no',
                        'student.first_name_en',
                        'student.last_name_en',
                    ])
                    ->sortable(),
                TextColumn::make('marks')
                    ->label('Marks')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                IconColumn::make('is_absent')
                    ->label('Absent')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('is_absent')
                    ->label('Attendance')
                    ->options([
                        '0' => 'Present',
                        '1' => 'Absent',
                    ])
                    ->query(static function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if ($value === null) {
                            return $query;
                        }

                        return $query->where('is_absent', $value === '1');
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
            'index' => Pages\ListEvaluationMarks::route('/'),
            'create' => Pages\CreateEvaluationMark::route('/create'),
            'view' => Pages\ViewEvaluationMark::route('/{record}'),
            'edit' => Pages\EditEvaluationMark::route('/{record}/edit'),
        ];
    }
}
