<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource\Pages;
use App\Models\Admin\AdminTeacherSubjectAllocation;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminTeacherSubjectAllocationResource extends Resource
{
    protected static ?string $model = AdminTeacherSubjectAllocation::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Teacher Subject Allocations';

    protected static ?int $navigationSort = 19;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Allocation')->columns(2)->schema([
                Forms\Components\Select::make('staff_id')->relationship('staff', 'first_name_en')->searchable()->preload()->required(),
                Forms\Components\Select::make('subject_id')->relationship('subject', 'name_en')->searchable()->preload()->required(),
                Forms\Components\Select::make('class_allocation_id')->relationship('classAllocation', 'class_name')->searchable()->preload()->required(),
                Forms\Components\Select::make('academic_year_id')->relationship('academicYear', 'name_en')->searchable()->preload()->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('staff')->label('Staff')->formatStateUsing(fn ($record) => $record->staff ? trim(($record->staff->first_name_en ?? '').' '.($record->staff->last_name_en ?? '')) : null)->sortable()->searchable(),
            Tables\Columns\TextColumn::make('subject.name_en')->label('Subject')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('classAllocation.class_name')->label('Class')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('academicYear.name_en')->label('Academic Year')->sortable()->toggleable(),
            Tables\Columns\TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable(),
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
            'index' => Pages\ListAdminTeacherSubjectAllocations::route('/'),
            'create' => Pages\CreateAdminTeacherSubjectAllocation::route('/create'),
            'view' => Pages\ViewAdminTeacherSubjectAllocation::route('/{record}'),
            'edit' => Pages\EditAdminTeacherSubjectAllocation::route('/{record}/edit'),
        ];
    }
}
