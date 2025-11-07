<?php

namespace App\Filament\Admin\Clusters\Competition\Resources;

use App\Filament\Admin\Clusters\Competition\Competition;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionEventResource\Pages;
use App\Models\Competition\CompetitionEvent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class CompetitionEventResource extends Resource
{
    protected static ?string $model = CompetitionEvent::class;

    protected static ?string $modelLabel = 'Competition Event';

    protected static ?string $pluralModelLabel = 'Competition Events';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document';

    protected static ?string $cluster = Competition::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Event Context')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('competition_id')
                            ->label('Competition')
                            ->relationship('competition', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('event_type')
                            ->label('Event Type')
                            ->options([
                                'individual' => 'Individual',
                                'group' => 'Group',
                            ])
                            ->required(),
                        Forms\Components\Select::make('club_id')
                            ->label('Club (Optional)')
                            ->relationship('club', 'name_en')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
                Components\Section::make('Event Names')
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
                Components\Section::make('Descriptions')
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
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Event (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('competition.name_en')
                    ->label('Competition')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('event_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('club.name_en')
                    ->label('Club')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('competition_id')
            ->filters([
                Tables\Filters\SelectFilter::make('event_type')
                    ->options([
                        'individual' => 'Individual',
                        'group' => 'Group',
                    ]),
                Tables\Filters\SelectFilter::make('competition_id')
                    ->relationship('competition', 'name_en')
                    ->label('Competition'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete competition event')
                    ->modalDescription('This will remove the event and related participations.')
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
            'index' => Pages\ListCompetitionEvents::route('/'),
            'create' => Pages\CreateCompetitionEvent::route('/create'),
            'edit' => Pages\EditCompetitionEvent::route('/{record}/edit'),
        ];
    }
}
