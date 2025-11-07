<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource\Pages;
use App\Models\Admin\AdminStudentEnrollment;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminStudentEnrollmentResource extends Resource
{
    protected static ?string $model = AdminStudentEnrollment::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Student Enrollments';

    protected static ?int $navigationSort = 16;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Enrollment')->columns(2)->schema([
                Forms\Components\Select::make('student_id')->relationship('student', 'first_name_en')->required()->searchable()->preload(),
                Forms\Components\Select::make('class_allocation_id')->relationship('classAllocation', 'class_name')->required()->searchable()->preload(),
                Forms\Components\Select::make('academic_year_id')->relationship('academicYear', 'name_en')->required()->searchable()->preload(),
                Forms\Components\DatePicker::make('enrollment_date')->required(),
                Forms\Components\DatePicker::make('exit_date')->nullable(),
                Forms\Components\Select::make('status')->options(['enrolled' => 'Enrolled', 'completed' => 'Completed', 'transferred' => 'Transferred'])->default('enrolled'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('student')->label('Student')->formatStateUsing(fn ($record) => $record->student ? trim(($record->student->first_name_en ?? '').' '.($record->student->last_name_en ?? '')) : null)->sortable()->searchable(),
            Tables\Columns\TextColumn::make('classAllocation.class_name')->label('Class')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('academicYear.name_en')->label('Academic Year')->sortable()->toggleable(),
            Tables\Columns\TextColumn::make('enrollment_date')->label('Enrolled')->date()->sortable(),
            Tables\Columns\TextColumn::make('status')->badge()->sortable(),
        ])->recordActions([
            Actions\EditAction::make(),
            Actions\ViewAction::make(),
            Actions\ViewAction::make(),
        ])->toolbarActions([
            Actions\ViewAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdminStudentEnrollments::route('/'),
            'create' => Pages\CreateAdminStudentEnrollment::route('/create'),
            'view' => Pages\ViewAdminStudentEnrollment::route('/{record}'),
            'edit' => Pages\EditAdminStudentEnrollment::route('/{record}/edit'),
        ];
    }
}
