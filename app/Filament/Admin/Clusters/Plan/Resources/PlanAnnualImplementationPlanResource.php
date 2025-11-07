<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\PlanAnnualImplementationPlanResource\Pages;
use App\Models\Plan\PlanActivity;
use App\Models\Plan\PlanAnnualImplementationPlan;
use App\Models\Plan\PlanComponent;
use App\Models\Plan\PlanImpact;
use App\Models\Plan\PlanOutcome;
use App\Models\Plan\PlanOutput;
use App\Models\Plan\PlanThrustArea;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PlanAnnualImplementationPlanResource extends Resource
{
    protected static ?string $model = PlanAnnualImplementationPlan::class;

    protected static ?string $cluster = Plan::class;

    protected static ?string $navigationLabel = 'Annual Implementation Plan';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar';

    protected static ?int $navigationSort = 41;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Planning Context')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(static fn (callable $set) => $set('plan_activity_id', null)),
                    ]),
                Components\Section::make('Hierarchy')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('plan_thrust_area_id')
                            ->label('Thrust Area')
                            ->options(static fn (): array => PlanThrustArea::query()
                                ->orderBy('title_en')
                                ->pluck('title_en', 'id')
                                ->toArray())
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(static function (callable $set): void {
                                $set('plan_component_id', null);
                                $set('plan_impact_id', null);
                                $set('plan_outcome_id', null);
                                $set('plan_output_id', null);
                                $set('plan_activity_id', null);
                            }),
                        Forms\Components\Select::make('plan_component_id')
                            ->label('Component')
                            ->options(static function (callable $get): array {
                                $thrustAreaId = $get('plan_thrust_area_id');

                                return PlanComponent::query()
                                    ->when($thrustAreaId, static fn ($query, $id) => $query->where('thrust_area_id', $id))
                                    ->orderBy('title_en')
                                    ->pluck('title_en', 'id')
                                    ->toArray();
                            })
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->disabled(static fn (callable $get): bool => ! $get('plan_thrust_area_id'))
                            ->afterStateUpdated(static function (callable $set): void {
                                $set('plan_impact_id', null);
                                $set('plan_outcome_id', null);
                                $set('plan_output_id', null);
                                $set('plan_activity_id', null);
                            }),
                        Forms\Components\Select::make('plan_impact_id')
                            ->label('Impact')
                            ->options(static function (callable $get): array {
                                $componentId = $get('plan_component_id');

                                return PlanImpact::query()
                                    ->when($componentId, static fn ($query, $id) => $query->where('component_id', $id))
                                    ->orderBy('title_en')
                                    ->pluck('title_en', 'id')
                                    ->toArray();
                            })
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->disabled(static fn (callable $get): bool => ! $get('plan_component_id'))
                            ->afterStateUpdated(static function (callable $set): void {
                                $set('plan_outcome_id', null);
                                $set('plan_output_id', null);
                                $set('plan_activity_id', null);
                            }),
                        Forms\Components\Select::make('plan_outcome_id')
                            ->label('Outcome')
                            ->options(static function (callable $get): array {
                                $impactId = $get('plan_impact_id');

                                return PlanOutcome::query()
                                    ->when($impactId, static fn ($query, $id) => $query->where('impact_id', $id))
                                    ->orderBy('title_en')
                                    ->pluck('title_en', 'id')
                                    ->toArray();
                            })
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->disabled(static fn (callable $get): bool => ! $get('plan_impact_id'))
                            ->afterStateUpdated(static function (callable $set): void {
                                $set('plan_output_id', null);
                                $set('plan_activity_id', null);
                            }),
                        Forms\Components\Select::make('plan_output_id')
                            ->label('Output')
                            ->options(static function (callable $get): array {
                                $outcomeId = $get('plan_outcome_id');

                                return PlanOutput::query()
                                    ->when($outcomeId, static fn ($query, $id) => $query->where('outcome_id', $id))
                                    ->orderBy('title_en')
                                    ->pluck('title_en', 'id')
                                    ->toArray();
                            })
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->disabled(static fn (callable $get): bool => ! $get('plan_outcome_id'))
                            ->afterStateUpdated(static function (callable $set): void {
                                $set('plan_activity_id', null);
                            }),
                        Forms\Components\Select::make('plan_activity_id')
                            ->label('Activity')
                            ->options(static function (callable $get, ?PlanAnnualImplementationPlan $record): array {
                                $outputId = $get('plan_output_id');

                                $assignedIds = PlanAnnualImplementationPlan::query()
                                    ->when($record, static fn ($query, $current) => $query->whereKeyNot($current->id))
                                    ->pluck('plan_activity_id')
                                    ->all();

                                return PlanActivity::query()
                                    ->when($outputId, static fn ($query, $id) => $query->where('output_id', $id))
                                    ->whereNotIn('id', $assignedIds)
                                    ->orderBy('title_en')
                                    ->pluck('title_en', 'id')
                                    ->toArray();
                            })
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->disabled(static fn (callable $get): bool => ! $get('plan_output_id'))
                            ->helperText('Limit one AIP entry per activity.'),
                    ]),
                Components\Section::make('Objectives & Scheduling')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('objective_summary')
                            ->label('Objective Summary')
                            ->maxLength(200)
                            ->nullable()
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('timeframe_t1')
                            ->label('Term 1 (T1)')
                            ->inline(false),
                        Forms\Components\Toggle::make('timeframe_t2')
                            ->label('Term 2 (T2)')
                            ->inline(false),
                        Forms\Components\Toggle::make('timeframe_t3')
                            ->label('Term 3 (T3)')
                            ->inline(false),
                    ]),
                Components\Section::make('Targets & Metrics')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('physical_target')
                            ->label('Physical Target')
                            ->numeric()
                            ->minValue(0)
                            ->nullable()
                            ->step('0.01'),
                        Forms\Components\Select::make('kpi_id')
                            ->label('KPI')
                            ->relationship('kpi', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('review_data_source_id')
                            ->label('Review Data Source')
                            ->relationship('reviewDataSource', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\TextInput::make('responsibility')
                            ->label('Responsibility')
                            ->maxLength(191)
                            ->nullable(),
                    ]),
                Components\Section::make('Funding & Budget')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('fund_source_id')
                            ->label('Fund Source')
                            ->relationship('fundSource', 'title_en', fn ($query) => $query->orderBy('title_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\TextInput::make('expenditure_code')
                            ->label('Expenditure Code')
                            ->maxLength(50)
                            ->nullable(),
                        Forms\Components\TextInput::make('amount_recurrent')
                            ->label('Amount (Recurrent)')
                            ->numeric()
                            ->minValue(0)
                            ->nullable()
                            ->step('0.01'),
                        Forms\Components\TextInput::make('amount_capital')
                            ->label('Amount (Capital)')
                            ->numeric()
                            ->minValue(0)
                            ->nullable()
                            ->step('0.01'),
                        Forms\Components\TextInput::make('amount_total')
                            ->label('Total Amount')
                            ->numeric()
                            ->minValue(0)
                            ->nullable()
                            ->step('0.01')
                            ->helperText('Optional override if the total differs from the sum of recurrent and capital.'),
                    ]),
                Components\Section::make('Status & Notes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'active' => 'Active',
                                'archived' => 'Archived',
                            ])
                            ->default('draft')
                            ->native(false),
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes')
                            ->rows(3)
                            ->columnSpan(2)
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('academicYear.name_en')->label('Academic Year')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('thrustArea.title_en')->label('Thrust Area')->wrap()->searchable(),
                Tables\Columns\TextColumn::make('component.title_en')->label('Component')->wrap()->searchable(),
                Tables\Columns\TextColumn::make('impact.title_en')->label('Impact')->wrap()->searchable(),
                Tables\Columns\TextColumn::make('activity.title_en')->label('Activity')->wrap()->searchable(),
                IconColumn::make('timeframe_t1')->label('T1')->boolean()->tooltip('Planned in Term 1'),
                IconColumn::make('timeframe_t2')->label('T2')->boolean()->tooltip('Planned in Term 2'),
                IconColumn::make('timeframe_t3')->label('T3')->boolean()->tooltip('Planned in Term 3'),
                Tables\Columns\TextColumn::make('status')->badge()->label('Status')->sortable(),
                Tables\Columns\TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en'),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'active' => 'Active',
                        'archived' => 'Archived',
                    ]),
            ])
            ->recordActions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPlanAnnualImplementationPlans::route('/'),
            'create' => Pages\CreatePlanAnnualImplementationPlan::route('/create'),
            'edit' => Pages\EditPlanAnnualImplementationPlan::route('/{record}/edit'),
        ];
    }
}
