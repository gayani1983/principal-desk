<?php

namespace App\Filament\Admin\Clusters\Competition\Resources;

use App\Filament\Admin\Clusters\Competition\Competition;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionResource\Pages;
use App\Models\Competition\Competition as CompetitionModel;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class CompetitionResource extends Resource
{
    protected static ?string $model = CompetitionModel::class;

    protected static ?string $modelLabel = 'Competition';

    protected static ?string $pluralModelLabel = 'Competitions';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-flag';

    protected static ?string $cluster = Competition::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Competition Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name_en')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('competition_level')
                            ->label('Level')
                            ->options([
                                'school' => 'School',
                                'divisional' => 'Divisional',
                                'zonal' => 'Zonal',
                                'provincial' => 'Provincial',
                                'national' => 'National',
                                'other' => 'Other',
                            ])
                            ->required(),
                        Forms\Components\Select::make('competition_type')
                            ->label('Type')
                            ->options([
                                'curriculum' => 'Curriculum',
                                'co-curriculum' => 'Co-curriculum',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('year')
                            ->label('Year')
                            ->numeric()
                            ->required()
                            ->minValue(1900)
                            ->maxValue(2100),
                    ]),
                Components\Section::make('Competition Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(191),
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
                Components\Section::make('Descriptions & Location')
                    ->columns(2)
                    ->schema([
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
                        Forms\Components\TextInput::make('location_en')
                            ->label('Location (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_ta_uni')
                            ->label('Location (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_si_uni')
                            ->label('Location (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_ta_ttf')
                            ->label('Location (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('location_si_ttf')
                            ->label('Location (SI TTF)')
                            ->maxLength(191),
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
                Tables\Columns\TextColumn::make('category.name_en')
                    ->label('Category')
                    ->toggleable()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('competition_level')
                    ->label('Level')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('competition_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('year')
                    ->sortable(),
                Tables\Columns\TextColumn::make('location_en')
                    ->label('Location (EN)')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('competition_level')
                    ->options([
                        'school' => 'School',
                        'divisional' => 'Divisional',
                        'zonal' => 'Zonal',
                        'provincial' => 'Provincial',
                        'national' => 'National',
                        'other' => 'Other',
                    ]),
                Tables\Filters\SelectFilter::make('competition_type')
                    ->options([
                        'curriculum' => 'Curriculum',
                        'co-curriculum' => 'Co-curriculum',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete competition')
                    ->modalDescription('This will remove the competition and all nested events and participations.')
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
            'index' => Pages\ListCompetitions::route('/'),
            'create' => Pages\CreateCompetition::route('/create'),
            'edit' => Pages\EditCompetition::route('/{record}/edit'),
        ];
    }
}
