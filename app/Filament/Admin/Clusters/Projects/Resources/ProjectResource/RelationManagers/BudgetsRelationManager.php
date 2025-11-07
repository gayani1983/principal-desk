<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BudgetsRelationManager extends RelationManager
{
    protected static string $relationship = 'budgets';

    protected static ?string $title = 'Budget Lines';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Budget Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('plan_expense_source_id')
                            ->label('Expense Source')
                            ->relationship('expenseSource', 'title_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('proposed_amount')
                            ->label('Proposed Amount')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->step('0.01'),
                        Forms\Components\TextInput::make('approved_amount')
                            ->label('Approved Amount')
                            ->numeric()
                            ->nullable()
                            ->minValue(0)
                            ->step('0.01'),
                        Forms\Components\Textarea::make('budget_details_json')
                            ->label('Budget Details (JSON)')
                            ->rows(3)
                            ->nullable()
                            ->columnSpanFull()
                            ->rule('json'),
                    ]),
                Components\Section::make('Remarks')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('remarks_en')
                            ->label('Remarks (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('remarks_ta_uni')
                            ->label('Remarks (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('remarks_si_uni')
                            ->label('Remarks (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('remarks_ta_ttf')
                            ->label('Remarks (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('remarks_si_ttf')
                            ->label('Remarks (SI TTF)')
                            ->maxLength(191),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('expenseSource.title_en')
                    ->label('Expense Source')
                    ->badge()
                    ->searchable(),
                TextColumn::make('proposed_amount')
                    ->label('Proposed')
                    ->money('LKR')
                    ->sortable(),
                TextColumn::make('approved_amount')
                    ->label('Approved')
                    ->money('LKR')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('plan_expense_source_id')
                    ->label('Expense Source')
                    ->relationship('expenseSource', 'title_en'),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->mutateFormDataBeforeCreate(function (array $data): array {
                        $userId = Auth::id();
                        $data['created_by'] = $userId;
                        $data['updated_by'] = $userId;

                        return $data;
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->mutateFormDataBeforeSave(function (array $data): array {
                        $data['updated_by'] = Auth::id();

                        return $data;
                    }),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete budget line')
                    ->modalDescription('This will soft-delete the budget entry.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
