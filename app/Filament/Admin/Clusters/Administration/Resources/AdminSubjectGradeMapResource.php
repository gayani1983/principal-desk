<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource\Pages;
use App\Models\Admin\AdminSubjectGradeMap;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminSubjectGradeMapResource extends Resource
{
    protected static ?string $model = AdminSubjectGradeMap::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Subject Grade Map';

    protected static ?int $navigationSort = 17;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Mapping')->columns(2)->schema([
                Forms\Components\Select::make('subject_id')->relationship('subject', 'name_en')->required()->searchable()->preload(),
                Forms\Components\Select::make('grade_id')->relationship('grade', 'name_en')->required()->searchable()->preload(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('subject.name_en')->label('Subject')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('grade.name_en')->label('Grade')->sortable()->searchable(),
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
            'index' => Pages\ListAdminSubjectGradeMaps::route('/'),
            'create' => Pages\CreateAdminSubjectGradeMap::route('/create'),
            'view' => Pages\ViewAdminSubjectGradeMap::route('/{record}'),
            'edit' => Pages\EditAdminSubjectGradeMap::route('/{record}/edit'),
        ];
    }
}
