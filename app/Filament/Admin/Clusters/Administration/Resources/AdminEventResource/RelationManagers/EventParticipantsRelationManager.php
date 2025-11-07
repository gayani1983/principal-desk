<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource\RelationManagers;

use App\Models\Admin\AdminEventParticipant;
use App\Models\MasterClub;
use App\Models\MasterStaff;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EventParticipantsRelationManager extends RelationManager
{
    protected static string $relationship = 'participants';

    protected static ?string $recordTitleAttribute = 'participant_type';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Select::make('participant_type')
                    ->label('Participant Type')
                    ->options([
                        'staff' => 'Staff',
                        'student' => 'Student',
                        'club' => 'Club',
                    ])
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(static fn (callable $set) => $set('participant_id', null)),
                Forms\Components\Select::make('participant_id')
                    ->label('Participant')
                    ->required()
                    ->searchable()
                    ->options(function (callable $get): array {
                        return match ($get('participant_type')) {
                            'staff' => MasterStaff::query()
                                ->orderBy('first_name_en')
                                ->get()
                                ->mapWithKeys(
                                    static fn ($staff): array => [
                                        $staff->id => trim(($staff->first_name_en ?? '').' '.($staff->last_name_en ?? '')) ?: ($staff->emp_no ?? 'Staff #'.$staff->id),
                                    ]
                                )
                                ->toArray(),
                            'student' => MasterStudent::query()
                                ->orderBy('first_name_en')
                                ->get()
                                ->mapWithKeys(
                                    static fn ($student): array => [
                                        $student->id => trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? '')) ?: ($student->admission_no ?? 'Student #'.$student->id),
                                    ]
                                )
                                ->toArray(),
                            'club' => MasterClub::query()
                                ->orderBy('name_en')
                                ->pluck('name_en', 'id')
                                ->toArray(),
                            default => [],
                        };
                    }),
                Forms\Components\TextInput::make('role')
                    ->label('Role')
                    ->maxLength(100)
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('participant_type')
                    ->label('Type')
                    ->formatStateUsing(static fn (string $state): string => ucfirst($state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('participant_id')
                    ->label('Participant')
                    ->formatStateUsing(static fn (AdminEventParticipant $record): string => $record->participantDisplayName() ?? 'Unknown')
                    ->wrap(),
                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->toggleable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Remove participant')
                    ->modalDescription('This will remove the participant from the event.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $userId = Auth::id();

        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
