<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ClassSubjectsRelationManager extends RelationManager
{
    protected static string $relationship = 'classSubjects';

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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Remove subject')
                    ->modalDescription('This will detach the subject from the class.')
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
        $owner = $this->getOwnerRecord();
        $userId = Auth::id();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $owner = $this->getOwnerRecord();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
