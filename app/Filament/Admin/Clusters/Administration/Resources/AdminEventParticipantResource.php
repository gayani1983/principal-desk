<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminEventParticipantResource\Pages;
use App\Models\Admin\AdminEventParticipant;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class AdminEventParticipantResource extends Resource
{
    protected static ?string $model = AdminEventParticipant::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Event Participants';

    protected static ?int $navigationSort = 15;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Details')->columns(2)->schema([
                Forms\Components\Select::make('event_id')->relationship('event', 'event_code')->required()->searchable()->preload(),
                Forms\Components\Select::make('participant_type')->options(['staff' => 'Staff', 'student' => 'Student', 'club' => 'Club'])->required(),
                Forms\Components\Select::make('participant_id')->label('Participant')->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('event.event_code')->label('Event')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('participant_type')->label('Type')->sortable(),
            Tables\Columns\TextColumn::make('participant_id')->label('Participant ID')->sortable(),
            Tables\Columns\TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable(),
        ])->recordActions([
            Actions\EditAction::make(),
            Actions\ViewAction::make(),
            Actions\ViewAction::make(),
        ])->toolbarActions([
            Actions\ViewAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdminEventParticipants::route('/'),
            'create' => Pages\CreateAdminEventParticipant::route('/create'),
            'view' => Pages\ViewAdminEventParticipant::route('/{record}'),
            'edit' => Pages\EditAdminEventParticipant::route('/{record}/edit'),
        ];
    }
}
