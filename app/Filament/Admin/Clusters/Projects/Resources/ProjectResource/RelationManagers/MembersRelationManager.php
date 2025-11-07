<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\RelationManagers;

use App\Models\MasterStaff;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class MembersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    protected static ?string $title = 'Participants';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Member Assignment')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('member_type')
                            ->label('Member Type')
                            ->options([
                                MasterStaff::class => 'Staff Member',
                                MasterStudent::class => 'Student',
                            ])
                            ->required()
                            ->native(false)
                            ->reactive(),
                        Forms\Components\Select::make('member_id')
                            ->label('Member')
                            ->required()
                            ->reactive()
                            ->searchable()
                            ->options(function (callable $get) {
                                return match ($get('member_type')) {
                                    MasterStaff::class => MasterStaff::query()
                                        ->orderBy('first_name_en')
                                        ->get()
                                        ->mapWithKeys(fn (MasterStaff $staff) => [
                                            $staff->id => trim($staff->first_name_en.' '.($staff->last_name_en ?? '')),
                                        ])
                                        ->toArray(),
                                    MasterStudent::class => MasterStudent::query()
                                        ->orderBy('first_name_en')
                                        ->get()
                                        ->mapWithKeys(fn (MasterStudent $student) => [
                                            $student->id => trim($student->first_name_en.' '.($student->last_name_en ?? '')),
                                        ])
                                        ->toArray(),
                                    default => [],
                                };
                            })
                            ->selectablePlaceholder(false)
                            ->helperText('Select the staff member or student participating in this project.'),
                        Forms\Components\TextInput::make('role_in_project')
                            ->label('Role in Project')
                            ->maxLength(191)
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_group_leader')
                            ->label('Group Leader')
                            ->helperText('Toggle on if this member leads the project team.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member_type')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        MasterStaff::class => 'Staff Member',
                        MasterStudent::class => 'Student',
                        default => class_basename($state),
                    })
                    ->badge(),
                TextColumn::make('member_id')
                    ->label('Member')
                    ->formatStateUsing(fn ($state, $record): ?string => match ($record->member_type) {
                        MasterStaff::class, MasterStudent::class => $record->member?->first_name_en
                            ? trim($record->member->first_name_en.' '.($record->member->last_name_en ?? ''))
                            : null,
                        default => $state,
                    })
                    ->wrap()
                    ->searchable(),
                TextColumn::make('role_in_project')
                    ->label('Role')
                    ->toggleable(),
                IconColumn::make('is_group_leader')
                    ->label('Leader')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-user')
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('member_type')
                    ->label('Member Type')
                    ->options([
                        MasterStaff::class => 'Staff Member',
                        MasterStudent::class => 'Student',
                    ]),
                TernaryFilter::make('is_group_leader')
                    ->label('Group Leader'),
                TrashedFilter::make(),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->mutateFormDataBeforeCreate(function (array $data): array {
                        $userId = Auth::id();
                        $data['created_by'] = $userId;
                        $data['updated_by'] = $userId;

                        return $data;
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->mutateFormDataBeforeSave(function (array $data): array {
                        $data['updated_by'] = Auth::id();

                        return $data;
                    }),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Remove participant')
                    ->modalDescription('This will soft-delete the member assignment.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
