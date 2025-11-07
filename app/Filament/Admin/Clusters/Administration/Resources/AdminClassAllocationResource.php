<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\Pages;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\RelationManagers\ClassSubjectsRelationManager;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\RelationManagers\StudentEnrollmentsRelationManager;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\RelationManagers\TeacherSubjectAllocationsRelationManager;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\RelationManagers\TimetablesRelationManager;
use App\Models\Admin\AdminClassAllocation;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminClassAllocationResource extends Resource
{
    protected static ?string $model = AdminClassAllocation::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Class Allocations';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Class Details')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('class_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('class_name')
                            ->label('Name')
                            ->required()
                            ->maxLength(100),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'completed' => 'Completed',
                            ])
                            ->default('active')
                            ->native(false),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('grade_id')
                            ->label('Grade')
                            ->relationship('grade', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('max_students')
                            ->label('Max Students')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(500)
                            ->nullable(),
                    ]),
                Components\Section::make('Assignments')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('class_teacher_id')
                            ->label('Class Teacher')
                            ->relationship('classTeacher', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                            )
                            ->nullable(),
                        Forms\Components\Select::make('room_id')
                            ->label('Room')
                            ->relationship('room', 'name_en')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('class_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('class_name')
                    ->label('Name')
                    ->sortable()
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('grade.name_en')
                    ->label('Grade')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('classTeacher')
                    ->label('Class Teacher')
                    ->formatStateUsing(
                        static fn (AdminClassAllocation $record): ?string => $record->classTeacher
                            ? trim(($record->classTeacher->first_name_en ?? '').' '.($record->classTeacher->last_name_en ?? ''))
                            : null
                    )
                    ->toggleable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'completed' => 'gray',
                        default => 'warning',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('max_students')
                    ->label('Cap')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('classSubjects_count')
                    ->label('Subjects')
                    ->counts('classSubjects')
                    ->sortable(),
                Tables\Columns\TextColumn::make('studentEnrollments_count')
                    ->label('Students')
                    ->counts('studentEnrollments')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('grade_id')
                    ->label('Grade')
                    ->relationship('grade', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'completed' => 'Completed',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete class allocation')
                    ->modalDescription('This will soft-delete the class allocation and detach related data.')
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
        return [
            ClassSubjectsRelationManager::class,
            TeacherSubjectAllocationsRelationManager::class,
            StudentEnrollmentsRelationManager::class,
            TimetablesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdminClassAllocations::route('/'),
            'create' => Pages\CreateAdminClassAllocation::route('/create'),
            'view' => Pages\ViewAdminClassAllocation::route('/{record}'),
            'edit' => Pages\EditAdminClassAllocation::route('/{record}/edit'),
        ];
    }
}
