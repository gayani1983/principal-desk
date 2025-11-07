<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource\RelationManagers;

use App\Models\Inventory\InventoryTransaction;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Illuminate\Support\Facades\Auth;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';

    protected static ?string $title = 'Transactions';

    public function form(Schema $schema): Schema
    {
        $transactionTypes = [
            'received' => 'Received',
            'issued' => 'Issued',
            'discarded' => 'Discarded',
            'sold_by_survey' => 'Sold by Survey',
            'sent_for_repair' => 'Sent for Repair',
            'returned_from_repair' => 'Returned from Repair',
            'adjustment_surplus' => 'Adjustment (Surplus)',
            'adjustment_shortage' => 'Adjustment (Shortage)',
        ];

        return $schema->schema([
            Components\Section::make('Transaction Details')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('transaction_date')
                        ->label('Date')
                        ->required()
                        ->closeOnDateSelection(),
                    Forms\Components\Select::make('transaction_type')
                        ->label('Type')
                        ->options($transactionTypes)
                        ->required()
                        ->native(false),
                    Forms\Components\Select::make('section_id')
                        ->label('Section')
                        ->relationship('section', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\TextInput::make('quantity')
                        ->label('Quantity')
                        ->numeric()
                        ->minValue(0.01)
                        ->required(),
                    Forms\Components\TextInput::make('voucher_no')
                        ->label('Voucher No.')
                        ->maxLength(100),
                    Forms\Components\TextInput::make('ledger_book_no')
                        ->label('Ledger Book No.')
                        ->maxLength(50),
                    Forms\Components\TextInput::make('ledger_page_no')
                        ->label('Ledger Page No.')
                        ->maxLength(50),
                    Forms\Components\TextInput::make('from_whom_received')
                        ->label('From / To')
                        ->maxLength(191)
                        ->columnSpanFull(),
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
        $transactionTypes = [
            'received' => 'Received',
            'issued' => 'Issued',
            'discarded' => 'Discarded',
            'sold_by_survey' => 'Sold by Survey',
            'sent_for_repair' => 'Sent for Repair',
            'returned_from_repair' => 'Returned from Repair',
            'adjustment_surplus' => 'Adjustment (Surplus)',
            'adjustment_shortage' => 'Adjustment (Shortage)',
        ];

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('transaction_type')
                    ->label('Type')
                    ->formatStateUsing(fn (?string $state): ?string => $state ? ($transactionTypes[$state] ?? $state) : null)
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('section.name_en')
                    ->label('Section')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('voucher_no')
                    ->label('Voucher')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('ledger_book_no')
                    ->label('Ledger Book')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('transaction_type')
                    ->label('Type')
                    ->options($transactionTypes),
                Tables\Filters\Filter::make('current_year')
                    ->label('Current Year')
                    ->query(fn ($query) => $query->whereYear('transaction_date', now()->year)),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (InventoryTransaction $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof InventoryTransaction) {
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
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
