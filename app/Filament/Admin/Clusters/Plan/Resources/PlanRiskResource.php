<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource\Pages;
use App\Models\Plan\PlanRisk;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class PlanRiskResource extends Resource
{
    protected static ?string $model = PlanRisk::class;

    protected static ?string $cluster = Plan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-exclamation-triangle';

    protected static ?int $navigationSort = 22;

    protected static ?string $navigationLabel = 'Risks';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Details')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('risk_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('category')
                            ->label('Category')
                            ->maxLength(100)
                            ->nullable(),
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
                Components\Section::make('Descriptions')
                    ->schema([
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_ta')
                            ->label('Description (TA)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_si')
                            ->label('Description (SI)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_ta_ttf')
                            ->label('Description (TA TTF)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_si_ttf')
                            ->label('Description (SI TTF)')
                            ->rows(3),
                    ])
                    ->columns(2),
                Components\Section::make('Mitigation')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('mitigation_en')
                            ->label('Mitigation (EN)')
                            ->rows(3),
                        Forms\Components\Textarea::make('mitigation_ta')
                            ->label('Mitigation (TA)')
                            ->rows(3),
                        Forms\Components\Textarea::make('mitigation_si')
                            ->label('Mitigation (SI)')
                            ->rows(3),
                        Forms\Components\Textarea::make('mitigation_ta_ttf')
                            ->label('Mitigation (TA TTF)')
                            ->rows(3),
                        Forms\Components\Textarea::make('mitigation_si_ttf')
                            ->label('Mitigation (SI TTF)')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('risk_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->label('Category')
                    ->sortable()
                    ->toggleable(),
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
                Tables\Filters\SelectFilter::make('category')
                    ->label('Category')
                    ->options(fn () => PlanRisk::query()
                        ->select('category')
                        ->whereNotNull('category')
                        ->distinct()
                        ->pluck('category', 'category')
                        ->toArray()),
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
                    ->modalHeading('Delete risk')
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
            'index' => Pages\ListPlanRisks::route('/'),
            'create' => Pages\CreatePlanRisk::route('/create'),
            'view' => Pages\ViewPlanRisk::route('/{record}'),
            'edit' => Pages\EditPlanRisk::route('/{record}/edit'),
        ];
    }
}
