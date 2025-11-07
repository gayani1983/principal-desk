<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource\RelationManagers;

use App\Models\Seqi\EvaluationEvidenceLink;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EvidenceLinksRelationManager extends RelationManager
{
    protected static string $relationship = 'evidenceLinks';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Evidence Link')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('linkable_module')
                        ->label('Module Name')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('linkable_record_id')
                        ->label('Record ID')
                        ->numeric()
                        ->required(),
                ]),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('linkable_module')
                    ->label('Module')
                    ->searchable(),
                Tables\Columns\TextColumn::make('linkable_record_id')
                    ->label('Record ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(static function (array $data): array {
                        $data['created_by'] = Auth::id();
                        $data['updated_by'] = Auth::id();

                        return $data;
                    }),
            ])
            ->recordActions([
                Tables\Actions\EditAction::make()
                    ->mutateFormDataUsing(static function (array $data): array {
                        $data['updated_by'] = Auth::id();

                        return $data;
                    }),
                Tables\Actions\DeleteAction::make()
                    ->before(static function (EvaluationEvidenceLink $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    }),
            ]);
    }
}
