<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers;

use App\Models\Student\StudentMedicalProfile;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StudentMedicalProfileRelationManager extends RelationManager
{
    protected static string $relationship = 'studentMedicalProfile';

    protected static ?string $title = 'Medical Profile';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make()
                ->schema([
                    Forms\Components\Select::make('blood_group')
                        ->label('Blood Group')
                        ->native(false)
                        ->options([
                            'A+' => 'A+',
                            'A-' => 'A-',
                            'B+' => 'B+',
                            'B-' => 'B-',
                            'AB+' => 'AB+',
                            'AB-' => 'AB-',
                            'O+' => 'O+',
                            'O-' => 'O-',
                        ])
                        ->nullable(),
                    Forms\Components\RichEditor::make('notes')
                        ->label('Notes')
                        ->columnSpanFull()
                        ->nullable(),
                ])
                ->columns(2),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('blood_group')
                    ->label('Blood Group')
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->visible(fn (): bool => ! $this->ownerRecord->studentMedicalProfile()->exists()),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('blood_group')
                            ->label('Blood Group')
                            ->badge(),
                        InfolistComponents\TextEntry::make('notes')
                            ->label('Notes')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentMedicalProfile $record): void {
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
                                if ($record instanceof StudentMedicalProfile) {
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
