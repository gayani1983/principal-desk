<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers;

use App\Models\Student\StudentVaccination;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentVaccinationRelationManager extends RelationManager
{
    protected static string $relationship = 'studentVaccinations';

    protected static ?string $title = 'Vaccinations';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Vaccine Name')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\DatePicker::make('date_taken')
                        ->label('Date Taken')
                        ->native(false)
                        ->required(),
                    Forms\Components\TextInput::make('where_taken')
                        ->label('Where Taken')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('record_url')
                        ->label('Record Link')
                        ->maxLength(2048)
                        ->url()
                        ->nullable(),
                ])
                ->columns(2),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Vaccine')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(50) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('date_taken')
                    ->label('Date Taken')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('where_taken')
                    ->label('Where Taken')
                    ->toggleable(),
            ])
            ->defaultSort('date_taken', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('name')
                            ->label('Vaccine'),
                        InfolistComponents\TextEntry::make('date_taken')
                            ->label('Date Taken')
                            ->date(),
                        InfolistComponents\TextEntry::make('where_taken')
                            ->label('Where Taken'),
                        InfolistComponents\TextEntry::make('record_url')
                            ->label('Record Link')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentVaccination $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
            ])
            ->toolbarActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof StudentVaccination) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['student_id'] = $this->ownerRecord->getKey();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['student_id'] = $this->ownerRecord->getKey();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
