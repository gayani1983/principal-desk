<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources\CircularResource\RelationManagers;

use App\Models\Document\DocLocation;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class LocationsRelationManager extends RelationManager
{
    protected static string $relationship = 'locations';

    protected static ?string $title = 'Physical Locations';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Storage Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('almirah_no')
                        ->label('Almirah No.')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('track_no')
                        ->label('Track No.')
                        ->maxLength(50)
                        ->nullable(),
                    Forms\Components\TextInput::make('shelf_label')
                        ->label('Shelf Label')
                        ->maxLength(50)
                        ->nullable(),
                    Forms\Components\Textarea::make('notes')
                        ->label('Notes')
                        ->maxLength(255)
                        ->columnSpanFull()
                        ->nullable(),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('almirah_no')
                    ->label('Almirah')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('track_no')
                    ->label('Track')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('shelf_label')
                    ->label('Shelf')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(40)
                    ->tooltip(fn (?string $state): ?string => $state),
            ])
            ->defaultSort('almirah_no')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('almirah_no')
                            ->label('Almirah'),
                        InfolistComponents\TextEntry::make('track_no')
                            ->label('Track'),
                        InfolistComponents\TextEntry::make('shelf_label')
                            ->label('Shelf'),
                        InfolistComponents\TextEntry::make('notes')
                            ->label('Notes')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (DocLocation $record): void {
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
                                if ($record instanceof DocLocation) {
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
        $data['circular_id'] = $this->ownerRecord->getKey();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['circular_id'] = $this->ownerRecord->getKey();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
