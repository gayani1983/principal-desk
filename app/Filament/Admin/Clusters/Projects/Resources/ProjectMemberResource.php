<?php

namespace App\Filament\Admin\Clusters\Projects\Resources;

use App\Filament\Admin\Clusters\Projects;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource\Pages;
use App\Models\MasterStaff;
use App\Models\MasterStudent;
use App\Models\Project\ProjectMember;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProjectMemberResource extends Resource
{
    protected static ?string $model = ProjectMember::class;

    protected static ?string $cluster = Projects::class;

    protected static ?string $navigationLabel = 'Members';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Assignment')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Project')
                            ->relationship('project', 'title_en')
                            ->required()
                            ->searchable()
                            ->preload(),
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
                            ->helperText('Select the specific staff member or student for this project.'),
                        Forms\Components\TextInput::make('role_in_project')
                            ->label('Role in Project')
                            ->maxLength(191)
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_group_leader')
                            ->label('Group Leader')
                            ->helperText('Enable when this member leads the project team.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project.title_en')
                    ->label('Project')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('member_type')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        MasterStaff::class => 'Staff Member',
                        MasterStudent::class => 'Student',
                        default => class_basename($state),
                    })
                    ->badge(),
                Tables\Columns\TextColumn::make('member_id')
                    ->label('Member')
                    ->formatStateUsing(fn ($state, ProjectMember $record): ?string => match ($record->member_type) {
                        MasterStaff::class => $record->member?->first_name_en
                            ? trim($record->member->first_name_en.' '.($record->member->last_name_en ?? ''))
                            : null,
                        MasterStudent::class => $record->member?->first_name_en
                            ? trim($record->member->first_name_en.' '.($record->member->last_name_en ?? ''))
                            : null,
                        default => $state,
                    })
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('role_in_project')
                    ->label('Role')
                    ->toggleable(),
                IconColumn::make('is_group_leader')
                    ->label('Leader')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-user')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'title_en'),
                Tables\Filters\SelectFilter::make('member_type')
                    ->label('Member Type')
                    ->options([
                        MasterStaff::class => 'Staff Member',
                        MasterStudent::class => 'Student',
                    ]),
                TernaryFilter::make('is_group_leader')
                    ->label('Group Leader'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Remove project member')
                    ->modalDescription('This will soft-delete the member assignment.')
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
            'index' => Pages\ListProjectMembers::route('/'),
            'create' => Pages\CreateProjectMember::route('/create'),
            'view' => Pages\ViewProjectMember::route('/{record}'),
            'edit' => Pages\EditProjectMember::route('/{record}/edit'),
        ];
    }
}
