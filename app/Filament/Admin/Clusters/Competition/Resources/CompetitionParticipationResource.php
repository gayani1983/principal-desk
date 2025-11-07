<?php

namespace App\Filament\Admin\Clusters\Competition\Resources;

use App\Filament\Admin\Clusters\Competition\Competition;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionParticipationResource\Pages;
use App\Models\Competition\CompetitionParticipation;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class CompetitionParticipationResource extends Resource
{
    protected static ?string $model = CompetitionParticipation::class;

    protected static ?string $modelLabel = 'Participation';

    protected static ?string $pluralModelLabel = 'Participations';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $cluster = Competition::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Participation Context')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('event_id')
                            ->label('Event')
                            ->relationship('event', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('achievement_type_id')
                            ->label('Achievement Type')
                            ->relationship('achievementType', 'name_en')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
                Components\Section::make('Group & Evidence')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('group_name_en')
                            ->label('Group Name (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('group_name_ta_uni')
                            ->label('Group Name (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('group_name_si_uni')
                            ->label('Group Name (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('group_name_ta_ttf')
                            ->label('Group Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('group_name_si_ttf')
                            ->label('Group Name (SI TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('certificate_url')
                            ->label('Certificate URL')
                            ->url()
                            ->maxLength(191),
                        Forms\Components\Repeater::make('photo_urls')
                            ->label('Photo URLs')
                            ->simple(
                                Forms\Components\TextInput::make('value')
                                    ->label('URL')
                                    ->url()
                            )
                            ->collapsed()
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
                Components\Section::make('Remarks')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('remarks_en')
                            ->label('Remarks (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_ta_uni')
                            ->label('Remarks (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_si_uni')
                            ->label('Remarks (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_ta_ttf')
                            ->label('Remarks (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_si_ttf')
                            ->label('Remarks (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event.name_en')
                    ->label('Event')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('achievementType.name_en')
                    ->label('Achievement')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('group_name_en')
                    ->label('Group (EN)')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('certificate_url')
                    ->label('Certificate')
                    ->boolean()
                    ->trueIcon('heroicon-o-link')
                    ->falseIcon('heroicon-o-x-mark'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('event_id')
                    ->relationship('event', 'name_en')
                    ->label('Event'),
                Tables\Filters\SelectFilter::make('achievement_type_id')
                    ->relationship('achievementType', 'name_en')
                    ->label('Achievement Type'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete participation')
                    ->modalDescription('This will remove the participation record and any linked students.')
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
            'index' => Pages\ListCompetitionParticipations::route('/'),
            'create' => Pages\CreateCompetitionParticipation::route('/create'),
            'edit' => Pages\EditCompetitionParticipation::route('/{record}/edit'),
        ];
    }
}
