<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SubjectGroupMembersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    protected static ?string $recordTitleAttribute = 'subject.name_en';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Select::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'name_en')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('grade_id')
                    ->label('Grade')
                    ->relationship('grade', 'name_en')
                    ->searchable()
                    ->preload()
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('grade.name_en')
                    ->label('Grade')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('grade_id')
                    ->label('Grade')
                    ->relationship('grade', 'name_en')
                    ->searchable(),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Remove subject from group')
                    ->modalDescription('This will detach the subject mapping for the selected academic year.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();
        $owner = $this->getOwnerRecord();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $userId = Auth::id();
        $owner = $this->getOwnerRecord();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['updated_by'] = $userId;

        return $data;
    }
}
