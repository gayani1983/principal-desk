<?php

namespace App\Filament\Admin\Clusters\Projects\Resources;

use App\Filament\Admin\Clusters\Projects;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource\Pages;
use App\Models\Project\ProjectBudget;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProjectBudgetResource extends Resource
{
    protected static ?string $model = ProjectBudget::class;

    protected static ?string $cluster = Projects::class;

    protected static ?string $navigationLabel = 'Budgets';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Budget Line')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Project')
                            ->relationship('project', 'title_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('plan_expense_source_id')
                            ->label('Expense Source')
                            ->relationship('expenseSource', 'title_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Textarea::make('budget_details_json')
                            ->label('Budget Details (JSON)')
                            ->rows(4)
                            ->nullable()
                            ->columnSpanFull()
                            ->rule('json'),
                    ]),
                Components\Section::make('Amounts & Remarks')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('proposed_amount')
                            ->label('Proposed Amount')
                            ->numeric()
                            ->required()
                            ->step('0.01')
                            ->minValue(0),
                        Forms\Components\TextInput::make('approved_amount')
                            ->label('Approved Amount')
                            ->numeric()
                            ->nullable()
                            ->step('0.01')
                            ->minValue(0),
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

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project.title_en')
                    ->label('Project')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('expenseSource.title_en')
                    ->label('Expense Source')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('proposed_amount')
                    ->label('Proposed')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('approved_amount')
                    ->label('Approved')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'title_en'),
                Tables\Filters\SelectFilter::make('plan_expense_source_id')
                    ->label('Expense Source')
                    ->relationship('expenseSource', 'title_en'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjectBudgets::route('/'),
            'create' => Pages\CreateProjectBudget::route('/create'),
            'view' => Pages\ViewProjectBudget::route('/{record}'),
            'edit' => Pages\EditProjectBudget::route('/{record}/edit'),
        ];
    }
}
