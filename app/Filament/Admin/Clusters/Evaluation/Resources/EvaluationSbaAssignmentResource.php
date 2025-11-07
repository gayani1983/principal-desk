<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources;

use App\Filament\Admin\Clusters\Evaluation\Evaluation;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource\Pages;
use App\Models\Evaluation\EvaluationSbaAssignment;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EvaluationSbaAssignmentResource extends Resource
{
    protected static ?string $model = EvaluationSbaAssignment::class;

    protected static ?string $cluster = Evaluation::class;

    protected static ?string $navigationLabel = 'SBA Assignments';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Assignment Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'year_code')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('class_allocation_id')
                            ->label('Class')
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
                        Forms\Components\TextInput::make('name')
                            ->label('Assignment Name')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('max_marks')
                            ->label('Max Marks')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->required(),
                        Forms\Components\DatePicker::make('due_date')
                            ->label('Due Date')
                            ->native(false),
                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->columnSpanFull()
                            ->maxLength(65535),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicYear.year_code')
                    ->label('Year')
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
                TextColumn::make('name')
                    ->label('Assignment')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('max_marks')
                    ->label('Max Marks')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'year_code'),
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
            'index' => Pages\ListEvaluationSbaAssignments::route('/'),
            'create' => Pages\CreateEvaluationSbaAssignment::route('/create'),
            'view' => Pages\ViewEvaluationSbaAssignment::route('/{record}'),
            'edit' => Pages\EditEvaluationSbaAssignment::route('/{record}/edit'),
        ];
    }
}
