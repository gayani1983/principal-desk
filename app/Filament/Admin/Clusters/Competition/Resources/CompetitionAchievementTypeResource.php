<?php

namespace App\Filament\Admin\Clusters\Competition\Resources;

use App\Filament\Admin\Clusters\Competition\Competition;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionAchievementTypeResource\Pages;
use App\Models\Competition\CompetitionAchievementType;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class CompetitionAchievementTypeResource extends Resource
{
    protected static ?string $model = CompetitionAchievementType::class;

    protected static ?string $modelLabel = 'Achievement Type';

    protected static ?string $pluralModelLabel = 'Achievement Types';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-star';

    protected static ?string $cluster = Competition::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Achievement Type Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(191)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('name_ta_uni')
                            ->label('Name (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_uni')
                            ->label('Name (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Scoring & Notes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('points')
                            ->numeric()
                            ->minValue(0)
                            ->label('Points'),
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_ta_uni')
                            ->label('Description (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_si_uni')
                            ->label('Description (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_ta_ttf')
                            ->label('Description (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_si_ttf')
                            ->label('Description (SI TTF)')
                            ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('points')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description_en')
                    ->label('Description (EN)')
                    ->limit(50)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('name_en')
            ->filters([])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete achievement type')
                    ->modalDescription('This will remove the achievement type and orphan linked participations.')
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
            'index' => Pages\ListCompetitionAchievementTypes::route('/'),
            'create' => Pages\CreateCompetitionAchievementType::route('/create'),
            'edit' => Pages\EditCompetitionAchievementType::route('/{record}/edit'),
        ];
    }
}
