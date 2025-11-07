<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource\Pages;
use App\Filament\Admin\Clusters\ScienceLab\ScienceLab;
use App\Models\MasterStaff;
use App\Models\ScienceLab\ScienceLabItemDefinition;
use App\Models\ScienceLab\ScienceLabStock;
use App\Models\ScienceLab\ScienceLabStockTransaction;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class ScienceLabStockTransactionResource extends Resource
{
    protected static ?string $model = ScienceLabStockTransaction::class;

    protected static ?string $modelLabel = 'Stock Transaction';

    protected static ?string $pluralModelLabel = 'Stock Transactions';

    protected static ?string $cluster = ScienceLab::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-chart-bar';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Transaction Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('stock_id')
                            ->label('Stock Item')
                            ->relationship('stock', 'id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(static fn (ScienceLabStock $record): string => self::formatStockLabel($record)),
                        Forms\Components\Select::make('transaction_type')
                            ->label('Transaction Type')
                            ->options(self::transactionTypeOptions())
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('quantity_change')
                            ->label('Quantity Change')
                            ->numeric()
                            ->step('0.01')
                            ->nullable()
                            ->suffix(fn (callable $get): ?string => self::resolveMeasurementUnit($get('stock_id')))
                            ->helperText('Use positive values for additions and negative for consumption.'),
                        Forms\Components\Select::make('staff_id')
                            ->label('Recorded By')
                            ->relationship('staff', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(static fn (MasterStaff $record): string => self::formatStaffLabel($record)),
                    ]),
                Components\Section::make('Notes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('notes_en')
                            ->label('Notes (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_uni')
                            ->label('Notes (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_uni')
                            ->label('Notes (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_ttf')
                            ->label('Notes (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_ttf')
                            ->label('Notes (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Logged At')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('stock.itemDefinition.name_en')
                    ->label('Item')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('transaction_type')
                    ->label('Type')
                    ->badge()
                    ->color(static fn (string $state): string => match ($state) {
                        'add_new_stock' => 'success',
                        'consume_quantity' => 'warning',
                        'mark_damaged', 'mark_expired' => 'danger',
                        'dispose_item' => 'secondary',
                        'send_for_repair' => 'info',
                        'return_from_repair' => 'success',
                        'mark_for_sale' => 'primary',
                        'item_sold' => 'success',
                        default => 'secondary',
                    })
                    ->formatStateUsing(static fn (string $state): string => Str::headline($state)),
                TextColumn::make('quantity_change')
                    ->label('Quantity Change')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(fn ($record): ?string => $record->stock?->itemDefinition?->measurement_unit_en)
                    ->toggleable(),
                TextColumn::make('staff')
                    ->label('Recorded By')
                    ->getStateUsing(static fn (ScienceLabStockTransaction $record): ?string => $record->staff ? self::formatStaffLabel($record->staff) : null),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete transaction log')
                    ->modalDescription('This will remove the selected transaction from the audit log.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListScienceLabStockTransactions::route('/'),
            'create' => Pages\CreateScienceLabStockTransaction::route('/create'),
            'edit' => Pages\EditScienceLabStockTransaction::route('/{record}/edit'),
        ];
    }

    private static function transactionTypeOptions(): array
    {
        return [
            'add_new_stock' => 'Add New Stock',
            'consume_quantity' => 'Consume Quantity',
            'mark_damaged' => 'Mark Damaged',
            'mark_expired' => 'Mark Expired',
            'dispose_item' => 'Dispose Item',
            'send_for_repair' => 'Send for Repair',
            'return_from_repair' => 'Return from Repair',
            'mark_for_sale' => 'Mark for Sale',
            'item_sold' => 'Item Sold',
        ];
    }

    private static function resolveMeasurementUnit(?int $stockId): ?string
    {
        if (! $stockId) {
            return null;
        }

        $definitionId = ScienceLabStock::query()
            ->whereKey($stockId)
            ->value('item_definition_id');

        if (! $definitionId) {
            return null;
        }

        return ScienceLabItemDefinition::query()
            ->whereKey($definitionId)
            ->value('measurement_unit_en');
    }

    private static function formatStockLabel(ScienceLabStock $stock): string
    {
        $item = $stock->itemDefinition;

        return trim(Str::of($item?->name_en ?? 'Stock #'.$stock->id)
            ->append($stock->serial_or_asset_tag ? ' • '.$stock->serial_or_asset_tag : '')
            ->value());
    }

    private static function formatStaffLabel(MasterStaff $staff): string
    {
        return trim(Arr::join([
            $staff->emp_no,
            $staff->first_name_en,
            $staff->last_name_en,
        ], ' '));
    }
}
