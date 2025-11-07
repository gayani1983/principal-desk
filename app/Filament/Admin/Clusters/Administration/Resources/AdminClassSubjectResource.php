<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource\Pages;
use App\Models\Admin\AdminClassSubject;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminClassSubjectResource extends Resource
{
    protected static ?string $model = AdminClassSubject::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Class Subjects';

    protected static ?int $navigationSort = 14;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Details')->columns(2)->schema([
                Forms\Components\Select::make('class_allocation_id')->relationship('classAllocation', 'class_name')->required()->searchable()->preload(),
                Forms\Components\Select::make('subject_id')->relationship('subject', 'name_en')->required()->searchable()->preload(),
                Forms\Components\Select::make('academic_year_id')->relationship('academicYear', 'name_en')->required()->searchable()->preload(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('classAllocation.class_name')->label('Class')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('subject.name_en')->label('Subject')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('academicYear.name_en')->label('Academic Year')->sortable()->toggleable(),
            Tables\Columns\TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable(),
        ])->filters([])->recordActions([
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
            'index' => Pages\ListAdminClassSubjects::route('/'),
            'create' => Pages\CreateAdminClassSubject::route('/create'),
            'view' => Pages\ViewAdminClassSubject::route('/{record}'),
            'edit' => Pages\EditAdminClassSubject::route('/{record}/edit'),
        ];
    }
}
