<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources;

use App\Filament\Admin\Clusters\Evaluation\Evaluation;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource\Pages;
use App\Models\Evaluation\EvaluationExamSchedule;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EvaluationExamScheduleResource extends Resource
{
    protected static ?string $model = EvaluationExamSchedule::class;

    protected static ?string $cluster = Evaluation::class;

    protected static ?string $navigationLabel = 'Exam Schedules';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar';

    protected static ?int $navigationSort = 30;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Schedule Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('exam_id')
                            ->label('Exam')
                            ->relationship('exam', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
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
                        Forms\Components\DatePicker::make('exam_date')
                            ->label('Exam Date Override')
                            ->native(false),
                        Forms\Components\TimePicker::make('start_time')
                            ->label('Start Time')
                            ->seconds(false)
                            ->native(false),
                        Forms\Components\TimePicker::make('end_time')
                            ->label('End Time')
                            ->seconds(false)
                            ->native(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('exam.name')
                    ->label('Exam')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('classAllocation.class_name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('exam_date')
                    ->label('Exam Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label('Start Time')
                    ->time(),
                TextColumn::make('end_time')
                    ->label('End Time')
                    ->time(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('exam_id')
                    ->label('Exam')
                    ->relationship('exam', 'name'),
                SelectFilter::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'name_en'),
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
            'index' => Pages\ListEvaluationExamSchedules::route('/'),
            'create' => Pages\CreateEvaluationExamSchedule::route('/create'),
            'view' => Pages\ViewEvaluationExamSchedule::route('/{record}'),
            'edit' => Pages\EditEvaluationExamSchedule::route('/{record}/edit'),
        ];
    }
}
