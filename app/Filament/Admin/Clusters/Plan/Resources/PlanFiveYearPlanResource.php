<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\PlanFiveYearPlanResource\Pages;
use App\Models\Plan\PlanActivity;
use App\Models\Plan\PlanComponent;
use App\Models\Plan\PlanFiveYearPlan;
use App\Models\Plan\PlanImpact;
use App\Models\Plan\PlanOutcome;
use App\Models\Plan\PlanOutput;
use App\Models\Plan\PlanThrustArea;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PlanFiveYearPlanResource extends Resource
{
    protected static ?string $model = PlanFiveYearPlan::class;

    protected static ?string $cluster = Plan::class;

    protected static ?string $navigationLabel = 'Five-Year Plans';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 40;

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
                            ->required(),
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
                            ->options(static function (callable $get, ?PlanFiveYearPlan $record): array {
                                $outputId = $get('plan_output_id');

                                $assignedIds = PlanFiveYearPlan::query()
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
                            ->helperText('Choose the activity targeted by this five-year plan entry.'),
                    ]),
                Components\Section::make('Impact Metrics')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('impact_kpi_id')
                            ->label('Impact KPI')
                            ->relationship('impactKpi', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('impact_data_source_id')
                            ->label('Impact Data Source')
                            ->relationship('impactDataSource', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('impact_risk_id')
                            ->label('Impact Risk')
                            ->relationship('impactRisk', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
                Components\Section::make('Outcome Metrics')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('outcome_kpi_id')
                            ->label('Outcome KPI')
                            ->relationship('outcomeKpi', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('outcome_data_source_id')
                            ->label('Outcome Data Source')
                            ->relationship('outcomeDataSource', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('outcome_risk_id')
                            ->label('Outcome Risk')
                            ->relationship('outcomeRisk', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
                Components\Section::make('Output Metrics')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('output_kpi_id')
                            ->label('Output KPI')
                            ->relationship('outputKpi', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('output_data_source_id')
                            ->label('Output Data Source')
                            ->relationship('outputDataSource', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('output_risk_id')
                            ->label('Output Risk')
                            ->relationship('outputRisk', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
                Components\Section::make('Activity Delivery')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('activity_kpi_id')
                            ->label('Activity KPI')
                            ->relationship('activityKpi', 'name_en', fn ($query) => $query->orderBy('name_en'))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\TextInput::make('activity_responsibility')
                            ->label('Responsibility')
                            ->maxLength(191)
                            ->nullable(),
                    ]),
                Components\Section::make('Physical Targets (Quantity)')
                    ->columns(5)
                    ->schema([
                        Forms\Components\TextInput::make('physical_target_year_1')->label('Year 1')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('physical_target_year_2')->label('Year 2')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('physical_target_year_3')->label('Year 3')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('physical_target_year_4')->label('Year 4')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('physical_target_year_5')->label('Year 5')->numeric()->minValue(0)->nullable()->step('0.01'),
                    ]),
                Components\Section::make('Financial Targets (LKR)')
                    ->columns(5)
                    ->schema([
                        Forms\Components\TextInput::make('financial_target_year_1')->label('Year 1')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('financial_target_year_2')->label('Year 2')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('financial_target_year_3')->label('Year 3')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('financial_target_year_4')->label('Year 4')->numeric()->minValue(0)->nullable()->step('0.01'),
                        Forms\Components\TextInput::make('financial_target_year_5')->label('Year 5')->numeric()->minValue(0)->nullable()->step('0.01'),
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
                Tables\Columns\TextColumn::make('outcome.title_en')->label('Outcome')->wrap()->searchable(),
                Tables\Columns\TextColumn::make('activity.title_en')->label('Activity')->wrap()->searchable(),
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
            'index' => Pages\ListPlanFiveYearPlans::route('/'),
            'create' => Pages\CreatePlanFiveYearPlan::route('/create'),
            'edit' => Pages\EditPlanFiveYearPlan::route('/{record}/edit'),
        ];
    }
}
