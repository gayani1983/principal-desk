<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource\RelationManagers;

use App\Models\Inventory\InventoryBoardOfSurveyDetail;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Illuminate\Support\Facades\Auth;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';

    protected static ?string $title = 'Survey Items';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Ledger vs. Physical Stock')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('item_master_id')
                        ->label('Item')
                        ->relationship('item', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\TextInput::make('balance_by_ledger')
                        ->label('Balance by Ledger')
                        ->numeric()
                        ->required(),
                    Forms\Components\TextInput::make('stock_in_hand')
                        ->label('Stock in Hand')
                        ->numeric()
                        ->required(),
                    Forms\Components\TextInput::make('surplus')
                        ->label('Surplus')
                        ->numeric()
                        ->default(0)
                        ->helperText('Calculated from Stock - Ledger when positive.')
                        ->nullable(),
                    Forms\Components\TextInput::make('shortage')
                        ->label('Shortage')
                        ->numeric()
                        ->default(0)
                        ->helperText('Calculated from Ledger - Stock when positive.')
                        ->nullable(),
                ]),
            Components\Section::make('Notes')
                ->collapsible()
                ->collapsed()
                ->schema([
                    Forms\Components\Textarea::make('note_en')
                        ->label('Note (English)')
                        ->rows(3)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('note_ta_uni')
                        ->label('Note (Tamil - Unicode)')
                        ->rows(3)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('note_si_uni')
                        ->label('Note (Sinhala - Unicode)')
                        ->rows(3)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('note_ta_ttf')
                        ->label('Note (Tamil - TTF)')
                        ->rows(3)
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('note_si_ttf')
                        ->label('Note (Sinhala - TTF)')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item.item_code')
                    ->label('Item Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('item.name_en')
                    ->label('Item')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('balance_by_ledger')
                    ->label('Ledger')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('stock_in_hand')
                    ->label('Stock')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('surplus')
                    ->label('Surplus')
                    ->numeric(2)
                    ->color(fn ($state) => $state > 0 ? 'success' : null)
                    ->sortable(),
                Tables\Columns\TextColumn::make('shortage')
                    ->label('Shortage')
                    ->numeric(2)
                    ->color(fn ($state) => $state > 0 ? 'danger' : null)
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('item_master_id')
                    ->label('Item')
                    ->relationship('item', 'name_en'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (InventoryBoardOfSurveyDetail $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    }),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\ForceDeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof InventoryBoardOfSurveyDetail) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data = $this->applyDifferenceCalculations($data);

        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data = $this->applyDifferenceCalculations($data);

        $data['updated_by'] = Auth::id();

        return $data;
    }

    private function applyDifferenceCalculations(array $data): array
    {
        $ledger = (float) ($data['balance_by_ledger'] ?? 0);
        $stock = (float) ($data['stock_in_hand'] ?? 0);
        $difference = $stock - $ledger;

        $data['surplus'] = max($difference, 0);
        $data['shortage'] = max(-$difference, 0);

        return $data;
    }
}
