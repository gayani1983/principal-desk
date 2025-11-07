<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource\Pages;
use App\Models\Plan\PlanKpi;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class PlanKpiResource extends Resource
{
    protected static ?string $model = PlanKpi::class;

    protected static ?string $cluster = Plan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-arrow-trending-up';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'KPIs';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('kpi_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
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
                        Forms\Components\TextInput::make('unit')
                            ->label('Unit')
                            ->required()
                            ->maxLength(50),
                    ]),
                Components\Section::make('Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_ta')
                            ->label('Name (TA)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_si')
                            ->label('Name (SI)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(200),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kpi_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('unit')
                    ->label('Unit')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'draft' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_no')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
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
                    ->modalHeading('Delete KPI')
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
            'index' => Pages\ListPlanKpis::route('/'),
            'create' => Pages\CreatePlanKpi::route('/create'),
            'view' => Pages\ViewPlanKpi::route('/{record}'),
            'edit' => Pages\EditPlanKpi::route('/{record}/edit'),
        ];
    }
}
