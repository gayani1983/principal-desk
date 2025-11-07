<?php

namespace App\Filament\Admin\Clusters\Finance\Resources;

use App\Filament\Admin\Clusters\Finance\Finance as FinanceCluster;
use App\Filament\Admin\Clusters\Finance\Resources\FinancePaymentMethodResource\Pages;
use App\Models\Finance\FinancePaymentMethod;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class FinancePaymentMethodResource extends Resource
{
    protected static ?string $model = FinancePaymentMethod::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-credit-card';

    public static function getCluster(): ?string
    {
        return FinanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Payment Methods';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Names')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name_en')
                        ->label('Name (EN)')
                        ->required()
                        ->maxLength(150)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('name_ta_uni')
                        ->label('Name (TA)')
                        ->maxLength(150),
                    Forms\Components\TextInput::make('name_si_uni')
                        ->label('Name (SI)')
                        ->maxLength(150),
                    Forms\Components\TextInput::make('name_ta_ttf')
                        ->label('Name (TA TTF)')
                        ->maxLength(150),
                    Forms\Components\TextInput::make('name_si_ttf')
                        ->label('Name (SI TTF)')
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
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(function (FinancePaymentMethod $record): void {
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
            'index' => Pages\ListFinancePaymentMethods::route('/'),
            'create' => Pages\CreateFinancePaymentMethod::route('/create'),
            'edit' => Pages\EditFinancePaymentMethod::route('/{record}/edit'),
        ];
    }
}
