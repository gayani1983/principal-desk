<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources;

use App\Filament\Admin\Clusters\Inventory\Inventory as InventoryCluster;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryTransactionResource\Pages;
use App\Models\Inventory\InventoryTransaction;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class InventoryTransactionResource extends Resource
{
    protected static ?string $model = InventoryTransaction::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-arrows-right-left';

    public static function getCluster(): ?string
    {
        return InventoryCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Transactions';
    }

    public static function form(Schema $schema): Schema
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
                    Forms\Components\Select::make('item_master_id')
                        ->label('Item')
                        ->relationship('item', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\Select::make('section_id')
                        ->label('Section')
                        ->relationship('section', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\DatePicker::make('transaction_date')
                        ->label('Date')
                        ->required()
                        ->closeOnDateSelection(),
                    Forms\Components\Select::make('transaction_type')
                        ->label('Type')
                        ->options($transactionTypes)
                        ->required()
                        ->native(false),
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

    public static function table(Table $table): Table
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
                Tables\Columns\TextColumn::make('item.item_code')
                    ->label('Item Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('item.name_en')
                    ->label('Item')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('section.name_en')
                    ->label('Section')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('transaction_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => $state ? ($transactionTypes[$state] ?? $state) : null)
                    ->sortable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('voucher_no')
                    ->label('Voucher No.')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('transaction_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('transaction_type')
                    ->label('Type')
                    ->options($transactionTypes),
                Tables\Filters\Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('From'),
                        Forms\Components\DatePicker::make('until')->label('Until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($query, $date) => $query->whereDate('transaction_date', '>=', $date))
                        ->when($data['until'] ?? null, fn ($query, $date) => $query->whereDate('transaction_date', '<=', $date))),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('item.item_code')->label('Item Code'),
                        InfolistComponents\TextEntry::make('item.name_en')->label('Item Name'),
                        InfolistComponents\TextEntry::make('section.name_en')->label('Section'),
                        InfolistComponents\TextEntry::make('transaction_date')->label('Date')->date(),
                        InfolistComponents\TextEntry::make('transaction_type')
                            ->label('Type')
                            ->formatStateUsing(fn (?string $state): ?string => $state ? ($transactionTypes[$state] ?? $state) : null),
                        InfolistComponents\TextEntry::make('quantity')->label('Quantity'),
                        InfolistComponents\TextEntry::make('voucher_no')->label('Voucher No.'),
                        InfolistComponents\TextEntry::make('ledger_book_no')->label('Ledger Book No.'),
                        InfolistComponents\TextEntry::make('ledger_page_no')->label('Ledger Page No.'),
                        InfolistComponents\TextEntry::make('from_whom_received')->label('From / To'),
                        InfolistComponents\TextEntry::make('note_en')->label('Note (English)')->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (InventoryTransaction $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
                Actions\RestoreAction::make(),
                Actions\ForceDeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof InventoryTransaction) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                    Actions\RestoreBulkAction::make(),
                    Actions\ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInventoryTransactions::route('/'),
            'create' => Pages\CreateInventoryTransaction::route('/create'),
            'edit' => Pages\EditInventoryTransaction::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
