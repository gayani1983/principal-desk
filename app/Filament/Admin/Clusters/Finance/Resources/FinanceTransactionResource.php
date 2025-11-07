<?php

namespace App\Filament\Admin\Clusters\Finance\Resources;

use App\Filament\Admin\Clusters\Finance\Finance as FinanceCluster;
use App\Filament\Admin\Clusters\Finance\Resources\FinanceTransactionResource\Pages;
use App\Models\Finance\FinanceAccount;
use App\Models\Finance\FinanceTransaction;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class FinanceTransactionResource extends Resource
{
    protected static ?string $model = FinanceTransaction::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-wallet';

    public static function getCluster(): ?string
    {
        return FinanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Transactions';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Transaction Details')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('transaction_date')
                        ->label('Date')
                        ->required(),
                    Forms\Components\Select::make('finance_account_id')
                        ->label('Account')
                        ->relationship('account', 'title_en')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, callable $set): void {
                            $set('type', FinanceAccount::query()->find($state)?->type);
                        })
                        ->afterStateHydrated(function ($state, callable $set): void {
                            $set('type', FinanceAccount::query()->find($state)?->type);
                        }),
                    Forms\Components\Select::make('type')
                        ->options([
                            'income' => 'Income',
                            'expense' => 'Expense',
                        ])
                        ->required()
                        ->disabled()
                        ->dehydrated(),
                    Forms\Components\Select::make('fund_source_id')
                        ->label('Fund Source')
                        ->relationship('fundSource', 'name_en')
                        ->searchable()
                        ->preload()
                        ->required(),
                    Forms\Components\TextInput::make('amount')
                        ->numeric()
                        ->minValue(0.01)
                        ->required(),
                    Forms\Components\Select::make('payment_method_id')
                        ->label('Payment Method')
                        ->relationship('paymentMethod', 'name_en')
                        ->searchable()
                        ->preload(),
                    Forms\Components\Select::make('staff_id')
                        ->label('Recorded By')
                        ->relationship('staff', 'first_name_en')
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(function (MasterStaff $record): string {
                            $first = trim((string) $record->first_name_en);
                            $last = trim((string) $record->last_name_en);
                            $name = trim($first.' '.$last);

                            return $name !== '' ? $name : ($record->emp_no ?? 'Staff #'.$record->getKey());
                        }),
                    Forms\Components\TextInput::make('reference_number')
                        ->maxLength(150),
                ]),
            Components\Section::make('Descriptions')
                ->columns(2)
                ->schema([
                    Forms\Components\Textarea::make('description_en')
                        ->label('Description (EN)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_ta_uni')
                        ->label('Description (TA)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_si_uni')
                        ->label('Description (SI)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_ta_ttf')
                        ->label('Description (TA TTF)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_si_ttf')
                        ->label('Description (SI TTF)')
                        ->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('account.account_code')
                    ->label('Code')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('account.title_en')
                    ->label('Account Title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fundSource.name_en')
                    ->label('Fund Source')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'income' ? 'success' : 'danger')
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->money('LKR', true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('paymentMethod.name_en')
                    ->label('Method')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'income' => 'Income',
                        'expense' => 'Expense',
                    ]),
                Tables\Filters\SelectFilter::make('fund_source_id')
                    ->label('Fund Source')
                    ->relationship('fundSource', 'name_en'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(function (FinanceTransaction $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    }),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(function ($records): void {
                            foreach ($records as $record) {
                                $record->deleted_by = Auth::id();
                                $record->saveQuietly();
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFinanceTransactions::route('/'),
            'create' => Pages\CreateFinanceTransaction::route('/create'),
            'edit' => Pages\EditFinanceTransaction::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->latest('transaction_date');
    }

    public static function getModelLabel(): string
    {
        return 'Finance Transaction';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Finance Transactions';
    }
}
