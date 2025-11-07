<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource\Pages;
use App\Models\Plan\PlanActivity;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class PlanActivityResource extends Resource
{
    protected static ?string $model = PlanActivity::class;

    protected static ?string $cluster = Plan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Activities';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('output_id')
                            ->label('Output')
                            ->relationship('output', 'title_en')
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50)
                            ->rule(fn (callable $get, ?PlanActivity $record) => Rule::unique('plan_activities', 'code')
                                ->ignore($record)
                                ->where(fn ($query) => $query->where('output_id', $get('output_id')))),
                        Forms\Components\Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'active' => 'Active',
                                'archived' => 'Archived',
                            ])
                            ->default('active')
                            ->native(false),
                        Forms\Components\TextInput::make('order_no')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(32767)
                            ->label('Order')
                            ->nullable(),
                    ]),
                Components\Section::make('Titles')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title_en')
                            ->label('Title (EN)')
                            ->required()
                            ->maxLength(200),
                        Forms\Components\TextInput::make('title_ta')
                            ->label('Title (TA)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('title_si')
                            ->label('Title (SI)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('title_ta_ttf')
                            ->label('Title (TA TTF)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('title_si_ttf')
                            ->label('Title (SI TTF)')
                            ->maxLength(200),
                    ]),
                Components\Section::make('Catalog References')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('kpis')
                            ->label('KPIs')
                            ->relationship('kpis', 'name_en')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('dataSources')
                            ->label('Data Sources')
                            ->relationship('dataSources', 'name_en')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('risks')
                            ->label('Risks')
                            ->relationship('risks', 'name_en')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
                Components\Section::make('Assignment')
                    ->columns(1)
                    ->schema([
                        Forms\Components\TextInput::make('responsibility')
                            ->label('Responsibility')
                            ->maxLength(200)
                            ->nullable(),
                    ]),
                Components\Section::make('Financial Codes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('expense_code')
                            ->label('Expense Code')
                            ->maxLength(50)
                            ->nullable(),
                        Forms\Components\TextInput::make('income_code')
                            ->label('Income Code')
                            ->maxLength(50)
                            ->nullable(),
                        Forms\Components\Select::make('expenseSources')
                            ->label('Expense Sources')
                            ->relationship('expenseSources', 'title_en')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('incomeSources')
                            ->label('Income Sources')
                            ->relationship('incomeSources', 'title_en')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('output.outcome.impact.component.thrustArea.title_en')
                    ->label('Thrust Area')
                    ->toggleable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('output.outcome.impact.component.title_en')
                    ->label('Component')
                    ->toggleable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('output.outcome.impact.title_en')
                    ->label('Impact')
                    ->toggleable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('output.outcome.title_en')
                    ->label('Outcome')
                    ->toggleable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('output.title_en')
                    ->label('Output')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'draft' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('kpis.name_en')
                    ->label('KPIs')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limitList(3),
                Tables\Columns\TextColumn::make('dataSources.name_en')
                    ->label('Data Sources')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limitList(3),
                Tables\Columns\TextColumn::make('risks.name_en')
                    ->label('Risks')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limitList(3),
                Tables\Columns\TextColumn::make('expenseSources.title_en')
                    ->label('Expense Sources')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limitList(3),
                Tables\Columns\TextColumn::make('incomeSources.title_en')
                    ->label('Income Sources')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limitList(3),
                Tables\Columns\TextColumn::make('order_no')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('output_id')
                    ->label('Output')
                    ->relationship('output', 'title_en'),
                Tables\Filters\SelectFilter::make('kpis')
                    ->label('KPIs')
                    ->multiple()
                    ->relationship('kpis', 'name_en'),
                Tables\Filters\SelectFilter::make('dataSources')
                    ->label('Data Sources')
                    ->multiple()
                    ->relationship('dataSources', 'name_en'),
                Tables\Filters\SelectFilter::make('risks')
                    ->label('Risks')
                    ->multiple()
                    ->relationship('risks', 'name_en'),
                Tables\Filters\SelectFilter::make('expenseSources')
                    ->label('Expense Sources')
                    ->multiple()
                    ->relationship('expenseSources', 'title_en'),
                Tables\Filters\SelectFilter::make('incomeSources')
                    ->label('Income Sources')
                    ->multiple()
                    ->relationship('incomeSources', 'title_en'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'active' => 'Active',
                        'archived' => 'Archived',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete activity')
                    ->modalDescription('This will soft-delete the record.')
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
            'index' => Pages\ListPlanActivities::route('/'),
            'create' => Pages\CreatePlanActivity::route('/create'),
            'view' => Pages\ViewPlanActivity::route('/{record}'),
            'edit' => Pages\EditPlanActivity::route('/{record}/edit'),
        ];
    }
}
