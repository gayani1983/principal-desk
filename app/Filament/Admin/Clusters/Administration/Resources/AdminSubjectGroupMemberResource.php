<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupMemberResource\Pages;
use App\Models\Admin\AdminSubjectGroupMember;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminSubjectGroupMemberResource extends Resource
{
    protected static ?string $model = AdminSubjectGroupMember::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-group';

    protected static ?string $navigationLabel = 'Subject Group Members';

    protected static ?int $navigationSort = 18;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Membership')->columns(2)->schema([
                Forms\Components\Select::make('subject_group_id')->relationship('subjectGroup', 'group_name')->required()->searchable()->preload(),
                Forms\Components\Select::make('subject_id')->relationship('subject', 'name_en')->required()->searchable()->preload(),
                Forms\Components\Select::make('grade_id')->relationship('grade', 'name_en')->nullable()->searchable()->preload(),
                Forms\Components\Select::make('academic_year_id')->relationship('academicYear', 'name_en')->required()->searchable()->preload(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('subjectGroup.group_name')->label('Group')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('subject.name_en')->label('Subject')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('grade.name_en')->label('Grade')->sortable()->toggleable(),
            Tables\Columns\TextColumn::make('academicYear.name_en')->label('Academic Year')->sortable()->toggleable(),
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
            'index' => Pages\ListAdminSubjectGroupMembers::route('/'),
            'create' => Pages\CreateAdminSubjectGroupMember::route('/create'),
            'view' => Pages\ViewAdminSubjectGroupMember::route('/{record}'),
            'edit' => Pages\EditAdminSubjectGroupMember::route('/{record}/edit'),
        ];
    }
}
