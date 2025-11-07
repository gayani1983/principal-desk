<?php

namespace App\Filament\Admin\Clusters\Finance\Resources;

use App\Filament\Admin\Clusters\Finance\Finance as FinanceCluster;
use App\Filament\Admin\Clusters\Finance\Resources\FinanceAccountResource\Pages;
use App\Models\Finance\FinanceAccount;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class FinanceAccountResource extends Resource
{
    protected static ?string $model = FinanceAccount::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getCluster(): ?string
    {
        return FinanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Accounts';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Account Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('account_code')
                        ->label('Code')
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\Select::make('type')
                        ->required()
                        ->options([
                            'income' => 'Income',
                            'expense' => 'Expense',
                        ])
                        ->native(false),
                ]),
            Components\Section::make('Titles')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title_en')->label('Title (EN)')->required()->maxLength(191),
                    Forms\Components\TextInput::make('title_ta_uni')->label('Title (TA)')->maxLength(191),
                    Forms\Components\TextInput::make('title_si_uni')->label('Title (SI)')->maxLength(191),
                    Forms\Components\TextInput::make('title_ta_ttf')->label('Title (TA TTF)')->maxLength(191),
                    Forms\Components\TextInput::make('title_si_ttf')->label('Title (SI TTF)')->maxLength(191),
                ]),
            Components\Section::make('Groups')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('group_en')->label('Group (EN)')->maxLength(191),
                    Forms\Components\TextInput::make('group_ta_uni')->label('Group (TA)')->maxLength(191),
                    Forms\Components\TextInput::make('group_si_uni')->label('Group (SI)')->maxLength(191),
                    Forms\Components\TextInput::make('group_ta_ttf')->label('Group (TA TTF)')->maxLength(191),
                    Forms\Components\TextInput::make('group_si_ttf')->label('Group (SI TTF)')->maxLength(191),
                ]),
            Components\Section::make('Descriptions')
                ->columns(2)
                ->schema([
                    Forms\Components\Textarea::make('description_en')->label('Description (EN)')->rows(3),
                    Forms\Components\Textarea::make('description_ta_uni')->label('Description (TA)')->rows(3),
                    Forms\Components\Textarea::make('description_si_uni')->label('Description (SI)')->rows(3),
                    Forms\Components\Textarea::make('description_ta_ttf')->label('Description (TA TTF)')->rows(3),
                    Forms\Components\Textarea::make('description_si_ttf')->label('Description (SI TTF)')->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'income' ? 'success' : 'danger')
                    ->sortable(),
                Tables\Columns\TextColumn::make('group_en')
                    ->label('Group (EN)')
                    ->toggleable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->label('Updated')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(function (FinanceAccount $record): void {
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
            'index' => Pages\ListFinanceAccounts::route('/'),
            'create' => Pages\CreateFinanceAccount::route('/create'),
            'edit' => Pages\EditFinanceAccount::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->latest('updated_at');
    }

    public static function getModelLabel(): string
    {
        return 'Finance Account';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Finance Accounts';
    }

    public static function canCreate(): bool
    {
        return true;
    }
}
