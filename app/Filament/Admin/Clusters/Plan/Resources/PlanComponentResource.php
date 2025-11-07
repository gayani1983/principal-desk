<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource\Pages;
use App\Models\Plan\PlanComponent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class PlanComponentResource extends Resource
{
    protected static ?string $model = PlanComponent::class;

    protected static ?string $cluster = Plan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Components';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('thrust_area_id')
                            ->label('Thrust Area')
                            ->relationship('thrustArea', 'title_en')
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50)
                            ->rule(fn (callable $get, ?PlanComponent $record) => Rule::unique('plan_components', 'code')
                                ->ignore($record)
                                ->where(fn ($query) => $query->where('thrust_area_id', $get('thrust_area_id')))),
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
                Components\Section::make('Descriptions')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('description_en')->label('Description (EN)')->rows(3),
                        Forms\Components\Textarea::make('description_ta')->label('Description (TA)')->rows(3),
                        Forms\Components\Textarea::make('description_si')->label('Description (SI)')->rows(3),
                        Forms\Components\Textarea::make('description_ta_ttf')->label('Description (TA TTF)')->rows(3),
                        Forms\Components\Textarea::make('description_si_ttf')->label('Description (SI TTF)')->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('thrustArea.title_en')
                    ->label('Thrust Area')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->searchable()
                    ->wrap(),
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
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('thrust_area_id')
                    ->label('Thrust Area')
                    ->relationship('thrustArea', 'title_en'),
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
                    ->modalHeading('Delete component')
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
            'index' => Pages\ListPlanComponents::route('/'),
            'create' => Pages\CreatePlanComponent::route('/create'),
            'view' => Pages\ViewPlanComponent::route('/{record}'),
            'edit' => Pages\EditPlanComponent::route('/{record}/edit'),
        ];
    }
}
