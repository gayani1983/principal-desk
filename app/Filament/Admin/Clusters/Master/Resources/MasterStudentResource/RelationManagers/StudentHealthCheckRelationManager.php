<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers;

use App\Models\Student\StudentHealthCheck;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StudentHealthCheckRelationManager extends RelationManager
{
    protected static string $relationship = 'studentHealthChecks';

    protected static ?string $title = 'Health Checks';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make()
                ->schema([
                    Forms\Components\DatePicker::make('check_date')
                        ->label('Check Date')
                        ->native(false)
                        ->required(),
                    Forms\Components\TextInput::make('height_cm')
                        ->label('Height (cm)')
                        ->numeric()
                        ->step('0.01')
                        ->nullable(),
                    Forms\Components\TextInput::make('weight_kg')
                        ->label('Weight (kg)')
                        ->numeric()
                        ->step('0.01')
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
                Tables\Columns\TextColumn::make('check_date')
                    ->label('Check Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('height_cm')
                    ->label('Height (cm)')
                    ->formatStateUsing(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' cm' : null)
                    ->alignRight(),
                Tables\Columns\TextColumn::make('weight_kg')
                    ->label('Weight (kg)')
                    ->formatStateUsing(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' kg' : null)
                    ->alignRight(),
            ])
            ->defaultSort('check_date', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('check_date')
                            ->label('Check Date')
                            ->date(),
                        InfolistComponents\TextEntry::make('height_cm')
                            ->label('Height (cm)')
                            ->state(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' cm' : null),
                        InfolistComponents\TextEntry::make('weight_kg')
                            ->label('Weight (kg)')
                            ->state(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' kg' : null),
                        InfolistComponents\TextEntry::make('notes')
                            ->label('Notes')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentHealthCheck $record): void {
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
                                if ($record instanceof StudentHealthCheck) {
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
